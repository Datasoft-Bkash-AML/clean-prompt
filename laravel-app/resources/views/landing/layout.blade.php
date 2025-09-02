<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Accessories — Landing</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="logo" href="/">Brand<span class="accent">X</span></a>
            <nav class="main-nav">
                <a href="/?category=accessories">Accessories</a>
                <a href="/?category=electronics">Electronics</a>
                <a href="/?category=wearables">Wearables</a>
            </nav>
            <div class="header-cta">
                <a class="btn" href="#newsletter">Get 10% off</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} BrandX. All rights reserved.</p>
            <nav class="footer-nav">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </nav>
        </div>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
