@extends('layouts.customer')

@section('content')
@php
    $title = ['login' => 'Login', 'signup' => 'Sign Up', 'forgot' => 'Forgot Password'][$mode];
    $action = ['login' => 'login', 'signup' => 'signup', 'forgot' => 'forgot-password'][$mode];
@endphp
<section class="auth-panel">
    <h1>{{ $title }}</h1>
    <form class="ajax-form" data-action="{{ $action }}">
        @csrf
        @if ($mode === 'signup')
            <label>Name <input name="name" type="text" required></label>
        @endif
        <label>Email <input name="email" type="email" required></label>
        @if ($mode !== 'forgot')
            <label>Password <input name="password" type="password" required></label>
        @endif
        <button class="button primary" type="submit">{{ $title }}</button>
        <p class="ajax-message" role="status"></p>
    </form>
</section>
@endsection
