# Clean Prompt — Laravel app (clean repo)

This repository now contains a single, canonical Laravel application in the `laravel-app/` directory. The previous lightweight scaffold has been removed to keep the repository tidy.

Quick run

Start the Laravel dev server from the repository root:

```bash
php laravel-app/artisan serve --host=127.0.0.1 --port=8002
```

Open http://127.0.0.1:8002 in your browser. To view the accessories category, visit `/?category=accessories`.

What the repo contains
- `laravel-app/` — full Laravel project created with Composer
  - `app/Http/Controllers/LandingController.php` — landing page controller
  - `resources/views/landing/` — blade views for the landing page
  - `public/` — assets (css/js/images)
  - `data/products.json` — sample product data

If you'd like next steps, I can:
- Install and build frontend assets with Node/Vite inside `laravel-app` (npm install && npm run build),
- Add a product admin (SQLite + CRUD), or
- Deploy/containerize the app.
# Clean Prompt — PHP (Laravel-style) Landing Page Scaffold

This repository contains a lightweight PHP scaffold that mimics a Laravel-style project structure and provides an attractive, dynamic single-page landing site for a business (default category: "accessories").

Important: this is *not* a full Laravel installation. It's a minimal scaffold so you can run and test the landing page immediately without installing Composer dependencies. The README also includes instructions to convert this into a proper Laravel project.

Features
- One attractive landing page with header and footer
- Hero slider and horizontal-scrolling sections (keyboard & touch friendly)
- Promo block (Apple watch example)
- Product grid with dynamic category support via `?category=` query parameter
- Newsletter form stub

Quick run (no Composer required)

1. Start PHP built-in server from project root:

```bash
php -S localhost:8000 -t public
```

2. Open http://localhost:8000 in your browser. To test categories, use `?category=accessories` or `?category=electronics` (example).

Files added
- `public/index.php` — front controller
- `routes/web.php` — tiny route mapper
- `app/Controllers/HomeController.php` — controller producing view data
- `resources/views/layout.php` — layout (header/footer)
- `resources/views/home.php` — landing page view
- `public/css/style.css` and `public/js/app.js` — assets
- `data/products.json` — sample product data
- `public/images/*` — inline SVG placeholder images

Selectors and mapping
The markup includes classes and selectors you requested to make the page scriptable or testable by scraping/automation:

- `hero_slider` => elements with `.elementor-widget-reycore-basic-slider`, `.rey-bSlider`, `.splide`, `[data-slider-carousel-id]`
- `hero_slides` => `.splide__slide`, `a.splide__slide`, `li.splide__slide`
- `promo_apple_watch` => `.promo-apple-watch`, `.elementor-column .elementor-heading-title` (text includes "Apple watch 8 series")
- `product_grids` => `.reyEl-productGrid`, `.woocommerce .products`, `.products`, `.pg-skin-proto`, `.elementor-widget-reycore-product-grid`
- `product_titles` => `.woocommerce-loop-product__title`, `h2.woocommerce-loop-product__title`, `h2 a.woocommerce-LoopProduct-link`
- `newsletter_form` => `form#mc4wp-form-1`, `form.mc4wp-form`, `form[data-name]` (contains text "JOIN"/"newsletter")
- `headings` => `.elementor-heading-title`, `.elementor-widget-heading .elementor-heading-title`

Next steps (optional)
- Convert to full Laravel: run `composer create-project laravel/laravel mysite` and port views/controllers.
- Add admin and product CRUD
- Replace placeholder images with real assets and integrate a CMS or API

If you'd like, I can now:
- Convert this scaffold into a full Laravel project, or
- Add product CRUD and an admin UI backed by SQLite/MySQL.
# clean-prompt