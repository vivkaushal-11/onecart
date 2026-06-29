@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="success-panel">
        <span class="eyebrow">Order captured</span>
        <h1>Your Order ID is {{ $order['id'] }}</h1>
        <p>The order has been saved before payment completion. Use this Order ID when contacting admin support by phone or email.</p>

        <div class="detail-grid">
            <article>
                <strong>Payment Status</strong>
                <span>{{ $order['payment_status'] }}</span>
            </article>
            <article>
                <strong>Order Status</strong>
                <span>{{ $order['order_status'] }}</span>
            </article>
            <article>
                <strong>Total</strong>
                <span>{{ $order['total'] }}</span>
            </article>
        </div>

        <div class="hero-actions">
            <a class="button primary" href="{{ route('customer.orders.show', $order['id']) }}">View Order</a>
            <a class="button secondary" href="{{ route('customer.dashboard') }}">Go to Dashboard</a>
        </div>
    </div>
</section>
@endsection
