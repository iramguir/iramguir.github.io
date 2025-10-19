### IndWpGems — Minimal, Elegant WooCommerce Theme

- **Author**: Indunil Ramadasa
- **Requires**: WordPress 6.x, WooCommerce 8.x
- **Plugins**: Smart Slider 3 (free)

#### Installation
1. Copy the `indwpgems` folder into `wp-content/themes/`.
2. In WordPress Admin, go to Appearance → Themes and activate "IndWpGems".
3. Install and activate WooCommerce and Smart Slider 3.

#### Smart Slider 3 Setup
- Create a slider in Smart Slider 3.
- Note the slider ID or copy the shortcode (e.g., `[smartslider3 slider="2"]`).
- Go to Appearance → Customize → Hero Slider.
  - Either set the ID in "Smart Slider 3 ID" or paste the full shortcode in "Smart Slider 3 Shortcode" (shortcode takes precedence).
  - Ensure slides use images with alt text; enable lazy loading in Smart Slider 3 for performance. The theme includes a small compatibility stylesheet.

#### Header & Navigation
- Configure your site logo in Appearance → Customize → Site Identity.
- Assign the "Primary" menu with items like Shop, About, Contact, Login/Sign Up.

#### Homepage
- Set a static front page (Settings → Reading → Your homepage displays → A static page → Select a page using the "Front Page" template or simply set Home page as Front Page since this theme includes `front-page.php`).
- Customize sections in Appearance → Customize → Homepage Sections.
  - Loose Stones: title, text, image, link
  - Layouts of Gems: CSV grid of icons with a CTA link
  - Cabochons: title, image, link
  - Calibrated Sapphires: CSV grid with a CTA link
  - Best Sellers: heading only; products pulled via WooCommerce featured visibility
  - Info block: text + image
  - Shop by Shape/Color: one item per line formatted as `Label|URL|ImageID`
  - Request Gems: text + link

#### WooCommerce
- Standard WooCommerce templates are used via `woocommerce_content()` and theme wrappers.
- Product grid defaults: up to 4 columns on desktop, responsive down to 2 on mobile.
 - Optional "Request Price" button on product cards can be enabled in Customize → Footer & Cookies.

#### Accessibility & Performance
- Skip link, focus styles, semantic landmarks.
- Mobile-first CSS, lazy-loading on images, minimal JS.

#### Shortcodes
- You can place WooCommerce or Smart Slider shortcodes in page content and widget areas. The hero uses the Customizer-provided slider.

#### Sample CSV for Shapes/Colors
```
Round|/shop/?filter_shape=round|123
Oval|/shop/?filter_shape=oval|124
Pear|/shop/?filter_shape=pear|125
```

#### Demo Slider Shortcode
```
[smartslider3 slider="2"]
```

#### Notes
- Colors are defined in CSS variables at the top of `style.css` for easy brand tuning.
- For advanced layouts, you can add template parts in `template-parts/` and include them in `front-page.php`.
