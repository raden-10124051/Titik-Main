<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Titik Main')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* GLOBAL */
        body {
            background-color: #f7f8fa;
            color: #263449;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        .page-title {
            color: #263449;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.5px;
            margin-bottom: 0;
        }

        h5 {
            font-size: 16px;
            line-height: 1.4;
        }

        h6 {
            font-size: 14px;
            line-height: 1.4;
        }

        .form-label {
            font-size: 13px;
        }

        .text-secondary,
        small {
            line-height: 1.5;
        }

        /* BUTTONS */
        .btn-primary {
            background-color: #f26a21;
            border-color: #f26a21;
            border-radius: 7px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-primary:hover {
            background-color: #d95713;
            border-color: #d95713;
        }

        .btn-outline-secondary {
            border-radius: 7px;
            padding: 8px 15px;
            font-size: 13px;
            font-weight: 500;
        }

        /* DASHBOARD */
        .dashboard-greeting {
            font-size: 21px;
            line-height: 1.4;
            letter-spacing: -0.4px;
        }

        .dashboard-welcome .card-body {
            padding: 28px !important;
        }

        .dashboard-menu-card {
            border-radius: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .dashboard-menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(38, 52, 73, .08) !important;
        }

        .dashboard-menu-card .card-body {
            padding: 22px;
        }

        /* CATEGORY */
        .category-table th,
        .category-table td {
            padding-top: 13px;
            padding-bottom: 13px;
            font-size: 13px;
        }

        .category-table thead th {
            color: #596579;
            font-weight: 600;
            white-space: nowrap;
        }

        .category-table .btn {
            min-width: 62px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
        }

        .category-form .form-label {
            margin-bottom: 7px;
        }

        .category-form .form-control,
        .category-form .form-select {
            padding: 10px 12px;
            font-size: 13px;
            border-color: #dfe4ea;
            border-radius: 7px;
        }

        .category-form .form-control:focus,
        .category-form .form-select:focus {
            border-color: #f26a21;
            box-shadow: 0 0 0 3px rgba(242, 106, 33, .12);
        }

        .category-form-actions .btn {
            min-width: 110px;
            font-size: 13px;
            font-weight: 600;
        }

        /* FIELD PAGE */
        .field-stat-card {
            border-radius: 10px;
        }

        .field-stat-card .card-body {
            padding: 20px;
        }

        .fields-table th,
        .fields-table td {
            padding-top: 13px;
            padding-bottom: 13px;
            font-size: 13px;
        }

        .fields-table thead th {
            color: #596579;
            font-weight: 600;
            white-space: nowrap;
        }

        .fields-table .btn {
            min-width: 62px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
        }

        .field-player-card {
            border-radius: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .field-player-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(38, 52, 73, .08) !important;
        }

        .field-player-card .card-body {
            padding: 22px;
        }

        /* ADMIN SIDEBAR */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 250px;
            min-width: 250px;
            background-color: #ffffff;
            border-right: 1px solid #e9edf2;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            display: inline-block;
            color: #f26a21;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.7px;
            text-decoration: none;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .sidebar-label {
            color: #9aa3b2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 10px;
        }

        .sidebar-link {
            display: block;
            color: #596579;
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link:hover {
            background-color: #fff3eb;
            color: #f26a21;
        }

        .sidebar-link.active {
            background-color: #fff0e6;
            color: #f26a21;
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #e9edf2;
            padding-top: 18px;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        /* PLAYER NAVBAR */
        .player-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e9edf2;
        }

        .player-navbar .navbar-brand {
            color: #f26a21;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .player-navbar .nav-link {
            color: #596579;
            font-weight: 500;
        }

        .player-navbar .nav-link:hover,
        .player-navbar .nav-link.active {
            color: #f26a21;
        }

        .player-content {
            padding-top: 30px;
            padding-bottom: 40px;
        }

        /* RESERVATION TABLE */
        .reservation-table-card {
            border-radius: 10px;
            overflow: hidden;
        }

        .reservation-table {
            min-width: 950px;
        }

        .reservation-table th,
        .reservation-table td {
            padding-top: 14px;
            padding-bottom: 14px;
            font-size: 13px;
        }

        .reservation-table thead th {
            background-color: #f7f8fa;
            color: #596579;
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 1px solid #e9edf2;
        }

        .reservation-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .reservation-action-btn {
            min-width: 58px;
            padding: 6px 9px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            white-space: nowrap;
        }

        /* RESERVATION CREATE */
        .reservation-panel {
            border-radius: 10px;
        }

        .reservation-panel .card-body {
            padding: 24px;
        }

        .reservation-panel .form-label {
            margin-bottom: 7px;
        }

        .reservation-panel .form-control,
        .reservation-panel .form-select {
            padding: 10px 12px;
            font-size: 13px;
            border-color: #dfe4ea;
            border-radius: 7px;
        }

        .reservation-panel .form-control:focus,
        .reservation-panel .form-select:focus {
            border-color: #f26a21;
            box-shadow: 0 0 0 3px rgba(242, 106, 33, .12);
        }

        .field-detail-panel {
            background-color: #fafbfc;
            border-color: #e9edf2 !important;
            font-size: 13px;
        }

        .schedule-indicator {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .available-indicator {
            background-color: #198754;
        }

        .active-indicator {
            background-color: #dc3545;
        }

        .schedule-scroll {
            max-height: 300px;
            overflow-y: auto;
            border-color: #e9edf2 !important;
        }

        .schedule-table {
            font-size: 12px;
        }

        .schedule-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #f7f8fa;
            color: #596579;
            font-weight: 600;
            padding: 10px;
        }

        .schedule-table td {
            padding: 9px 10px;
        }

        .duration-button {
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            padding: 7px 13px;
        }

        .reservation-form-actions .btn {
            min-width: 120px;
            font-size: 13px;
            font-weight: 600;
        }

        /* PAYMENT PAGE */
        .payment-card {
            border-radius: 12px;
        }

        .payment-countdown {
            color: #dc3545;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.3;
            font-variant-numeric: tabular-nums;
        }

        .payment-divider {
            border-color: #e9edf2;
            margin: 25px 0;
        }

        .payment-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 11px 0;
            border-bottom: 1px solid #f0f2f5;
            font-size: 13px;
        }

        .payment-detail-row:last-child {
            border-bottom: 0;
        }

        .payment-detail-row span {
            color: #778195;
        }

        .payment-detail-row strong {
            text-align: right;
            font-weight: 600;
        }

        .payment-total {
            background-color: #fff5eb;
            border: 1px solid #ffe6d5;
            border-radius: 9px;
            padding: 20px;
        }

        .payment-total small {
            display: block;
            color: #778195;
            margin-bottom: 6px;
        }

        .payment-total h3 {
            color: #f26a21;
            font-size: 25px;
        }

        .payment-method-panel h6 {
            font-size: 15px;
        }

        .payment-qr-wrapper,
        .payment-va-wrapper {
            display: inline-block;
            background-color: #ffffff;
            border: 1px solid #e9edf2;
            border-radius: 9px;
            padding: 20px;
        }

        .payment-qr {
            width: 180px;
            height: 180px;
            display: grid;
            grid-template-columns: repeat(9, 1fr);
            gap: 2px;
            margin: 0 auto;
        }

        .qr-dark {
            background-color: #111111;
        }

        .qr-light {
            background-color: #ffffff;
        }

        .payment-va-number {
            color: #263449;
            letter-spacing: 1px;
            font-variant-numeric: tabular-nums;
        }

        .payment-actions .btn {
            padding: 11px 16px;
            font-weight: 600;
        }

        .dashboard-section-heading {
            margin-bottom: 16px;
        }

        .dashboard-section-heading h5 {
            font-size: 16px;
            color: #263449;
        }

        .dashboard-section-heading p {
            font-size: 12px;
        }

        .dashboard-menu-card {
            border-radius: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .dashboard-menu-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(38, 52, 73, .08) !important;
        }

        .dashboard-menu-card .card-body {
            padding: 22px !important;
        }

        .dashboard-menu-card h5 {
            font-size: 15px;
        }

        .dashboard-menu-card p {
            font-size: 13px;
            line-height: 1.7;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                min-width: 0;
                padding: 16px;
                border-right: 0;
                border-bottom: 1px solid #e9edf2;
            }

            .sidebar-brand {
                margin-bottom: 18px;
            }

            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .sidebar-link {
                margin-bottom: 0;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .admin-main {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="admin-layout">
                <aside class="admin-sidebar">
                    <a href="{{ route('dashboard') }}" class="sidebar-brand">
                        TITIK MAIN
                    </a>

                    <div class="sidebar-label">MENU UTAMA</div>

                    <nav class="sidebar-menu">
                        <a href="{{ route('dashboard') }}"
                            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('categories.index') }}"
                            class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            Kategori Olahraga
                        </a>

                        <a href="{{ route('fields.index') }}"
                            class="sidebar-link {{ request()->routeIs('fields.*') ? 'active' : '' }}">
                            Lapangan
                        </a>

                        <a href="{{ route('reservations.index') }}"
                            class="sidebar-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                            Reservasi
                        </a>
                    </nav>

                    <div class="sidebar-bottom">
                        <div class="small fw-semibold mb-2 px-2">
                            {{ auth()->user()->name }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </aside>

                <main class="admin-main">
                    @isset($header)
                        <div class="mb-4">
                            {{ $header }}
                        </div>
                    @endisset

                    {{ $slot }}
                </main>
            </div>
        @else
            <nav class="navbar navbar-expand-lg navbar-light player-navbar">
                <div class="container">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        TITIK MAIN
                    </a>

                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarMenu">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">Dashboard</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('fields.index') ? 'active' : '' }}"
                                    href="{{ route('fields.index') }}">Lapangan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
                                    href="{{ route('reservations.index') }}">Reservasi</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-3">
                            <span class="text-dark fw-medium">
                                {{ auth()->user()->name }}
                            </span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="btn btn-outline-secondary btn-sm">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="container player-content">
                @isset($header)
                    <div class="mb-4">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        @endif
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
