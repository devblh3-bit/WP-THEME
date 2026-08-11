# MotorDZ WordPress & WooCommerce Theme — Complete Technical Blueprint & Recreation Guide

> **Version:** 1.6.2  
> **Target Niche:** Complete Drop-in Replacement Automobile & Commercial Engines (Algeria Market)  
> **Tech Stack:** WordPress 6.x+, WooCommerce 8.x+ (HPOS Ready), Vanilla CSS (Custom Design System tokens), Vanilla JavaScript (ES6+), Polylang Multilingual, RTL Native Support.

---

## 📋 Table of Contents

1. [Architectural Overview & Core Identity](#1-architectural-overview--core-identity)
2. [Complete File Directory Tree](#2-complete-file-directory-tree)
3. [Design System & CSS Tokens (`style.css` & `rtl.css`)](#3-design-system--css-tokens-stylecss--rtlcss)
4. [Theme Setup & Functions Core (`functions.php`)](#4-theme-setup--functions-core-functionsphp)
5. [Customizer System & Option Keys (`inc/customizer.php`)](#5-customizer-system--option-keys-inccustomizerphp)
6. [Engine Specification Meta Boxes (`inc/engine-meta-box.php`)](#6-engine-specification-meta-boxes-incengine-meta-boxphp)
7. [WooCommerce Filtering System (`inc/filter-widgets.php`)](#7-woocommerce-filtering-system-incfilter-widgetsphp)
8. [Homepage Modular Architecture (`front-page.php` & `template-parts/`)](#8-homepage-modular-architecture-front-pagephp--template-parts)
9. [WooCommerce Custom Overrides & Checkout Flow](#9-woocommerce-custom-overrides--checkout-flow)
10. [Client-Side JavaScript Architecture (`js/main.js` & `js/customizer.js`)](#10-client-side-javascript-architecture-jsmainjs--jscustomizerjs)
11. [RTL & Polylang Multilingual Blueprint](#11-rtl--polylang-multilingual-blueprint)

---

## 1. Architectural Overview & Core Identity

**MotorDZ** is a custom high-performance WordPress and WooCommerce theme tailored specifically for selling complete drop-in replacement engines (petrol, diesel, hybrid, heavy commercial) across all 58 Algerian Wilayas.

### Key Capabilities & Highlights
- **Cash on Delivery (COD) Optimization:** Streamlined checkout customized for Algerian logistics (Wilaya selector with 58 Wilayas, phone number validation, no postal codes required).
- **Heavy Freight Logistics UI:** Built-in UI indicators for palletized shipping (80–300 kg heavy freight), warranty coverage badges (6 to 24 months), and pre-shipping compression test badges.
- **Glassmorphism Dark/Light System:** Dual-mode CSS variables toggling seamlessly with zero flash on initial paint.
- **High-Performance Order Storage (HPOS) Ready:** 100% compliant with WooCommerce HPOS `WC_Order` APIs.
- **Zero-Dependency JS:** Built with clean native Vanilla JS for smooth animations, custom engine galleries, and AJAX add-to-cart notifications.

---

## 2. Complete File Directory Tree

```
motordz/
├── style.css                            # Main Design System tokens, layout grids & dark/light CSS
├── rtl.css                              # RTL mirror stylesheet for Arabic support
├── functions.php                        # Theme setup, WooCommerce hooks, asset enqueues, COD checkout
├── header.php                           # Sticky header, desktop/mobile navigation, language switcher, cart badge
├── footer.php                           # Multi-column footer, legal page links, copyright
├── front-page.php                       # Modular homepage section compositor
├── index.php                            # Default fallback template loop
├── page.php                             # Generic page template
├── single.php                           # Single blog post template
├── search.php                           # Product & article search results grid
├── searchform.php                       # Logical CSS property search input bar
├── comments.php                         # Discussion & comment list template
├── page-cart.php                        # Custom WooCommerce Cart page wrapper
├── page-checkout.php                    # Custom WooCommerce Checkout page wrapper
├── 404.php                              # Custom 404 Error page template
├── wpml-config.xml                      # Polylang & WPML admin string translation configuration
├── THEME_BLUEPRINT.md                   # Complete theme recreation blueprint
├── todo_list.md                         # Issue audit log & completed task status
│
├── inc/
│   ├── customizer.php                   # Customizer sections, controls, options & live preview hooks
│   ├── engine-meta-box.php              # Custom meta box (13 engine specs & compatibility helper)
│   ├── filter-widgets.php               # 5 custom sidebar filter widgets + pre_get_posts query modifier
│   └── shortcodes.php                   # Custom shortcodes ([motordz_engines], [motordz_trust])
│
├── template-parts/
│   ├── hero.php                         # Hero section with headline, search & framed workshop video
│   ├── trust-bar.php                    # 4-icon trust strip (Insured, Palletized, Warranty, COD)
│   ├── engine-types.php                 # Category grid (Fuel, Flame, Leaf, Wind, Commercial)
│   ├── featured-engines.php             # Product grid (6 cards with condition & warranty badges)
│   ├── brands-marquee.php               # Continuous CSS loop marquee (Renault, Peugeot, VW, etc.)
│   ├── why-choose-us.php                # 4 trust feature cards (Compression test, Warranty, Freight)
│   ├── how-it-works.php                 # 4-step ordering process timeline
│   ├── shipping-info.php                # Freight packaging details, wilaya coverage & stats
│   ├── warranty-section.php             # 4-tier warranty cards (6, 12, 18, 24 months)
│   ├── testimonials.php                 # Customer & mechanic reviews with verified buyer badges
│   └── contact-form.php                 # Direct inquiry form & phone/WhatsApp contact links
│
├── woocommerce/
│   ├── archive-product.php              # Engine catalog shop page template with sidebar layout
│   ├── content-product.php              # Engine product card (condition badge, specs pills, price)
│   └── content-single-product.php       # Product page layout with gallery, specs table, WhatsApp order
│
├── js/
│   ├── main.js                          # Main client JS (ScrollSpy, Theme toggle, AJAX Cart, Drawers)
│   └── customizer.js                    # WP Customizer live-preview postMessage handlers
│
└── languages/
    ├── motordz.pot                      # Master Translation Template
    ├── ar.po / ar.mo                    # Arabic Translation Catalog
    ├── motordz-ar.po / motordz-ar.mo    # Polylang Arabic Domain Translations
    ├── fr_FR.po / fr_FR.mo              # French Translation Catalog
    └── motordz-fr_FR.po / motordz-fr_FR.mo # Polylang French Domain Translations
```

---

## 3. Design System & CSS Tokens (`style.css` & `rtl.css`)

### Color Palette & Design System Tokens
The design system uses CSS custom properties defined on `:root` and overridden via `[data-theme="light"]`:

```css
:root {
  /* Dark Mode (Default) */
  --md-bg: #080c14;
  --md-surface: rgba(15, 23, 42, 0.65);
  --md-surface-solid: #0f172a;
  --md-surface-hover: rgba(30, 41, 59, 0.8);
  --md-border: rgba(255, 255, 255, 0.08);
  --md-border-hover: rgba(255, 255, 255, 0.18);
  
  /* Brand Accents (Algerian Emerald & Heavy Automotive Blue) */
  --md-green: #16a34a;
  --md-green-light: #22c55e;
  --md-green-soft: #4ade80;
  --md-blue: #2563eb;
  --md-blue-light: #3b82f6;
  
  /* Text & Heading Tokens */
  --md-heading: #f8fafc;
  --md-body: #94a3b8;
  --md-secondary: #64748b;
  --md-muted: #475569;
  
  /* Gradients */
  --md-grad-primary: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
  --md-grad-brand: linear-gradient(135deg, #22c55e 0%, #3b82f6 100%);
  --md-grad-card: linear-gradient(180deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.8) 100%);
  
  /* Layout & Geometry */
  --md-radius-card: 16px;
  --md-radius-btn: 12px;
  --md-radius-badge: 8px;
  --md-font-sans: 'Inter', system-ui, -apple-system, sans-serif;
  --md-font-display: 'Inter', system-ui, -apple-system, sans-serif;
}

[data-theme="light"] {
  --md-bg: #f8fafc;
  --md-surface: rgba(255, 255, 255, 0.85);
  --md-surface-solid: #ffffff;
  --md-surface-hover: #f1f5f9;
  --md-border: rgba(0, 0, 0, 0.08);
  --md-border-hover: rgba(0, 0, 0, 0.16);
  --md-heading: #0f172a;
  --md-body: #334155;
  --md-secondary: #64748b;
}
```

### Critical Utility Classes
- `.card-shine`: Glassmorphism border highlights on hover (`backdrop-filter: blur(12px)`).
- `.text-gradient-brand`: Text gradient clipped heading (`background: var(--md-grad-brand); -webkit-background-clip: text; -webkit-text-fill-color: transparent;`).
- `.theme-toggle-dark` & `.theme-toggle-light`: Zero-flash theme button icon visibility rules based on `[data-theme]` attribute.

---

## 4. Theme Setup & Functions Core (`functions.php`)

### Core Registration Steps
1. **Theme Supports:** `title-tag`, `post-thumbnails`, `custom-logo`, `html5`, `woocommerce`, `wc-product-gallery-zoom`, `wc-product-gallery-lightbox`, `wc-product-gallery-slider`.
2. **Image Sizes:**
   - `engine-card` (400x400 hard crop)
   - `engine-large` (800x800 hard crop)
   - `engine-gallery` (600x600 hard crop)
3. **Asset Enqueuing:**
   - Enqueues `style.css` and `js/main.js` (with `ajax_url` and `nonce` localized).
   - Enqueues `rtl.css` automatically when `is_rtl()` is true.
4. **Algerian 58 Wilayas Dataset Helper (`motordz_algerian_wilayas()`):**
   - Returns array mapping code `'01'` to `'58'` with names (`'01 - Adrar'`, `'16 - Algiers'`, `'31 - Oran'`, etc.).
   - Hooks into `woocommerce_states` to set `DZ` states to 58 Wilayas.

---

## 5. Customizer System & Option Keys (`inc/customizer.php`)

### Option Panels & Settings
- **`motordz_general`**: `phone`, `email`, `address`, `hours`, `header_phone`.
- **`motordz_social`**: `facebook`, `instagram`, `tiktok`, `youtube`, `whatsapp`.
- **`motordz_hero`**: `hero_title`, `hero_subtitle`, `hero_badge`, `hero_video_url`.
- **`motordz_shipping`**: `free_shipping_threshold`, `shipping_note`, `monthly_engines`, `shipping_image`.
- **`motordz_warranty`**: `warranty_text`, `warranty_tiers`.
- **`motordz_pages`**: `page_privacy`, `page_terms`, `page_returns`, `page_warranty`.

### Safe Accessor Function (`motordz_get()`)
Retrieves theme mods with fallback string translation support for Polylang (`pll__()`):
```php
function motordz_get( $key, $default = '' ) {
    $val = get_theme_mod( $key, $default );
    if ( function_exists( 'pll__' ) && is_string( $val ) && '' !== $val ) {
        $translated = pll__( $val );
        if ( ! empty( $translated ) ) {
            return $translated;
        }
        if ( ! empty( $default ) && is_string( $default ) ) {
            $def_translated = pll__( $default );
            if ( ! empty( $def_translated ) ) {
                return $def_translated;
            }
        }
    }
    return $val;
}
```

---

## 6. Engine Specification Meta Boxes (`inc/engine-meta-box.php`)

Registers custom meta fields on the `product` post type for complete engine specs:

| Meta Key | Field Label | Input Type | Options / Formats |
| :--- | :--- | :--- | :--- |
| `_engine_code` | Engine Code | Text | e.g. K9K, DW10, EA888 |
| `_engine_displacement` | Displacement | Text | e.g. 1.5L, 2.0 HDi |
| `_engine_hp` | Horsepower | Number | e.g. 90, 110, 150 |
| `_engine_torque` | Torque | Text | e.g. 240 Nm |
| `_engine_fuel_type` | Fuel Type | Select | Diesel, Petrol, Hybrid, Electric |
| `_engine_condition` | Condition | Select | Brand New, Rebuilt, Tested Used |
| `_engine_warranty` | Warranty | Select | 6, 12, 18, 24 Months |
| `_engine_block_type` | Block Type | Select | Inline-4, V6, V8, Inline-3 |
| `_engine_cylinders` | Cylinders | Number | 3, 4, 6, 8 |
| `_engine_valves` | Valves | Number | 8, 12, 16, 24 |
| `_engine_injection` | Injection System | Select | Common Rail Direct, MPI, GDI, Pump-Düse |
| `_engine_weight` | Engine Weight | Number | e.g. 110 kg |
| `_engine_compatibility` | Compatibility | Textarea | Comma-separated car models |

---

## 7. WooCommerce Filtering System (`inc/filter-widgets.php`)

Provides 5 custom sidebar filter widgets for engine buyers and modifies the primary shop query via `pre_get_posts`:

1. **`MotorDZ_Brand_Filter`**: Filters by `product_brand` taxonomy or engine code string.
2. **`MotorDZ_Fuel_Filter`**: Filters by `_engine_fuel_type` meta.
3. **`MotorDZ_Price_Filter`**: Filters by price range inputs in DZD.
4. **`MotorDZ_Condition_Filter`**: Filters by `_engine_condition` meta.
5. **`MotorDZ_Warranty_Filter`**: Filters by `_engine_warranty` meta.

*Note:* Both form wrappers (`motordz_filter_form_open` & `motordz_render_shop_filters`) automatically include hidden inputs for active `s`, `post_type`, and `orderby` parameters to prevent search query loss during filtering.

---

## 8. Homepage Modular Architecture (`front-page.php` & `template-parts/`)

`front-page.php` composes 10 clean, modular section template parts in sequence:

1. `hero.php` — Title, subtitle, badge, search bar & video lightbox modal.
2. `trust-bar.php` — 4-item trust strip (Palletized shipping, Warranty, Insured, COD).
3. `engine-types.php` — Category cards with engine count.
4. `featured-engines.php` — 6 engine listing cards in a `<ul class="engines-grid">`.
5. `brands-marquee.php` — Seamless CSS loop marquee with 12 manufacturer names.
6. `why-choose-us.php` — 4 trust feature cards (Compression report, Warranty, Heavy freight).
7. `how-it-works.php` — 4-step ordering process (Select → Confirm → Inspect → Deliver).
8. `shipping-info.php` — Heavy freight wooden pallet packaging details & stats.
9. `warranty-section.php` — 4 warranty coverage tier cards (6, 12, 18, 24 Months).
10. `testimonials.php` — Reviews with verified buyer badges and star ratings.
11. `contact-form.php` — Direct AJAX inquiry form & phone/WhatsApp contact links.

---

## 9. WooCommerce Custom Overrides & Checkout Flow

### Streamlined Algerian COD Checkout
In `functions.php`:
- `motordz_streamline_checkout_fields()` (priority 9999) replaces default WooCommerce fields with 5 required inputs:
  1. `billing_first_name` (Full Name)
  2. `billing_state` (58 Algerian Wilayas select dropdown)
  3. `billing_city` (City / Commune)
  4. `billing_address_1` (Street Address / District)
  5. `billing_phone` (Phone Number)
- `woocommerce_cart_needs_shipping_address` returns `false` to disable separate shipping addresses for COD delivery.
- `motordz_display_wilaya_in_admin()` provides HPOS-compliant admin order detail display via `$order->get_meta('_billing_state')` and `$order->get_billing_state()`.

---

## 10. Client-Side JavaScript Architecture (`js/main.js` & `js/customizer.js`)

`js/main.js` handles client interactions cleanly without external dependencies:

1. **Theme Toggle (`initThemeToggle`):** Toggles `data-theme="light"` / `data-theme="dark"` on `document.documentElement` and saves preference in `localStorage.setItem('motordz-theme')`.
2. **Desktop Language Dropdown (`initLanguageDropdown`):** Toggles `.open` class on `.lang-switcher` on button click and closes on outside clicks.
3. **Language Switcher Hash Persist (`initLanguageSwitcherHashPersist`):** Appends active nav section hashes (e.g. `/#contact`) on language switch when browsing the homepage (`document.body.classList.contains('home')`).
4. **AJAX Cart (`initAjaxCart`):** Intercepts `.motordz-add-to-cart` clicks, sends POST to `/?wc-ajax=add_to_cart`, updates cart count badges (`.motordz-cart-count`), and triggers toast notifications.
5. **Custom Engine Gallery (`initCustomEngineGallery`):** Controls main image swapping and thumbnail selection on single product pages.
6. **WP Customizer Live Preview (`js/customizer.js`):** Listens to `wp.customize` postMessage events for instant live text updates in the Customizer preview iframe.

---

## 11. RTL & Polylang Multilingual Blueprint

- **Native RTL (`rtl.css`):** Mirrored layout rules using standard flex/grid direction and CSS logical properties (`margin-inline-start`, `inset-inline-start`, `padding-inline-start`).
- **Dynamic WooCommerce Page Translation Filter (`functions.php`):**
  Hooks into `woocommerce_get_cart_page_id`, `woocommerce_get_checkout_page_id`, `woocommerce_get_shop_page_id`, and `woocommerce_get_myaccount_page_id` to automatically run page IDs through `pll_get_post()`, ensuring Cart, Checkout, and Shop URLs always resolve to the currently active language.
