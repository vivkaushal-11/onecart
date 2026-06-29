@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Order Details</span>
        <h1>{{ $order['id'] ?? 'Order' }}</h1>
    </div>
    <a class="button secondary" href="{{ route('admin.orders') }}">Back to Orders</a>
</div>

<div class="detail-grid">
    <article class="editor-panel">
        <h2>Customer Details</h2>
        <p><strong>Name:</strong> {{ $order['customer'] ?? 'Customer' }}</p>
        <p><strong>Email:</strong> {{ $order['email'] ?? 'Not provided' }}</p>
        <p><strong>Phone:</strong> {{ $order['phone'] ?? 'Not provided' }}</p>
        <p><strong>Address:</strong> {{ $order['address'] ?? 'Not provided' }}</p>
    </article>

    <article class="editor-panel">
        <h2>Order Summary</h2>
        <p><strong>Ordered products:</strong> {{ $order['items'] ?? 'Order items' }}</p>
        <p><strong>Quantity / items:</strong> {{ $order['quantity'] ?? $order['items_text'] ?? $order['items'] ?? 'Not available' }}</p>
        <p><strong>Total amount:</strong> {{ $order['total'] ?? '$0' }}</p>
        <p><strong>Payment method:</strong> {{ $order['payment_method'] ?? 'Not selected' }}</p>
        <p><strong>Payment status:</strong> <span class="status-pill">{{ $order['payment_status'] ?? 'pending' }}</span></p>
        <p><strong>Order status:</strong> {{ $order['order_status'] ?? 'pending_payment' }}</p>
        <p><strong>Created:</strong> {{ $order['created'] ?? 'Not available' }}</p>
    </article>
</div>

<section class="dashboard-block">
    <div class="section-heading">
        <h2>Status Control</h2>
    </div>
    <form class="editor-panel" method="POST" action="{{ route('admin.orders.status', $order['id'] ?? '') }}">
        @csrf
        @method('PATCH')
        <label>Order status
            <select name="status">
                @foreach (['pending_payment', 'payment_failed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $status)
                    <option value="{{ $status }}" @selected(($order['order_status'] ?? 'pending_payment') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
        <label>Payment status
            <select name="payment_status">
                @foreach (['pending', 'failed', 'paid', 'refunded'] as $status)
                    <option value="{{ $status }}" @selected(($order['payment_status'] ?? 'pending') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
        <button class="button primary" type="submit">Update Status</button>
    </form>
</section>

<section class="dashboard-block">
    <div class="section-heading">
        <h2>Admin Notes</h2>
    </div>
    <form class="editor-panel" method="POST" action="{{ route('admin.orders.notes', $order['id'] ?? '') }}">
        @csrf
        <label>Follow-up notes
            <textarea name="note" rows="4">{{ old('note', $order['admin_notes'] ?? '') }}</textarea>
        </label>
        <button class="button primary" type="submit">Save Note</button>
    </form>
</section>

<section class="dashboard-block support-note">
    <div class="section-heading">
        <h2>Support Actions</h2>
    </div>
    <p>Use the saved phone and email to recover pending payments, resend payment instructions, confirm COD requests, or cancel abandoned checkout orders.</p>
    <div class="action-bar">
        <a class="button secondary" href="mailto:{{ $order['email'] ?? '' }}">Email Customer</a>
        <a class="button secondary" href="tel:{{ $order['phone'] ?? '' }}">Call Customer</a>
    </div>
</section>
@endsection
