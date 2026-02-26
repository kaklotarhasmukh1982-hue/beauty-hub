@extends('admin.layout')

@section('content')

<style>
    /* ========== ADMIN DASHBOARD STYLES ========== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .admin-container {
        padding: 30px 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dashboard-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        letter-spacing: -0.5px;
    }

    /* ========== KPI CARDS ========== */
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .kpi-card {
        background: white;
        padding: 28px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 5px solid #667eea;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
        position: relative;
        overflow: hidden;
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: -50px;
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.05));
        border-radius: 50%;
    }

    .kpi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }

    .kpi-card.primary {
        border-left-color: #667eea;
    }

    .kpi-card.success {
        border-left-color: #10b981;
    }

    .kpi-card.warning {
        border-left-color: #f59e0b;
    }

    .kpi-card.danger {
        border-left-color: #ef4444;
    }

    .kpi-content {
        position: relative;
        z-index: 1;
    }

    .kpi-label {
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .kpi-value {
        font-size: 32px;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 8px;
        line-height: 1;
    }

    .kpi-subtext {
        font-size: 13px;
        color: #9ca3af;
    }

    /* ========== CHARTS SECTION ========== */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .chart-card {
        background: white;
        padding: 28px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-top: 4px solid #667eea;
    }

    .chart-card h5 {
        font-size: 18px;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-canvas {
        height: 350px;
        position: relative;
    }

    /* ========== TABLES SECTION ========== */
    .table-card {
        background: white;
        padding: 28px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
        border-top: 4px solid #667eea;
    }

    .table-card h5 {
        font-size: 18px;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 24px;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table thead th {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        padding: 16px;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border-bottom: 2px solid #e5e7eb;
    }

    .custom-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s;
    }

    .custom-table tbody tr:hover {
        background: #f9fafb;
    }

    .custom-table tbody td {
        padding: 16px;
        font-size: 14px;
        color: #4b5563;
    }

    .product-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .product-name {
        font-weight: 700;
        color: #1f2937;
    }

    .product-id {
        font-size: 12px;
        color: #9ca3af;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge-critical {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }

    .badge-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }

    .badge-pending {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }

    .badge-shipped {
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
    }

    .badge-delivered {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
    }

    .badge-cancelled {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }

    .stock-count {
        font-weight: 900;
        color: #1f2937;
        font-size: 16px;
    }

    .stock-label {
        font-size: 12px;
        color: #9ca3af;
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #d1d5db;
    }

    .empty-icon {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    .empty-text {
        font-size: 16px;
        font-weight: 600;
        color: #9ca3af;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .kpi-row {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .dashboard-header h1 {
            font-size: 24px;
        }

        .kpi-row {
            grid-template-columns: 1fr;
        }

        .kpi-value {
            font-size: 24px;
        }

        .chart-canvas {
            height: 250px;
        }
    }
</style>

<div class="admin-container">
    <!-- Header -->
    <div class="dashboard-header">
        <h1>📊 Admin Dashboard</h1>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-row">
        <div class="kpi-card primary">
            <div class="kpi-content">
                <div class="kpi-label">💰 Total Users</div>
                <div class="kpi-value">{{ $totalUsers }}</div>
                <div class="kpi-subtext">Active customers</div>
            </div>
        </div>

        <div class="kpi-card success">
            <div class="kpi-content">
                <div class="kpi-label">🛍️ Total Products</div>
                <div class="kpi-value">{{ $totalProducts }}</div>
                <div class="kpi-subtext">In inventory</div>
            </div>
        </div>

        <div class="kpi-card warning">
            <div class="kpi-content">
                <div class="kpi-label">📦 Total Orders</div>
                <div class="kpi-value">{{ $totalOrders }}</div>
                <div class="kpi-subtext">All time</div>
            </div>
        </div>

        <div class="kpi-card danger">
            <div class="kpi-content">
                <div class="kpi-label">💵 Today Sales</div>
                <div class="kpi-value">₹{{ number_format($todaySales, 0) }}</div>
                <div class="kpi-subtext">Today earnings</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="charts-grid">
        <div class="chart-card">
            <h5>📈 Revenue Graph</h5>
            <div class="chart-canvas">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h5>📊 Order Status Distribution</h5>
            <div class="chart-canvas">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Low Stock Products Table -->
    <div class="table-card">
        <h5>⚠️ Low Stock Products</h5>
        @if($lowStock->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStock as $product)
                        <tr>
                            <td>
                                <div class="product-info">
                                    <span class="product-name">{{ $product->name }}</span>
                                    <span class="product-id">ID: #{{ $product->id }}</span>
                                </div>
                            </td>
                            <td>
                                <span style="background: rgba(102, 126, 234, 0.1); color: #667eea; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; display: inline-block;">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <div class="stock-count">{{ $product->stock }}</div>
                                    <div class="stock-label">units</div>
                                </div>
                            </td>
                            <td>
                                @if($product->stock <= 5)
                                    <span class="badge badge-critical">🔴 Critical</span>
                                @elseif($product->stock <= 15)
                                    <span class="badge badge-warning">🟡 Low</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">✅</div>
                <div class="empty-text">All products are well stocked!</div>
            </div>
        @endif
    </div>

    <!-- Recent Orders Table -->
    <div class="table-card">
        <h5>📋 Recent Orders</h5>
        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->user->name ?? 'Unknown' }}</td>
                            <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                            <td>
                                @if($order->order_status == 'pending')
                                    <span class="badge badge-pending">⏳ Pending</span>
                                @elseif($order->order_status == 'shipped')
                                    <span class="badge badge-shipped">📦 Shipped</span>
                                @elseif($order->order_status == 'delivered')
                                    <span class="badge badge-delivered">✓ Delivered</span>
                                @elseif($order->order_status == 'cancelled')
                                    <span class="badge badge-cancelled">✕ Cancelled</span>
                                @else
                                    <span class="badge badge-pending">{{ ucfirst($order->order_status) }}</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <div class="empty-text">No orders yet</div>
            </div>
        @endif
    </div>

    <!-- Coupons Table -->
    <div class="table-card">
        <h5>🎟️ Active Coupons</h5>
        @if($coupons->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Coupon Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Min Amount</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                        @php
                            $isExpired = strtotime($coupon->expiry_date) < time();
                            $isActive = $coupon->status == 1 && !$isExpired;
                        @endphp
                        <tr style="{{ !$isActive ? 'opacity: 0.6;' : '' }}">
                            <td><strong style="color: #667eea;">{{ $coupon->code }}</strong></td>
                            <td>
                                @if($coupon->type == 'percent')
                                    <span class="badge" style="background: rgba(102, 126, 234, 0.1); color: #667eea;">📊 Percentage</span>
                                @elseif($coupon->type == 'percentage')
                                    <span class="badge" style="background: rgba(102, 126, 234, 0.1); color: #667eea;">📊 Percentage</span>
                                @else
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #059669;">💰 Fixed</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->type == 'percent')
                                    <strong>{{ $coupon->value }}%</strong>
                                @elseif($coupon->type == 'percentage')
                                    <strong>{{ $coupon->value }}%</strong>
                                @else
                                    <strong>₹{{ number_format($coupon->value, 2) }}</strong>
                                @endif
                            </td>
                            <td>₹{{ number_format($coupon->min_amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('d M Y') }}</td>
                            <td>
                                @if($isExpired)
                                    <span class="badge badge-cancelled">⏰ Expired</span>
                                @elseif($isActive)
                                    <span class="badge badge-delivered">✓ Active</span>
                                @else
                                    <span class="badge badge-warning">⚠️ Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">🎟️</div>
                <div class="empty-text">No coupons yet</div>
            </div>
        @endif
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart');
    const statusCtx = document.getElementById('statusChart');
    
    // Revenue Chart
    if(ctx) {
        const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const salesData = {!! json_encode(array_values($monthlySales->toArray())) !!};

        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 350);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
        gradient.addColorStop(0.5, 'rgba(102, 126, 234, 0.1)');
        gradient.addColorStop(1, 'rgba(102, 126, 234, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Monthly Revenue (₹)',
                    data: salesData,
                    borderColor: '#667eea',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.5,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointShadowOffsetX: 0,
                    pointShadowOffsetY: 3,
                    pointShadowBlur: 12,
                    pointShadowColor: 'rgba(102, 126, 234, 0.3)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: { size: 13, weight: '700' },
                            color: '#374151',
                            padding: 16
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(102, 126, 234, 0.95)',
                        padding: 12,
                        titleFont: { size: 14, weight: '900' },
                        bodyFont: { size: 13, weight: '700' },
                        borderColor: '#667eea',
                        borderWidth: 2
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6b7280',
                            font: { weight: '700' },
                            callback: function(value) {
                                if(value >= 1000) {
                                    return '₹' + (value / 1000).toFixed(1) + 'K';
                                }
                                return '₹' + value;
                            }
                        },
                        grid: {
                            color: 'rgba(102, 126, 234, 0.05)',
                            borderColor: 'rgba(102, 126, 234, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6b7280',
                            font: { weight: '700' }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Order Status Distribution Chart
    if(statusCtx) {
        const statusData = {!! json_encode($orderStatusData) !!};
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['🔶 Pending', '📦 Shipped', '✓ Delivered', '✕ Cancelled'],
                datasets: [{
                    data: [
                        statusData.pending,
                        statusData.shipped,
                        statusData.delivered,
                        statusData.cancelled
                    ],
                    backgroundColor: [
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981',
                        '#ef4444'
                    ],
                    borderWidth: 2,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 13, weight: '700' },
                            color: '#374151',
                            padding: 16,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(102, 126, 234, 0.95)',
                        padding: 12,
                        titleFont: { size: 14, weight: '900' },
                        bodyFont: { size: 13, weight: '700' },
                        borderColor: '#667eea',
                        borderWidth: 2,
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' orders';
                            }
                        }
                    }
                }
            }
        });
    }
</script>

@endsection
