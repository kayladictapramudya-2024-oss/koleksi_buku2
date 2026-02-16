<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- ================= STYLE GLOBAL ================= -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.png') }}" />

    @yield('style')
</head>

<body>
<div class="container-scroller">

    <!-- ================= HEADER ================= -->
    <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
            <a class="navbar-brand brand-logo" href="{{ route('dashboard') }}">
                <img src="{{ asset('admin/assets/images/logo.svg') }}" alt="logo" />
            </a>
        </div>

        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item dropdown d-none d-lg-inline-block">
                <a class="nav-link" href="#">
                    {{ auth()->user()->name }}
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger mr-3">
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <div class="container-fluid page-body-wrapper">

        <!-- ================= SIDEBAR ================= -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">

                <!-- PROFILE SECTION -->
                <li class="nav-item nav-profile">
                    <div class="nav-link">
                        <div class="nav-profile-image">
                            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                                 alt="profile" />
                        </div>
                        <div class="nav-profile-text d-flex flex-column">
                            <span class="font-weight-bold mb-2">
                                {{ auth()->user()->name }}
                            </span>

                            <span class="text-secondary text-small">
                                @if(auth()->user()->role == 'admin')
                                    Admin
                                @else
                                    User
                                @endif
                            </span>
                        </div>
                    </div>
                </li>

                <!-- DASHBOARD -->
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <span class="menu-title">Dashboard</span>
                        <i class="mdi mdi-home menu-icon"></i>
                    </a>
                </li>

                <!-- KATEGORI -->
                <li class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('kategori.index') }}">
                        <span class="menu-title">Kategori</span>
                        <i class="mdi mdi-format-list-bulleted menu-icon"></i>
                    </a>
                </li>

                <!-- BUKU -->
                <li class="nav-item {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('buku.index') }}">
                        <span class="menu-title">Buku</span>
                        <i class="mdi mdi-book menu-icon"></i>
                    </a>
                </li>

            </ul>
        </nav>

        <!-- ================= CONTENT ================= -->
        <div class="main-panel">
            <div class="content-wrapper">
                @yield('content')
            </div>

            <!-- ================= FOOTER ================= -->
            <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
                        Copyright © {{ date('Y') }}
                    </span>
                </div>
            </footer>

        </div>
    </div>
</div>

<!-- ================= JAVASCRIPT GLOBAL ================= -->
<script src="{{ asset('admin/assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('admin/assets/vendors/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('admin/assets/js/misc.js') }}"></script>
<script src="{{ asset('admin/assets/js/settings.js') }}"></script>
<script src="{{ asset('admin/assets/js/todolist.js') }}"></script>
<script src="{{ asset('admin/assets/js/jquery.cookie.js') }}"></script>
<script src="{{ asset('admin/assets/js/dashboard.js') }}"></script>

@yield('script')

</body>
</html>
