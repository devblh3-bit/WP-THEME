# MotorDZ Theme — Deep Audit & Antigravity Fix Plan

**Scope:** `motordz-v2.rar` as uploaded, extracted and read file-by-file (not a static-analysis tool pass — every finding below is tied to an exact file and line).
**Cross-checked against:** your own `todo_list.md` (20-item audit, dated July 31, 2026) and `THEME_BLUEPRINT.md`. Several claims in `todo_list.md` no longer match the live code — see the reality-check table below before you trust any `[x]` in that file.
**Not covered:** translation *quality* (whether the Arabic/French wording is good) — that needs a native speaker, not a code review. Everything below is about translations that structurally *can't* work, code that's dead weight, or things that were marked fixed but aren't.

## How to use this file

Each issue below ends in a fenced **Prompt for Antigravity** block. Copy one block at a time into Antigravity, let it finish (task list → plan → diff → walkthrough), test on a staging copy, then move to the next. Don't paste multiple prompts into the same session — several of these touch the same functions, and you want a clean diff to review per issue, not a tangle.

Suggested order: **Action 0 → C1 → C2 → C3 → H1 → H2 → M1…M5**. C1–C3 are the ones actually causing what you're seeing (mixed languages, untranslated sections). H1–H2 finish the job. M1–M5 are the "unnecessary code" cleanup you asked for — safe to batch two or three per Antigravity session since they're independent of each other.

---

## Action 0 — Do this first, it's free (not a code fix)

Translations for everything that comes from the WordPress Customizer (Hero title/subtitle, contact info, shipping note, warranty text, stat numbers, footer about text) don't come from a `.po`/`.mo` file at all. They come from **Polylang → Languages → String Translations**, under the group **"MotorDZ Theme Options"**. The theme registers these strings correctly (`functions.php`, `motordz_register_polylang_strings()`), but registering a string just makes it *appear* in that admin screen — a human still has to type the Arabic/English translation into it. If nobody's done that yet for some fields, no amount of code fixing will make them translate.

**Before you touch any code:** log into wp-admin → Languages → String translations → filter by group "MotorDZ Theme Options" → check which fields are actually filled in for AR and EN. This alone may resolve part of what you're seeing on the "not translated" pages. It won't fix warranty tiers (C1) or the RTL layout (C2) — those are real code bugs — but it costs nothing to check first.

---

## Reality-check on `todo_list.md`

Your existing audit log marks 20/20 items `[x]`. I re-verified the ones related to language, since that's what's still broken. Worth knowing before you assume anything in that file reflects current code:

| # | Claim in `todo_list.md` | What I actually found in the code |
|---|---|---|
| 3 | Removed broken `pll_translation_url` filter | ✅ Confirmed gone. |
| 4 | Fixed JS switcher via `initLanguageSwitcherHashPersist()` + homepage check | ⚠️ That function doesn't exist anywhere in the current `js/main.js`. Not causing a live bug (nothing calls it, nothing's broken by its absence) — but the claim doesn't match reality, so don't rely on this entry if you're trying to understand current switcher behavior. |
| 5 | Removed forced `is_rtl => false` override | ✅ Confirmed — no `is_rtl` filter remains in `functions.php`. |
| 6 | Added `.lang-switcher.open` CSS + click handler | ✅ Genuinely present and correct for desktop. Mobile never needed the same handler (see H2). |
| 7 | Fixed `motordz_get()` translation fallback for HTML strings | ⚠️ Present, but doesn't fix the underlying design problem — see C1, which is the clearest case where this approach fails completely. |
| 16 | Removed dynamic `__()` var in `motordz_get_warranty_tiers()` | ⚠️ True for that one spot, but the same anti-pattern exists in a different file — see M4. The fix wasn't applied theme-wide. |

Takeaway: treat `[x]` in that file as "someone attempted this," not "this is verified working." Have Antigravity re-verify its own past claims before building on them — that's a good standing rule to add (see closing note).

---

## 🔴 Critical — these are what's actually causing the mixed/untranslated pages

### C1. Warranty tier text can never be translated, by design

**Where:** `inc/customizer.php`, `motordz_get_warranty_tiers()` (lines ~437–457), called from `template-parts/warranty-section.php`.

**What's happening:** The 4 warranty tiers (Basic/Standard/Excellent/Premium + their descriptions) are stored as **one multi-line Customizer textarea**, pipe-delimited per line (`months | name | desc`). `motordz_get_warranty_tiers()` calls `motordz_get('warranty_tiers', ...)`, which tries to run the **entire multi-line blob** through Polylang's `pll__()` as if it were a single translatable string — before it's even split into rows.

This can't work, for two separate reasons:
1. `warranty_tiers` is missing from **both** places that register translatable strings — it's not in `wpml-config.xml`'s `<admin-texts>` list, and it's not in the `$keys` array inside `motordz_register_polylang_strings()` in `functions.php`. So it was never registered with Polylang in the first place; `pll__()` has nothing to translate against.
2. Even if you added it to both, translating a 4-line pipe-delimited blob as one string means a translator has to reproduce the exact `months | name | desc` structure perfectly in every language, in a plain textarea, with no validation. One misplaced `|` breaks the parser.

**Why this matches what you're seeing:** The warranty section's headings ("Warranty", "Coverage Built For", "Months") are wrapped in proper `esc_html_e(..., 'motordz')` calls and translate fine. The tier names and descriptions sitting right next to them never change language. That's a real, visible example of one section mixing two languages on the same page, every time, for every non-default-language visitor.

**Prompt for Antigravity:**

```text
In the MotorDZ WordPress theme, fix warranty tier translation.

Context: `inc/customizer.php` has `motordz_get_warranty_tiers()`, which reads
the `warranty_tiers` theme mod (a textarea, one tier per line, formatted
"months | name | description") and currently tries to translate the WHOLE
raw multi-line string in one shot via `motordz_get()` → `pll__()`, before
splitting it into rows. This cannot work: `warranty_tiers` isn't registered
anywhere as a Polylang string (check `wpml-config.xml` and the
`$keys` array in `motordz_register_polylang_strings()` in functions.php —
it's absent from both), and even if it were, translating a delimited blob
as a single string is fragile.

Required fix:
1. Change `motordz_get_warranty_tiers()` to read the RAW theme mod value
   directly via `get_theme_mod('warranty_tiers', $default)` — do NOT run
   the raw blob through `motordz_get()`/`pll__()` before parsing.
2. Parse it into rows first (existing pipe-split logic is fine, keep it).
3. THEN translate each tier's `name` and `desc` individually — register
   each one with `pll_register_string()` using a stable identifier (not
   the raw text, since that changes) and translate each with `pll__()`,
   the same way `motordz_register_polylang_strings()` already does for
   other fields. Do this in a way consistent with the existing pattern:
   registration should happen on the `init` hook (like the rest of that
   function), not lazily inside the display path, so the strings show up
   in Polylang's String Translations screen even before the warranty
   section has ever been rendered.
4. Add the warranty tier strings to the SAME "MotorDZ Theme Options"
   Polylang string group the rest of the theme options use, so they show
   up in one place for translators.
5. `months` is a number, don't translate it.

Constraints:
- Don't change the Customizer UI/field itself (still one textarea, still
  pipe-delimited) — this is a translation-registration fix, not a UI
  redesign.
- Don't touch unrelated functions in customizer.php.
- Keep the existing default fallback text if the theme mod is empty.

Verify: after the change, go to wp-admin → Languages → String
Translations → "MotorDZ Theme Options" and confirm 4 new tier-name and
4 new tier-description strings appear (one pair per tier). Fill in AR/EN
translations for them and confirm the warranty section on the homepage
now shows translated tier names/descriptions when switching languages,
while months stays numeric.
```

---

### C2. `rtl.css` exists, is documented as a feature, and is never loaded

**Where:** `/rtl.css` (theme root) vs. `functions.php`, `motordz_enqueue_assets()`.

**What's happening:** `rtl.css` is a real, populated stylesheet. `README.md`, `THEME_BLUEPRINT.md`, and `style.css`'s own `Tags:` line all describe RTL support as a shipped feature. But grep the whole theme for `rtl.css` or `is_rtl` inside `functions.php` — there is no `wp_enqueue_style()` call for it anywhere, no `wp_style_add_data(..., 'rtl', ...)`, and no legacy `get_locale_stylesheet_uri()` call in `header.php` either. WordPress does **not** auto-load a theme's `rtl.css` just because the file exists — that requires an explicit enqueue. Right now it's dead weight sitting in the theme folder, contributing nothing.

**Why this matters for your complaint:** Arabic visitors get zero RTL layout — no mirrored spacing, no flipped alignment, nothing from that file. Combined with C1, an Arabic-language page simultaneously (a) shows some untranslated French/English text and (b) renders left-to-right. That combination is very plausibly what "things get messed up" looks like to you when checking the Arabic version.

**Prompt for Antigravity:**

```text
In the MotorDZ WordPress theme, `rtl.css` exists in the theme root but is
never enqueued anywhere — confirmed via grep, there is no wp_enqueue_style
call, no wp_style_add_data('rtl', ...) call, and no get_locale_stylesheet_uri
call referencing it in any .php file. It is fully orphaned.

Fix `motordz_enqueue_assets()` in functions.php to load it conditionally:
enqueue rtl.css, dependent on the main 'motordz-style' handle, only when
is_rtl() is true, using MOTORDZ_VERSION for the version string (same
pattern as the existing motordz-woocommerce conditional enqueue in the
same function — follow that style).

Do not modify rtl.css's contents. Do not touch anything else in
motordz_enqueue_assets() besides adding this one enqueue.

Verify: with Polylang active and the site language switched to Arabic,
view page source and confirm a <link> tag for rtl.css is present and
loads with a 200 status. Switch to French/English and confirm it's
absent. Note for later: template-parts/hero.php and
template-parts/featured-engines.php already correctly check is_rtl() to
flip an arrow icon direction — that logic should now work correctly
too, since is_rtl() reflects the real Polylang language once this and
the already-removed forced-false override (todo_list.md item 5) are
both accounted for.
```

---

### C3. Two separate systems register the same translation strings, and one of them is probably pointed at the wrong option name

**Where:** `wpml-config.xml` vs. `functions.php`, `motordz_register_polylang_strings()`.

**What's happening:** There are two independent, overlapping mechanisms doing the same job:
- `wpml-config.xml` declares `<key name="theme_mods_motordz">` with 23 nested keys. Polylang reads this file and tries `get_option('theme_mods_motordz')` to find those values.
- `functions.php`'s `motordz_register_polylang_strings()` (hooked on `init`) independently calls `get_theme_mod($key)` for the same 23 keys and registers each one directly via `pll_register_string()`.

The theme is branded "MotorDZ v2" everywhere that matters for this — the archive is `motordz-v2.rar`, the extracted root folder is `motordz-v2`, `style.css` declares `Theme Name: MotorDZ v2` and `Text Domain: motordz-v2`. WordPress names the theme-mods option after the **actual installed folder name** (`theme_mods_{folder-slug}`), not after whatever text domain string a developer picks in code. If the live folder is named `motordz-v2` (which every piece of evidence points to), the real option is `theme_mods_motordz-v2` — not `theme_mods_motordz` as `wpml-config.xml` assumes. That would make `wpml-config.xml`'s registration silently do nothing, masked by the fact that the `functions.php` loop (which uses `get_theme_mod()` — the proper API, immune to this naming issue) is quietly doing the real work instead.

This isn't causing a visible bug on its own (the working mechanism covers for the possibly-broken one), but it's exactly the kind of inconsistency that causes *future* edits to break silently — someone updates `wpml-config.xml` assuming it's the source of truth, nothing changes, and they don't know why.

**Prompt for Antigravity:**

```text
In this WordPress theme (folder likely named `motordz-v2` — confirm the
actual installed directory name under wp-content/themes/ before
proceeding, since this determines the real option name), there are two
separate mechanisms both registering the same 23 theme-mod values for
Polylang string translation:

1. wpml-config.xml, <admin-texts><key name="theme_mods_motordz"> — this
   assumes the WordPress theme_mods option is named "theme_mods_motordz".
2. functions.php, motordz_register_polylang_strings() (hooked on init) —
   this independently pulls the same 23 keys via get_theme_mod() and
   calls pll_register_string() directly, which works correctly regardless
   of the option name, since get_theme_mod() resolves it internally.

First, confirm the actual theme_mods option name in the database (e.g.
via `wp option list --search="theme_mods_*"` if WP-CLI is available, or
check wp-admin > Appearance > Theme File Editor for the active theme's
folder name). Then:

- If the real option is theme_mods_motordz-v2 (not theme_mods_motordz):
  wpml-config.xml's admin-texts block is currently non-functional and
  redundant with the working PHP loop. Since functions.php already does
  this correctly and doesn't depend on the option name, DELETE the
  <admin-texts> block from wpml-config.xml entirely rather than fixing
  the key name — keep one source of truth, not two. Leave the rest of
  wpml-config.xml (or the file itself) only if something else in the
  theme depends on it; confirm via grep for "wpml-config" before
  deciding.
- If the real option name does turn out to match theme_mods_motordz,
  keep wpml-config.xml but add a comment noting it's redundant with
  motordz_register_polylang_strings() and the two must be kept in sync
  manually (or better: still consolidate to one mechanism).

Either way, make sure the fix from the "warranty tiers" task (registering
tier name/description strings) uses the SAME mechanism you keep here, so
there's exactly one place in the codebase that registers MotorDZ Theme
Options strings with Polylang.

Verify: after the change, confirm in wp-admin → Languages → String
Translations that all previously-working fields (hero title, contact
info, etc.) still appear and still have their existing translations —
this must be a no-op for anything that was already working, only a
cleanup of the redundant/dead path.
```

---

## 🟡 High — finish the translation plumbing

### H1. Orphaned duplicate language files in `/languages/`

**Where:** `languages/ar.po`, `ar.mo`, `en_US.po`, `en_US.mo`, `fr_FR.po`, `fr_FR.mo`.

**What's happening:** `functions.php` loads the text domain as `load_theme_textdomain('motordz', MOTORDZ_DIR . '/languages')`. WordPress's gettext loader looks for files named `{domain}-{locale}.mo` — so it only ever reads `motordz-ar.mo` and `motordz-fr_FR.mo`. The unprefixed `ar.mo`/`ar.po`/`fr_FR.mo`/`fr_FR.po`/`en_US.mo`/`en_US.po` don't match that pattern and are never loaded by anything in this theme — roughly 220KB of dead, confusing duplicates. Worse: if you or a translator ever open the wrong one of these to make an edit, the change won't do anything, because it's not the file WordPress reads.

Also notice: there's no `motordz-en_US.mo`/`.po` pair at all. Only `motordz-ar` and `motordz-fr_FR` exist with the correct prefix. If a visitor's WordPress locale is `en_US`, gettext calls fall back to whatever's literally written as the source string in the PHP files — decide if that's intentional (source strings are already English, so this may be a non-issue) or if you actually want a real `motordz-en_US.mo`.

**Prompt for Antigravity:**

```text
In the MotorDZ theme's languages/ folder, confirm that
load_theme_textdomain('motordz', ...) in functions.php only ever loads
files matching motordz-{locale}.mo (grep for load_theme_textdomain to
confirm the domain string first). Then:

1. Delete the orphaned, unprefixed files that don't match that pattern
   and are never loaded: languages/ar.po, languages/ar.mo,
   languages/fr_FR.po, languages/fr_FR.mo, languages/en_US.po,
   languages/en_US.mo. Before deleting, grep the whole codebase for
   literal references to these filenames (not just "ar.po" but the
   full relative path) to make sure nothing else on the site loads them
   by exact name.
2. Confirm motordz-ar.mo/.po and motordz-fr_FR.mo/.po remain untouched.
3. Report back whether a motordz-en_US.mo/.po pair exists. If not, tell
   me — I need to decide whether to generate one or confirm the English
   fallback (raw source strings) is good enough as-is; don't generate
   one yourself since that requires translation content, not just code.

Do not regenerate or modify motordz.pot in this task — that's a separate
step (see the next prompt).
```

---

### H2. Language-switcher dropdown uses a hardcoded physical `right: 0`

**Where:** `style.css`, `.lang-dropdown` rule (~line 633).

**What's happening:** `.lang-dropdown { position: absolute; top: 100%; right: 0; ... }` anchors the desktop language dropdown to the physical right edge of its button, unconditionally. In RTL, that's the wrong side to be anchoring from if the rest of the header mirrors — and since C2 means `rtl.css` never loads today, there's no override compensating for it either. This is a small, concrete instance of the same physical-vs-logical-CSS issue `todo_list.md` item 14 already fixed once in `searchform.php`; it just wasn't caught here.

**Prompt for Antigravity:**

```text
In style.css, find the `.lang-dropdown` rule (around line 633, inside the
"Language Switcher" section). It currently uses a hardcoded `right: 0`
for positioning. Change this to the CSS logical-property equivalent,
`inset-inline-end: 0`, so it correctly flips position in RTL layouts
without needing a separate rtl.css override. Don't change any other
property in this rule block or in the surrounding .lang-switcher /
.lang-dropdown li / .lang-dropdown a rules.

Verify visually: with the site in RTL (Arabic) and rtl.css loading (see
the separate rtl.css enqueue fix), open the desktop language dropdown
and confirm it anchors to the correct side relative to the mirrored
header layout. Attach a screenshot of both LTR and RTL states if you
want me to review before/after.
```

---

## 🟢 Medium — the "unnecessary code" cleanup you asked for

### M1. Remove unused `motordz_wilayas_list()`

**Where:** `functions.php`, lines ~526–544.

**What's happening:** This function returns a hardcoded array of the 58 wilaya "code - Name" strings. It is never called anywhere in the theme (verified: zero references outside its own definition). It's been fully superseded by `motordz_algerian_wilayas()`, which IS used (by the `woocommerce_states` filter and the checkout Wilaya dropdown). Looks like a leftover from an earlier implementation that was never cleaned up after the replacement was written.

**Prompt for Antigravity:**

```text
In functions.php, motordz_wilayas_list() (~line 526) is dead code —
confirm via grep that it has zero call sites anywhere in the theme
besides its own function definition, then delete the function and its
docblock entirely. Do not touch motordz_algerian_wilayas(), which is the
function actually in use and looks similar but is not the same thing —
verify you're removing the right one before committing.
```

---

### M2. Regenerate the stale `motordz.pot`

**Where:** `languages/motordz.pot`.

**What's happening:** The `.pot` file is a translation template, not something loaded at runtime — but it's out of sync with reality: it has 359 entries while the actual in-use `motordz-ar.po`/`motordz-fr_FR.po` catalogs have 361. Not a live bug, but if you or a translator ever regenerate a language file FROM this `.pot`, you'll silently lose the 2 extra strings the real catalogs already have, or start translation work from a stale baseline.

**Prompt for Antigravity:**

```text
Regenerate languages/motordz.pot from the current theme source (all .php
files with 'motordz' textdomain calls), using whatever string-extraction
tooling is available in this environment (e.g. WP-CLI `wp i18n
make-pot`, or grunt-wp-i18n if the project already has a build setup —
check package.json / composer.json first for an existing convention
before introducing a new one). After regenerating, compare entry counts
against motordz-ar.po and motordz-fr_FR.po and tell me if any strings
exist in the .po files but not in the freshly-generated .pot (that would
mean they're translating something no longer in the source code) — don't
delete anything from the .po files yourself, just report the diff.
```

---

### M3. Resolve the misleading "Force English" comment (needs your decision, not just a code fix)

**Where:** `functions.php`, lines ~43–65 — three filters on `woocommerce_page_title`, `woocommerce_catalog_orderby`, and `woocommerce_breadcrumb_defaults`.

**What's happening:** The comment above these reads `// Force English for WooCommerce shop catalog title, orderby dropdown & breadcrumb.` — but the code underneath actually uses `__('Shop', 'motordz')`, which IS translatable and will show per-locale text IF `motordz-ar.mo`/`motordz-fr_FR.mo` has an entry for "Shop". So either the comment is stale (leftover from before someone wrapped these in `__()`) and should just be corrected, or the original intent really was to hard-lock these three strings to English regardless of site language and the `__()` wrapping defeats that intent by accident. I can't tell which you want from the code alone — this is a product decision, not something Antigravity should guess at.

**Prompt for Antigravity:**

```text
In functions.php (~lines 43-65), three WooCommerce filters
(woocommerce_page_title, woocommerce_catalog_orderby,
woocommerce_breadcrumb_defaults) are preceded by a comment saying "Force
English for..." but the code uses __('...', 'motordz') calls, which ARE
translatable per-locale if motordz-ar.mo/motordz-fr_FR.mo has matching
entries. This is a contradiction between the comment and the behavior.

Do NOT change the behavior. Just:
1. Check whether "Shop", the sort-option labels, and "Home" actually have
   AR/FR translations in motordz-ar.po / motordz-fr_FR.po right now, and
   report what you find.
2. Update the comment to accurately describe current behavior (translatable
   via the theme's own catalog, not hardcoded English) rather than
   guessing at the original intent.

I'll decide separately whether I actually want these three locked to
English or translated like everything else, and tell you which in a
follow-up if a behavior change is needed.
```

---

### M4. Same dynamic-`__()` anti-pattern as the old fix, in a different file

**Where:** `inc/engine-meta-box.php`, `motordz_translate_meta()`, default case (~line 327).

**What's happening:** `todo_list.md` item 16 removed a dynamic variable being passed to `__()` in `customizer.php`. The same anti-pattern (`__( $value, 'motordz' )` — a variable, not a string literal) still exists in this separate function's fallback case. It doesn't break anything for the fuel-type/condition values currently defined (they're all explicitly handled in the `switch` above the default case), but it means any future engine-spec option value added to the product dropdowns won't be picked up by `.pot` extraction tools, and its translation would silently never exist.

**Prompt for Antigravity:**

```text
In inc/engine-meta-box.php, motordz_translate_meta() (~line 306-329) has
a switch statement mapping known engine spec values (Brand New, Rebuilt,
Tested Used, Petrol, Diesel, Hybrid) to __() calls with string literals —
that part is fine. But the default case at the bottom does
`return __( $value, 'motordz' );` — passing a variable into __(), which
breaks static string-extraction tooling for any value not already listed
above it. This is the same anti-pattern already fixed once elsewhere in
this codebase (see motordz_get_warranty_tiers() history).

Fix: change the default case so it does NOT call __() on a dynamic
variable. Simplest correct option: just `return $value;` in the default
case (unwrapped/untranslated fallback for genuinely unrecognized values),
since every value that should be translated is already handled explicitly
above it in the switch. Do not add a new translation mechanism here —
this function's whole design is "explicit known values are translated,
anything else passes through as-is," keep that design, just remove the
broken __($variable) call.

Verify: confirm all 6 currently-defined option values (from
inc/engine-meta-box.php's 'options' arrays for engine_fuel_type and
engine_condition) are still explicitly present in the switch statement
after your change — this task is about the default case only, don't
remove any existing case.
```

---

### M5. Naming-convention consistency pass (optional polish)

**Where:** whole codebase, function-naming convention.

**What's happening:** Almost every function in this theme is prefixed `motordz_...` (e.g. `motordz_setup`, `motordz_get`, `motordz_enqueue_assets`). One function added more recently breaks that pattern: `motordz_v2_polylang_wc_page_id()` in `functions.php`. Not a bug, just inconsistent — a small signal that this codebase has accumulated edits from multiple sessions/tools without a single naming convention being enforced throughout. Low priority; only worth doing in a quiet moment, not urgently.

**Prompt for Antigravity:**

```text
In functions.php, motordz_v2_polylang_wc_page_id() and its two
add_filter() registrations are the only functions in the entire theme
using a "motordz_v2_" prefix — every other function in the codebase uses
plain "motordz_". Rename it to motordz_polylang_wc_page_id() (drop the
"_v2_") for consistency, and update its 4 add_filter() references
(woocommerce_get_cart_page_id, woocommerce_get_checkout_page_id,
woocommerce_get_shop_page_id, woocommerce_get_myaccount_page_id) to match.
Grep the whole codebase first to confirm this function name isn't
referenced anywhere else (e.g. by string in another file) before renaming.
This is a pure rename — no behavior change.
```

---

## Closing notes

- **After C1–C3 are done**, the fastest way to confirm you're actually fixed (not just "no PHP errors") is to open the same URL three times with `?lang=en`, `?lang=fr`, `?lang=ar` (or however Polylang's URLs are set up on your install) and diff them side by side — specifically the Warranty section and any RTL-sensitive spacing on the Arabic version.
- **Consider adding a persistent Antigravity Rule** (a `GEMINI.md`/`AGENTS.md` at the project root, or a workspace rule) saying something like: *"Never mark a task done in todo_list.md without grepping the actual current file to confirm the described code still matches reality — this codebase has drifted from its own audit log before."* That would have caught the item-4 discrepancy in the reality-check table above before it became confusing later.
- I did not find hardcoded raw (un-translated-function-wrapped) copy text sitting directly in any template — I checked every file in `template-parts/`, `woocommerce/`, and the top-level templates. The theme is disciplined about wrapping visible text in `__()`/`_e()`/`motordz_get()`; the bugs are all in the *plumbing* around those calls (registration gaps, missing files, one unloaded stylesheet), not in scattered hardcoded strings. That's good news — it means the fix is targeted, not a rewrite.
