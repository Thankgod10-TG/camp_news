@extends('admin.layouts.layout')

@section('admin_title')

Admin Dashboard

@endsection

@section('admin_layout')

<div class="container-fluid px-3" style="max-width: 100%; overflow-x: hidden;">
{{-- Dashboard Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>

        <h3 class="mb-1 h4 font-weight-bolder">
            Admin Dashboard
        </h3>

        <p class="mb-0 text-sm text-secondary">
            Welcome back, {{ auth()->user()->name }}. Here is an overview of your platform.
        </p>

    </div>

    <div class="text-end">

        <p class="mb-0 text-sm text-secondary">

            {{ now()->format('l, d F Y') }}

        </p>

    </div>

</div>


{{-- Dashboard Statistics --}}
<div class="row mx-0 mb-4">

    {{-- Total Users --}}
    <div class="col-xl-3 col-md-6 px-2 mb-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col">

                        <p class="text-sm mb-1 text-secondary">
                            Total Users
                        </p>

                        <h4 class="font-weight-bolder mb-0">

                            {{ $totalUsers }}

                        </h4>

                    </div>

                    <div class="col-auto">

                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">

                            <i class="fas fa-users text-white text-lg opacity-10"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- Total Posts --}}
    <div class="col-xl-3 col-md-6 px-2 mb-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col">

                        <p class="text-sm mb-1 text-secondary">
                            Total Posts
                        </p>

                        <h4 class="font-weight-bolder mb-0">

                            {{ $totalPosts }}

                        </h4>

                    </div>

                    <div class="col-auto">

                        <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">

                            <i class="fas fa-newspaper text-white text-lg opacity-10"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Total Announcements --}}
    <div class="col-xl-3 col-md-6 px-2 mb-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col">

                        <p class="text-sm mb-1 text-secondary">
                            Announcements
                        </p>

                        <h4 class="font-weight-bolder mb-0">

                            {{ $totalAnnouncements }}

                        </h4>

                    </div>

                    <div class="col-auto">

                        <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">

                            <i class="fas fa-bullhorn text-white text-lg opacity-10"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Total Events --}}
    <div class="col-xl-3 col-md-6 px-2 mb-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col">

                        <p class="text-sm mb-1 text-secondary">
                            Total Events
                        </p>

                        <h4 class="font-weight-bolder mb-0">

                            {{ $totalEvents }}

                        </h4>

                    </div>

                    <div class="col-auto">

                        <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">

                            <i class="fas fa-calendar-alt text-white text-lg opacity-10"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- Main Dashboard Content --}}
<div class="row mx-0">

{{-- Dashboard Charts --}}

<div class="row mx-0 mb-4">

{{-- User Registration Chart --}}
<div class="col-lg-8 px-2 mb-4">

    <div class="card dashboard-card shadow-sm h-100">

        <div class="card-header pb-0 px-4">

            <h6 class="mb-1">
                User Registration Activity
            </h6>

            <p class="text-sm text-secondary mb-0">
                New users registered over the last 7 days.
            </p>

        </div>

        <div class="card-body px-4">

            <div style="height: 350px; width: 100%;">

                <canvas id="userChart"></canvas>

            </div>

        </div>

    </div>

</div>


{{-- Platform Overview --}}
<div class="col-lg-4 px-2 mb-4">

    <div class="card dashboard-card shadow-sm h-100">

        <div class="card-header pb-0 px-4">

            <h6 class="mb-1">
                Platform Overview
            </h6>

            <p class="text-sm text-secondary mb-0">
                Current platform statistics.
            </p>

        </div>

        <div class="card-body px-4">

            <div style="height: 350px; width: 100%;">

                <canvas id="overviewChart"></canvas>

            </div>

        </div>

    </div>

</div>

</div>

{{-- Post Activity Chart --}}

<div class="row mx-0 mb-4">

<div class="col-12 px-2">

    <div class="card dashboard-card shadow-sm">

        <div class="card-header pb-0 px-4">

            <h6 class="mb-1">
                Post Activity
            </h6>

            <p class="text-sm text-secondary mb-0">
                Posts created over the last 7 days.
            </p>

        </div>

        <div class="card-body px-4">

            <div style="height: 300px; width: 100%;">

                <canvas id="postChart"></canvas>

            </div>

        </div>

    </div>

</div>

</div>

@push('scripts')

<script> document.addEventListener('DOMContentLoaded', function () { /* |-------------------------------------------------------------------------- | User Registration Line Chart |-------------------------------------------------------------------------- */ const userChartCanvas = document.getElementById('userChart'); if (userChartCanvas) { new Chart(userChartCanvas, { type: 'line', data: { labels: @json(collect($userChartData)->pluck('date')), datasets: [{ label: 'New Users', data: @json(collect($userChartData)->pluck('count')), borderColor: '#5e72e4', backgroundColor: 'rgba(94, 114, 228, 0.1)', borderWidth: 3, fill: true, tension: 0.4, pointRadius: 5, pointHoverRadius: 8 }] }, options: { responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' }, animation: { duration: 1500 }, plugins: { legend: { display: true, position: 'top' }, tooltip: { enabled: true } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } }); } /* |-------------------------------------------------------------------------- | Platform Overview Doughnut Chart |-------------------------------------------------------------------------- */ const overviewChartCanvas = document.getElementById('overviewChart'); if (overviewChartCanvas) { new Chart(overviewChartCanvas, { type: 'doughnut', data: { labels: [ 'Users', 'Posts', 'Announcements', 'Events' ], datasets: [{ data: [ {{ $totalUsers }}, {{ $totalPosts }}, {{ $totalAnnouncements }}, {{ $totalEvents }} ], backgroundColor: [ '#5e72e4', '#2dce89', '#fb6340', '#f5365c' ], hoverOffset: 15, borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, animation: { animateRotate: true, duration: 1500 }, plugins: { legend: { position: 'bottom' }, tooltip: { enabled: true } } } }); } /* |-------------------------------------------------------------------------- | Post Activity Bar Chart |-------------------------------------------------------------------------- */ const postChartCanvas = document.getElementById('postChart'); if (postChartCanvas) { new Chart(postChartCanvas, { type: 'bar', data: { labels: @json(collect($postChartData)->pluck('date')), datasets: [{ label: 'Posts', data: @json(collect($postChartData)->pluck('count')), backgroundColor: 'rgba(45, 206, 137, 0.8)', borderRadius: 8, borderSkipped: false }] }, options: { responsive: true, maintainAspectRatio: false, animation: { duration: 1500 }, plugins: { legend: { display: true, position: 'top' }, tooltip: { enabled: true } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } }); } }); </script>

@endpush

    {{-- Recent Users --}}
    <div class="col-lg-6 px-2 mb-4">

        <div class="card shadow-sm h-100">

            <div class="card-header pb-0 px-4 d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="mb-0">
                        Recently Registered Users
                    </h6>

                    <p class="text-sm text-secondary mb-0">
                        Latest users on the platform
                    </p>

                </div>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-sm btn-outline-primary mb-0">

                    View All

                </a>

            </div>


            <div class="card-body px-4">

                @forelse($recentUsers as $user)

                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                        <div class="d-flex align-items-center">

                            <div class="avatar avatar-sm bg-gradient-primary me-3">

                                <span class="text-white text-sm">

                                    {{ strtoupper(substr($user->name, 0, 1)) }}

                                </span>

                            </div>


                            <div>

                                <h6 class="mb-0 text-sm">

                                    {{ $user->name }}

                                </h6>

                                <p class="mb-0 text-xs text-secondary">

                                    {{ $user->email }}

                                </p>

                            </div>

                        </div>


                        <small class="text-secondary">

                            {{ $user->created_at->diffForHumans() }}

                        </small>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <p class="text-secondary mb-0">

                            No users found.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- Recent Posts --}}
    <div class="col-lg-6 px-2 mb-4">

        <div class="card shadow-sm h-100">

            <div class="card-header pb-0 px-4">

                <h6 class="mb-0">
                    Recent Posts
                </h6>

                <p class="text-sm text-secondary mb-0">
                    Latest posts published on the platform
                </p>

            </div>


            <div class="card-body px-4">

                @forelse($recentPosts as $post)

                    <div class="py-3 border-bottom">

                        <div class="d-flex justify-content-between align-items-start gap-2">

                            <div>

                                <h6 class="mb-1 text-sm">

                                    {{ Str::limit($post->title, 45) }}

                                </h6>

                                <p class="text-xs text-secondary mb-0">

                                    By {{ $post->user->name ?? 'Unknown User' }}

                                </p>

                            </div>


                            <small class="text-secondary text-nowrap">

                                {{ $post->created_at->diffForHumans() }}

                            </small>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <p class="text-secondary mb-0">

                            No posts found.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Announcements and Events --}}

<div class="row mx-0">

{{-- Recent Announcements --}}
<div class="col-lg-6 px-2 mb-4">

    <div class="card dashboard-card shadow-sm h-100">

        <div class="card-header pb-0 px-4 d-flex justify-content-between align-items-center">

            <div>

                <h6 class="mb-1">

                    Recent Announcements

                </h6>

                <p class="text-sm text-secondary mb-0">

                    Latest announcements on the platform.

                </p>

            </div>

            <a href="#"
               class="btn btn-sm btn-outline-warning mb-0">

                View All

            </a>

        </div>


        <div class="card-body px-4">

            @forelse($recentAnnouncements as $announcement)

                <div class="recent-item py-3 px-2 border-bottom">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <div>

                            <div class="d-flex align-items-center mb-2">

                                <div class="avatar avatar-sm bg-gradient-warning me-3">

                                    <i class="fas fa-bullhorn text-white"></i>

                                </div>


                                <div>

                                    <h6 class="mb-0 text-sm">

                                        {{ Str::limit($announcement->title, 50) }}

                                    </h6>

                                </div>

                            </div>


                            @if(isset($announcement->description))

                                <p class="text-xs text-secondary mb-0">

                                    {{ Str::limit($announcement->description, 80) }}

                                </p>

                            @endif

                        </div>


                        <span class="text-xs text-secondary text-nowrap">

                            {{ $announcement->created_at->diffForHumans() }}

                        </span>

                    </div>

                </div>

            @empty

                <div class="text-center py-4">

                    <i class="fas fa-bullhorn text-secondary mb-2"
                       style="font-size: 30px;">
                    </i>

                    <p class="text-secondary mb-0">

                        No announcements found.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>


{{-- Recent Events --}}
<div class="col-lg-6 px-2 mb-4">

    <div class="card dashboard-card shadow-sm h-100">

        <div class="card-header pb-0 px-4 d-flex justify-content-between align-items-center">

            <div>

                <h6 class="mb-1">

                    Upcoming Events

                </h6>

                <p class="text-sm text-secondary mb-0">

                    Latest events on the platform.

                </p>

            </div>

            <a href="#"
               class="btn btn-sm btn-outline-danger mb-0">

                View All

            </a>

        </div>


        <div class="card-body px-4">

            @forelse($recentEvents as $event)

                <div class="recent-item py-3 px-2 border-bottom">

                    <div class="d-flex justify-content-between align-items-start gap-2">

                        <div class="d-flex align-items-start">

                            <div class="dashboard-stat-icon bg-gradient-danger me-3"
                                 style="width: 42px; height: 42px; min-width: 42px;">

                                <i class="fas fa-calendar-alt text-white"></i>

                            </div>


                            <div>

                                <h6 class="mb-1 text-sm">

                                    {{ Str::limit($event->title, 45) }}

                                </h6>


                                @if(isset($event->description))

                                    <p class="text-xs text-secondary mb-1">

                                        {{ Str::limit($event->description, 70) }}

                                    </p>

                                @endif


                                @if(isset($event->event_date))

                                    <span class="text-xs text-danger">

                                        <i class="fas fa-clock me-1"></i>

                                        {{ \Carbon\Carbon::parse($event->event_date)->format('d M, Y') }}

                                    </span>

                                @endif

                            </div>

                        </div>


                        <span class="text-xs text-secondary text-nowrap">

                            {{ $event->created_at->diffForHumans() }}

                        </span>

                    </div>

                </div>

            @empty

                <div class="text-center py-4">

                    <i class="fas fa-calendar-alt text-secondary mb-2"
                       style="font-size: 30px;">
                    </i>

                    <p class="text-secondary mb-0">

                        No events found.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>


</div>

</div>


{{-- Quick Actions --}}
<div class="row mx-0">

    <div class="col-12 px-2">

        <div class="card shadow-sm">

            <div class="card-header pb-0 px-4">

                <h6>
                    Quick Actions
                </h6>

            </div>


            <div class="card-body px-4">

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-primary">

                        <i class="fas fa-users me-2"></i>

                        Manage Users

                    </a>


                    <a href="#"
                       class="btn btn-success">

                        <i class="fas fa-newspaper me-2"></i>

                        Manage Posts

                    </a>


                    <a href="#"
                       class="btn btn-warning">

                        <i class="fas fa-bullhorn me-2"></i>

                        Announcements

                    </a>


                    <a href="#"
                       class="btn btn-danger">

                        <i class="fas fa-calendar-alt me-2"></i>

                        Manage Events

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
