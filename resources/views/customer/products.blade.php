@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">OneCart catalog</span>
            <h1>Products</h1>
        </div>
        <input class="search-input" type="search" placeholder="Search products">
    </div>
    @if (session('status'))
        <p class="flash-message">{{ session('status') }}</p>
    @endif
    <div class="product-grid">
        @foreach ($products as $product)
            <article class="product-card">
                <div class="product-media"></div>
                <h3>{{ $product['name'] }}</h3>
                <p>{{ $product['brand'] }} / {{ $product['category'] }}</p>
                <div class="price-row">
                    <strong>{{ $product['price'] }}</strong>
                    <span>In stock</span>
                </div>
                <form method="POST" action="{{ route('customer.cart.add', $product['id']) }}">
                    @csrf
                    <button class="button primary" type="submit">Add to Cart</button>
                </form>
            </article>
        @endforeach
    </div>
</section>
@endsection
