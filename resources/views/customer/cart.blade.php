@extends('layouts.customer')

@section('content')
<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Shopping bag</span>
            <h1>Your Cart</h1>
        </div>
        <a class="button secondary" href="{{ route('customer.products') }}">Add More Products</a>
    </div>

    @if (session('status'))
        <p class="flash-message">{{ session('status') }}</p>
    @endif

    @if ($items === [])
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Add products from the OneCart catalog before checkout.</p>
            <a class="button primary" href="{{ route('customer.products') }}">Browse Products</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['price'] }}</td>
                                <td>
                                    <form method="POST" action="{{ route('customer.cart.update', $item['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" min="1" max="99" value="{{ $item['quantity'] }}" aria-label="Quantity for {{ $item['name'] }}">
                                        <button class="button secondary" type="submit">Update</button>
                                    </form>
                                </td>
                                <td>${{ number_format($item['line_total'], 0) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('customer.cart.remove', $item['id']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button secondary" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <aside class="checkout-summary">
                <h2>Cart Summary</h2>
                <p><span>Subtotal</span><strong>${{ number_format($subtotal, 0) }}</strong></p>
                <p><span>Delivery</span><strong>${{ number_format($deliveryCharge, 0) }}</strong></p>
                <p class="summary-total"><span>Total</span><strong>${{ number_format($total, 0) }}</strong></p>
                <a class="button primary" href="{{ route('customer.checkout') }}">Checkout</a>
                <form method="POST" action="{{ route('customer.cart.clear') }}">
                    @csrf
                    <button class="button secondary" type="submit">Clear Cart</button>
                </form>
            </aside>
        </div>
    @endif
</section>
@endsection
