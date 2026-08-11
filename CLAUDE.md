# CLAUDE.md — MotorDZ v2

Guidance for AI assistants working in this repository.

## What this is

`motordz-v2` is a **classic (non-block) WordPress theme** for an Algerian
used/rebuilt engine retailer. It is WooCommerce-backed and bilingual
(French default, Arabic secondary) via **Polylang**.

- Text domain: `motordz` (`languages/`)
- Version constant: `MOTORDZ_VERSION` (currently `2.0.0`), plus `MOTORDZ_DIR` / `MOTORDZ_URI`
- Asset cache busting: `motordz_asset_version()` uses `filemtime()`
- No build step. No npm, no composer. Edit CSS/JS/PHP directly.

## Layout

```
functions.php              loader + theme setup, enqueue, WC integration, checkout
inc/customizer.php         Customizer panels; motordz_get() option reader
inc/engine-meta-box.php    engine spec meta box; motordz_get_engine_specs()
inc/filter-widgets.php     shop sidebar filter form (GET-based)
inc/shortcodes.php         front-end shortcodes
woocommerce/               template overrides (archive/content/single product)
template-parts/            homepage sections, pulled in by front-page.php
js/main.js                 all front-end behaviour
js/customizer.js           Customizer preview postMessage handlers only
style.css                  design system + all components
rtl.css                    Arabic/RTL overrides
```

## Non-obvious architecture — read before touching

### 1. Products are language-NEUTRAL in Polylang

`product` and `product_cat` are deliberately **not** translated post types.
One product row serves both languages. That choice forces custom glue in
`functions.php` (roughly lines 22–269):

- `motordz_pll_neutral_rewrite_rules()` — makes `/ar/produit/...` resolve
- `motordz_localize_product_link()` / `motordz_localize_product_term_link()` —
  inject the current language prefix into permalinks
- `motordz_neutral_translation_url()` — feeds the language switcher
- `motordz_v2_polylang_wc_page_id()` — maps WC page IDs across languages
- `motordz_wc_ajax_endpoint()` — keeps `wc-ajax` calls language-correct

**Never** re-add a naive `pll_translation_url` filter that string-swaps
`/fr/` → `/ar/`. That was a real bug (404s on every translated product page)
and is documented as fixed in `todo_list.md` #3.

Product **content** translation is handled by `motordz_translate_meta()` and
`motordz_translate_product_cat_name()`, not by duplicate posts.

### 2. Polylang string registration

Customizer/theme strings are registered in
`motordz_register_polylang_strings()` and read back through `motordz_get()`
in `inc/customizer.php`, which falls back to `pll__()` for both saved values
and defaults. If you add a Customizer text field that users should translate,
register it there too.

### 3. Algerian checkout is heavily customised

- `motordz_algerian_wilayas()` supplies the 58 wilayas to the
  `woocommerce_states` filter for country `DZ`.
- Wilaya rides on the **standard `billing_state` field** — not a custom
  `billing_wilaya` field. A previous custom field broke 100% of checkouts
  (`todo_list.md` #1). Do not reintroduce one.
- `motordz_streamline_checkout_fields()` runs at priority **9999** and is the
  final authority on the billing fieldset. Anything added at a lower priority
  will be silently discarded.
- Email is **not** collected. Orders are confirmed by phone (COD market), so
  the thank-you page shows a "we will call you" notice rather than
  "check your email".
- Phone numbers: `motordz_normalize_dz_phone()` → `motordz_validate_dz_phone()`
  → `motordz_format_dz_phone_on_save()`.
- Currency is DZD, set via filter.

### 4. HPOS (High-Performance Order Storage)

Order meta must be read through the **`WC_Order` object**, never
`get_post_meta( $order_id, ... )`:

```php
$order->get_meta( '_billing_state' );   // good
get_post_meta( $order->get_id(), ... ); // breaks under HPOS
```

`motordz_display_wilaya_in_admin()` is already correct. Some order helpers
(e.g. `motordz_order_reference()`, `motordz_thankyou_title()`) still use the
post-meta form and should be migrated when touched.

### 5. Icons

`motordz_icon( $name, $class = '' )` emits an Iconify `<span>` using the
`lucide:` set. Output is **already escaped** — call sites use
`echo motordz_icon( ... ); // phpcs:ignore`. Pass only a bare icon name.

### 6. Theming

Dark is the default; light mode is a `[data-theme="light"]` attribute set on
`<html>` from `localStorage` before paint. Icon visibility for the toggle is
CSS-driven (`[data-theme]` rules) specifically to avoid a flash — don't move
that logic into JS.

## Conventions

- Escape at output: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
- Sanitize at input: `sanitize_text_field( wp_unslash( ... ) )`, `absint()`.
- Every AJAX/POST handler is nonce-gated (`check_ajax_referer`,
  `wp_verify_nonce`).
- All user-facing strings go through `__()` / `esc_html_e()` with the
  `motordz` domain. Use `translate()` (not `__()`) for dynamic values so
  gettext extraction stays clean.
- RTL: prefer **logical properties** (`inset-inline-start`,
  `padding-inline-start`) over `left`/`right` in new CSS.
- Guard `mbstring`: `function_exists( 'mb_substr' )` with a `substr()` fallback.
- Prefer a class in `style.css` over an inline `style="..."` attribute.

## Verifying changes

There are no automated tests. After editing PHP:

```
php -l <file>
```

(Local CLI: `E:\Work\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`)

Then manually check: homepage, shop archive, single product, cart, checkout,
and the same set with the language switched to Arabic.

## History

`todo_list.md` records a 20-issue audit (July 31, 2026) — **all resolved**.
Read it before reporting a "bug"; several intentional-looking oddities are
deliberate fixes. `THEME_BLUEPRINT.md` and `README.md` cover design intent.
