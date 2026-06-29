@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Saved addresses</span>
                <h1>Addresses</h1>
            </div>
            <a class="button primary" href="{{ route('customer.checkout') }}">Use at Checkout</a>
        </div>

        <div class="detail-grid">
            <article class="editor-panel">
                <h2>Default shipping</h2>
                <p>House 21, Sector 10, New Delhi</p>
                <p class="form-note">Checkout still asks for shipping and billing address so each order stores a complete delivery record.</p>
            </article>
            <article class="editor-panel">
                <h2>Billing address</h2>
                <p>Same as shipping unless changed during checkout.</p>
                <p class="form-note">Saved address management is ready for the customer dashboard route.</p>
            </article>
        </div>

        <form class="editor-panel profile-form">
            <h2>Add or update address</h2>
            <label>Full name <input type="text" value="Vivaan Kaushal"></label>
            <label>Phone <input type="tel" value="+91 98765 43210"></label>
            <label>Address <textarea rows="4">House 21, Sector 10, New Delhi</textarea></label>
            <button class="button primary" type="button">Save Address</button>
        </form>
    </div>
</section>
@endsection
