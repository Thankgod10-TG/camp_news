<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>UniCampus — Student Information Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/extended_style.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/announcement.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/notification.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    {{--
    <pre
        style="background: rgba(27, 185, 27, 0.733);padding:20px;">SESSION SUCCESS: {{ session('success') ?? 'NOTHING HERE' }}</pre>
    --}}

    <div id="toast" style="
                position: fixed;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);

        background: #1a1a2ed0;
        color: #f0f0f4;

        min-width: 320px;
        max-width: 420px;

        padding: 10px 22px;
        border-radius: 16px;

        font-size: 13px;
        font-weight: 500;
        text-align: center;

        opacity: 0;
        visibility: hidden;
        pointer-events: none;

        z-index: 9999;

        transition: opacity 0.3s ease, visibility 0.3s ease;
    ">
        <span id="toastMessage"></span>
    </div>



    <!-- ═══ NAVBAR ═══ -->
    <nav class="nav">
        <div class="nav-logo">
            <div class="nav-logo-icon">U</div>
            <div>
                <div class="nav-logo-name">UniCampus</div>
                <div class="nav-logo-sub">Student Information Portal</div>
            </div>
        </div>
        <div class="nav-links">
            <a href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Home</a>
            <a href="{{ route('announcement.show') }}"
                class="{{ request()->routeIs('announcement.show') ? 'active' : '' }}">Announcements</a>
            <a href="{{ route('event.show') }}">Events</a>
            <a href="{{ route('post.index') }}">Posts</a>
        </div>
        <div class="nav-right">
            <div class="nav-search">
                <i class="ti ti-search" aria-hidden="true"></i>
                <input type="text" placeholder="Search campus info..." id="searchInput" />
            </div>
            @auth

                <div class="notification-wrapper">

                    {{-- ========================================================= --}}
                    {{-- NOTIFICATION BUTTON --}}
                    {{-- ========================================================= --}}

                    <button type="button" class="notif-btn" id="notificationBtn" title="Notifications"
                        aria-label="Notifications">

                        <i class="ti ti-bell" aria-hidden="true"></i>

                        {{-- Unread dot --}}
                        @if(auth()->user()->unreadNotifications->count() > 0)

                            <span class="notif-dot" id="notificationDot"></span>

                        @endif

                    </button>


                    {{-- ========================================================= --}}
                    {{-- NOTIFICATION DROPDOWN --}}
                    {{-- ========================================================= --}}

                    <div class="notification-dropdown" id="notificationDropdown">

                        {{-- ===================================================== --}}
                        {{-- HEADER --}}
                        {{-- ===================================================== --}}

                        <div class="notification-dropdown-header">

                            <div>

                                <div class="notification-heading">
                                    Notifications
                                </div>

                                <div class="notification-count-text" id="notificationCount">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                    unread
                                </div>

                            </div>


                            {{-- MARK ALL READ --}}
                            @if(auth()->user()->unreadNotifications->count() > 0)

                                <button type="button" class="mark-all-read" id="markAllRead"
                                    data-url="{{ route('notifications.markAllRead') }}">
                                    Mark all read
                                </button>

                            @endif

                        </div>


                        {{-- ===================================================== --}}
                        {{-- NOTIFICATION LIST --}}
                        {{-- ===================================================== --}}

                        <div class="notification-list" id="notificationList">

                            @forelse(auth()->user()->notifications->take(10) as $index => $notification)

                                <a href="{{ $notification->data['url'] ?? '#' }}" class="
                                            notification-item

                                            {{ is_null($notification->read_at) ? 'unread' : '' }}

                                            @if($index >= 5)
                                                notification-extra hidden-notification
                                            @endif
                                        ">

                                    {{-- ICON --}}
                                    <div class="notification-item-icon">

                                        @if(($notification->data['type'] ?? '') === 'post')

                                            <i class="ti ti-file-text"></i>

                                        @elseif(($notification->data['type'] ?? '') === 'announcement')

                                            <i class="ti ti-speakerphone"></i>

                                        @elseif(($notification->data['type'] ?? '') === 'event')

                                            <i class="ti ti-calendar-event"></i>

                                        @else

                                            <i class="ti ti-bell"></i>

                                        @endif

                                    </div>


                                    {{-- CONTENT --}}
                                    <div class="notification-item-content">

                                        <div class="notification-item-title">

                                            {{ $notification->data['title'] ?? 'New notification' }}

                                        </div>


                                        <div class="notification-item-message">

                                            {{ $notification->data['message'] ?? '' }}

                                        </div>


                                        <div class="notification-item-time">

                                            {{ $notification->created_at->diffForHumans() }}

                                        </div>

                                    </div>


                                    {{-- UNREAD INDICATOR --}}
                                    @if(is_null($notification->read_at))

                                        <span class="notification-item-unread"></span>

                                    @endif

                                </a>

                            @empty

                                <div class="notification-empty">

                                    <i class="ti ti-bell-off"></i>

                                    <div>
                                        No notifications
                                    </div>

                                    <span>
                                        You're all caught up.
                                    </span>

                                </div>

                            @endforelse

                        </div>


                        {{-- ===================================================== --}}
                        {{-- VIEW ALL --}}
                        {{-- ===================================================== --}}

                        @if(auth()->user()->notifications->count() > 5)

                            <div class="notification-footer">

                                <button type="button" id="viewAllNotifications">
                                    View all notifications
                                </button>

                            </div>

                        @endif

                    </div>

                </div>


            @endauth
            <div class="profile-section">

                @guest
                    <!-- Show Sign In Button -->
                    <a href="{{ route('login') }}" class="sign_in">
                        <i class="ti ti-login"></i> Sign In
                    </a>
                @endguest

                @auth
                    <!-- Show Profile Dropdown -->
                    <div class="profile-wrap" id="profileWrap">
                        <div class="profile-av" id="profileAv" onclick="toggleDD()" title="Account menu">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <div class="dropdown" id="profileDD">
                            <div class="dd-hd">
                                <div class="dd-name">{{ Auth::user()->name }}</div>
                                <div class="dd-email">{{ Auth::user()->email }}</div>
                            </div>

                            <a class="dd-row" href="">
                                <i class="ti ti-user"></i> My Profile
                            </a>

                            <a class="dd-row" href="{{ route('manage.post') }}">
                                <i class="ti ti-list-details "></i> Posts
                            </a>

                            <a class="dd-row" href="">
                                <i class="ti ti-edit"></i> Submit a Post
                            </a>

                            <a class="dd-row" href="">
                                <i class="ti ti-bookmark"></i> Saved Items
                            </a>


                            <a class="dd-row" href="">
                                <i class="ti ti-settings"></i> Settings
                            </a>

                            <div class="dd-div"></div>

                            <!-- Logout -->
                            <form action="{{ route('logout') }}" method="POST" style="all: unset;">
                                @csrf
                                <button type="submit" class="logout dd-row danger">
                                    <i class="ti ti-logout"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth

            </div>
        </div>
    </nav>

    <!-- PAGE HERO -->
    <div class="page-hero">
        <div class="page-hero-inner">
            <div class="breadcrumb">
                <a href="../index.html">Home</a>
                <i class="ti ti-chevron-right" aria-hidden="true"></i>
                <a href="#">Announcements</a>
                <i class="ti ti-chevron-right" aria-hidden="true"></i>
                <span style="color:var(--navy-light);">Resumption date confirmed</span>
            </div>
            <div class="type-badge tb-urgent">
                <i class="ti ti-alert-circle" aria-hidden="true" style="font-size:13px;"></i>
                Urgent announcement
            </div>
            <div class="page-title " style="color:white;">Resumption date confirmed: second semester begins June 9, 2026
            </div>
            <div class="page-meta">
                <div class="pm-av">VC</div>
                <div class="pm-txt">
                    <strong>Vice Chancellor's Office</strong>
                    <span style="color:var(--navy-dim);"> · </span>May 28, 2026
                    <span style="color:var(--navy-dim);"> · </span>Official notice
                    <span style="color:var(--navy-dim);"> · </span>3 min read
                </div>
                <span class="htag red">Urgent</span>
                <span class="htag">Academic</span>
                <span class="htag">All students</span>
            </div>
        </div>
    </div>



    @yield('home_main_content')




    <!-- ═══ FLOATING BUTTON ═══ -->
    @auth
        <button class="create-fab" onclick="openModal()" aria-label="Submit a post">
            <i class="ti ti-plus" aria-hidden="true"></i>
            <span>Submit post</span>
        </button>
    @endauth
    <!-- ═══ MODAL ═══ -->
    @yield('create_post')

    @if ($errors->any() || old('title'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('modalOverlay').classList.add('show'); // match whatever class opens your modal
            });
        </script>
    @endif


    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');

            toastMessage.textContent = message;

            toast.style.background =
                type === 'error' ? '#dc2626' : '#1a1a2e';

            toast.style.opacity = '1';
            toast.style.visibility = 'visible';

            clearTimeout(window.toastTimeout);

            window.toastTimeout = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.visibility = 'hidden';
            }, 3500);
        }
    </script>

    @if (session('success'))
        <script>
            showToast(@json(session('success')), 'success');
        </script>
    @endif

    @if (session('error'))
        <script>
            showToast(@json(session('error')), 'error');
        </script>
    @endif

    @if (session('info'))
        <script>
            showToast(@json(session('info')), 'info');
        </script>
    @endif

    <script src="{{ asset('home_asset/js/main.js') }}"></script>
    <script src="{{ asset('home_asset/js/notification.js') }}"></script>



    <script>
        const moreAnn = [{
            title: 'Water supply interruption — Main campus hostels',
            date: 'May 28, 2026',
            tag: 'Critical',
            tagCls: 'color:#791F1F;background:#FCEBEB;border-color:#F7C1C1;'
        },
        {
            title: 'Scheduled power outage — Engineering faculty today',
            date: 'May 28, 2026',
            tag: 'Warning',
            tagCls: 'color:#633806;background:#FAEEDA;border-color:#FAC775;'
        },
        {
            title: 'Security advisory: increased vigilance near back gate',
            date: 'May 27, 2026',
            tag: 'Advisory',
            tagCls: 'color:#0C447C;background:#E6F1FB;border-color:#B5D4F4;'
        },
        {
            title: 'New subsidised cafeteria opens at Social Sciences',
            date: 'May 25, 2026',
            tag: 'Info',
            tagCls: 'color:#3B6D11;background:#EAF3DE;border-color:#C0DD97;'
        },
        ];

        document.getElementById('moreAnn').innerHTML = moreAnn.map(a => `
      <div class="more-item" onclick="showToast('Opening: ${a.title}')">
        <div style="min-width:0;flex:1;">
          <div class="more-item-title">${a.title}</div>
          <div class="more-item-date">${a.date}</div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;margin-left:12px;">
          <span style="font-size:11px;padding:2px 8px;border-radius:20px;font-weight:700;border:1px solid;${a.tagCls}">${a.tag}</span>
          <i class="ti ti-arrow-right" aria-hidden="true" style="font-size:16px;color:#ccc;"></i>
        </div>
      </div>
    `).join('');

        const recent = [{
            t: 'Postgraduate admission for 2026/2027 now open',
            d: 'May 24'
        },
        {
            t: 'Library extended hours for examination period',
            d: 'May 22'
        },
        {
            t: 'Free mental health consultations at health centre',
            d: 'May 20'
        },
        {
            t: 'NELFUND disbursement — eligible students check portal',
            d: 'May 18'
        },
        {
            t: 'New hostel allocation portal now live',
            d: 'May 15'
        },
        ];

        document.getElementById('recentNotices').innerHTML = recent.map((r, i) => `
      <div class="rp" onclick="showToast('Opening: ${r.t}')">
        <div class="rp-num">0${i + 1}</div>
        <div>
          <div class="rp-t">${r.t}</div>
          <div class="rp-d">${r.d}</div>
        </div>
      </div>
    `).join('');

        function subscribe() {
            const v = document.getElementById('emailInput').value.trim();
            if (!v || !v.includes('@')) {
                showToast('Please enter a valid email address.');
                return;
            }
            showToast('Subscribed! You will receive campus alerts instantly.');
            document.getElementById('emailInput').value = '';
        }

        let toastTimer;

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
        }

        function toggleDD() {
            const dd = document.getElementById('profileDD');
            const av = document.getElementById('profileAv');
            const open = dd.classList.contains('show');
            dd.classList.toggle('show');
            av.classList.toggle('open');
            if (!open) setTimeout(() => document.addEventListener('click', outsideClick), 0);
        }

        function outsideClick(e) {
            if (!document.getElementById('profileWrap').contains(e.target)) closeDD();
        }

        function closeDD() {
            document.getElementById('profileDD').classList.remove('show');
            document.getElementById('profileAv').classList.remove('open');
            document.removeEventListener('click', outsideClick);
        }
    </script>

</body>

</html>