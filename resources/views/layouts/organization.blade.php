<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة تحكم الدائرة - القضايا الطلابية')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('organization.dashboard') }}">
                <i class="fas fa-building me-1"></i>
                لوحة تحكم الدائرة
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#orgNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="orgNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('organization.dashboard') }}">البحث عن طلب</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('organization.pending-parcels') }}">
                            <i class="fas fa-hourglass-half me-1"></i>
                            القضايا قيد الانتظار
                            @php
                                $pendingCount = auth('organization')->user()->parcels()->where('status', 'pending')->count();
                            @endphp
                            <span class="badge bg-warning rounded-pill">{{ $pendingCount > 0 ? $pendingCount : '' }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('organization.delivered-parcels') }}">
                            <i class="fas fa-box me-1"></i>
                            الطلبات المسلّمة
                            @php
                                $deliveredCount = auth('organization')->user()->parcels()->where('status', 'delivered')->count();
                            @endphp
                            <span class="badge bg-danger rounded-pill">{{ $deliveredCount > 0 ? $deliveredCount : '' }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('organization.profile.show') }}">
                            <i class="fas fa-building me-1"></i> الملف الشخصي
                        </a>
                    </li>
                    
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <form method="POST" action="{{ route('organization.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-sign-out-alt ms-1"></i>
                                تسجيل خروج الدائرة
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="mt-auto py-3 bg-white border-top small text-muted">
        <div class="container d-flex justify-content-between align-items-center">
            <span>© {{ date('Y') }} نظام القضايا الطلابية</span>
            <span>واجهة المؤسسات</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
