@extends('landing.layout')

@section('content')
<section class="hero">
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
        <div class="product-grid reyEl-productGrid products">
            @if(empty($products))
                <p>No products found for "{{ $category }}".</p>
            @endif
            @foreach($products as $p)
            <div class="product-card">
                <img src="/images/{{ $p['image'] }}" alt="{{ $p['title'] }}">
                <h3 class="woocommerce-loop-product__title product-title">{{ $p['title'] }}</h3>
                <p class="price">{{ $p['price'] }}</p>
                <a class="btn" href="#">Buy</a>
            </div>
            @endforeach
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
