@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">{{ $eyebrow }}</span>
            <h1>{{ $title }}</h1>
        </div>
        <a class="button secondary" href="{{ route('customer.products') }}">Shop OneCart</a>
    </div>

    <article class="editor-panel">
        <p>{{ $body }}</p>
    </article>
</section>
@endsection
