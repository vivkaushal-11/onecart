@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="success-panel">
        <span class="eyebrow">Order captured</span>
        <h1>Thank you. Your order number is {{ $order['id'] }}</h1>
        <p>The order has been saved before payment completion. Use this Order ID when contacting admin support by phone or email.</p>

        <div class="detail-grid">
            <article>
                <strong>Order Number</strong>
                <span>{{ $order['id'] }}</span>
            </article>
            <article>
                <strong>Order Status</strong>
                <span>{{ $order['order_status'] }}</span>
            </article>
            <article>
                <strong>Payment Status</strong>
                <span>{{ $order['payment_status'] }}</span>
            </article>
            <article>
                <strong>Total Amount</strong>
                <span>{{ $order['total'] }}</span>
            </article>
        </div>

        <div class="detail-grid">
            <article>
                <strong>Customer</strong>
                <span>{{ $order['customer_name'] ?? 'Customer' }}</span>
            </article>
            <article>
                <strong>Email</strong>
                <span>{{ $order['customer_email'] ?? 'Not provided' }}</span>
            </article>
            <article>
                <strong>Phone</strong>
                <span>{{ $order['customer_phone'] ?? 'Not provided' }}</span>
            </article>
            <article>
                <strong>Products</strong>
                <span>{{ $order['items'] }}</span>
            </article>
        </div>

        <div class="editor-panel">
            <h2>Delivery details</h2>
            <p><strong>Shipping:</strong> {{ $order['delivery_address'] ?? 'Not provided' }}</p>
            <p><strong>Billing:</strong> {{ $order['billing_address'] ?? 'Same as shipping' }}</p>
            <p><strong>Payment method:</strong> {{ $order['payment_method'] ?? 'Manual Demo Payment' }}</p>
        </div>

        <div class="hero-actions">
            <a class="button primary" href="{{ route('customer.orders.show', $order['id']) }}">View Order</a>
            <a class="button secondary" href="{{ route('customer.dashboard') }}">Go to Dashboard</a>
        </div>
    </div>
</section>
@endsection
