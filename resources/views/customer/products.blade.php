@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <h1>Products</h1>
        <input class="search-input" type="search" placeholder="Search products">
    </div>
    <div class="product-grid">
        @foreach ($products as $product)
            <article class="product-card">
                <div class="product-media"></div>
                <h3>{{ $product['name'] }}</h3>
                <p>{{ $product['brand'] }} / {{ $product['category'] }}</p>
                <strong>{{ $product['price'] }}</strong>
            </article>
        @endforeach
    </div>
</section>
@endsection
