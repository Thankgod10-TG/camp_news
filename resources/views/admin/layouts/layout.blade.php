<!--
=========================================================
* Material Dashboard 3 - v3.2.0
=========================================================

* Product Page: https://www.creative-tim.com/product/material-dashboard
* Copyright 2024 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('admin_asset/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('admin_asset/img/favicon.png') }}">
    <title>
        @yield('admin_title')
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('admin_asset/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_asset/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('admin_asset/css/material-dashboard.css?v=3.2.0') }}" rel="stylesheet" />
    <link href="{{ asset('admin_asset/css/notification.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin_asset/css/style.css') }}" rel="stylesheet" />

</head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('scripts')

<body class="g-sidenav-show  bg-gray-100">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2"
        id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
                aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand px-4 py-3 m-0">
                <img src="{{ asset('admin_asset/img/logo-ct-dark.png') }}" class="navbar-brand-img" width="26"
                    height="26" alt="main_logo">
                <span class="ms-1 text-sm text-dark">Campus News</span>
            </a>
        </div>
        <hr class="horizontal dark mt-0 mb-2">
        <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="material-symbols-rounded opacity-5">dashboard</i>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                        Category
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.category.index') ? 'active' : '' }}"
                        href="{{ route('admin.category.index') }}">
                        <i class="material-symbols-rounded opacity-5">add</i>
                        <span class="nav-link-text ms-1">Create</span>
                    </a>
                </li>
               
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                        Annoucement
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('create.announcement') ? 'active' : '' }}"
                        href="{{ route('create.announcement') }}">
                        <i class="material-symbols-rounded opacity-5">add</i>
                        <span class="nav-link-text ms-1">Create</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('manage.announcement') ? 'active' : '' }}"
                        href="{{ route('manage.announcement') }}">
                        <i class="material-symbols-rounded opacity-5">post</i>
                        <span class="nav-link-text ms-1">Manage</span>
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                        Events
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('create.event') ? 'active' : '' }}"
                        href="{{ route('create.event') }}">
                        <i class="material-symbols-rounded opacity-5">add</i>
                        <span class="nav-link-text ms-1">Create</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('manage.event') ? 'active' : '' }}"
                        href="{{ route('manage.event') }}">
                        <i class="material-symbols-rounded opacity-5">post</i>
                        <span class="nav-link-text ms-1">Manage</span>
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                        Post
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.post.manage') ? 'active' : '' }}"
                        href="{{ route('admin.post.manage') }}">
                        <i class="material-symbols-rounded opacity-5">post</i>
                        <span class="nav-link-text ms-1">Posts</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.post.review.manage') ? 'active' : '' }}"
                        href="{{ route('admin.post.review.manage') }}">
                        <i class="material-symbols-rounded opacity-5">Reviews</i>
                        <span class="nav-link-text ms-1">Reviews</span>
                    </a>
                </li>




                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                        Users
                    </h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">
                        <i class="material-symbols-rounded opacity-5">person</i>
                        <span class="nav-link-text ms-1">Users</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('admin.settings') ? 'active' : '' }}"
                        href="{{ route('admin.settings') }}">
                        <i class="material-symbols-rounded opacity-5">settings</i>
                        <span class="nav-link-text ms-1">Settings</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="sidenav-footer position-absolute w-100 bottom-0 " style="display:none;">
            <div class="mx-3">
                <a class="btn btn-outline-dark mt-4 w-100"
                    href="https://www.creative-tim.com/learning-lab/bootstrap/overview/material-dashboard?ref=sidebarfree"
                    type="button">Documentation</a>
                <a class="btn bg-gradient-dark w-100"
                    href="https://www.creative-tim.com/product/material-dashboard-pro?ref=sidebarfree"
                    type="button">Upgrade to pro</a>
            </div>
        </div>
    </aside>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur"
            data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Template</li>
                    </ol>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3  align-items-center">

                        <div class="input-group input-group-outline ">
                            <label class="form-label ">Type here...</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    @auth

                        {{-- ========================================================= --}}
                        {{-- NOTIFICATION DROPDOWN --}}
                        {{-- ========================================================= --}}

                        <li class="nav-item dropdown pe-3 d-flex align-items-center">

                            {{-- NOTIFICATION BUTTON --}}
                            <a href="javascript:;" class="nav-link text-body p-0 position-relative"
                                id="adminNotificationButton" data-bs-toggle="dropdown" aria-expanded="false">

                                <i class="material-symbols-rounded">
                                    notifications
                                </i>

                                {{-- UNREAD RED DOT --}}
                                @if(auth()->user()->unreadNotifications->count() > 0)

                                    <span style="
                                                position: absolute;
                                                width: 8px;
                                                height: 8px;
                                                background: #e91e63;
                                                border-radius: 50%;
                                                top: 2px;
                                                right: 7px;
                                                border: 2px solid #fff;
                                            ">
                                    </span>

                                @endif

                            </a>


                            {{-- ===================================================== --}}
                            {{-- NOTIFICATION MENU --}}
                            {{-- ===================================================== --}}

                            <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4 admin-notification-dropdown"
                                id="adminNotificationDropdown" aria-labelledby="adminNotificationButton">

                                {{-- ================================================= --}}
                                {{-- HEADER --}}
                                {{-- ================================================= --}}

                                <li class="mb-2">

                                    <div class="d-flex justify-content-between align-items-center px-2">

                                        <div>

                                            <h6 class="mb-0 text-dark">
                                                Notifications
                                            </h6>

                                            <small class="text-secondary">

                                                {{ auth()->user()->unreadNotifications->count() }}

                                                unread

                                            </small>

                                        </div>

                                    </div>

                                </li>


                                <li>

                                    <hr class="horizontal dark my-2">

                                </li>


                                {{-- ================================================= --}}
                                {{-- NOTIFICATIONS --}}
                                {{-- ================================================= --}}

                                @php
                                    $notifications = auth()->user()->notifications->take(10);
                                @endphp


                                @forelse($notifications as $index => $notification)

                                                    <li class="
                                                                        mb-2
                                                                        notification-row

                                                                        @if($index >= 3)
                                                                            notification-extra d-none
                                                                        @endif
                                                                    ">

                                                        <a class="
                                                                            dropdown-item
                                                                            border-radius-md

                                                                            {{ is_null($notification->read_at)
                                    ? 'bg-gray-100'
                                    : '' }}
                                                                        " href="{{ $notification->data['url'] ?? '#' }}">

                                                            <div class="d-flex py-2">

                                                                {{-- ================================================= --}}
                                                                {{-- ICON --}}
                                                                {{-- ================================================= --}}

                                                                <div class="my-auto">

                                                                    <div class="
                                                                                        avatar
                                                                                        avatar-sm
                                                                                        me-3

                                                                                        {{ is_null($notification->read_at)
                                    ? 'bg-gradient-danger'
                                    : 'bg-gradient-secondary' }}
                                                                                    " style="
                                                                                        display: flex;
                                                                                        align-items: center;
                                                                                        justify-content: center;
                                                                                        flex-shrink: 0;
                                                                                    ">

                                                                        @if(($notification->data['type'] ?? '') === 'announcement')

                                                                            <i class="material-symbols-rounded text-white">
                                                                                campaign
                                                                            </i>

                                                                        @elseif(($notification->data['type'] ?? '') === 'event')

                                                                            <i class="material-symbols-rounded text-white">
                                                                                event
                                                                            </i>

                                                                        @elseif(($notification->data['type'] ?? '') === 'post')

                                                                            <i class="material-symbols-rounded text-white">
                                                                                article
                                                                            </i>

                                                                        @else

                                                                            <i class="material-symbols-rounded text-white">
                                                                                notifications
                                                                            </i>

                                                                        @endif

                                                                    </div>

                                                                </div>


                                                                {{-- ================================================= --}}
                                                                {{-- CONTENT --}}
                                                                {{-- ================================================= --}}

                                                                <div class="d-flex flex-column justify-content-center">

                                                                    <h6 class="text-sm font-weight-normal mb-1">

                                                                        @if(is_null($notification->read_at))

                                                                            <span class="font-weight-bold">

                                                                                {{ $notification->data['title'] ?? 'New notification' }}

                                                                            </span>

                                                                        @else

                                                                            {{ $notification->data['title'] ?? 'New notification' }}

                                                                        @endif

                                                                    </h6>


                                                                    <p class="text-xs text-secondary mb-0">

                                                                        {{ $notification->data['message'] ?? '' }}

                                                                    </p>


                                                                    <p class="text-xs text-secondary mb-0">

                                                                        <i class="fa fa-clock me-1"></i>

                                                                        {{ $notification->created_at->diffForHumans() }}

                                                                    </p>

                                                                </div>

                                                            </div>

                                                        </a>

                                                    </li>

                                @empty

                                    {{-- ================================================= --}}
                                    {{-- NO NOTIFICATIONS --}}
                                    {{-- ================================================= --}}

                                    <li>

                                        <div class="text-center py-4">

                                            <i class="material-symbols-rounded text-secondary" style="font-size: 35px;">
                                                notifications_off
                                            </i>

                                            <p class="text-sm text-secondary mb-0 mt-2">
                                                No notifications yet
                                            </p>

                                        </div>

                                    </li>

                                @endforelse


                                {{-- ================================================= --}}
                                {{-- VIEW ALL BUTTON --}}
                                {{-- ================================================= --}}

                                @if($notifications->count() > 3)

                                    <li>

                                        <hr class="horizontal dark my-2">

                                    </li>


                                    <li>

                                        <a href="#" id="viewAllNotifications"
                                            class="dropdown-item text-center text-primary text-sm font-weight-bold">

                                            View all notifications

                                        </a>

                                    </li>

                                @endif

                            </ul>

                            {{-- IMPORTANT: notification UL closes above --}}

                        </li>

                    @endauth



                    {{-- ========================================================= --}}
                    {{-- ACCOUNT DROPDOWN --}}
                    {{-- ========================================================= --}}

                    <li class="nav-item dropdown pe-3 d-flex align-items-center">

                        <a href="javascript:;" class="nav-link text-body p-0" id="adminAccountButton"
                            data-bs-toggle="dropdown" aria-expanded="false">

                            <i class="material-symbols-rounded">
                                account_circle
                            </i>

                        </a>


                        <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4"
                            aria-labelledby="adminAccountButton">

                            {{-- PROFILE --}}
                            <li class="mb-2">

                                <a class="dropdown-item" href="#">
                                    Profile
                                </a>

                            </li>


                            {{-- LOGOUT --}}
                            <li class="mb-2">

                                <form action="{{ route('logout') }}" method="POST">

                                    @csrf

                                    <button type="submit" class="btn bg-gradient-primary dropdown-item">
                                        Logout
                                    </button>

                                </form>

                            </li>

                        </ul>

                    </li>



                    <li class="nav-item d-xl-none d-flex align-items-center justify-content-end mb-2">
                        <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                            <div class="sidenav-toggler-inner">
                                <i class="sidenav-toggler-line"></i>
                                <i class="sidenav-toggler-line"></i>
                                <i class="sidenav-toggler-line"></i>
                            </div>
                        </a>
                    </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->
        <div class="container-fluid py-2">
            <div class="row">
                @yield('admin_layout')
            </div>
            <footer class="footer py-4">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-lg-between">
                        <div class="col-lg-6 mb-lg-0 mb-4">
                            <div class="copyright text-center text-sm text-muted text-lg-start">
                                ©
                                <script>
                                    document.write(new Date().getFullYear())
                                </script>,
                                made with <i class="fa fa-heart"></i> by
                                <a href="https://www.creative-tim.com" class="font-weight-bold" target="_blank">Creative
                                    Tim</a>
                                for a better web.
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                                <li class="nav-item">
                                    <a href="https://www.creative-tim.com" class="nav-link text-muted"
                                        target="_blank">Creative Tim</a>
                                </li>
                                <li class="nav-item">
                                    <a href="https://www.creative-tim.com/presentation" class="nav-link text-muted"
                                        target="_blank">About Us</a>
                                </li>
                                <li class="nav-item">
                                    <a href="https://www.creative-tim.com/blog" class="nav-link text-muted"
                                        target="_blank">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a href="https://www.creative-tim.com/license" class="nav-link pe-0 text-muted"
                                        target="_blank">License</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>

        </div>


    </main>
    <div class="fixed-plugin">
        <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
            <i class="material-symbols-rounded py-2">settings</i>
        </a>
        <div class="card shadow-lg">
            <div class="card-header pb-0 pt-3">
                <div class="float-start">
                    <h5 class="mt-3 mb-0">Material UI Configurator</h5>
                    <p>See our dashboard options.</p>
                </div>
                <div class="float-end mt-4">
                    <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
                        <i class="material-symbols-rounded">clear</i>
                    </button>
                </div>
                <!-- End Toggle Button -->
            </div>
            <hr class="horizontal dark my-1">
            <div class="card-body pt-sm-3 pt-0">
                <!-- Sidebar Backgrounds -->
                <div>
                    <h6 class="mb-0">Sidebar Colors</h6>
                </div>
                <a href="javascript:void(0)" class="switch-trigger background-color">
                    <div class="badge-colors my-2 text-start">
                        <span class="badge filter bg-gradient-primary" data-color="primary"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-dark active" data-color="dark"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-info" data-color="info"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-success" data-color="success"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-warning" data-color="warning"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-danger" data-color="danger"
                            onclick="sidebarColor(this)"></span>
                    </div>
                </a>
                <!-- Sidenav Type -->
                <div class="mt-3">
                    <h6 class="mb-0">Sidenav Type</h6>
                    <p class="text-sm">Choose between different sidenav types.</p>
                </div>
                <div class="d-flex">
                    <button class="btn bg-gradient-dark px-3 mb-2" data-class="bg-gradient-dark"
                        onclick="sidebarType(this)">Dark</button>
                    <button class="btn bg-gradient-dark px-3 mb-2 ms-2" data-class="bg-transparent"
                        onclick="sidebarType(this)">Transparent</button>
                    <button class="btn bg-gradient-dark px-3 mb-2  active ms-2" data-class="bg-white"
                        onclick="sidebarType(this)">White</button>
                </div>
                <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
                <!-- Navbar Fixed -->
                <div class="mt-3 d-flex">
                    <h6 class="mb-0">Navbar Fixed</h6>
                    <div class="form-check form-switch ps-0 ms-auto my-auto">
                        <input class="form-check-input mt-1 ms-auto" type="checkbox" id="navbarFixed"
                            onclick="navbarFixed(this)">
                    </div>
                </div>
                <hr class="horizontal dark my-3">
                <div class="mt-2 d-flex">
                    <h6 class="mb-0">Light / Dark</h6>
                    <div class="form-check form-switch ps-0 ms-auto my-auto">
                        <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version"
                            onclick="darkMode(this)">
                    </div>
                </div>
                <hr class="horizontal dark my-sm-4">
                <h6 class="mt-3">Thank you for sharing!</h6>
                {{-- <a
                    href="https://twitter.com/intent/tweet?text=Check%20Material%20UI%20Dashboard%20made%20by%20%40CreativeTim%20%23webdesign%20%23dashboard%20%23bootstrap5&amp;url=https%3A%2F%2Fwww.creative-tim.com%2Fproduct%2Fsoft-ui-dashboard"
                    class="btn btn-dark mb-0 me-2" target="_blank">
                    <i class="fab fa-twitter me-1" aria-hidden="true"></i> Tweet
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.creative-tim.com/product/material-dashboard"
                    class="btn btn-dark mb-0 me-2" target="_blank">
                    <i class="fab fa-facebook-square me-1" aria-hidden="true"></i> Share
                </a> --}}
            </div>
        </div>
    </div>
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('admin_asset/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('admin_asset/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admin_asset/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin_asset/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <script>
        setTimeout(function () {
            let alertNode = document.querySelector('.alert');
            if (alertNode) {
                let alert = bootstrap.Alert.getOrCreateInstance(alertNode);
                alert.close();
            }
        }, 5000);
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('admin_asset/js/material-dashboard.min.js?v=3.2.0') }}"></script>
    <script src="{{ asset('admin_asset/js/notification.js') }}"></script>
</body>

</html>