@extends('layouts.customer')

@section('content')
<section class="section">
    <h1>Brands</h1>
    <div class="tile-grid">
        @foreach ($brands as $brand)
            <a class="tile" href="{{ route('customer.products') }}">{{ $brand }}</a>
        @endforeach
    </div>
</section>
@endsection
