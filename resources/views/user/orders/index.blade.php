@extends('layouts.app')

@section('content')
<style>
    /* ========== ANIMATIONS ========== */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes slideRight {
        from {
            transform: translateX(-10px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* ========== CONTAINER ========== */
    .orders-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 15px;
        animation: slideInDown 0.6s ease-out;
    }

    /* ========== HEADER SECTION ========== */
    .orders-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 40px;
        padding: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.25);
        animation: slideInDown 0.7s ease-out;
        color: white;
    }

    .orders-header-content {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .orders-header-icon {
        font-size: 48px;
        animation: float 3s ease-in-out infinite;
    }

    .orders-header h2 {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        letter-spacing: -0.5px;
        color: white;
    }

    .orders-header-subtitle {
        font-size: 14px;
        opacity: 0.95;
        margin-top: 5px;
        font-weight: 500;
    }

    .orders-count {
        background: rgba(255, 255, 255, 0.2);
        padding: 12px 24px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        font-weight: 600;
        font-size: 15px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* ========== NO ORDERS STATE ========== */
    .no-orders {
        text-align: center;
        padding: 80px 40px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        animation: fadeInScale 0.6s ease-out;
        border: 2px dashed #e5e7eb;
        transition: all 0.3s ease;
    }

    .no-orders:hover {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
    }

    .no-orders-icon {
        font-size: 80px;
        margin-bottom: 25px;
        opacity: 0.7;
        animation: float 3s ease-in-out infinite;
    }

    .no-orders p {
        font-size: 18px;
        color: #6b7280;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .no-orders-subtext {
        font-size: 14px;
        color: #9ca3af;
        margin-bottom: 30px;
        font-weight: 400;
    }

    .no-orders a {
        display: inline-block;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 14px 36px;
        border-radius: 30px;
        text-decoration: none;
        margin-top: 15px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        letter-spacing: 0.5px;
        font-size: 15px;
    }

    .no-orders a:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        text-decoration: none;
    }

    /* ========== ORDER CARD ========== */
    .order-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 28px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #e5e7eb;
        position: relative;
        animation: slideInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .order-card:nth-child(1) { animation-delay: 0.1s; }
    .order-card:nth-child(2) { animation-delay: 0.2s; }
    .order-card:nth-child(3) { animation-delay: 0.3s; }
    .order-card:nth-child(4) { animation-delay: 0.4s; }
    .order-card:nth-child(n+5) { animation-delay: 0.5s; }

    .order-card:hover {
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.22);
        transform: translateY(-8px);
        border-color: #667eea;
    }

    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }

    /* ========== ORDER HEADER ========== */
    .order-header {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        padding: 24px;
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.5fr;
        gap: 20px;
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        align-items: center;
    }

    .order-card:hover .order-header {
        background: linear-gradient(135deg, #f0f1f7 0%, #e8eaf6 100%);
    }

    .order-info {
        animation: slideInUp 0.7s ease-out;
    }

    .order-id {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }

    .order-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .order-meta-item {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .order-status-section {
        display: flex;
        flex-direction: column;
        gap: 12px;
        animation: slideInUp 0.8s ease-out;
        align-items: flex-start;
    }

    .order-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    /* ========== STATUS BADGE ========== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        animation: fadeInScale 0.6s ease-out;
        border: none;
    }

    .status-badge:hover {
        transform: scale(1.05);
    }

    .status-pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        box-shadow: 0 4px 12px rgba(250, 204, 21, 0.25);
    }

    .status-pending:hover {
        box-shadow: 0 6px 16px rgba(250, 204, 21, 0.35);
    }

    .status-cancelled {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #7f1d1d;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
    }

    .status-cancelled:hover {
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
    }

    .status-confirmed {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }

    .status-confirmed:hover {
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
    }

    .status-completed {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .status-completed:hover {
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
    }

    .status-shipped {
        background: linear-gradient(135deg, #bfdbfe, #8dd4f7);
        color: #0c4a6e;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.25);
    }

    .status-shipped:hover {
        box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35);
    }

    .status-delivered {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .status-delivered:hover {
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
    }

    /* ========== ACTION BUTTONS ========== */
    .btn-action {
        padding: 10px 18px;
        border: none;
        border-radius: 20px;
        font-weight: 600;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        letter-spacing: 0.3px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-cancel {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #dc2626, #ef4444);
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(239, 68, 68, 0.4);
        text-decoration: none;
        color: white;
    }

    .btn-view {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #5568d3, #6a3a8f);
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.4);
        text-decoration: none;
        color: white;
    }

    /* ========== ORDER BODY ========== */
    .order-body {
        padding: 28px;
        animation: slideInUp 0.8s ease-out;
    }

    .order-items {
        margin-bottom: 28px;
    }

    .order-items-label {
        font-size: 13px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
        display: block;
    }

    /* ========== ORDER ITEM ========== */
    .order-item {
        display: flex;
        gap: 16px;
        padding: 16px;
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        border-radius: 14px;
        margin-bottom: 12px;
        align-items: flex-start;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        animation: slideInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .order-item:nth-child(1) { animation-delay: 0.1s; }
    .order-item:nth-child(2) { animation-delay: 0.2s; }
    .order-item:nth-child(3) { animation-delay: 0.3s; }
    .order-item:nth-child(n+4) { animation-delay: 0.4s; }

    .order-item:hover {
        background: linear-gradient(135deg, #f0f1f7, #e8eaf6);
        border-color: #667eea;
        transform: translateX(6px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.15);
    }

    .order-item-image {
        width: 90px;
        height: 90px;
        border-radius: 12px;
        background: #e5e7eb;
        object-fit: cover;
        flex-shrink: 0;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border: 2px solid #e5e7eb;
    }

    .order-item:hover .order-item-image {
        transform: scale(1.08) rotate(2deg);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.25);
        border-color: #667eea;
    }

    .order-item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
        line-height: 1.4;
    }

    .order-item:hover .item-name {
        color: #667eea;
    }

    .item-meta {
        font-size: 13px;
        color: #6b7280;
        display: flex;
        gap: 20px;
        font-weight: 500;
        flex-wrap: wrap;
    }

    .item-price {
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 16px;
        transition: all 0.3s ease;
        min-width: 100px;
        text-align: right;
    }

    .order-item:hover .item-price {
        transform: scale(1.1);
    }

    /* ========== ORDER SUMMARY ========== */
    .order-footer {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        border-top: 2px solid #e5e7eb;
        padding-top: 24px;
    }

    .order-summary {
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        border-radius: 14px;
        padding: 20px;
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
        animation: fadeInScale 0.7s ease-out;
    }

    .order-card:hover .order-summary {
        border-color: #667eea;
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.12);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 14px;
        font-size: 14px;
        animation: slideRight 0.6s ease-out;
    }

    .summary-label {
        color: #6b7280;
        font-weight: 600;
        letter-spacing: 0.2px;
    }

    .summary-value {
        color: #1f2937;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .summary-row:hover .summary-value {
        color: #667eea;
    }

    .coupon-badge {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
        margin-left: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        animation: float 2s ease-in-out infinite;
        animation-delay: 0.5s;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .coupon-badge:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
    }

    .discount-row {
        color: #10b981;
        border-top: 2px dashed #e5e7eb;
        padding-top: 14px;
        margin-top: 14px;
        transition: all 0.3s ease;
    }

    .discount-row .summary-value {
        color: #10b981;
        font-size: 15px;
    }

    .total-row {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 18px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        margin-top: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.35);
        align-items: center;
    }

    .order-card:hover .total-row {
        box-shadow: 0 12px 28px rgba(102, 126, 234, 0.45);
        transform: translateY(-2px);
    }

    .total-row .summary-label {
        color: white;
        font-size: 15px;
        letter-spacing: 0.4px;
        font-weight: 700;
    }

    .total-row .summary-value {
        color: white;
        font-size: 22px;
        letter-spacing: 0.5px;
    }

    /* ========== ALERTS ========== */
    .alert {
        padding: 18px 24px;
        border-radius: 14px;
        margin-bottom: 28px;
        border-left: 5px solid;
        animation: slideInDown 0.5s ease-out;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border-color: #10b981;
    }

    .alert-info {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border-color: #3b82f6;
    }

    .alert-error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #7f1d1d;
        border-color: #ef4444;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
        .order-header {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .order-actions {
            justify-content: flex-start;
        }

        .order-footer {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .orders-header {
            flex-direction: column;
            text-align: center;
            padding: 24px;
            gap: 16px;
        }

        .orders-header-content {
            flex-direction: column;
        }

        .orders-header h2 {
            font-size: 26px;
        }

        .orders-count {
            align-self: center;
        }

        .order-header {
            padding: 18px;
        }

        .order-body {
            padding: 18px;
        }

        .order-item {
            flex-direction: column;
            gap: 12px;
        }

        .order-item-image {
            width: 100%;
            height: 180px;
        }

        .item-meta {
            flex-wrap: wrap;
        }

        .summary-row {
            flex-direction: column;
            gap: 6px;
        }

        .order-summary {
            padding: 16px;
        }

        .total-row {
            padding: 16px;
            flex-direction: column;
            text-align: right;
        }

        .btn-cancel,
        .btn-view {
            width: 100%;
            justify-content: center;
        }

        .no-orders {
            padding: 60px 30px;
        }

        .no-orders-icon {
            font-size: 64px;
        }

        .no-orders p {
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .orders-container {
            margin: 20px auto;
            padding: 0 12px;
        }

        .orders-header {
            padding: 20px;
        }

        .orders-header h2 {
            font-size: 22px;
        }

        .orders-header-icon {
            font-size: 40px;
        }

        .order-id {
            font-size: 16px;
        }

        .order-status-section {
            width: 100%;
        }

        .order-meta {
            font-size: 12px;
            gap: 12px;
        }

        .order-body {
            padding: 14px;
        }

        .order-item {
            padding: 12px;
        }

        .order-item-image {
            height: 140px;
        }

        .item-name {
            font-size: 14px;
        }

        .item-meta {
            font-size: 12px;
            gap: 12px;
        }

        .summary-row {
            font-size: 12px;
        }

        .total-row {
            gap: 12px;
        }

        .total-row .summary-value {
            font-size: 18px;
        }

        .no-orders {
            padding: 40px 20px;
        }

        .no-orders-icon {
            font-size: 56px;
        }

        .order-footer {
            gap: 16px;
        }
    }
</style>

<div class="orders-container">
    <!-- Header Section -->
    <div class="orders-header">
        <div class="orders-header-content">
            <div class="orders-header-icon">📦</div>
            <div>
                <h2>My Orders</h2>
                <p class="orders-header-subtitle">Track and manage all your orders in one place</p>
            </div>
        </div>
        <div class="orders-count">
            Total Orders: <strong>{{ $orders->count() }}</strong>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    <!-- No Orders State -->
    @if($orders->isEmpty())
        <div class="no-orders">
            <div class="no-orders-icon">📭</div>
            <p>You haven't placed any orders yet</p>
            <p class="no-orders-subtext">Start shopping to explore our collection of beauty products</p>
            <a href="{{ route('products.index') }}">Continue Shopping</a>
        </div>
    @else
        <!-- Orders List -->
        @foreach($orders as $order)
            <div class="order-card">
                <!-- Order Header -->
                <div class="order-header">
                    <!-- Order Info -->
                    <div class="order-info">
                        <div class="order-id">Order #{{ $order->id }}</div>
                        <div class="order-meta">
                            <div class="order-meta-item">📅 {{ $order->created_at->format('d M Y') }}</div>
                            <div class="order-meta-item">🕐 {{ $order->created_at->format('h:i A') }}</div>
                            <div class="order-meta-item">📦 {{ $order->items->count() }} item(s)</div>
                        </div>
                    </div>

                    <!-- Order Status -->
                    <div class="order-status-section">
                        <span class="status-badge status-{{ $order->order_status }}">
                            @if($order->order_status == 'pending')
                                ⏳ Pending
                            @elseif($order->order_status == 'shipped')
                                📦 Shipped
                            @elseif($order->order_status == 'delivered')
                                ✓✓ Delivered
                            @elseif($order->order_status == 'cancelled')
                                ✗ Cancelled
                            @else
                                {{ ucfirst($order->order_status) }}
                            @endif
                        </span>
                    </div>

                    <!-- Order Actions -->
                    <div class="order-actions">
                        @if($order->order_status == 'pending')
                            <form action="{{ route('order.cancel', $order->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-cancel" onclick="return confirm('Are you sure you want to cancel this order?')">
                                    ✗ Cancel
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Order Body -->
                <div class="order-body">
                    <!-- Order Items -->
                    <span class="order-items-label">Order Items</span>
                    <div class="order-items">
                        @foreach($order->items as $item)
                            <div class="order-item">
                                @if($item->product && $item->product->images->first())
                                    <img src="{{ asset('uploads/products/' . $item->product->images->first()->image) }}" class="order-item-image" alt="{{ $item->product->name }}">
                                @else
                                    <div class="order-item-image"></div>
                                @endif

                                <div class="order-item-details">
                                    <div class="item-name">{{ $item->product->name ?? 'Product Deleted' }}</div>
                                    <div class="item-meta">
                                        <span>Qty: <strong>{{ $item->quantity }}</strong></span>
                                        <span>Price: <strong>₹{{ number_format($item->price, 2) }}</strong></span>
                                    </div>
                                </div>

                                <div class="item-price">
                                    ₹{{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Footer (Summary) -->
                    <div class="order-footer">
                        <!-- Summary Details -->
                        <div class="order-summary">
                            <div class="summary-row">
                                <span class="summary-label">Subtotal:</span>
                                <span class="summary-value">₹{{ number_format($order->total_amount + $order->discount_amount, 2) }}</span>
                            </div>

                            @if($order->discount_amount > 0)
                                <div class="summary-row discount-row">
                                    <span class="summary-label">
                                        Discount 
                                        @if($order->coupon_code)
                                            <span class="coupon-badge">{{ $order->coupon_code }}</span>
                                        @endif
                                    </span>
                                    <span class="summary-value">-₹{{ number_format($order->discount_amount, 2) }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Total Section -->
                        <div>
                            <div class="total-row">
                                <span class="summary-label">Total:</span>
                                <span class="summary-value">₹{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection