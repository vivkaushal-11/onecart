@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Order Management</span>
        <h1>{{ $title }}</h1>
    </div>
    @if (($title ?? '') !== 'Pending Payments')
        <a class="button secondary" href="{{ route('admin.orders.pending') }}">Pending Payments</a>
    @else
        <a class="button secondary" href="{{ route('admin.orders') }}">All Orders</a>
    @endif
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone / Email</th>
                <th>Items</th>
                <th>Total</th>
                <th>Payment Method</th>
                <th>Payment Status</th>
                <th>Order Status</th>
                <th>Created</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order['id'] ?? 'Order' }}</td>
                    <td>{{ $order['customer'] ?? 'Customer' }}</td>
                    <td>
                        {{ $order['phone'] ?? 'Not provided' }}<br>
                        <small>{{ $order['email'] ?? 'Not provided' }}</small>
                    </td>
                    <td>{{ $order['items'] ?? 'Order items' }}</td>
                    <td>{{ $order['total'] ?? '$0' }}</td>
                    <td>{{ $order['payment_method'] ?? 'Not selected' }}</td>
                    <td><span class="status-pill">{{ $order['payment_status'] ?? 'pending' }}</span></td>
                    <td>{{ $order['order_status'] ?? 'pending_payment' }}</td>
                    <td>{{ $order['created'] ?? 'Not available' }}</td>
                    <td><a href="{{ route('admin.orders.show', $order['id'] ?? '') }}">Details</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No orders available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
