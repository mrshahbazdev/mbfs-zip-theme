# MBFS Zip Theme

A modern, responsive WordPress theme for **Good Fortune Feng Shui & Gifts** — built to showcase destiny readings, feng shui consultations, auspicious products, zodiac animals, and WooCommerce shop categories.

**Version:** 1.3.2  
**Requires WordPress:** 6.0+  
**Requires PHP:** 7.4+  
**Tested up to:** 6.7

## Description

MBFS Zip Theme is a Feng Shui inspired WordPress theme designed for **mybestfengshui.com**. It combines a clean, spiritual aesthetic with modern e-commerce functionality, making it ideal for feng shui masters, holistic stores, Chinese metaphysics blogs, and gift shops.

The theme supports custom page templates for services, zodiac animals, product categories, testimonials, shipping & returns, privacy notice, store location, contact, and blog posts. It is fully compatible with **WooCommerce** and works smoothly with **Elementor** through the companion plugin `fengshui-elementor-widgets`.

### Key Features

- Responsive hero section with call-to-action button
- GSAP + ScrollTrigger scroll and load animations
- Custom page templates for feng shui services and zodiac animals
- WooCommerce product category grid with add-to-cart buttons
- Blog card layout with hover lift animation
- Testimonial slider on the homepage
- Mobile-first responsive design
- SEO-friendly markup and fast loading assets
- Elementor-compatible widgets (Bagua, Zodiac, Tip)
- Media import/export support via `advanced-media-imex`
- Clean, accessible HTML5 and CSS3

## Installation

1. Download `mbfs-zip-theme.zip` or clone this repository.
2. In WordPress admin, go to **Appearance > Themes > Add New > Upload Theme**.
3. Upload and activate the theme.
4. Install and activate the recommended plugins:
   - `fengshui-elementor-widgets`
   - `advanced-media-imex` (optional, for media import/export)
5. Configure menus under **Appearance > Menus**.
6. Import demo content using the included `mbfs-posts.wxr` if available.

## Theme Structure

```
mbfs-zip-theme/
├── assets/
│   ├── theme.css
│   ├── theme.js
│   └── images/
├── page-*.php          # Custom page templates
├── single.php          # Post layout with service styling
├── front-page.php      # Homepage with hero and slider
├── home.php            # Blog archive
├── footer.php          # Footer with menu locations
├── header.php          # Header and primary navigation
├── functions.php       # Theme setup and menu locations
└── woocommerce.php     # WooCommerce wrapper
```

## Custom Page Templates

| Template | Slug | Purpose |
|----------|------|---------|
| Homepage | `front-page.php` | Hero, about, services, testimonials, news |
| Destiny Reading | `page-destiny-reading.php` | Service page layout |
| Feng Shui | `page-feng-shui.php` | Service page layout |
| Feng Shui Home | `page-feng-shui-home.php` | Service page layout |
| Master Pat Chee | `page-feng-shui-master-pat-chee.php` | Service page layout |
| Testimonials | `page-testimonial.php` | Card grid layout |
| Feng Shui Forecast 2015 | `page-fengshui-forecast-2015.php` | Service page layout |
| Records of Karmic Retribution | `page-record-of-karma-retribution-1.php` | Video grid + banners |
| Traditional Chinese Weddings | `page-traditional-chinese-weddings.php` | Image gallery layout |
| Store and Location | `page-store-and-location.php` | Store photos + info cards |
| Shipping & Returns | `page-shipping-returns.php` | Policy layout |
| Privacy Notice | `page-privacy-notice.php` | Policy layout |
| Contact Us | `page-contact-us.php` | Contact info cards |
| About Us | `page-about-us.php` | About page layout |
| Product Category | `page-product-category.php` | WooCommerce category grid |
| Zodiac | `page-zodiac.php` | Zodiac animal template |

## Navigation Menu Locations

- `Primary Menu` — Header navigation
- `Footer - Categories` — Footer category column
- `Footer - Product Categories` — Footer product category column
- `Footer - Information` — Footer information column

If no footer menus are assigned, the theme displays default fallback links.

## Screenshots

### Homepage Hero
![Homepage Hero](screenshots/hero.png)

### About Section
![About Section](screenshots/about.png)

### Full Homepage
![Full Homepage](screenshots/homepage.png)

## Recommended Plugins

- **WooCommerce** — Product categories and shop pages
- **Elementor** — Page builder (optional)
- **fengshui-elementor-widgets** — Custom Elementor widgets for this theme
- **advanced-media-imex** — Bulk media import/export

## SEO Keywords

feng shui wordpress theme, feng shui website design, auspicious products store, destiny reading wordpress, feng shui consultation website, chinese zodiac animals, bagua map website, feng shui master pat chee, good fortune feng shui gifts, wooCommerce feng shui theme, holistic wordpress theme, chinese metaphysics blog

## Credits

- Built for **Good Fortune Feng Shui & Gifts**
- Fonts: [Inter](https://fonts.google.com/specimen/Inter), [Noto Serif SC](https://fonts.google.com/specimen/Noto+Serif+SC)
- Icons: Inline SVG / WordPress Dashicons
- Animation library: [GSAP](https://greensock.com/gsap/) + ScrollTrigger

## License

This theme is developed for the `mybestfengshui.com` project. Please check with the project owner for licensing and distribution terms.
