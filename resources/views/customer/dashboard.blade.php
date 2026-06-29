@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Customer dashboard</span>
                <h1>Welcome back, Vivaan</h1>
            </div>
            <a class="button primary" href="{{ route('customer.products') }}">Continue Shopping</a>
        </div>

        <div class="metric-grid">
            <article class="metric-card"><span>Total Orders</span><strong>{{ count($orders) }}</strong><small>Across all statuses</small></article>
            <article class="metric-card"><span>Pending Payment</span><strong>1</strong><small>Order saved before payment</small></article>
            <article class="metric-card"><span>Delivered</span><strong>1</strong><small>Completed order</small></article>
            <article class="metric-card"><span>Support ID</span><strong>OC</strong><small>OneCart order prefix</small></article>
        </div>

        <section class="dashboard-block">
            <div class="section-heading">
                <h2>Recent orders</h2>
                <a href="{{ route('customer.orders') }}">View all</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order['id'] }}</td>
                                <td>{{ $order['date'] }}</td>
                                <td>{{ $order['total'] }}</td>
                                <td><span class="status-pill">{{ $order['payment_status'] }}</span></td>
                                <td>{{ $order['order_status'] }}</td>
                                <td><a href="{{ route('customer.orders.show', $order['id']) }}">View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-block support-note">
            <h2>Payment safety flow</h2>
            <p>When a customer clicks Pay Now, OneCart first creates an order record with a unique Order ID and Payment Pending status. If payment fails, customer and admin can still discuss the saved order using phone or email.</p>
        </section>
    </div>
</section>
@endsection
