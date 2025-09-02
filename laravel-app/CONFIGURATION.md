# Configuration Guide — Rey-style Landing

This file explains where to change site-wide variables used by the landing page and how to apply changes locally (or on a server).

Files involved
- `config/site.php` — primary source of truth for brand, categories, contact details, social links, `help` and `about` lists.
- Blade views — `resources/views/landing/layout.blade.php`, `resources/views/landing/home.blade.php` read the config values.

Common tasks

1) Change the site brand (logo text)
- Open `laravel-app/config/site.php`
- Edit the `brand` value, for example:

```php
'brand' => env('APP_BRAND', 'Rey'),
```

- If you prefer a different default, change `'Rey'` to your preferred name or set `APP_BRAND` in `.env`.

2) Update category list (header & footer)
- Edit the `categories` array in `config/site.php`. Example:

```php
'categories' => [
    'Shop',
    'Speakers',
    'Headphones',
    'Wearables',
    'Cameras',
    'Accessories',
],
```

- The Blade header (`resources/views/landing/layout.blade.php`) renders these as header links with `/?category=` query params and the footer lists.

3) Update contact & social info (footer)
- Change `contact` and `social` arrays in `config/site.php`:

```php
'contact' => [
    'address' => '17 Irving Pl, New York, NY 10003',
    'email' => 'care@reytheme.com',
    'phone' => '778 568 999',
],

'social' => [
    'facebook' => '#',
    'instagram' => '#',
    'pinterest' => '#',
],
```

4) Add or edit Help and About links
- The `help` and `about` arrays are associative arrays mapping label => url. Update them in `config/site.php`.

5) Clear config cache (production)
- After changing config, always clear config/cache if your app uses cached configs:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

6) Run the dev server locally
- From repository root:

```bash
php laravel-app/artisan serve --host=127.0.0.1 --port=8002
```

- Open `http://127.0.0.1:8002`

7) Notes on assets and Splide
- Splide is currently loaded from CDN in `resources/views/landing/layout.blade.php`.
- To switch to a local build via npm + Vite (recommended for production):
  - cd into `laravel-app`
  - `npm install`
  - `npm run build` (or `npm run dev` for local dev with HMR)
  - Update the Blade layout to reference the compiled CSS/JS instead of the CDN links.

8) If you change category slugs
- The header links use the lowercased category label as a query parameter. If you want SEO-friendly slugs, update the header view to generate slugs explicitly, for example:

```blade
@foreach(config('site.categories', []) as $cat)
  @php $slug = Str::slug($cat); @endphp
  <a href="/?category={{ $slug }}">{{ $cat }}</a>
@endforeach
```

9) Troubleshooting
- If a change to `config/site.php` does not appear, run `php artisan config:clear` and refresh the page.
- If Blade or assets look stale, run `php artisan view:clear` and clear the browser cache.

10) Example: add a new category and a help link
- Edit `config/site.php` and add `Bags` to the categories array and `'Support' => '/support'` to the help array.
- Clear config cache and refresh the page.

Contact
- If you want me to wire a simple admin UI to edit these values (persisted in DB) or to convert `data/products.json` into a seeded `products` table, tell me and I will scaffold it.
