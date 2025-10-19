# IndWpGems — WordPress/WooCommerce Theme

Author: Indunil Ramadasa

A minimalist, elegant, and professional WooCommerce theme for gemstone e‑commerce. Built for WordPress 6.x and WooCommerce 8.x, inspired by the premium look of Punsiri Gems. Fully responsive, lightweight, and compatible with Smart Slider 3.

## 1) Installation
1. Copy the `indwpgems` folder to `wp-content/themes/indwpgems`.
2. In WordPress Admin → Appearance → Themes, activate “IndWpGems”.
3. Install and activate plugins:
   - WooCommerce
   - Smart Slider 3 (free)
4. In WooCommerce → Settings, complete basic setup (currency, pages). Create a few products.

## 2) Smart Slider 3 — Hero Banner
1. Go to Smart Slider → New Project → Create your slider (images, text overlays like “MINE TO MARKET”).
2. Copy the Slider ID from the slider list (e.g., 1).
3. Customizer → IndWpGems Options → Hero (Smart Slider 3): enter the numeric Slider ID.
4. The theme embeds `[smartslider3 slider="ID"]` on the homepage hero.

Tips:
- Prefer fade or slide transitions; enable autoplay if desired.
- Add mobile text layers using Smart Slider’s responsive controls.

## 3) Homepage Sections (Customizer)
Appearance → Customize → IndWpGems Options:

- Hero (Smart Slider 3): set Slider ID.
- Content Blocks: configure 6 cards (title, text, image, button label/link) for:
  - Loose Stones
  - Layouts of Gems
  - Cabochons
  - Pairs
  - Calibrated Sapphires
  - Request Gems
- Featured Products: change title/subtitle and paste any WooCommerce shortcode, e.g.:
  - `[products limit="8" columns="4" orderby="popularity"]`
  - `[best_selling_products columns="4" limit="8"]`
  - You can also paste a Smart Slider shortcode to show a carousel here.
- Informational: title/subtitle/body, side image, and logos (IDs or URLs, one per line).
- Shop by Shape / Color: add items in the format:
  - `Round | 123 | /shop/?filter_pa_shape=round`
  - `Blue | 456 | /shop/?filter_pa_color=blue`
  Where `123/456` are media attachment IDs or absolute image URLs.
- Cookie Notice: customize message and button label.
- WooCommerce: toggle “Request Price” to replace add‑to‑cart with a link and optional price hiding.

## 4) Request Price Mode
Enable Customizer → WooCommerce → “Replace Add to cart with Request Price”.
- Set the target page (e.g., `/contact`).
- Product cards and single pages will show a “Request Price” button; prices are hidden while enabled.

## 5) Accessibility & Performance
- Colors and typography offer strong contrast; header is keyboard and screen‑reader friendly.
- Images are lazy‑loaded by WordPress; the theme uses a lightweight CSS/JS footprint. For best results:
  - Optimize uploads (<= 200KB hero images)
  - Enable page caching
  - Use a CDN if available

## 6) Sample JSON for Shape/Color Grids
Paste into the Customizer textareas (adjust links to your attributes):

Shapes:
```
Octagonal Square | https://via.placeholder.com/96?text=OS | /shop/?filter_pa_shape=octagonal-square
Octagonal Rectangle | https://via.placeholder.com/96?text=OR | /shop/?filter_pa_shape=octagonal-rectangle
Round | https://via.placeholder.com/96?text=Round | /shop/?filter_pa_shape=round
Oval | https://via.placeholder.com/96?text=Oval | /shop/?filter_pa_shape=oval
Pear | https://via.placeholder.com/96?text=Pear | /shop/?filter_pa_shape=pear
Heart | https://via.placeholder.com/96?text=Heart | /shop/?filter_pa_shape=heart
Cushion | https://via.placeholder.com/96?text=Cushion | /shop/?filter_pa_shape=cushion
Marquise | https://via.placeholder.com/96?text=Marquise | /shop/?filter_pa_shape=marquise
```

Colors:
```
Blue | https://via.placeholder.com/96/2563eb/ffffff?text=Blue | /shop/?filter_pa_color=blue
Orange | https://via.placeholder.com/96/f59e0b/ffffff?text=Orange | /shop/?filter_pa_color=orange
Pink | https://via.placeholder.com/96/ec4899/ffffff?text=Pink | /shop/?filter_pa_color=pink
Yellow | https://via.placeholder.com/96/eab308/ffffff?text=Yellow | /shop/?filter_pa_color=yellow
Green | https://via.placeholder.com/96/22c55e/ffffff?text=Green | /shop/?filter_pa_color=green
Purple | https://via.placeholder.com/96/a855f7/ffffff?text=Purple | /shop/?filter_pa_color=purple
Red | https://via.placeholder.com/96/ef4444/ffffff?text=Red | /shop/?filter_pa_color=red
Teal | https://via.placeholder.com/96/14b8a6/ffffff?text=Teal | /shop/?filter_pa_color=teal
```

## 7) Notes
- The theme is intentionally minimal; extend with child themes or custom CSS as needed.
- Ensure product attributes (shape/color) are registered in WooCommerce → Products → Attributes and linked to products to make the filters meaningful.
- Screenshot: add a `screenshot.png` (1200×900) to the theme folder to brand it in the theme selector.

## 8) Support
If you encounter issues, open an issue in your repository or contact your developer.
