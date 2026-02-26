<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beauty Hub')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* ========== NAVBAR STYLING ========== */
        .navbar {
            background: linear-gradient(135deg, #ff3f6c 0%, #ff6b9d 100%);
            box-shadow: 0 8px 24px rgba(255, 63, 108, 0.25);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid #ff1a52;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 24px;
            color: #fff !important;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar-toggler {
            border: 2px solid rgba(255, 255, 255, 0.5);
            padding: 6px 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
        }

        /* ========== NAVIGATION BUTTONS ========== */
        .nav-btn {
            border-radius: 25px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            white-space: nowrap;
            display: inline-block;
            letter-spacing: 0.3px;
        }

        /* Soft Buttons (Products, History, Login) */
        .btn-soft {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-soft:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        /* Highlight Button (Cart) */
        .btn-highlight {
            background: #ffffff;
            color: #ff3f6c;
            font-weight: 700;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-highlight:hover {
            background: #ffe3ea;
            color: #ff1a52;
            border-color: #ff1a52;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 63, 108, 0.3);
        }

        /* Admin Button */
        .btn-admin {
            background: #1a1a1a;
            color: #fff;
            border: 2px solid #333;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-admin:hover {
            background: #fff;
            color: #1a1a1a;
            border-color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Dashboard Button */
        .btn-light-custom {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.4);
            font-weight: 600;
        }

        .btn-light-custom:hover {
            background: rgba(255, 255, 255, 0.35);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.6);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        /* Logout Button */
        .btn-logout-custom {
            background: #ff4757;
            color: #fff;
            border: 2px solid #ff4757;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 13px;
            transition: all 0.3s ease;
            cursor: pointer;
            letter-spacing: 0.3px;
        }

        .btn-logout-custom:hover {
            background: #ff3838;
            border-color: #ff3838;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 71, 87, 0.3);
        }

        /* ========== NAVBAR RESPONSIVE ========== */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(0, 0, 0, 0.05);
                border-radius: 12px;
                padding: 15px;
                margin-top: 10px;
                backdrop-filter: blur(10px);
            }

            .navbar-nav {
                flex-direction: column;
                gap: 8px !important;
            }

            .nav-item {
                width: 100%;
            }

            .nav-btn {
                width: 100%;
                text-align: center;
                padding: 10px 16px !important;
            }

            .navbar-brand {
                font-size: 20px;
            }
        }

        /* ========== MAIN CONTENT ========== */
        main {
            min-height: 60vh;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #fff;
            padding: 25px 0;
            margin-top: 50px;
            border-top: 3px solid #ff3f6c;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .footer p {
            margin: 0;
        }

        /* ========== UTILITY CLASSES ========== */
        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Beauty Hub</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            <ul class="navbar-nav align-items-center gap-2">

                <li class="nav-item">
                    <a class="nav-btn btn-soft" href="{{ route('products.index') }}">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-btn btn-soft" href="{{ route('orders.my') }}">History</a>
                </li>

                <li class="nav-item">
                    <a class="nav-btn btn-highlight" href="{{ route('cart.index') }}">
                        Cart ({{ count(session('cart', [])) }})
                    </a>
                </li>

                <!-- Admin Panel -->
                <li class="nav-item">
                    <a class="nav-btn btn-admin" href="{{ route('admin.login') }}">
                        Admin Panel
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-btn btn-light-custom" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-btn btn-logout-custom">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                       <a class="nav-btn btn-soft" href="{{ route('login') }}">Login</a>

                    </li>

                    <li class="nav-item">
                        <a class="nav-btn btn-highlight" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="py-4">
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        © {{ date('Y') }} Beauty Hub. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>