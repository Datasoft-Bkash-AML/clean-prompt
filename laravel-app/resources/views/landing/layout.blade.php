<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Accessories — Landing</title>
    <link rel="stylesheet" href="/css/style.css">
    <!-- Splide CSS (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/css/splide.min.css">
</head>
<body>
    <header class="site-header">
        <div class="topbar">
            <div class="container topbar-inner">
                <div class="announce">FREE WORLDWIDE SHIPPING OVER $100</div>
                <div class="top-links">
                    <a href="#">STORES</a>
                    <a href="#">CONTACT</a>
                </div>
            </div>
        </div>

        <div class="container header-inner main-row">
            <div class="header-left">
                <a class="logo" href="/">{{ config('site.brand', 'Rey') }}</a>
            </div>

            <nav class="main-nav centered">
                @foreach(config('site.categories', []) as $cat)
                    <a href="/?category={{ urlencode(strtolower($cat)) }}">{{ $cat }}</a>
                @endforeach
            </nav>

            <div class="header-right">
                <a class="icon" href="#">🔍</a>
                <a class="icon" href="#">👤</a>
                <a class="btn btn-primary" href="#newsletter">Get 10% off</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-left">
                <div class="brand">{{ config('site.brand', 'Rey') }}</div>
                <div class="contact">
                    <div>{{ config('site.contact.address') }}</div>
                    <div>{{ config('site.contact.email') }}</div>
                    <div>{{ config('site.contact.phone') }}</div>
                </div>
                <div class="social">
                    <a href="{{ config('site.social.facebook') }}">f</a>
                    <a href="{{ config('site.social.instagram') }}">ig</a>
                    <a href="{{ config('site.social.pinterest') }}">p</a>
                </div>
                <p class="copyright">&copy; {{ date('Y') }} {{ config('site.brand', 'Rey') }} Theme. All rights reserved.</p>
            </div>

            <div class="footer-center">
                <div class="newsletter-block">
                    <h3>Get 5% off by subscribing to our newsletter</h3>
                    <p class="muted">% be the first to know about new arrivals, special offers, in-store events and news</p>
                    <form id="footer-newsletter" action="#">
                        <input type="email" placeholder="Your email address">
                        <button class="btn">JOIN</button>
                    </form>
                </div>
            </div>

            <div class="footer-right">
                <div class="footer-col">
                    <h4>Shop</h4>
                    <ul>
                        @foreach(config('site.categories') as $cat)
                        <li><a href="#">{{ $cat }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Help</h4>
                    <ul>
                        @foreach(config('site.help') as $label => $url)
                        <li><a href="#">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>About</h4>
                    <ul>
                        @foreach(config('site.about') as $label => $url)
                        <li><a href="#">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-watermark">{{ config('site.brand', 'Rey') }}</div>
    </footer>

    <!-- Splide JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/js/splide.min.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>
