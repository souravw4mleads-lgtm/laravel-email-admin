<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #e9ecef;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding-top: 0;
        }
        .sidebar .brand {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        .sidebar .brand-icon {
            width: 32px;
            height: 32px;
            background-color: #1a1a2e;
            border-radius: 6px;
        }
        .sidebar .brand-text {
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }
        .sidebar .section-label {
            padding: 16px 20px 8px;
            font-size: 11px;
            text-transform: uppercase;
            color: #999;
            letter-spacing: 0.5px;
        }
        .sidebar .nav-link {
            padding: 8px 20px;
            color: #555;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 0;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        .sidebar .nav-link.active {
            background-color: #e8f5e9;
            color: #2e7d32;
            font-weight: 500;
        }
        .sidebar .user-section {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 12px 20px;
            border-top: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .user-avatar {
            width: 28px;
            height: 28px;
            background-color: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
        }
        .sidebar .user-name {
            font-size: 13px;
            color: #555;
        }
        .main-content {
            margin-left: 220px;
            padding: 24px;
        }
        .card-dashboard {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 30px;
            background: #fff;
            transition: box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }
        .card-dashboard:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            color: inherit;
        }
        .card-dashboard h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .card-dashboard p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        .table-container {
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            color: #666;
            border-bottom: 2px solid #e0e0e0;
        }
        .badge-yes {
            background-color: #d4edda;
            color: #155724;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }
        .badge-no {
            background-color: #f8d7da;
            color: #721c24;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn-archive {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 4px 16px;
            border-radius: 4px;
            font-size: 13px;
        }
        .btn-archive:hover {
            background-color: #c82333;
            color: #fff;
        }
        .filter-section {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 16px;
        }
        .filter-section label {
            font-size: 14px;
            font-weight: 500;
            margin-right: 4px;
        }
        .filter-section select {
            padding: 4px 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 16px;
        }
        .btn-archive-selected {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-copy-selected {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-archive-csv {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <div class="brand-icon"></div>
            <span class="brand-text">{{ config('app.name') }}</span>
        </div>
        <div class="section-label">Platform</div>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') && !request()->routeIs('email-list') && !request()->routeIs('archived-emails') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Dashboard
            </a>
            <a href="{{ route('email-list') }}" class="nav-link {{ request()->routeIs('email-list') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Email List
            </a>
            <a href="{{ route('archived-emails') }}" class="nav-link {{ request()->routeIs('archived-emails') ? 'active' : '' }}">
                <i class="bi bi-archive"></i> Archived Emails
            </a>
        </nav>
        <div class="user-section">
            <div class="user-avatar">t</div>
            <span class="user-name">testUser</span>
            <i class="bi bi-chevron-expand ms-auto" style="font-size: 12px; color: #999;"></i>
        </div>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
