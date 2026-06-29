@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Order details</span>
                <h1>{{ $order['id'] }}</h1>
            </div>
            <a class="button secondary" href="{{ route('customer.orders') }}">Back to Orders</a>
        </div>

        <div class="detail-grid">
            <article class="editor-panel">
                <h2>Customer details</h2>
                <p><strong>Name:</strong> {{ $order['customer_name'] ?? 'Vivaan Kaushal' }}</p>
                <p><strong>Email:</strong> {{ $order['customer_email'] ?? 'vivaan@example.com' }}</p>
                <p><strong>Phone:</strong> {{ $order['customer_phone'] ?? '+91 98765 43210' }}</p>
                <p><strong>Address:</strong> {{ $order['delivery_address'] ?? 'House 21, Sector 10, New Delhi' }}</p>
            </article>
            <article class="editor-panel">
                <h2>Order summary</h2>
                <p><strong>Items:</strong> {{ $order['items'] }}</p>
                <p><strong>Total:</strong> {{ $order['total'] }}</p>
                <p><strong>Payment:</strong> {{ $order['payment_status'] }}</p>
                <p><strong>Status:</strong> {{ $order['order_status'] }}</p>
            </article>
        </div>

        <section class="dashboard-block support-note">
            <h2>Support note</h2>
            <p>Use this Order ID when contacting support. This ID is generated before payment so the order can be tracked even if the payment page closes or fails.</p>
        </section>
    </div>
</section>
@endsection
