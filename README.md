# MotorDZ WordPress Theme

MotorDZ — Algeria's #1 online store for COMPLETE replacement engines. A dark,
premium WooCommerce theme purpose-built to sell whole drop-in engines (not parts)
with full spec sheets, compatibility lists, tiered warranties and specialized
heavy-freight shipping.

**Version:** 1.1.0
**Requires WordPress:** 6.0+
**Requires PHP:** 7.4+
**Text Domain:** motordz

---

## What's New in v1.1.0

Three features were added on top of the original v1.0.0 build:

### 1. Light / Dark Mode Toggle

- A sun/moon toggle button in the navbar (top-right in RTL).
- Dark mode is the default (matches the original brand design).
- Visitor's choice is saved in `localStorage` and persists across visits.
- An inline `<head>` script applies the theme before paint — no flash.
- All colors use dual-theme CSS variables (`[data-theme="dark"]` / `[data-theme="light"]`).
- **New Customizer setting** at *Appearance → Customize → MotorDZ — Appearance*
  lets the site owner pick the default theme shown to first-time visitors.

### 2. Checkout Client Info Form (WooCommerce)

The WooCommerce checkout form now collects the exact client info you need:

- **Full Name** — required, first + last name fields
- **Phone** — required
- **Wilaya (State)** — **required dropdown** with all 58 Algerian wilayas
  (01–58, English names: 01 - Adrar, 02 - Chlef, ... 58 - El Meniaa). Options are readable in
  both dark and light mode (native `<select>` styled with `color-scheme`).
- **Address** — optional but recommended, relabeled from the default
  WC "Street address" to a localized placeholder.

Unneeded default WC fields are hidden (company, address line 2, city, postcode,
country, state — irrelevant for an Algerian engine-delivery store).

The wilaya is:
- Validated on submit (empty wilaya shows a WooCommerce error notice).
- Saved to the order as `_billing_wilaya` post meta.
- Displayed in the admin order detail panel under the billing address.

### 3. Order Reference + Thank-You Page Styling

- Each order gets a friendly reference like `MDZ-AB12CD` (saved as
  `_motordz_reference` post meta) on checkout.
- The thank-you page title is replaced with a branded message including the
  reference number: "Order Confirmed — Reference #MDZ-AB12CD".
- The WooCommerce order-received page is restyled for both themes: a green-tinted
  confirmation banner, a clean order-overview card, and readable totals.

---

## Installation

1. Download or build the theme zip (`motordz.zip`).
2. In WordPress admin go to **Appearance → Themes → Add New → Upload Theme**.
3. Choose `motordz.zip` and click **Install Now**, then **Activate**.
4. Install and activate **WooCommerce** (required for the shop, cart, checkout
   and engine spec meta box).
5. Go to **Appearance → Customize**:
   - *MotorDZ — Appearance*: choose the default theme (dark/light).
   - *MotorDZ — Hero Banner*: hero badge, title, subtitle, stats.
   - *MotorDZ — Shipping*: free-shipping threshold, shipping note, monthly volume.
   - *MotorDZ — Warranty*: warranty copy and tier definitions.
   - *MotorDZ — Contact*: phone, email, address, hours, social links, WhatsApp.
   - *MotorDZ — Legal Pages*: assign Privacy, Terms, Returns, Warranty pages.
6. Set up a primary menu at **Appearance → Menus** (assign to "Primary Menu").
7. Add engine products at **Products → Add New**:
   - Fill the standard WC fields (title, price, short description, gallery).
   - Fill the **Engine Specifications** meta box (displacement, HP, torque, fuel type,
     engine code, compatibility list, warranty, weight, condition, block type,
     cylinders, valves, injection).
   - Assign a product category (engine type) and optionally a product brand.
   - Check "Featured" to surface it on the homepage.

## Theme Structure

```
motordz/
├── style.css                    Theme header + all CSS (dual-theme variables)
├── functions.php                Setup, WC integration, AJAX cart, checkout fields, inquiry handler
├── header.php                   Fixed nav + logo + menu + search + cart + theme toggle + mobile menu
├── footer.php                   4-col footer + payment methods + social + toast
├── front-page.php               Homepage composing all template-parts
├── page.php / single.php / archive.php / 404.php / search.php / searchform.php / sidebar.php / comments.php
├── js/main.js                   Scroll reveal, mobile menu, search, AJAX cart, theme toggle, spec tabs
├── inc/
│   ├── customizer.php           All Customizer sections (incl. new appearance/theme section)
│   ├── shortcodes.php           [motordz_featured_engines] [motordz_engine_types] [motordz_contact] [motordz_engine_finder]
│   └── engine-meta-box.php      Engine spec fields on the product editor
├── template-parts/              hero, engine-types, featured-engines, brands-marquee,
│                                why-choose-us, how-it-works, shipping-info, warranty-section,
│                                testimonials, contact-form
└── woocommerce/
    ├── archive-product.php      Shop page with engine filters sidebar
    ├── single-product.php       Engine single wrapper
    ├── content-product.php      Engine card in loops (spec pills, condition, warranty)
    ├── content-single-product.php  Engine detail (gallery, specs table, compat chips, tabs)
    └── css/woocommerce.css      All WC overrides (dual-theme, wilaya select, thank-you page)
```

## Customizer Settings Reference

| Section | Key settings |
|---|---|
| MotorDZ — Appearance | Default theme (dark/light) |
| MotorDZ — Hero Banner | hero_badge, hero_title, hero_subtitle, stat_engines, stat_models, stat_brands, stat_warranty |
| MotorDZ — Shipping | free_shipping_threshold, shipping_note, monthly_engines, shipping_image |
| MotorDZ — Warranty | warranty_text, warranty_tiers |
| MotorDZ — Contact | phone, email, address, hours, whatsapp, facebook, instagram, tiktok, youtube, contact_form_shortcode |
| MotorDZ — Legal Pages | page_privacy, page_terms, page_returns, page_warranty |

## Hooks & Filters

- `woocommerce_checkout_fields` — adds wilaya dropdown, reorders fields, removes unneeded ones.
- `woocommerce_checkout_process` — validates the wilaya field.
- `woocommerce_checkout_update_order_meta` — saves wilaya + generates order reference.
- `woocommerce_admin_order_data_after_billing_address` — shows wilaya in admin.
- `the_title` — replaces the thank-you page title with branded reference message.
- `woocommerce_add_to_cart_fragments` — updates `.motordz-cart-count` after AJAX add-to-cart.
- `wp_ajax_motordz_add_to_cart` / `nopriv` — AJAX add-to-cart endpoint returning cart count + total.
- `admin_post_motordz_inquiry` / `nopriv` — engine inquiry form handler (nonce + honeypot + wp_mail).
- `send_headers` — security headers (X-Content-Type-Options, X-Frame-Options, Referrer-Policy).

## License

GNU General Public License v2 or later.
