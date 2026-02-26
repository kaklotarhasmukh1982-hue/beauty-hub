@extends('layouts.app')

@section('content')
<style>
    /* ========== ANIMATIONS ========== */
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

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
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
            transform: translateY(-8px);
        }
    }

    @keyframes countUp {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes glow {
        0%, 100% {
            box-shadow: 0 8px 20px rgba(249, 168, 212, 0.15);
        }
        50% {
            box-shadow: 0 12px 30px rgba(249, 168, 212, 0.3);
        }
    }

    /* ========== DASHBOARD CONTAINER ========== */
    .dashboard-container {
        max-width: 1400px;
        margin: 40px auto;
        padding: 0 20px;
        animation: slideInDown 0.6s ease-out;
    }

    /* ========== WELCOME HEADER ========== */
    .welcome-header {
        background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 50%, #f48fb1 100%);
        border-radius: 32px;
        padding: 70px;
        margin-bottom: 50px;
        color: #2d1b2e;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(236, 64, 122, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.5);
        animation: slideInDown 0.7s ease-out;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .welcome-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
        z-index: 0;
    }

    .welcome-header::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        animation: float 10s ease-in-out infinite;
        animation-delay: 1s;
        z-index: 0;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
    }

    .welcome-icon {
        font-size: 56px;
        margin-bottom: 20px;
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }

    .welcome-header h1 {
        font-size: 48px;
        font-weight: 900;
        margin: 0 0 16px 0;
        letter-spacing: -1.2px;
        line-height: 1.1;
        background: linear-gradient(135deg, #b71c5c, #8a0e47);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .welcome-header p {
        font-size: 17px;
        opacity: 0.9;
        margin: 0;
        font-weight: 600;
        letter-spacing: 0.3px;
        color: #5a3a5c;
    }

    .welcome-meta {
        position: relative;
        z-index: 2;
    }

    .welcome-stat {
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(25px);
        padding: 28px;
        border-radius: 20px;
        margin-bottom: 18px;
        border: 1.5px solid rgba(255, 255, 255, 0.5);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 32px rgba(139, 69, 19, 0.1), inset 0 1px 2px rgba(255, 255, 255, 0.4);
    }

    .welcome-stat:hover {
        background: rgba(255, 255, 255, 0.28);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12), inset 0 1px 2px rgba(255, 255, 255, 0.4);
        transform: translateX(10px);
    }

    .welcome-stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        opacity: 0.85;
        font-weight: 800;
        margin-bottom: 8px;
        color: #6a3d6b;
    }

    .welcome-stat-value {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.8px;
        color: #2d1b2e;
    }

    .welcome-stat-sub {
        font-size: 11px;
        opacity: 0.75;
        margin-top: 6px;
        font-weight: 500;
        color: #000000;
    }

    /* ========== STATS GRID ========== */
    .stats-section {
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 900;
        color: #2d1b2e;
        margin-bottom: 28px;
        letter-spacing: -0.4px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title-icon {
        font-size: 24px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 28px;
        animation: slideInUp 0.8s ease-out;
    }

    .stat-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 250, 252, 0.95) 100%);
        padding: 32px;
        border-radius: 24px;
        box-shadow: 0 12px 40px rgba(236, 72, 153, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid rgba(244, 114, 182, 0.15);
        position: relative;
        overflow: hidden;
        animation: fadeInScale 0.6s ease-out;
        animation-fill-mode: both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.15s; }
    .stat-card:nth-child(3) { animation-delay: 0.2s; }
    .stat-card:nth-child(4) { animation-delay: 0.25s; }
    .stat-card:nth-child(5) { animation-delay: 0.3s; }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #ec4899, #f472b6, #f8bbd0);
    }

    .stat-card:hover {
        transform: translateY(-16px);
        box-shadow: 0 32px 80px rgba(236, 72, 153, 0.22), 0 8px 16px rgba(0, 0, 0, 0.06);
        border-color: #f472b6;
    }

    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .stat-icon-box {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f9a8d415, #f472b615);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        animation: float 3s ease-in-out infinite;
    }

    .stat-label {
        font-size: 11px;
        color: #a85a8f;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 38px;
        font-weight: 900;
        color: #2d1b2e;
        background: linear-gradient(135deg, #ec4899, #f472b6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.8px;
    }

    .stat-change {
        font-size: 12px;
        color: #d63384;
        font-weight: 700;
        margin-top: 8px;
        letter-spacing: 0.4px;
    }

    .stat-details {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 2px solid #f5f5f5;
    }

    .stat-detail-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
    }

    .stat-detail-label {
        color: #7a5f81;
        font-weight: 600;
        font-size: 13px;
    }

    .stat-detail-value {
        color: #2d1b2e;
        font-weight: 800;
        font-size: 14px;
    }

    .stat-progress {
        width: 100%;
        height: 7px;
        background: #f0f0f0;
        border-radius: 6px;
        overflow: hidden;
        margin-top: 8px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .stat-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #ec4899, #f472b6);
        border-radius: 6px;
        transition: width 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3);
    }

    .stat-meta {
        display: flex;
        gap: 12px;
        margin-top: 12px;
    }

    .stat-meta-item {
        flex: 1;
        background: #f9fafb;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        text-align: center;
    }

    .stat-meta-label {
        color: #000000;
        font-weight: 500;
        display: block;
        margin-bottom: 4px;
    }

    .stat-meta-value {
        color: #000000;
        font-weight: 700;
        font-size: 12px;
    }

    /* ========== ACTION CARDS GRID ========== */
    .actions-section {
        margin-bottom: 0;
    }

    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 28px;
        animation: slideInUp 0.8s ease-out;
    }

    /* ========== ACTION CARD ========== */
    .action-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 250, 252, 0.95) 100%);
        border-radius: 24px;
        padding: 36px;
        box-shadow: 0 12px 40px rgba(236, 72, 153, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid rgba(244, 114, 182, 0.15);
        position: relative;
        overflow: hidden;
        animation: slideInUp 0.6s ease-out;
        animation-fill-mode: both;
        display: flex;
        flex-direction: column;
    }
        position: relative;
        overflow: hidden;
        animation: slideInUp 0.6s ease-out;
        animation-fill-mode: both;
        display: flex;
        flex-direction: column;
    }

    .action-card:nth-child(1) { animation-delay: 0.1s; }
    .action-card:nth-child(2) { animation-delay: 0.15s; }
    .action-card:nth-child(3) { animation-delay: 0.2s; }
    .action-card:nth-child(4) { animation-delay: 0.25s; }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #ec4899, #f472b6, #f8bbd0);
    }

    .action-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, #f9a8d410, #f472b610);
        border-radius: 50%;
        transition: all 0.6s ease;
    }

    .action-card:hover::after {
        top: -30%;
        right: -30%;
    }

    .action-card:hover {
        transform: translateY(-16px);
        box-shadow: 0 32px 80px rgba(236, 72, 153, 0.22), 0 8px 16px rgba(0, 0, 0, 0.06);
        border-color: #f472b6;
    }

    .card-content {
        position: relative;
        z-index: 2;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .card-icon {
        font-size: 48px;
        margin-bottom: 16px;
        display: block;
        animation: float 3s ease-in-out infinite;
    }

    .action-card:hover .card-icon {
        animation: float 1.5s ease-in-out infinite;
        transform: scale(1.1);
    }

    .action-card h3 {
        font-size: 24px;
        font-weight: 900;
        color: #2d1b2e;
        margin: 0 0 12px 0;
        letter-spacing: -0.4px;
    }

    .action-card p {
        font-size: 15px;
        color: #7a5f81;
        margin: 0 0 24px 0;
        line-height: 1.7;
        font-weight: 500;
        flex: 1;
    }

    .action-card a,
    .action-card button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #ec4899, #f472b6);
        color: #ffffff !important;
        padding: 16px 32px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 800;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 28px rgba(236, 72, 153, 0.35);
        border: none;
        cursor: pointer;
        font-size: 14px;
        letter-spacing: 0.4px;
        width: 100%;
        text-align: center;
    }

    .action-card a:hover,
    .action-card button:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 40px rgba(236, 72, 153, 0.45);
        text-decoration: none;
        color: #ffffff;
    }

    .action-card a:active,
    .action-card button:active {
        transform: translateY(-1px);
    }

    .action-card form {
        width: 100%;
        margin: 0;
    }

    /* ========== COMING SOON CARD ========== */
    .coming-soon {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    }

    .coming-soon h3 {
        color: #000000;
    }

    .coming-soon p {
        color: #000000;
    }

    .coming-soon-badge {
        display: inline-block;
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: #78350f;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 12px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .coming-soon-badge::before {
        content: '⭐';
        font-size: 12px;
    }

    .coming-soon a,
    .coming-soon button {
        background: linear-gradient(135deg, #d1d5db, #c7cdd5) !important;
        cursor: not-allowed;
        opacity: 0.6;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
    }

    .coming-soon a:hover,
    .coming-soon button:hover {
        transform: none !important;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1) !important;
    }

    /* ========== RESPONSIVE DESIGN ========== */
    @media (max-width: 768px) {
        .dashboard-container {
            margin: 20px auto;
            padding: 0 12px;
        }

        .welcome-header {
            padding: 32px 24px;
            border-radius: 18px;
            margin-bottom: 32px;
        }

        .welcome-header h1 {
            font-size: 28px;
        }

        .welcome-icon {
            font-size: 44px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .stat-card {
            padding: 20px;
        }

        .stat-value {
            font-size: 24px;
        }

        .stat-details {
            margin-top: 12px;
            padding-top: 12px;
        }

        .stat-detail-item {
            font-size: 12px;
        }

        .stat-meta {
            gap: 8px;
        }

        .stat-meta-item {
            padding: 6px 10px;
            font-size: 10px;
        }

        .action-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .action-card {
            padding: 24px;
        }

        .card-icon {
            font-size: 40px;
        }

        .action-card h3 {
            font-size: 18px;
        }

        .section-title {
            font-size: 16px;
            margin-bottom: 18px;
        }
    }

    @media (max-width: 480px) {
        .welcome-header {
            padding: 24px 18px;
        }

        .welcome-header h1 {
            font-size: 24px;
        }

        .welcome-icon {
            font-size: 36px;
        }

        .welcome-meta {
            display: none;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-icon-box {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .stat-value {
            font-size: 22px;
        }

        .stat-label {
            font-size: 10px;
        }

        .stat-details {
            margin-top: 10px;
            padding-top: 10px;
        }

        .action-card {
            padding: 18px;
        }

        .card-icon {
            font-size: 32px;
        }

        .action-card h3 {
            font-size: 16px;
        }

        .action-card p {
            font-size: 13px;
            margin-bottom: 18px;
        }

        .action-card a,
        .action-card button {
            padding: 12px 20px;
            font-size: 13px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Header -->
    <div class="welcome-header">
        <div class="welcome-content">
            <div class="welcome-icon">💖</div>
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p>Your personalized beauty dashboard is ready to go</p>
        </div>
        <div class="welcome-meta">
            <div class="welcome-stat">
                <div class="welcome-stat-label">Account Status</div>
                <div class="welcome-stat-value">Active</div>
                <div class="welcome-stat-sub">✓ Email Verified</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-label">Member Since</div>
                <div class="welcome-stat-value">
                    @php
                        $joinedDate = Auth::user()->created_at;
                        $daysAsMember = $joinedDate->diffInDays(now());
                    @endphp
                    {{ $joinedDate->format('M Y') }}
                </div>
                <div class="welcome-stat-sub">
                    @if($daysAsMember >= 365)
                        ⭐ {{ floor($daysAsMember / 365) }} Year{{ floor($daysAsMember / 365) > 1 ? 's' : '' }} Member
                    @elseif($daysAsMember >= 30)
                        🌟 {{ floor($daysAsMember / 30) }} Month{{ floor($daysAsMember / 30) > 1 ? 's' : '' }} Member
                    @else
                        ✨ {{ $daysAsMember }} Day{{ $daysAsMember != 1 ? 's' : '' }} Member
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <h2 class="section-title">
            <span class="section-title-icon">📊</span>
            Your Performance
        </h2>
        <div class="stats-grid">
            <!-- Total Orders Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ Auth::user()->orders->count() }}</div>
                    </div>
                    <div class="stat-icon-box">📦</div>
                </div>
                <div class="stat-change">All time purchases</div>
                <div class="stat-details">
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">This Month</span>
                        <span class="stat-detail-value">{{ Auth::user()->orders->filter(function($order) { return $order->created_at->year === now()->year && $order->created_at->month === now()->month; })->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Completed Orders Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Completed</div>
                        <div class="stat-value">{{ Auth::user()->orders->filter(function($order) { return in_array(strtolower($order->order_status), ['delivered', 'shipped']); })->count() }}</div>
                    </div>
                    <div class="stat-icon-box">✅</div>
                </div>
                <div class="stat-change">Successfully delivered</div>
                <div class="stat-details">
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Success Rate</span>
                        <span class="stat-detail-value">
                            @if(Auth::user()->orders->count() > 0)
                                {{ round((Auth::user()->orders->filter(function($order) { return in_array(strtolower($order->order_status), ['delivered', 'shipped']); })->count() / Auth::user()->orders->count()) * 100) }}%
                            @else
                                0%
                            @endif
                        </span>
                    </div>
                    <div class="stat-progress">
                        <div class="stat-progress-bar" style="width: @if(Auth::user()->orders->count() > 0){{ round((Auth::user()->orders->filter(function($order) { return in_array(strtolower($order->order_status), ['delivered', 'shipped']); })->count() / Auth::user()->orders->count()) * 100) }}@else 0 @endif%;"></div>
                    </div>
                </div>
            </div>

            <!-- Pending Orders Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value">{{ Auth::user()->orders->filter(function($order) { return strtolower($order->order_status) === 'pending'; })->count() }}</div>
                    </div>
                    <div class="stat-icon-box">⏳</div>
                </div>
                <div class="stat-change">Awaiting confirmation</div>
                <div class="stat-details">
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Pending Amount</span>
                        <span class="stat-detail-value">₹{{ number_format(Auth::user()->orders->filter(function($order) { return strtolower($order->order_status) === 'pending'; })->sum('total_amount'), 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Spent Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Spent</div>
                        <div class="stat-value">₹{{ number_format(Auth::user()->orders->sum('total_amount'), 0) }}</div>
                    </div>
                    <div class="stat-icon-box">�</div>
                </div>
                <div class="stat-change">All-time spending</div>
                <div class="stat-details">
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Total Orders</span>
                        <span class="stat-detail-value">{{ Auth::user()->orders->count() }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Average per Order</span>
                        <span class="stat-detail-value">
                            @if(Auth::user()->orders->count() > 0)
                                ₹{{ number_format(Auth::user()->orders->sum('total_amount') / Auth::user()->orders->count(), 0) }}
                            @else
                                ₹0
                            @endif
                        </span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Total Discount</span>
                        <span class="stat-detail-value">₹{{ number_format(Auth::user()->orders->sum('discount_amount'), 0) }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="stat-detail-label">Discount %</span>
                        <span class="stat-detail-value">
                            @if(Auth::user()->orders->sum('total_amount') + Auth::user()->orders->sum('discount_amount') > 0)
                                {{ round((Auth::user()->orders->sum('discount_amount') / (Auth::user()->orders->sum('total_amount') + Auth::user()->orders->sum('discount_amount'))) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Section -->
    <div class="actions-section">
        <h2 class="section-title">
            <span class="section-title-icon">🚀</span>
            Quick Actions
        </h2>
        <div class="action-grid">
            <!-- Profile Card -->
            <div class="action-card">
                <div class="card-content">
                    <div class="card-icon">👤</div>
                    <h3>My Profile</h3>
                    <p>Manage your personal details, contact information, and account preferences.</p>
                </div>
                <a href="{{ route('profile.edit') }}">
                    📝 Edit Profile
                </a>
            </div>

            <!-- Orders Card -->
            <div class="action-card">
                <div class="card-content">
                    <div class="card-icon">📋</div>
                    <h3>Order History</h3>
                    <p>View detailed information about all your orders and track shipments.</p>
                </div>
                <a href="{{ route('orders.my') }}">
                    📦 View All Orders
                </a>
            </div>

            <!-- Settings Card -->
            <div class="action-card coming-soon">
                <div class="card-content">
                    <div class="card-icon">⚙️</div>
                    <span class="coming-soon-badge">Coming Soon</span>
                    <h3>Settings</h3>
                    <p>Configure your preferences, notifications, and security options.</p>
                </div>
                <button disabled>
                    ⚙️ Configure
                </button>
            </div>

            <!-- Logout Card -->
            <div class="action-card">
                <div class="card-content">
                    <div class="card-icon">🚪</div>
                    <h3>Logout</h3>
                    <p>Securely sign out from your account and end your session.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit">
                        🔒 Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection