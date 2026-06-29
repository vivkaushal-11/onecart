@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Admin Portal</span>
        <h1>Dashboard</h1>
    </div>
    <a class="button secondary" href="{{ route('admin.orders.pending') }}">Review Pending Payments</a>
</div>
<section class="metric-grid">
    <article class="metric-card"><span>Total Orders</span><strong>{{ $metrics['total_orders'] ?? '0' }}</strong><small>All checkout attempts</small></article>
    <article class="metric-card"><span>Pending Payment Orders</span><strong>{{ $metrics['pending_payment'] ?? '0' }}</strong><small>Needs payment follow-up</small></article>
    <article class="metric-card"><span>Paid Orders</span><strong>{{ $metrics['paid_orders'] ?? '0' }}</strong><small>Payment captured</small></article>
    <article class="metric-card"><span>Processing Orders</span><strong>{{ $metrics['processing_orders'] ?? '0' }}</strong><small>Being prepared</small></article>
    <article class="metric-card"><span>Completed Orders</span><strong>{{ $metrics['completed_orders'] ?? '0' }}</strong><small>Delivered orders</small></article>
    <article class="metric-card"><span>Total Customers</span><strong>{{ $metrics['customers'] ?? '0' }}</strong><small>Customer records</small></article>
    <article class="metric-card"><span>Total Products</span><strong>{{ $metrics['products'] ?? '0' }}</strong><small>Catalog items</small></article>
    <article class="metric-card"><span>Total Revenue</span><strong>{{ $metrics['revenue'] ?? '$0' }}</strong><small>Paid order total</small></article>
    <article class="metric-card"><span>Low Stock Products</span><strong>{{ $metrics['low_stock'] ?? '0' }}</strong><small>Stock at or below threshold</small></article>
</section>

<section class="dashboard-block">
    <div class="section-heading">
        <h2>Recent Orders</h2>
        <a href="{{ route('admin.orders') }}">View all</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td>{{ $order['id'] ?? 'Order' }}</td>
                        <td>{{ $order['customer'] ?? 'Customer' }}</td>
                        <td>{{ $order['total'] ?? '$0' }}</td>
                        <td><span class="status-pill">{{ $order['payment_status'] ?? 'pending' }}</span></td>
                        <td>{{ $order['order_status'] ?? 'pending_payment' }}</td>
                        <td>{{ $order['created'] ?? 'Not available' }}</td>
                        <td><a href="{{ route('admin.orders.show', $order['id'] ?? '') }}">Details</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No recent orders available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
