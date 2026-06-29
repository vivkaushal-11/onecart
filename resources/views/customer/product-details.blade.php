@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">{{ $product['brand'] }} / {{ $product['category'] }}</span>
            <h1>{{ $product['name'] }}</h1>
        </div>
        <a class="button secondary" href="{{ route('customer.products') }}">Back to Products</a>
    </div>

    @if (session('status'))
        <p class="flash-message">{{ session('status') }}</p>
    @endif

    <div class="checkout-layout">
        <div class="editor-panel">
            <div class="product-media"></div>
        </div>

        <article class="editor-panel">
            <div class="price-row">
                <strong>{{ $product['price'] }}</strong>
                @if (! empty($product['old_price']))
                    <span>{{ $product['old_price'] }}</span>
                @endif
            </div>
            <p>{{ $product['description'] }}</p>
            <p><strong>Available stock:</strong> {{ $product['stock'] }}</p>

            <form method="POST" action="{{ route('customer.cart.update', $product['id']) }}">
                @csrf
                @method('PATCH')
                <label>Quantity
                    <input type="number" name="quantity" min="1" max="{{ max(1, (int) $product['stock']) }}" value="1">
                </label>
                <div class="hero-actions">
                    <button class="button primary" type="submit" @disabled($product['stock'] <= 0)>Add to Cart</button>
                    <a class="button secondary" href="{{ route('customer.checkout') }}">Buy Now</a>
                </div>
                <p class="form-note">Buy Now continues to checkout after the item is in your cart. OneCart creates the order before payment starts.</p>
            </form>
        </article>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">More from {{ $product['category'] }}</span>
            <h2>Related Products</h2>
        </div>
    </div>

    @if ($relatedProducts === [])
        <div class="empty-state">
            <h2>No related products yet</h2>
            <p>Browse the full OneCart catalog for more products.</p>
            <a class="button primary" href="{{ route('customer.products') }}">Browse Products</a>
        </div>
    @else
        <div class="product-grid">
            @foreach ($relatedProducts as $relatedProduct)
                <article class="product-card">
                    <a href="{{ route('customer.products.show', $relatedProduct['id']) }}" aria-label="View {{ $relatedProduct['name'] }}">
                        <div class="product-media"></div>
                    </a>
                    <h3>{{ $relatedProduct['name'] }}</h3>
                    <p>{{ $relatedProduct['brand'] }} / {{ $relatedProduct['category'] }}</p>
                    <div class="price-row">
                        <strong>{{ $relatedProduct['price'] }}</strong>
                        <span>{{ $relatedProduct['stock'] }} in stock</span>
                    </div>
                    <a class="button secondary" href="{{ route('customer.products.show', $relatedProduct['id']) }}">View Details</a>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
