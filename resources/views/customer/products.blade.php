@extends('layouts.customer')

@section('content')
@php
    $query = trim((string) request('q', ''));
    $selectedCategory = (string) request('category', '');
    $minPrice = request('min_price');
    $maxPrice = request('max_price');
    $sort = (string) request('sort', 'newest');

    $visibleProducts = collect($products)
        ->filter(function ($product) use ($query, $selectedCategory, $minPrice, $maxPrice) {
            $matchesSearch = $query === ''
                || str_contains(strtolower($product['name']), strtolower($query))
                || str_contains(strtolower($product['brand']), strtolower($query))
                || str_contains(strtolower($product['category']), strtolower($query));

            $matchesCategory = $selectedCategory === '' || $product['category'] === $selectedCategory;
            $matchesMin = $minPrice === null || $minPrice === '' || (float) $product['amount'] >= (float) $minPrice;
            $matchesMax = $maxPrice === null || $maxPrice === '' || (float) $product['amount'] <= (float) $maxPrice;

            return $matchesSearch && $matchesCategory && $matchesMin && $matchesMax;
        });

    $visibleProducts = match ($sort) {
        'price_asc' => $visibleProducts->sortBy('amount'),
        'price_desc' => $visibleProducts->sortByDesc('amount'),
        'popularity' => $visibleProducts->sortByDesc('stock'),
        default => $visibleProducts,
    };
@endphp

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">OneCart catalog</span>
            <h1>Products</h1>
        </div>
        <a class="button secondary" href="{{ route('customer.cart') }}">View Cart</a>
    </div>

    <form class="editor-panel" method="GET" action="{{ route('customer.products') }}">
        <label>Search
            <input class="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Search products">
        </label>
        <label>Category
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label>Minimum price
            <input type="number" name="min_price" min="0" step="1" value="{{ request('min_price') }}" placeholder="0">
        </label>
        <label>Maximum price
            <input type="number" name="max_price" min="0" step="1" value="{{ request('max_price') }}" placeholder="250">
        </label>
        <label>Sort by
            <select name="sort">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                <option value="popularity" @selected(request('sort') === 'popularity')>Popularity</option>
            </select>
        </label>
        <div class="hero-actions">
            <button class="button primary" type="submit">Apply Filters</button>
            <a class="button secondary" href="{{ route('customer.products') }}">Reset</a>
        </div>
    </form>

    @if (session('status'))
        <p class="flash-message">{{ session('status') }}</p>
    @endif

    @if ($visibleProducts->isEmpty())
        <div class="empty-state">
            <h2>No products found</h2>
            <p>Adjust your filters or search another OneCart category.</p>
            <a class="button primary" href="{{ route('customer.products') }}">Clear Filters</a>
        </div>
    @else
        <div class="product-grid">
            @foreach ($visibleProducts as $product)
                <article class="product-card">
                    <a href="{{ route('customer.products.show', $product['id']) }}" aria-label="View {{ $product['name'] }}">
                        <div class="product-media"></div>
                    </a>
                    <h3>{{ $product['name'] }}</h3>
                    <p>{{ $product['brand'] }} / {{ $product['category'] }}</p>
                    <div class="price-row">
                        <strong>{{ $product['price'] }}</strong>
                        <span>{{ $product['stock'] > 0 ? $product['stock'].' in stock' : 'Out of stock' }}</span>
                    </div>
                    <div class="hero-actions">
                        <a class="button secondary" href="{{ route('customer.products.show', $product['id']) }}">View Details</a>
                        <form method="POST" action="{{ route('customer.cart.add', $product['id']) }}">
                            @csrf
                            <button class="button primary" type="submit" @disabled($product['stock'] <= 0)>Add to Cart</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
