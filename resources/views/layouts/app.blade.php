<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة المخزون') - إدارة المخزون</title>

    <!-- Bootstrap CSS RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
            --sidebar-width: 280px;
        }

        * {
            font-family: 'Tajawal', 'Segoe UI', sans-serif;
        }

        body {
            font-size: .875rem;
            background-color: #f0f2f5;
            overflow-x: hidden;
        }

        /* ========== SIDEBAR STYLES ========== */
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        #sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1050;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        #sidebar .sidebar-header h3 {
            font-size: 1.3rem;
            margin: 0;
            font-weight: 700;
        }

        #sidebar .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.7;
            margin: 5px 0 0;
        }

        #sidebar .nav-item {
            margin: 5px 10px;
        }

        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            width: 25px;
        }

        #sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(-5px);
        }

        #sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        #sidebar .dropdown-menu {
            background-color: #2a5298;
            border: none;
            border-radius: 10px;
            margin-top: 5px;
            position: relative;
            width: 100%;
        }

        #sidebar .dropdown-item {
            color: white;
            padding: 8px 20px;
        }

        #sidebar .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        /* ========== MAIN CONTENT ========== */
        #content {
            width: 100%;
            margin-right: var(--sidebar-width);
            transition: all 0.3s;
            min-height: 100vh;
        }

        /* ========== TOP NAVBAR ========== */
        .top-navbar {
            background: white;
            padding: 12px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .toggle-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #1e3c72;
            display: none;
        }

        .search-bar {
            background: #f0f2f5;
            border-radius: 25px;
            padding: 5px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-bar input {
            border: none;
            background: none;
            outline: none;
            width: 250px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
        }

        .notification-badge .badge-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
        }

        /* ========== CARDS ========== */
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        .stat-card {
            border-right: 4px solid;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            #sidebar {
                margin-right: -280px;
            }
            #sidebar.active {
                margin-right: 0;
            }
            #content {
                margin-right: 0;
            }
            .toggle-btn {
                display: block;
            }
            .search-bar input {
                width: 150px;
            }
        }

        /* ========== UTILITIES ========== */
        .toast-container {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1100;
        }

        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }

        .badge {
            padding: 0.5em 0.75em;
            font-weight: 500;
        }

        .footer {
            background: white;
            padding: 15px;
            text-align: center;
            margin-top: auto;
            border-top: 1px solid #e9ecef;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- SIDEBAR -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><i class="bi bi-box-seam"></i> إدارة المخزون</h3>
                <p>نظام إدارة متكامل</p>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>لوحة التحكم</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stock.index') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                        <i class="bi bi-box"></i>
                        <span>المنتجات</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stock.movements') ? 'active' : '' }}" href="{{ route('stock.movements') }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>الحركات</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                        <i class="bi bi-clipboard-data"></i>
                        <span>الجرد</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.stock') }}">
                        <i class="bi bi-file-text"></i>
                        <span>التقارير</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('daily.*') ? 'active' : '' }}" href="{{ route('daily.index') }}">
                        <i class="bi bi-journal-text"></i>
                        <span>الكشط اليومي</span>
                    </a>
                </li>

                <!-- الإعدادات -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear"></i>
                        <span>الإعدادات</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                <i class="bi bi-tags"></i> الفئات
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                                <i class="bi bi-truck"></i> الموردين
                            </a>
                        </li>
                        @if(Auth::user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="bi bi-people"></i> المستخدمين
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- MAIN CONTENT -->
        <div id="content">
            <!-- TOP NAVBAR -->
            <div class="top-navbar">
                <button class="toggle-btn" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="search-bar">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" placeholder="بحث عن منتج..." id="globalSearch">
                </div>

                <div class="user-menu">
                    <!-- تنبيهات -->
                    @php
                        $unreadAlerts = \App\Models\Alert::with('product')
                            ->where('is_read', false)
                            ->latest()
                            ->take(5)
                            ->get();
                        $alertsCount = $unreadAlerts->count();
                    @endphp

                    <div class="notification-badge dropdown">
                        <i class="bi bi-bell fs-5" data-bs-toggle="dropdown"></i>
                        @if($alertsCount > 0)
                            <span class="badge-count">{{ $alertsCount }}</span>
                        @endif
                        <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                            <li><h6 class="dropdown-header">التنبيهات</h6></li>
                            @forelse($unreadAlerts as $alert)
                                <li>
                                    <a class="dropdown-item" href="{{ route('stock.show', $alert->product) }}">
                                        <div class="d-flex">
                                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                                            <div>
                                                <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                                                <p class="mb-0 small">{{ $alert->message }}</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item-text text-muted">لا توجد تنبيهات</span></li>
                            @endforelse
                            @if($alertsCount > 0)
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('alerts.mark-all-read') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-center text-primary" type="submit">
                                            <i class="bi bi-check2-all"></i> تحديد الكل كمقروء
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- المستخدم -->
                    <div class="dropdown">
                        <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="user-avatar">
                            @else
                                <i class="bi bi-person-circle fs-3"></i>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                            <i class="bi bi-chevron-down small"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="bi bi-person"></i> ملفي الشخصي
                                </a>
                            </li>
                            @if(Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-people"></i> المستخدمين
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- رسائل فلاش -->
            @if(session('success'))
                <div class="container-fluid mt-3">
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="container-fluid mt-3">
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="container-fluid mt-3">
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        <strong>أخطاء التحقق:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            <!-- المحتوى الرئيسي -->
            <main class="p-3 p-md-4">
                @yield('content')
            </main>

            <!-- تذييل -->
            <footer class="footer">
                <span>© {{ date('Y') }} نظام إدارة المخزون - جميع الحقوق محفوظة</span>
            </footer>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/locale/ar.js"></script>

    <script>
        moment.locale('ar');

        // Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Select2 initialization
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'بحث...',
                language: 'ar'
            });
        });

        // Global search
        document.getElementById('globalSearch')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = "{{ route('stock.index') }}?search=" + encodeURIComponent(this.value);
            }
        });

        // Toast notification
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            const toastId = 'toast-' + Date.now();

            const bgColor = type === 'success' ? 'bg-success' :
                           type === 'error' ? 'bg-danger' :
                           type === 'warning' ? 'bg-warning' : 'bg-info';

            const icon = type === 'success' ? 'bi-check-circle-fill' :
                        type === 'error' ? 'bi-exclamation-triangle-fill' :
                        type === 'warning' ? 'bi-exclamation-circle-fill' : 'bi-info-circle-fill';

            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = `toast align-items-center text-white ${bgColor} border-0`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');

            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi ${icon} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;

            toastContainer.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { autohide: true, delay: 3000 });
            bsToast.show();
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        }

        // Delete confirmation
        function confirmDelete(event, message = 'هل أنت متأكد من حذف هذا العنصر؟') {
            event.preventDefault();
            Swal.fire({
                title: 'تأكيد',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) event.target.submit();
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
