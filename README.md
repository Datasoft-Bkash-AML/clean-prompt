# Clean Prompt — Laravel app (clean repo)

This repository contains a single Laravel application in the `laravel-app/` directory.

Quick start

From the repository root run the Laravel dev server:

```bash
php laravel-app/artisan serve --host=127.0.0.1 --port=8002
```

Then open http://127.0.0.1:8002 in your browser. To view a specific category append `?category=accessories` (or any category listed in `config/site.php`).

Where to change branding & categories

- Edit `laravel-app/config/site.php` to change the site brand, contact details, category list, help links and about links. The header, footer and other spots read from this config file.

Assets & Splide

- The landing page currently uses Splide from a CDN. If you prefer local assets, inside `laravel-app` run `npm install` and `npm run build` (Vite) then update the Blade layout to use the compiled CSS/JS.

Next steps I can take for you

- Replace CDN assets with local npm/Vite build and wire into Blade
- Add a Product model, migration and seed from `data/products.json` and a small admin CRUD
- Improve visual polish (fonts, icons, and responsive tweaks)

If you want me to proceed with any of those, tell me which one to do next.