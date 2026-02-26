@extends('layouts.app')

@section('content')
<style>
    .cart-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 15px;
    }

    .cart-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #667eea;
    }

    .cart-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .cart-content {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 30px;
    }

    .cart-items {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    }

    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .empty-cart-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table thead {
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }

    .cart-table th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        color: #6b7280;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .cart-table td {
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cart-item-image {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        background: #f3f4f6;
    }

    .cart-item-name {
        font-weight: 600;
        color: #1f2937;
    }

    .price {
        font-weight: 600;
        color: #667eea;
    }

    .qty-input {
        width: 70px;
        padding: 8px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        font-weight: 600;
        text-align: center;
    }

    .qty-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-remove {
        background: #ef4444;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 12px;
    }

    .btn-remove:hover {
        background: #dc2626;
    }

    .cart-actions-top {
        display: flex;
        justify-content: space-between;
        padding: 16px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .btn-update {
        background: #3b82f6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-update:hover {
        background: #2563eb;
    }

    /* Coupon Section */
    .coupon-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        position: sticky;
        top: 20px;
    }

    .coupon-section h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .coupon-form {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }

    .coupon-input {
        flex: 1;
        padding: 12px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    .coupon-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-apply {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .applied-coupon {
        background: #d1fae5;
        border: 2px solid #10b981;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .applied-coupon-code {
        font-weight: 700;
        color: #065f46;
        font-family: 'Courier New', monospace;
    }

    .btn-remove-coupon {
        background: transparent;
        color: #065f46;
        border: none;
        cursor: pointer;
        font-weight: 600;
        text-decoration: underline;
        padding: 0;
        font-size: 12px;
    }

    .btn-remove-coupon:hover {
        color: #dc2626;
    }

    .price-section {
        border-top: 2px solid #e5e7eb;
        padding-top: 20px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
    }

    .price-row-label {
        color: #6b7280;
        font-weight: 500;
    }

    .price-row-value {
        color: #1f2937;
        font-weight: 600;
    }

    .discount-row {
        color: #10b981;
    }

    .discount-row .price-row-value {
        color: #10b981;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px;
        margin-top: 15px;
    }

    .total-row-label {
        color: white;
        font-size: 16px;
        font-weight: 700;
    }

    .total-row-value {
        color: white;
        font-size: 20px;
        font-weight: 700;
    }

    .btn-checkout {
        width: 100%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 14px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-checkout:disabled {
        background: #9ca3af;
        cursor: not-allowed;
        transform: none;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }

    .alert-error {
        background: #fee2e2;
        color: #7f1d1d;
        border-color: #ef4444;
    }

    @media (max-width: 768px) {
        .cart-content {
            grid-template-columns: 1fr;
        }

        .coupon-section {
            position: static;
        }

        .coupon-form {
            flex-direction: column;
        }

        .cart-table {
            font-size: 12px;
        }

        .cart-table th,
        .cart-table td {
            padding: 10px;
        }
    }
</style>

<div class="cart-container">
    <div class="cart-header">
        <h2>🛒 Your Cart</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    @if(empty($cart) || count($cart) == 0)
        <div class="cart-items">
            <div class="empty-cart">
                <div class="empty-cart-icon">🛍️</div>
                <p style="font-size: 18px; margin-bottom: 10px;">Your cart is empty</p>
                <p style="font-size: 14px;">Start shopping to add items</p>
                <a href="{{ route('products.index') }}" class="btn-checkout" style="display: inline-block; text-decoration: none; margin-top: 20px;">Continue Shopping</a>
            </div>
        </div>
    @else
        <div class="cart-content">
            <div class="cart-items">
                <div class="cart-actions-top">
                    <form action="{{ route('cart.update') }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn-update">Update Cart</button>
                    </form>
                </div>

                <form action="{{ route('cart.update') }}" method="POST">
                    @csrf
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $item)
                            <tr>
                                <td>
                                    <div class="cart-item">
                                        @if($item['image'])
                                            <img src="{{ asset('uploads/products/'.$item['image']) }}" class="cart-item-image">
                                        @else
                                            <div class="cart-item-image"></div>
                                        @endif
                                        <div class="cart-item-name">{{ $item['name'] }}</div>
                                    </div>
                                </td>
                                <td><span class="price">₹{{ number_format($item['price'],2) }}</span></td>
                                <td>
                                    <input type="number" name="quantities[{{ $item['id'] }}]" value="{{ $item['quantity'] }}" min="0" class="qty-input">
                                </td>
                                <td class="price">₹{{ number_format($item['price'] * $item['quantity'],2) }}</td>
                                <td>
                                    <form action="{{ route('cart.remove') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                        <button type="submit" class="btn-remove">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </form>
            </div>

            <!-- Coupon & Price Section -->
            <div class="coupon-section">
                <!-- Coupon Input -->
                @if(!$appliedCoupon)
                <h3>🎟️ Apply Coupon</h3>
                
                <form action="{{ route('cart.apply_coupon') }}" method="POST" class="coupon-form">
                    @csrf
                    <input type="text" 
                           name="coupon_code" 
                           class="coupon-input" 
                           placeholder="Enter coupon code"
                           required>
                    <button type="submit" class="btn-apply">Apply</button>
                </form>
                @else
                <h3>🎟️ Applied Coupon</h3>
                
                <div class="applied-coupon">
                    <span class="applied-coupon-code">{{ $appliedCoupon['code'] }}</span>
                    <form action="{{ route('cart.remove_coupon') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-remove-coupon">Remove</button>
                    </form>
                </div>
                @endif

                <!-- Price Summary -->
                <div class="price-section">
                    <div class="price-row">
                        <span class="price-row-label">Subtotal</span>
                        <span class="price-row-value">₹{{ number_format($total, 2) }}</span>
                    </div>

                    @if($appliedCoupon && $discount > 0)
                    <div class="price-row discount-row">
                        <span class="price-row-label">
                            Discount ({{ $appliedCoupon['type'] == 'percent' ? $appliedCoupon['value'] . '%' : '₹' . $appliedCoupon['value'] }})
                        </span>
                        <span class="price-row-value">-₹{{ number_format($discount, 2) }}</span>
                    </div>
                    @endif

                    <div class="total-row">
                        <span class="total-row-label">Total</span>
                        <span class="total-row-value">₹{{ number_format($total - ($discount ?? 0), 2) }}</span>
                    </div>
                </div>

                <!-- Checkout Button -->
                @if(auth()->check())
                    <form action="{{ route('order.place') }}" method="POST">
                        @csrf
                        <input type="hidden" name="coupon_code" value="{{ $appliedCoupon['code'] ?? '' }}">
                        <button type="submit" class="btn-checkout">Proceed to Checkout</button>
                    </form>
                @else
                    <div style="background: #fee2e2; border: 2px solid #ef4444; border-radius: 8px; padding: 15px; text-align: center; margin-top: 20px;">
                        <p style="color: #7f1d1d; margin: 0 0 10px 0;">Please login to place order</p>
                        <a href="{{ route('login') }}" class="btn-checkout" style="display: inline-block; text-decoration: none;">Login Now</a>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
