<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="لوحة تحكم المدير - المتلقى الصحي الثاني">
    <title>@yield('title', 'لوحة التحكم') | المتلقى الصحي الثاني - المدير</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #8b5cf6;
            --accent: #f59e0b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #111827;
            --light: #ffffff;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --sidebar-width: 280px;
            --header-height: 70px;
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--primary-light) 100%);
            --box-shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --box-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --box-shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --border-radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.15s ease-in-out;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            color: var(--gray-700);
            background-color: var(--gray-50);
            overflow-x: hidden;
            line-height: 1.6;
            font-size: 14px;
        }

        /* Header */
        .admin-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-height);
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--box-shadow-sm);
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--gray-700);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: var(--border-radius-sm);
            transition: var(--transition-fast);
        }

        .sidebar-toggle:hover {
            background-color: var(--gray-100);
            color: var(--primary);
        }

        .admin-brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-brand:hover {
            color: var(--primary-dark);
            text-decoration: none;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .header-right {
            margin-right: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--gray-700);
            font-size: 0.875rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Sidebar */
        .admin-sidebar {
            position: fixed;
            top: var(--header-height);
            right: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--header-height));
            background: var(--white);
            border-left: 1px solid var(--gray-200);
            box-shadow: var(--box-shadow);
            z-index: 999;
            overflow-y: auto;
            transform: translateX(0);
            transition: var(--transition);
        }

        .sidebar-content {
            padding: 1.5rem 0;
        }

        .sidebar-section {
            margin-bottom: 2rem;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0 1.5rem;
            margin-bottom: 0.75rem;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav-item {
            margin-bottom: 0.25rem;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: var(--transition-fast);
            border-right: 3px solid transparent;
        }

        .sidebar-nav-link:hover {
            background-color: var(--gray-50);
            color: var(--primary);
            text-decoration: none;
        }

        .sidebar-nav-link.active {
            background-color: rgba(30, 64, 175, 0.1);
            color: var(--primary);
            border-right-color: var(--primary);
            font-weight: 600;
        }

        .sidebar-nav-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .logout-section {
            border-top: 1px solid var(--gray-200);
            padding-top: 1rem;
        }

        .logout-btn {
            background: none;
            border: none;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--danger);
            font-weight: 500;
            font-size: 0.875rem;
            transition: var(--transition-fast);
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: rgba(239, 68, 68, 0.1);
        }

        /* Main Content */
        .admin-main {
            margin-top: var(--header-height);
            margin-right: var(--sidebar-width);
            min-height: calc(100vh - var(--header-height));
            padding: 2rem;
            transition: var(--transition);
        }

        /* Mobile Sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
            opacity: 0;
            transition: var(--transition-fast);
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .admin-main {
                margin-right: 0;
                padding: 1.5rem;
            }

            .admin-sidebar {
                transform: translateX(100%);
            }

            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .admin-main {
                padding: 1rem;
            }

            .admin-header {
                padding: 0 1rem;
            }

            .user-info span {
                display: none;
            }

            --sidebar-width: 260px;
        }

        @media (max-width: 640px) {
            .admin-main {
                padding: 0.75rem;
            }

            .header-left {
                gap: 0.5rem;
            }

            .admin-brand span {
                display: none;
            }

            --sidebar-width: 240px;
        }

        /* Enhanced Card Styles */
        .admin-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            border: 1px solid var(--gray-200);
        }

        .admin-card:hover {
            box-shadow: var(--box-shadow-md);
            transform: translateY(-2px);
        }

        .admin-card-header {
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .admin-card-header h3 {
            color: var(--gray-900);
            font-weight: 700;
            margin: 0;
            font-size: 1.25rem;
        }

        .admin-card-header h2 {
            color: var(--gray-900);
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
        }

        /* Enhanced Button Styles */
        .btn-admin {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-admin:hover {
            transform: translateY(-1px);
            box-shadow: var(--box-shadow-md);
            color: white;
            text-decoration: none;
        }

        .btn-admin:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .btn-admin-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            border-radius: var(--border-radius-sm);
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-admin-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
            text-decoration: none;
        }

        /* Enhanced Stats Grid */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--box-shadow-md);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .stat-card .label {
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.875rem;
        }

        /* Enhanced Table Styles */
        .table-admin {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--gray-200);
        }

        .table-admin th {
            background: var(--gray-100);
            color: var(--gray-800);
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-admin td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-100);
            font-size: 0.875rem;
        }

        .table-admin tr:hover {
            background-color: var(--gray-50);
        }

        .table-admin tr:last-child td {
            border-bottom: none;
        }

        /* Alert Styles */
        .alert {
            border-radius: var(--border-radius-sm);
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-info {
            background-color: rgba(30, 64, 175, 0.1);
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }

        .alert-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }

        /* Badge Styles */
        .badge {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
        }

        .bg-success {
            background-color: var(--success) !important;
            color: white !important;
        }

        .bg-danger {
            background-color: var(--danger) !important;
            color: white !important;
        }

        .bg-warning {
            background-color: var(--warning) !important;
            color: white !important;
        }

        .bg-info {
            background-color: var(--primary) !important;
            color: white !important;
        }

        .bg-primary {
            background-color: var(--primary) !important;
            color: white !important;
        }

        /* Form Styles */
        .form-control {
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--gray-300);
            padding: 0.75rem;
            font-size: 0.875rem;
            transition: var(--transition-fast);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        /* Responsive Grid */
        @media (max-width: 1200px) {
            .admin-stats {
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-stats {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .admin-card {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .admin-card {
                padding: 1rem;
            }

            .stat-card {
                padding: 1rem;
            }
        }

        /* Additional Content Area Styles */
        .dashboard-content,
        .materials-content,
        .attendance-content {
            max-width: 100%;
        }

        /* Progress bars */
        .progress {
            height: 8px;
            border-radius: var(--border-radius-sm);
            background-color: var(--gray-200);
            overflow: hidden;
        }

        .progress-bar {
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
        }

        /* Button groups */
        .btn-group .btn {
            margin: 0;
            border-radius: 0;
        }

        .btn-group .btn:first-child {
            border-top-right-radius: var(--border-radius-sm);
            border-bottom-right-radius: var(--border-radius-sm);
        }

        .btn-group .btn:last-child {
            border-top-left-radius: var(--border-radius-sm);
            border-bottom-left-radius: var(--border-radius-sm);
        }

        /* Input group styles */
        .input-group {
            border-radius: var(--border-radius-sm);
            overflow: hidden;
        }

        .input-group .form-control {
            border-radius: 0;
            border-left: none;
        }

        .input-group .btn {
            border-radius: 0;
            border-right: none;
        }

        /* Loading states */
        .loading {
            position: relative;
            pointer-events: none;
            opacity: 0.6;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid var(--gray-300);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Print styles */
        @media print {

            .admin-header,
            .admin-sidebar,
            .sidebar-overlay,
            .btn,
            .pagination {
                display: none !important;
            }

            .admin-main {
                margin: 0 !important;
                padding: 0 !important;
            }

            .admin-card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                break-inside: avoid;
            }
        }

        /* Text color overrides for better visibility */
        .text-primary {
            color: var(--primary) !important;
        }

        .text-muted {
            color: var(--gray-600) !important;
        }

        .text-dark {
            color: var(--gray-900) !important;
        }

        /* Ensure good contrast for all text */
        p,
        span,
        div,
        td,
        th {
            color: inherit;
        }

        /* Additional text color fixes */
        .lead {
            color: var(--gray-700) !important;
        }

        small {
            color: var(--gray-600) !important;
        }

        strong {
            color: var(--gray-900) !important;
        }

        /* Status color classes */
        .text-success {
            color: var(--success) !important;
        }

        .text-danger {
            color: var(--danger) !important;
        }

        .text-warning {
            color: var(--warning) !important;
        }

        .text-info {
            color: var(--primary) !important;
        }

        /* Dark mode disabled for better visibility */

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .admin-card {
                border: 2px solid var(--gray-800);
            }

            .sidebar-nav-link.active {
                border-right-width: 5px;
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        @yield('styles')
    </style>
</head>

<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="header-left">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <div class="brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>المتلقى الصحي الثاني</span>
            </a>
        </div>

        <div class="header-right">
            <div class="user-info">
                <span>مرحباً، {{ Auth::guard('admin')->user()->name }}</span>
                <div class="user-avatar">
                    {{ substr(Auth::guard('admin')->user()->name, 0, 1) }}
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-content">
            <div class="sidebar-section">
                <div class="sidebar-section-title">التنقل الرئيسي</div>
                <nav>
                    <ul class="sidebar-nav">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                لوحة التحكم
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.materials.index') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.materials*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                المواد التعليمية
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.attendance.index') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.attendance*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                الحضور والغياب
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.scanners.index') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.scanners*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                حسابات المحضرين
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">إدارة البيانات</div>
                <nav>
                    <ul class="sidebar-nav">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.students.index') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                الطلاب
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="#"
                                class="sidebar-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                التقارير
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.account.edit') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.account*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-user-cog"></i>
                                </div>
                                إعدادات الحساب
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">أدوات مؤقتة</div>
                <nav>
                    <ul class="sidebar-nav">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.temp.mark-all-form') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.temp*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-users-check"></i>
                                </div>
                                تسجيل حضور جماعي
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.temp.mark-absent-form') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.temp*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-user-times"></i>
                                </div>
                                تسجيل غياب لليوم
                            </a>
                        </li>
                        <li class="sidebar-nav-item">
                            <a href="{{ route('admin.system.stats') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.system*') ? 'active' : '' }}">
                                <div class="sidebar-nav-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                إحصائيات النظام
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-section logout-section">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <div class="sidebar-nav-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="admin-main">
        @yield('content')
    </main>

    <!-- Scripts -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            // Toggle sidebar on mobile
            function toggleSidebar() {
                sidebar.classList.toggle('mobile-open');
                overlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
            }

            // Close sidebar
            function closeSidebar() {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            // Event listeners
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('mobile-open')) {
                    closeSidebar();
                }
            });

            // Close sidebar when clicking on a link (mobile only)
            const sidebarLinks = document.querySelectorAll('.sidebar-nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 1024) {
                        closeSidebar();
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    closeSidebar();
                }
            });
        });

        // Confirm delete actions
        function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
            return confirm(message);
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert && alert.parentNode) {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(function() {
                            if (alert.parentNode) {
                                alert.parentNode.removeChild(alert);
                            }
                        }, 500);
                    }
                }, 5000);
            });
        });

        // Smooth scrolling for internal links
        document.addEventListener('DOMContentLoaded', function() {
            const internalLinks = document.querySelectorAll('a[href^="#"]');
            internalLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    if (targetId !== '#' && targetId !== '#!') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            e.preventDefault();
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        });

        // Enhanced table interactions
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.table-admin tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(-2px)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });
    </script>

    @yield('scripts')
</body>

</html>
