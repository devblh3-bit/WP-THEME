<?php
/**
 * Minimal PO -> MO compiler for the MotorDZ theme.
 *
 * WordPress reads the binary .mo files at runtime, not the .po sources, so the
 * .mo must be regenerated whenever a .po is edited. Run from this directory:
 *
 *   php compile-mo.php
 *
 * This is a build-time developer utility and is never loaded by the theme.
 *
 * @package MotorDZ
 */

/**
 * Unescape a PO-format quoted string body.
 *
 * @param string $str Raw contents between the surrounding quotes.
 * @return string
 */
function motordz_po_unescape( $str ) {
	return strtr(
		$str,
		array(
			'\\n'  => "\n",
			'\\t'  => "\t",
			'\\r'  => "\r",
			'\\"'  => '"',
			'\\\\' => '\\',
		)
	);
}

/**
 * Parse a .po file into a msgid => msgstr map.
 *
 * Handles multi-line continuation strings and skips commented-out entries.
 * Plural forms are not used by this theme's catalogs and are ignored.
 *
 * Contextual entries (msgctxt, i.e. _x() in PHP) are keyed the way gettext
 * stores them on disk: context, a EOT byte (\x04), then the msgid. WordPress'
 * translate_with_gettext_context() builds the same key when it looks a string
 * up, so a plain msgid entry can never satisfy an _x() call — the context has
 * to survive into the .mo.
 *
 * @param string $path Path to the .po file.
 * @return array
 */
function motordz_parse_po( $path ) {
	$lines   = file( $path, FILE_IGNORE_NEW_LINES );
	$entries = array();
	$pending = null;
	$ctxt    = null;
	$id      = null;
	$str     = null;
	$current = null;

	/*
	 * Note this does not touch $pending: a msgctxt line belongs to the entry that
	 * follows it, so it has to survive the flush of the entry that preceded it.
	 */
	$flush = function () use ( &$entries, &$ctxt, &$id, &$str ) {
		if ( null !== $id && null !== $str ) {
			$key             = ( null === $ctxt ) ? $id : $ctxt . "\x04" . $id;
			$entries[ $key ] = $str;
		}
		$ctxt = null;
		$id   = null;
		$str  = null;
	};

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( '' === $line || '#' === substr( $line, 0, 1 ) ) {
			continue;
		}

		if ( 0 === strpos( $line, 'msgctxt ' ) ) {
			$flush();
			$pending = motordz_po_unescape( substr( $line, 9, -1 ) );
			$current = 'ctxt';
			continue;
		}

		/*
		 * msgid always closes the previous entry. The context for this entry is
		 * held in $pending rather than $ctxt precisely so that this flush cannot
		 * discard it.
		 *
		 * An earlier version skipped the flush whenever a context was set, to avoid
		 * clobbering it. That silently dropped two entries whenever a plain msgid
		 * followed a contextual one: the contextual entry was never written, and the
		 * plain entry inherited the stale context, so it was stored under a key no
		 * lookup would ever build.
		 */
		if ( 0 === strpos( $line, 'msgid ' ) ) {
			$flush();
			$ctxt    = $pending;
			$pending = null;
			$id      = motordz_po_unescape( substr( $line, 7, -1 ) );
			$current = 'id';
			continue;
		}

		if ( 0 === strpos( $line, 'msgstr ' ) ) {
			$str     = motordz_po_unescape( substr( $line, 8, -1 ) );
			$current = 'str';
			continue;
		}

		// Continuation line: a bare quoted string appended to the previous field.
		if ( '"' === substr( $line, 0, 1 ) ) {
			$chunk = motordz_po_unescape( substr( $line, 1, -1 ) );
			if ( 'ctxt' === $current ) {
				$pending .= $chunk;
			} elseif ( 'id' === $current ) {
				$id .= $chunk;
			} elseif ( 'str' === $current ) {
				$str .= $chunk;
			}
		}
	}

	$flush();

	return $entries;
}

/**
 * Write a msgid => msgstr map as a binary .mo file.
 *
 * @param array  $entries Translation map. The header lives under the '' key.
 * @param string $path    Destination .mo path.
 * @return int Number of entries written.
 */
function motordz_write_mo( $entries, $path ) {
	// Drop untranslated entries; gettext falls back to the source string anyway.
	foreach ( $entries as $key => $val ) {
		if ( '' === $val && '' !== $key ) {
			unset( $entries[ $key ] );
		}
	}

	// The hash table lookup requires msgids sorted bytewise.
	ksort( $entries, SORT_STRING );

	$count       = count( $entries );
	$ids         = '';
	$strs        = '';
	$id_offsets  = array();
	$str_offsets = array();

	foreach ( $entries as $id => $str ) {
		$id_offsets[]  = array( strlen( $id ), strlen( $ids ) );
		$ids          .= $id . "\0";
		$str_offsets[] = array( strlen( $str ), strlen( $strs ) );
		$strs         .= $str . "\0";
	}

	// Header is 7 * 4 bytes; then two offset tables of 8 bytes per entry.
	$header_size   = 28;
	$id_table_off  = $header_size;
	$str_table_off = $id_table_off + ( 8 * $count );

	/*
	 * With no hash table, hash_addr must point at the byte immediately after the
	 * translation offset table. WP's MO reader derives the table sizes from
	 * (hash_addr - translations_lengths_addr) and rejects the file outright if
	 * that does not equal total * 8, so this cannot be an arbitrary value.
	 */
	$hash_addr  = $str_table_off + ( 8 * $count );
	$ids_start  = $hash_addr;
	$strs_start = $ids_start + strlen( $ids );

	$out = pack(
		'V7',
		0x950412de, // Little-endian magic.
		0,          // Revision (only 0 is supported by consumers).
		$count,
		$id_table_off,
		$str_table_off,
		0,          // Hash table length (0 = no hash table).
		$hash_addr
	);

	foreach ( $id_offsets as $o ) {
		$out .= pack( 'VV', $o[0], $ids_start + $o[1] );
	}
	foreach ( $str_offsets as $o ) {
		$out .= pack( 'VV', $o[0], $strs_start + $o[1] );
	}

	$out .= $ids . $strs;

	file_put_contents( $path, $out );

	return $count;
}

/*
 * The .po sources keep the conventional "{domain}-{locale}.po" name, but the
 * compiled catalogs must be "{locale}.mo".
 *
 * When a theme keeps its translations inside its own directory (rather than in
 * wp-content/languages/themes/), WordPress' just-in-time loader builds the path
 * as "{$path}{$locale}.mo" — the "{domain}-{locale}.mo" form is only used for
 * catalogs living outside the template/stylesheet directory. Since WP 6.7
 * load_theme_textdomain() merely registers the path and always returns true, so
 * a mis-named file fails silently: every string falls back to English with no
 * error anywhere. See _load_textdomain_just_in_time() in wp-includes/l10n.php.
 */
$motordz_locales = array( 'ar', 'fr_FR' );

foreach ( $motordz_locales as $motordz_locale ) {
	$motordz_po = __DIR__ . '/motordz-' . $motordz_locale . '.po';
	$motordz_mo = __DIR__ . '/' . $motordz_locale . '.mo';

	if ( ! file_exists( $motordz_po ) ) {
		echo "SKIP (missing): motordz-{$motordz_locale}.po\n";
		continue;
	}

	$motordz_entries = motordz_parse_po( $motordz_po );
	$motordz_written = motordz_write_mo( $motordz_entries, $motordz_mo );

	echo "OK: {$motordz_locale}.mo — {$motordz_written} entries\n";
}
