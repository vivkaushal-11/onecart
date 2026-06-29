@extends('layouts.customer')

@section('content')
<section class="section">
    <h1>Categories</h1>
    <div class="tile-grid">
        @foreach ($categories as $category)
            <a class="tile" href="{{ route('customer.products') }}">{{ $category }}</a>
        @endforeach
    </div>
</section>
@endsection
