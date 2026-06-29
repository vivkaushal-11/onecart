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
            <label>Name <input name="name" type="text" value="Vivaan Kaushal" required></label>
            <label>Email <input name="email" type="email" value="vivaan@example.com" required></label>
            <label>Phone <input name="phone" type="tel" value="+91 98765 43210" required></label>
            <label>Delivery address <textarea name="address" rows="4" required>House 21, Sector 10, New Delhi</textarea></label>
            <label>Payment method
                <select name="payment_method" required>
                    <option>Manual Demo Payment</option>
                    <option>Card</option>
                    <option>UPI</option>
                    <option>Cash on Delivery</option>
                </select>
            </label>
            <button class="button primary" type="submit">Pay Now</button>
            <p class="form-note">When you click Pay Now, OneCart creates the order first with Payment Pending status.</p>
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
