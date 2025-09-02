@extends('landing.layout')

@section('content')
<section class="hero">
    <div class="container">
        <div class="hero-grid hero-3col">
            <div class="hero-left">
                <div id="hero_slider" class="elementor-widget-reycore-basic-slider rey-bSlider splide" aria-label="Hero slider">
                    <div class="splide__track">
                        <ul class="splide__list">
                            @foreach(range(1,5) as $i)
                            <li class="splide__slide" style="background-image:linear-gradient(135deg, rgba(0,0,0,.2), rgba(0,0,0,.1)), url('/images/hero{{ $i }}.jpg')">
                                <div class="slide-inner">
                                    <h2 class="elementor-heading-title">Stay stylish with {{ ucfirst($category) }}</h2>
                                    <p class="lead">Latest curated picks just for you.</p>
                                    <a class="btn btn-primary" href="#products">Shop collection</a>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="hero-center">
                <div class="tall-card" style="background-image:linear-gradient(180deg, rgba(0,0,0,.0), rgba(0,0,0,.6)), url('/images/hero2.jpg')">
                    <div class="tall-inner">
                        <div class="eyebrow">APPLE WATCH 8 SERIES</div>
                        <h2 class="elementor-heading-title">The future of health is on your wrist</h2>
                        <a class="btn btn-primary" href="#">DISCOVER</a>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <div class="newsletter-card" style="background:#cfa884;color:#fff;padding:1.5rem;border-radius:12px;min-height:220px;display:flex;flex-direction:column;justify-content:center;margin-bottom:1rem">
                    <h4>Get 5% discount by subscribing</h4>
                    <form style="margin-top:1rem;display:flex;gap:.5rem">
                        <input type="email" placeholder="Your email address" style="flex:1;padding:.6rem;border-radius:999px;border:none">
                        <button class="btn">JOIN</button>
                    </form>
                </div>

                <div class="small-card" data-bg="/images/hero2.jpg" style="background-image:linear-gradient(180deg, rgba(0,0,0,0), rgba(0,0,0,.35)), url('/images/hero2.jpg')">
                    <div class="inner">
                        <div class="eyebrow">APPLE WATCH 8 SERIES</div>
                        <h4 class="elementor-heading-title">The future of health is on your wrist</h4>
                        <a class="btn" href="#">DISCOVER</a>
                    </div>
                </div>

                <div class="small-card" data-bg="/images/strap.jpg" style="background-image:linear-gradient(180deg, rgba(0,0,0,0), rgba(0,0,0,.35)), url('/images/strap.jpg')">
                    <div class="inner">
                        <div class="eyebrow">EAR BUDS 3RD GEN</div>
                        <h4 class="elementor-heading-title">With active noise cancelling</h4>
                        <a class="btn" href="#">Shop</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="promo promo-apple-watch">
    <div class="container">
        <div class="promo-inner">
            <h3 class="elementor-heading-title">Apple watch 8 series</h3>
            <p class="muted">The future of health is on your wrist</p>
            <a class="btn" href="#">Learn more</a>
        </div>
    </div>
    </section>

<section id="products" class="product-section">
    <div class="container">
        <h2 class="section-title">Featured {{ ucfirst($category) }}</h2>
        <div id="product_carousel" class="splide product-grid reyEl-productGrid products" aria-label="Products carousel">
            <div class="splide__track">
                <ul class="splide__list">
                    @if(empty($products))
                        <li class="splide__slide"><p>No products found for "{{ $category }}".</p></li>
                    @endif
                    @foreach($products as $p)
                    <li class="splide__slide">
                        <div class="product-card">
                            <img src="/images/{{ $p['image'] }}" alt="{{ $p['title'] }}">
                            <h3 class="woocommerce-loop-product__title product-title">{{ $p['title'] }}</h3>
                            <p class="price">{{ $p['price'] }}</p>
                            <a class="btn" href="#">Buy</a>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="newsletter" class="newsletter">
    <div class="container">
        <h3 class="elementor-heading-title">Join our newsletter</h3>
        <form id="mc4wp-form-1" class="mc4wp-form" action="#" method="post">
            <input type="email" name="email" placeholder="Your email" required>
            <button class="btn" type="submit">JOIN</button>
        </form>
    </div>
</section>
@endsection
