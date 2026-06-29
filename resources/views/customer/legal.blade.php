@extends('layouts.customer')

@section('content')
<section class="section legal-copy">
    <h1>{{ $legalPage?->title ?? Str::headline($page) }}</h1>
    <p>{{ $legalPage?->body ?? 'This page will be managed from the admin portal legal content manager. It is ready for Privacy Policy, Terms of Services, and Return Policy content.' }}</p>
    <p>Final legal copy should be reviewed before production publishing.</p>
</section>
@endsection
