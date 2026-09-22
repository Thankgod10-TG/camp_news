<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Campus News — Student Information Portal')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/notification.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('home_asset/css/post.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Page-specific styles (used by the Manage Posts page) --}}
    @stack('styles')
</head>

<body>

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


    {{-- ═══════════════════════════════════════════════════════════════
    PAGE BODY

    If a child view defines @section('page_content') (e.g. Manage
    Posts), that replaces everything between the navbar and the
    footer. Otherwise the normal home layout is shown: emergency
    bar, ticker, hero, main content and sidebar.
    ═══════════════════════════════════════════════════════════════ --}}
    @hasSection('page_content')

        @yield('page_content')

    @else

        <!-- ═══ EMERGENCY BAR ═══ -->
        <div id="emergencyBar">
            @include('home.emergency_bar')
        </div>

        <!-- ═══ INFO TICKER ═══ -->
        <div class="info-ticker">

            <i class="ti ti-info-circle" aria-hidden="true"></i>

            <div class="ticker-text" id="tickerText">

                @if($tickerEvents->count())

                    @foreach($tickerEvents as $event)

                        <span class="ticker-item" style="{{ $loop->first ? 'display:inline;' : 'display:none;' }}">

                            {{ $event->title }}

                            @if($event->event_date)
                                — {{ \Carbon\Carbon::parse($event->event_date)->format('D, M j') }}
                            @endif

                            @if($event->location)
                                — {{ $event->location }}
                            @endif

                        </span>

                    @endforeach

                @else

                    <span class="ticker-item">
                        No upcoming events at the moment.
                    </span>

                @endif

            </div>
            <a href="{{ route('event.show') }}" class="ticker-all">
                View all →
            </a>

        </div>

        <!-- ═══ HERO ═══ -->
        <div class="hero">
            @include('home.hero')
        </div>

        <!-- ═══ MAIN LAYOUT ═══ -->
        <div class="layout">
            @yield('home_main_content')

            <aside class="sidebar">

                <!-- Weather -->
                <div class="weather">

                    @if($weather)

                        <div class="w-title">
                            <i class="ti ti-sun" aria-hidden="true"></i>
                            Campus weather today
                        </div>

                        <div class="w-main">
                            <div>
                                <div class="w-temp">{{ $weather['temperature'] }}°C</div>
                                <div class="w-desc">{{ $weather['description'] }} · Abuja</div>
                            </div>

                            <div class="w-icon">
                                <i class="ti {{ $weather['icon'] }}" aria-hidden="true"></i>
                            </div>
                        </div>

                        <div class="w-grid">
                            <div class="w-item">
                                <i class="ti ti-droplet" aria-hidden="true"></i>
                                {{ $weather['humidity'] }}% humidity
                            </div>

                            <div class="w-item">
                                <i class="ti ti-wind" aria-hidden="true"></i>
                                {{ $weather['wind'] }} km/h
                            </div>

                            <div class="w-item">
                                <i class="ti ti-arrow-up" aria-hidden="true"></i>
                                High: {{ $weather['high'] }}°C
                            </div>

                            <div class="w-item">
                                <i class="ti ti-arrow-down" aria-hidden="true"></i>
                                Low: {{ $weather['low'] }}°C
                            </div>
                        </div>

                    @else

                        <div class="w-title">
                            <i class="ti ti-cloud-off" aria-hidden="true"></i>
                            Campus weather today
                        </div>

                        <div class="w-desc">
                            Weather information is temporarily unavailable.
                        </div>

                    @endif

                </div>



                <!-- Recent Posts -->
                {{-- ================================================= --}}
                {{-- RECENT POSTS --}}
                {{-- ================================================= --}}

                <div class="sc recent-posts-card">

                    <div class="sc-title">

                        <i class="ti ti-clock"></i>

                        Recent Verified Posts

                    </div>


                    <div class="recent-posts-list">

                        @forelse($recentPosts as $recent)

                                        <a href="{{ route('post_details.show', $recent->slug) }}" class="recent-post">

                                            {{-- IMAGE --}}

                                            @if($recent->featured_image)
                                                <div class="recent-post-image">
                                                    <img src="{{ asset('storage/' . $recent->featured_image) }}" alt="{{ $recent->title }}">
                                                </div>
                                            @else
                                                <div class="recent-post-image no-image">
                                                    <i class="ti ti-photo-off"></i>
                                                    <span>No image</span>
                                                </div>
                                            @endif

                                            {{-- CONTENT --}}

                                            <div class="recent-post-content">

                                                {{-- CATEGORY --}}

                                                <div class="recent-post-category">

                                                    {{ $recent->category->name ?? 'Campus News' }}

                                                </div>


                                                {{-- TITLE --}}

                                                <div class="recent-post-title">

                                                    {{ \Illuminate\Support\Str::limit(
                                $recent->title,
                                52
                            ) }}

                                                </div>


                                                {{-- META --}}

                                                <div class="recent-post-meta">

                                                    <span>
                                                        <i class="ti ti-clock"></i>
                                                        {{ $recent->created_at->diffForHumans() }}
                                                    </span>

                                                    <span>
                                                        <i class="ti ti-eye"></i>
                                                        {{ number_format($recent->views ?? 0) }}
                                                    </span>

                                                </div>

                                            </div>

                                        </a>

                        @empty

                            <div class="no-posts">

                                <div class="no-posts-icon">
                                    <i class="ti ti-article-off"></i>
                                </div>

                                <div>
                                    No recent posts available.
                                </div>

                            </div>

                        @endforelse

                    </div>

                </div>


                <!-- Alert Subscription
                <div class="newsletter">
                    <div class="nl-title"><i class="ti ti-bell" aria-hidden="true"></i> Alert notifications</div>
                    <div class="nl-sub">Get emergency alerts and important campus updates sent to your email instantly —
                        never miss critical information.</div>
                    <input type="email" class="nl-input" placeholder="student@university.edu.ng" id="emailInput" />
                    <button class="nl-btn" onclick="subscribe()">Subscribe to alerts</button>
                </div> -->
            </aside>
        </div>

    @endif


    <!-- ═══ MODAL ═══ -->
    <div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
        <div class="modal">
            <div class="modal-head">
                <div class="modal-title">
                    <i class="ti ti-edit" aria-hidden="true"></i> Submit a campus post
                </div>
                <button class="modal-close" onclick="closeModal()" aria-label="Close">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>

            <div class="modal-body">

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="py-2 px-3">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('store.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-row">
                        <label class="form-label">Post title *</label>
                        <input type="text" class="form-input @error('title') is-invalid @enderror" id="postTitle"
                            name="title" value="{{ old('title') }}"
                            placeholder="E.g. Library extended hours this week..." maxlength="100"
                            oninput="updateCount(this,'tc',100)" />
                        <div class="char-count"><span id="tc">{{ old('title') ? strlen(old('title')) : 0 }}</span>/100
                        </div>
                        @error('title')
                            <small class="text-red-500 small">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-row-2">
                        <div>
                            <label class="form-label">Category *</label>
                            <select class="form-input @error('category_id') is-invalid @enderror" name="category_id"
                                id="exampleFormControlSelect1">
                                <option value="">-- Select Category --</option>
                                {{-- ($categories ?? []) prevents an "undefined variable" error on pages whose
                                controller doesn't pass $categories --}}
                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>

                                @endforeach
                            </select>
                            @error('category_id')
                                <small class="text-red-500 ">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="input-group input-group-static">
                            <label class="form-label">Add image if any</label>
                            <input type="file" name="featured_image" accept="image/*"
                                class="form-input @error('image') is-invalid @enderror">
                            @error('image')
                                <small class="text-red-500 ">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row" style="margin-bottom:0;">
                        <label class="form-label">Summary *</label>
                        <textarea class="form-input @error('body') is-invalid @enderror" id="postExcerpt" name="body"
                            placeholder="Write a brief summary of the information you want to share..." maxlength="200"
                            oninput="updateCount(this,'ec',200)">{{ old('body') }}</textarea>
                        <div class="char-count"><span id="ec">{{ old('body') ? strlen(old('body')) : 0 }}</span>/200
                        </div>
                        @error('body')
                            <small class="text-red-500 ">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="ti ti-send" aria-hidden="true"></i> Submit post
                    </button>
                </form>
            </div>

            <div class="modal-foot">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <div class="modal-actions">
                    <button class="btn-draft" onclick="showToast('Draft saved!')">Save draft</button>
                </div>
            </div>
        </div>
    </div>


    <!-- ═══ FOOTER ═══ -->
    @yield('footer')

    <!-- ═══ FLOATING BUTTON ═══ -->
    @auth
        <button class="create-fab" onclick="openModal()" aria-label="Submit a post">
            <i class="ti ti-plus" aria-hidden="true"></i>
            <span>Submit post</span>
        </button>
    @endauth

    <!-- ═══ EXTRA SECTION ═══ -->
    @yield('create_post')

    @if ($errors->any() || old('title'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('modalOverlay').classList.add('show');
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


    <script>
        /* =========================================================
           MOBILE MENU
        ========================================================= */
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

                    menuBtn.setAttribute(
                        'aria-expanded',
                        'false'
                    );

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

                    menuBtn.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                    menuBtn.innerHTML =
                        '<i class="ti ti-menu-2"></i>';
                }

            });

        });


        /* =========================================================
           PROFILE DROPDOWN
        ========================================================= */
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


        document.addEventListener('click', function (event) {

            const profileWrap = document.getElementById('profileWrap');
            const profileDD = document.getElementById('profileDD');
            const profileAv = document.getElementById('profileAv');

            if (!profileWrap || !profileDD || !profileAv) {
                return;
            }

            /* Close dropdown when clicking outside */
            if (!profileWrap.contains(event.target)) {

                profileDD.classList.remove('show');
                profileAv.classList.remove('open');

            }

        });


        /* =========================================================
           SUBMIT POST MODAL
        ========================================================= */

        function openModal() {

            const modalOverlay = document.getElementById('modalOverlay');

            if (!modalOverlay) {
                console.error('Modal overlay not found.');
                return;
            }

            modalOverlay.classList.add('show');

            /* Prevent background scrolling */
            document.body.style.overflow = 'hidden';
        }


        function closeModal() {

            const modalOverlay = document.getElementById('modalOverlay');

            if (!modalOverlay) {
                console.error('Modal overlay not found.');
                return;
            }

            modalOverlay.classList.remove('show');

            /* Restore background scrolling */
            document.body.style.overflow = '';
        }


        /* Close modal when clicking the dark overlay */
        function handleOverlayClick(event) {

            const modalOverlay = document.getElementById('modalOverlay');

            if (!modalOverlay) {
                return;
            }

            /*
             * Only close when the actual overlay is clicked,
             * not when something inside the modal is clicked.
             */
            if (event.target === modalOverlay) {
                closeModal();
            }

        }


        /* =========================================================
           CHARACTER COUNTERS
        ========================================================= */

        function updateCount(element, counterId, maxLength) {

            const counter = document.getElementById(counterId);

            if (!counter) {
                return;
            }

            counter.textContent = element.value.length;
        }


        /* =========================================================
           TOAST MESSAGE
        ========================================================= */

        function showToast(message, type = 'success') {

            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');

            if (!toast || !toastMessage) {
                return;
            }

            toastMessage.textContent = message;

            toast.style.background =
                type === 'error'
                    ? '#dc2626'
                    : '#1a1a2e';

            toast.style.opacity = '1';
            toast.style.visibility = 'visible';

            clearTimeout(window.toastTimeout);

            window.toastTimeout = setTimeout(function () {

                toast.style.opacity = '0';
                toast.style.visibility = 'hidden';

            }, 3500);
        }


        /* =========================================================
           SUBMIT FORM
        ========================================================= */

        document.addEventListener('DOMContentLoaded', function () {

            const postForm = document.querySelector(
                '#modalOverlay form'
            );

            if (!postForm) {
                return;
            }

            postForm.addEventListener('submit', function () {

                const submitButton =
                    postForm.querySelector('.btn-submit');

                if (submitButton) {

                    submitButton.disabled = true;

                    submitButton.innerHTML =
                        '<i class="ti ti-loader-2"></i> Submitting...';
                }

            });

        });
    </script>

    <script src="{{ asset('home_asset/js/notification.js') }}"></script>


    {{-- Page-specific scripts --}}
    @stack('scripts')

</body>

</html>