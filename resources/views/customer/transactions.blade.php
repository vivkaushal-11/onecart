@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Payment records</span>
                <h1>Transaction History</h1>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Order ID</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction['id'] }}</td>
                            <td>{{ $transaction['order_id'] }}</td>
                            <td>{{ $transaction['method'] }}</td>
                            <td>{{ $transaction['amount'] }}</td>
                            <td><span class="status-pill">{{ $transaction['status'] }}</span></td>
                            <td>{{ $transaction['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
