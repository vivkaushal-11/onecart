@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Personal details</span>
                <h1>Profile</h1>
            </div>
        </div>

        <form class="editor-panel profile-form">
            <label>Name <input type="text" value="Vivaan Kaushal"></label>
            <label>Email <input type="email" value="vivaan@example.com"></label>
            <label>Phone <input type="tel" value="+91 98765 43210"></label>
            <label>Default delivery address <textarea rows="4">House 21, Sector 10, New Delhi</textarea></label>
            <button class="button primary" type="button">Save Profile</button>
        </form>
    </div>
</section>
@endsection
