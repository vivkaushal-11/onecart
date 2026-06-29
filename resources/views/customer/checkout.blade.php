@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Order before payment</span>
            <h1>Checkout</h1>
        </div>
        <a class="button secondary" href="{{ route('customer.cart') }}">Back to Cart</a>
    </div>

    <div class="checkout-layout">
        <form class="editor-panel checkout-form" method="POST" action="{{ route('customer.checkout.pay') }}">
            @csrf
            <h2>Delivery Details</h2>
            <label>Name <input name="name" type="text" value="{{ old('name') }}" required></label>
            <label>Email <input name="email" type="email" value="{{ old('email') }}" required></label>
            <label>Phone <input name="phone" type="tel" value="{{ old('phone') }}" required></label>
            <label>Shipping address <textarea name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea></label>
            <label>Billing address <textarea name="billing_address" rows="4">{{ old('billing_address') }}</textarea></label>
            <label>Payment method
                <select name="payment_method" required>
                    <option value="Manual Demo Payment" @selected(old('payment_method') === 'Manual Demo Payment')>Manual Demo Payment</option>
                    <option value="Card" @selected(old('payment_method') === 'Card')>Card</option>
                    <option value="UPI" @selected(old('payment_method') === 'UPI')>UPI</option>
                    <option value="Cash on Delivery" @selected(old('payment_method') === 'Cash on Delivery')>Cash on Delivery</option>
                </select>
            </label>
            <label>Order notes <textarea name="order_notes" rows="3">{{ old('order_notes') }}</textarea></label>
            <button class="button primary" type="submit">Place Order</button>
            <p class="form-note">When you place the order, OneCart saves a pending payment order before any payment step begins.</p>
        </form>

        <aside class="checkout-summary">
            <h2>Order Summary</h2>
            @foreach ($items as $item)
                <p><span>{{ $item['name'] }} x {{ $item['quantity'] }}</span><strong>${{ number_format($item['line_total'], 0) }}</strong></p>
            @endforeach
            <p><span>Delivery</span><strong>${{ number_format($deliveryCharge, 0) }}</strong></p>
            <p class="summary-total"><span>Total</span><strong>${{ number_format($total, 0) }}</strong></p>
        </aside>
    </div>
</section>
@endsection
