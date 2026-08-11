# MotorDZ Theme — Audit & Issues To-Do List

> **Audit Date:** July 31, 2026  
> **Total Issues Identified:** 20

---

## 🔴 Critical / Fatal Bugs

- [x] **1. Fix Checkout Wilaya Validation Failure (Blocks 100% of Orders)**
  - **Location:** `functions.php:629-638` & `functions.php:1037-1093`
  - **Issue:** Priority 10 filter `motordz_checkout_fields()` adds `billing_wilaya`, but priority 9999 filter `motordz_streamline_checkout_fields()` replaces `$fields['billing']` with `billing_state`. `motordz_validate_wilaya_field()` checks `$_POST['billing_wilaya']` which is never submitted, causing checkout to ALWAYS fail with *"Please select your Wilaya."*
  - **Fix:** Removed conflicting priority 10 functions, aligned fields to standard `billing_state`, and upgraded admin order display to be HPOS-compliant.

- [x] **2. Remove Forced Cart Item Auto-Insertion Snippet**
  - **Location:** `functions.php:65-74`
  - **Issue:** `template-redirect` hook checks if cart is empty on `/cart` or `/checkout` and forcefully executes `WC()->cart->add_to_cart($products[0]->ID, 1)`. Users can never view an empty cart page.
  - **Fix:** Removed the forced template_redirect cart auto-add hook.

- [x] **3. Fix `pll_translation_url` Filter Causing 404 Errors on Product Page Language Switch**
  - **Location:** `functions.php:1174-1195`
  - **Issue:** Custom filter overrides Polylang product translation logic by blindly swapping `/fr/` to `/ar/` while keeping the original language's product slug, generating invalid URLs and 404 Page Not Found errors on translated product pages.
  - **Fix:** Removed broken `pll_translation_url` filter so Polylang handles translated product queries natively from database.

- [x] **4. Fix JS Language Switcher Redirecting Users Off Product/Shop Pages**
  - **Location:** `js/main.js:977-999`
  - **Issue:** `initLanguageSwitcherHashPersist()` intercepts clicks on language links and appends active nav section hashes (e.g. `/#contact`). When browsing a product or shop page, switching languages kicks the user off the page and forces a redirect to the homepage hash.
  - **Fix:** Added `document.body.classList.contains('home')` check so section hash persistence only runs on the homepage, allowing native translated product/shop page URLs to load.

- [x] **5. Fix Forced `is_rtl => false` Overriding Native WordPress Arabic Support**
  - **Location:** `functions.php:33-38`
  - **Issue:** Filter forces `is_rtl` to return `false` whenever Polylang/WPML is not installed. If WordPress is set to Arabic, native RTL styles (`rtl.css`) are completely ignored.
  - **Fix:** Removed forced locale/is_rtl overrides so WordPress natively detects locale and RTL support.

---

## 🟡 High Priority Issues & WooCommerce Incompatibilities

- [x] **6. Fix Unstyled & Unclickable Desktop/Mobile Language Switchers**
  - **Location:** `header.php:73-82`, `header.php:122-126`, `style.css` & `js/main.js`
  - **Issue:** `.lang-dropdown` and `.mobile-lang-switcher` have zero CSS rules in `style.css` and `js/main.js` lacks click handlers to toggle `.lang-dropdown`, leaving desktop/mobile language switcher elements unstyled and non-functional.
  - **Fix:** Added `.lang-switcher.open` CSS rules, added `initLanguageDropdown()` click handler in `js/main.js` with outside-click closing behavior.

- [x] **7. Fix Customizer String Translation Lookup for Strings with HTML**
  - **Location:** `inc/customizer.php:415-421`
  - **Issue:** `motordz_get()` passes raw HTML values (like `hero_title`) to `pll__()`, which fails to match in Polylang when HTML formatting or line breaks differ, leaving Customizer titles untranslated.
  - **Fix:** Enhanced `motordz_get()` to support string translation fallback for both custom saved options and default fallback strings via `pll__()`.

- [x] **8. Fix Unclosed HTML Tag in Shop Catalog Template**
  - **Location:** `woocommerce/archive-product.php:36`
  - **Issue:** Line 36 outputs `<p class="section-subtitle">...` without a closing `</p>` tag, causing invalid HTML structure on shop catalog pages.
  - **Fix:** Added missing `</p>` closing tag.

- [x] **9. Fix Invalid HTML Structure in Product Loops (`<li>` inside `<div>`)**
  - **Location:** `search.php:29-38` & `template-parts/featured-engines.php:33`
  - **Issue:** Product card template `content-product.php` outputs `<li class="engine-card">`, but `search.php` and `featured-engines.php` wrap the loop in `<div class="...">` instead of `<ul>`.
  - **Fix:** Changed wrapper containers to `<ul class="engines-grid">` and `<ul class="posts-grid">` for valid HTML nesting.

- [x] **10. Upgrade Order Meta Lookup for HPOS Compatibility**
  - **Location:** `functions.php:657-661`
  - **Issue:** `motordz_display_wilaya_in_admin()` uses direct `get_post_meta($order->get_id(), ...)` which fails under WooCommerce High-Performance Order Storage (HPOS).
  - **Fix:** Upgraded `motordz_display_wilaya_in_admin()` to use `$order->get_meta('_billing_state')` and `$order->get_billing_state()`.

- [x] **11. Preserve Active Search & Sorting Params in Sidebar Filters**
  - **Location:** `inc/filter-widgets.php:387-443`
  - **Issue:** GET filter form submits to shop URL without preserving active search query (`s`), `post_type`, or `orderby` parameters. Submitting a filter clears the user's active search query.
  - **Fix:** Added hidden inputs for active `s`, `post_type`, and `orderby` parameters inside filter `<form>`.

- [x] **12. Prevent HTML Leak in Block Checkout / Plain-Text Emails**
  - **Location:** `functions.php:1098-1108`
  - **Issue:** `woocommerce_cart_item_name` filter prepends `<img>` thumbnails unconditionally, leaking raw HTML strings into REST/Block checkout or plain-text email notifications.
  - **Fix:** Added `! is_wc_endpoint_url()` and `REST_REQUEST` checks so thumbnail HTML only renders on classic checkout pages.

- [x] **13. Fix Unstyled Header Cart Badge Counter (`.motordz-cart-count`)**
  - **Location:** `header.php:96` & `style.css`
  - **Issue:** `.motordz-cart-count` styling verification in `style.css`.
  - **Fix:** Confirmed `.motordz-cart-count` CSS badge rules exist and align cleanly on `.nav-icon-btn`.

---

## 🟢 Medium Priority / UX, Layout & Clean Code Polish

- [x] **14. Fix Hardcoded Positioning in Search Form for RTL Layouts**
  - **Location:** `searchform.php:12-28`
  - **Issue:** Hardcoded inline `left:1rem` and `padding-left:3rem` cause search icons and buttons to overlap in Arabic (RTL) mode.
  - **Fix:** Converted physical inline left/right/padding styles to CSS logical properties (`inset-inline-start`, `inset-inline-end`, `padding-inline-start`, `padding-inline-end`).

- [x] **15. Add Fallback Check for `mb_substr` in Comments & Testimonials**
  - **Location:** `comments.php:24` & `template-parts/testimonials.php:89`
  - **Issue:** Direct call to `mb_substr()` throws a fatal error if the host PHP server lacks the `mbstring` extension.
  - **Fix:** Added `function_exists('mb_substr')` fallback check with standard `substr()` fallback.

- [x] **16. Fix Dynamic Variable Passed to Gettext `__()`**
  - **Location:** `inc/customizer.php:443-444`
  - **Issue:** Dynamic PHP variables `$parts[1]` and `$parts[2]` are passed directly to `__()`, which breaks Gettext static extraction tools.
  - **Fix:** Removed dynamic variable calls to `__()` in `motordz_get_warranty_tiers()`.

- [x] **17. Fix Duplicate Script Enqueue in Customizer Preview Mode**
  - **Location:** `inc/customizer.php:456`
  - **Issue:** `customize_preview_init` enqueues `js/main.js` a second time without postMessage handlers, attaching duplicate event listeners.
  - **Fix:** Created dedicated `/js/customizer.js` with postMessage handlers and updated `customize_preview_init` hook.

- [x] **18. Include Orphaned `why-choose-us.php` Template Part on Homepage**
  - **Location:** `front-page.php` & `template-parts/why-choose-us.php`
  - **Issue:** `why-choose-us.php` exists with 4 key engine trust feature cards but is omitted from `front-page.php`.
  - **Fix:** Added `get_template_part('template-parts/why-choose-us');` to `front-page.php`.

- [x] **19. Prevent Theme Toggle Icon Flash on Initial Paint**
  - **Location:** `header.php:84-87` & `js/main.js:673-685`
  - **Issue:** Sun/moon toggle icons in `header.php` hardcode Sun icon visible, causing a momentary icon flash for visitors who saved Light mode in `localStorage` until `main.js` fires.
  - **Fix:** Added `[data-theme]` CSS rules in `style.css` so Sun/Moon icons toggle instantly before paint.

- [x] **20. Clean up `motordz_get_engine_specs()` Helper Output**
  - **Location:** `inc/engine-meta-box.php:202-246` & `woocommerce/content-single-product.php:27`
  - **Issue:** `motordz_get_engine_specs()` includes `engine_compatibility` in specs array, requiring manual `unset()` in single product view to prevent double rendering.
  - **Fix:** Added `$include_compat = false` parameter to `motordz_get_engine_specs()` so compatibility array is cleanly excluded by default.
