<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Campus News — Student Information Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/extended_style.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/announcement.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/notification.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/profile.css') }}">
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
                <div class="nav-logo-name">Campus News</div>
                <div class="nav-logo-sub">Student Information Portal</div>
            </div>
        </div>


        <div class="nav-links" id="mobileNavLinks">
            <a href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Home</a>
            <a href="{{ route('announcement.show') }}">Announcements</a>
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

                    {{-- NOTIFICATION BUTTON --}}
                    <button type="button" class="notif-btn" id="notificationBtn" title="Notifications"
                        aria-label="Notifications">

                        <i class="ti ti-bell" aria-hidden="true"></i>

                        {{-- Unread dot --}}
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="notif-dot" id="notificationDot"></span>
                        @endif

                    </button>


                    {{-- NOTIFICATION DROPDOWN --}}
                    <div class="notification-dropdown" id="notificationDropdown">

                        {{-- HEADER --}}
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


                        {{-- NOTIFICATION LIST --}}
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
                                    <div>No notifications</div>
                                    <span>You're all caught up.</span>
                                </div>

                            @endforelse

                        </div>


                        {{-- VIEW ALL --}}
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

                            <a class="dd-row" href="{{ route('user.profile') }}">
                                <i class="ti ti-user"></i> My Profile
                            </a>

                            <a class="dd-row" href="{{ route('manage.post') }}">
                                <i class="ti ti-list-details"></i> Posts
                            </a>

                            <!-- <a class="dd-row" href="">
                                                <i class="ti ti-edit"></i> Submit a Post
                                            </a>

                                            <a class="dd-row" href="">
                                                <i class="ti ti-bookmark"></i> Saved Items
                                            </a>

                                            <a class="dd-row" href="">
                                                <i class="ti ti-settings"></i> Settings
                                            </a> -->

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
            <button type="button" id="mobileMenuBtn" class="mobile-menu-btn" aria-label="Open navigation menu"
                aria-expanded="false" style="
        
        width:40px;
        height:40px;
        border:1px solid rgba(255,255,255,0.25);
        border-radius:8px;
        background:rgba(255,255,255,0.10);
        color:#ffffff;
        align-items:center;
        justify-content:center;
        cursor:pointer;
        font-size:21px;
        padding:0;
        flex-shrink:0;
        position:relative;
        z-index:10001;
    ">
                <i class="ti ti-menu-2"></i>
            </button>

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

    <script src="{{ asset('home_asset/js/post.js') }}"></script>
    <script src="{{ asset('home_asset/js/notification.js') }}"></script>



    <script>
                document.addEventListener('DOMContentLoaded', function () {

            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNavLinks');

            if (!menuBtn || !mobileNav) {
                console.error('Mobile menu elements not found.');
                return;
            }

            menuBtn.addEventListener('click', function (event) {

                event.preventDefault();
                event.stopPropagation();

                mobileNav.classList.toggle('mobile-open');

                const isOpen = mobileNav.classList.contains('mobile-open');

                menuBtn.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );

                if (isOpen) {
                    menuBtn.innerHTML = '<i class="ti ti-x"></i>';
                } else {
                    menuBtn.innerHTML = '<i class="ti ti-menu-2"></i>';
                }
            });


            /* Close when clicking a link */
            mobileNav.querySelectorAll('a').forEach(function (link) {

                link.addEventListener('click', function () {

                    mobileNav.classList.remove('mobile-open');

                    menuBtn.setAttribute('aria-expanded', 'false');

                    menuBtn.innerHTML =
                        '<i class="ti ti-menu-2"></i>';
                });

            });


            /* Close when clicking outside */
            document.addEventListener('click', function (event) {

                if (
                    !mobileNav.contains(event.target) &&
                    !menuBtn.contains(event.target)
                ) {

                    mobileNav.classList.remove('mobile-open');

                    menuBtn.setAttribute('aria-expanded', 'false');

                    menuBtn.innerHTML =
                        '<i class="ti ti-menu-2"></i>';
                }

            });

        });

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

    const profileDD = document.getElementById('profileDD');
    const profileAv = document.getElementById('profileAv');

    if (!profileDD || !profileAv) {
        return;
    }

    const isOpen = profileDD.classList.contains('show');

    if (isOpen) {

        profileDD.classList.remove('show');
        profileAv.classList.remove('open');

    } else {

        profileDD.classList.add('show');
        profileAv.classList.add('open');

    }
}


document.addEventListener('click', function(event) {

    const profileWrap = document.getElementById('profileWrap');
    const profileDD = document.getElementById('profileDD');
    const profileAv = document.getElementById('profileAv');

    if (!profileWrap || !profileDD || !profileAv) {
        return;
    }

    // If click is outside the profile area, close dropdown
    if (!profileWrap.contains(event.target)) {

        profileDD.classList.remove('show');
        profileAv.classList.remove('open');

    }

});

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