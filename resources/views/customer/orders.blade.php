@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Order history</span>
                <h1>My Orders</h1>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Items</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order['id'] }}</td>
                            <td>{{ $order['items'] }}</td>
                            <td>{{ $order['date'] }}</td>
                            <td>{{ $order['total'] }}</td>
                            <td><span class="status-pill">{{ $order['payment_status'] }}</span></td>
                            <td>{{ $order['order_status'] }}</td>
                            <td><a href="{{ route('customer.orders.show', $order['id']) }}">Details</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
