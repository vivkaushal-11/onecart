@extends('layouts.customer')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Single vendor ecommerce</span>
        <h1>OneCart</h1>
        <p>Everything you need in one clean shopping experience, from electronics and home essentials to fashion, books, and daily care.</p>
        <div class="hero-actions">
            <a class="button primary" href="{{ route('customer.products') }}">Shop Now</a>
            <a class="button ghost" href="{{ route('customer.dashboard') }}">My Dashboard</a>
        </div>
    </div>
    <div class="hero-panel" aria-label="Featured order preview">
        <span>Order support ready</span>
        <strong>OC-2026-0001</strong>
        <p>Order ID is created before payment, so support can help even if payment fails.</p>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <h2>Shop by category</h2>
        <a href="{{ route('customer.categories') }}">View all</a>
    </div>
    <div class="category-grid">
        @foreach (['Electronics', 'Home & Kitchen', 'Fashion', 'Beauty', 'Books', 'Toys'] as $category)
            <article class="category-card">
                <span>{{ substr($category, 0, 1) }}</span>
                <strong>{{ $category }}</strong>
            </article>
        @endforeach
    </div>
</section>

<section class="section band">
    <div class="section-heading">
        <h2>Today's deals</h2>
        <a href="{{ route('customer.products') }}">View deals</a>
    </div>
    <div class="product-grid">
        @foreach (array_slice($products, 0, 4) as $product)
            <article class="product-card">
                <div class="product-media"></div>
                <h3>{{ $product['name'] }}</h3>
                <p>{{ $product['brand'] }} / {{ $product['category'] }}</p>
                <div class="price-row">
                    <strong>{{ $product['price'] }}</strong>
                    <s>{{ $product['old_price'] ?? '' }}</s>
                </div>
                <form method="POST" action="{{ route('customer.cart.add', $product['id']) }}">
                    @csrf
                    <button class="button primary" type="submit">Add to Cart</button>
                </form>
            </article>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <h2>Featured products</h2>
        <a href="{{ route('customer.products') }}">View all</a>
    </div>
    <div class="product-grid">
        @foreach ($products as $product)
            <article class="product-card">
                <div class="product-media"></div>
                <h3>{{ $product['name'] }}</h3>
                <p>{{ $product['brand'] }} / {{ $product['category'] }}</p>
                <div class="price-row"><strong>{{ $product['price'] }}</strong><span>4.6 rating</span></div>
                <form method="POST" action="{{ route('customer.cart.add', $product['id']) }}">
                    @csrf
                    <button class="button secondary" type="submit">Add to Cart</button>
                </form>
            </article>
        @endforeach
    </div>
</section>

<section class="section trust-section">
    <article><strong>Fast delivery</strong><span>Clear delivery updates after order confirmation.</span></article>
    <article><strong>Secure payments</strong><span>Payment status is tracked against each order ID.</span></article>
    <article><strong>Easy returns</strong><span>Return policy stays visible from checkout to support.</span></article>
    <article><strong>Customer support</strong><span>Phone or email support using generated order IDs.</span></article>
</section>

<section class="section">
    <div class="section-heading">
        <h2>New arrivals</h2>
        <a href="{{ route('customer.products') }}">Browse latest</a>
    </div>
    <div class="arrival-strip">
        @foreach (array_slice(array_reverse($products), 0, 3) as $product)
            <article>
                <span>{{ $product['category'] }}</span>
                <strong>{{ $product['name'] }}</strong>
                <p>{{ $product['price'] }} by {{ $product['brand'] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
