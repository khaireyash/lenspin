=== LensPin — Before/After Slider & Image Hotspots ===
Contributors: yashkhaire
Donate link: https://paypal.me/yash2k
Tags: before after, image comparison, image hotspot, interactive image, gutenberg block
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultra-lightweight, zero-jQuery Before/After image comparison slider and interactive image hotspots with visual pin-dropper and Gutenberg block.

== Description ==

**LensPin** is a fast, minimalist WordPress plugin crafted by **YashK.Design** for photographers, clinics, interior studios, designers, and bloggers who want crisp visual comparisons and interactive hotspots without heavy page-builder bloat.

**Key Features:**
* **Zero Bloat & Conditional Loading:** Pure vanilla JavaScript and CSS (~12KB uncompressed, zero jQuery). Assets only load on pages where a LensPin visual is embedded.
* **Before / After Comparison Slider:** Horizontal and vertical layouts, smooth pointer/touch dragging, keyboard arrow support, double-click to reset, and smart auto-fading frosted-glass badges.
* **Interactive Image Hotspots:** Click anywhere on an image in WP Admin to drop pins, drag pins to fine-tune positions, and display clean glassmorphism popovers on desktop with a responsive bottom-card on mobile.
* **Balanced Layout & Focal Control:** Set Max Width, Aspect Ratio (16:9, 16:10, 4:3, 3:2, 1:1, 4:5, or Original), Portrait/Center/Bottom focal crop, Alignment, Corner Radius, Fullscreen Inspect, and an optional Editorial Caption.
* **3 Curated Presets:** Minimal Light, Dark Glass, and Editorial.
* **Works Everywhere:** Native Gutenberg Block (`LensPin Visual`), universal `[lenspin id="123"]` shortcode for Elementor/Bricks/Astra, and 1-click Duplicate Visual.

**Support & Custom Design Inquiries:**
* Website: [yashk.design/lenspin](https://yashk.design/lenspin)
* Support Development: [paypal.me/yash2k](https://paypal.me/yash2k)
* Graphic Design & Branding Inquiries (WhatsApp): [+91 95522 00427](https://wa.me/919552200427)

== Installation ==

1. Upload `lenspin.zip` via **Plugins -> Add New -> Upload Plugin** and activate it.
2. Go to **LensPin -> Add New Visual** in your WordPress dashboard.
3. Choose **Before / After Slider** or **Interactive Image Hotspots**, configure your images/pins, and Publish.
4. Embed using the **LensPin Visual** Gutenberg block or the `[lenspin id="..."]` shortcode.

== Frequently Asked Questions ==

= Does LensPin slow down my website? =
No. LensPin uses zero jQuery and zero external libraries. Its lightweight CSS and JS (~12KB total) only enqueue on pages where a LensPin block or shortcode is rendered.

= Does it work with Elementor, Bricks, or Astra? =
Yes. Copy the `[lenspin id="..."]` shortcode from the sidebar of any LensPin visual and paste it into any page builder or widget.

== Changelog ==

= 1.0.0 =
* Initial public release on WordPress.org.
* Added Before/After Comparison Slider with frosted auto-fade badges, double-click reset, keyboard support, and fullscreen inspect.
* Added Interactive Image Hotspots with visual click-to-drop, drag-to-reposition pins, and mobile bottom-card popovers.
* Added Max Width, Aspect Ratio, Focal Point, 3 presets, Gutenberg Block, Shortcode, and 1-click Duplicate Visual.
