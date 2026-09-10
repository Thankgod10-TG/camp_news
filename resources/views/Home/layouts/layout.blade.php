<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UniCampus — Student Information Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    {{-- <pre style="background: rgba(27, 185, 27, 0.733);padding:20px;">SESSION SUCCESS: {{ session('success') ?? 'NOTHING HERE' }}</pre> --}}

    <div id="toast"
        style="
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
            <a href="{{ route('user.dashboard') }}" class="active">Home</a>
            <a href="{{ route('user.announcement') }}">Announcements</a>
            <a href="pages/post.html">News</a>
            <a href="pages/event.html">Events</a>
            <a href="#">Resources</a>
        </div>
        <div class="nav-right">
            <div class="nav-search">
                <i class="ti ti-search" aria-hidden="true"></i>
                <input type="text" placeholder="Search campus info..." id="searchInput" />
            </div>
            <div class="notif-btn" onclick="showToast('You have 4 unread campus alerts')" title="Notifications">
                <i class="ti ti-bell" aria-hidden="true"></i>
                <span class="notif-dot"></span>
            </div>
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
                                <i class="ti ti-list-details t"></i> Posts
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

    <!-- ═══ EMERGENCY BAR ═══ -->
    <div id="emergencyBar">
        @include('home.emergency_bar')
    </div>

    <!-- ═══ INFO TICKER ═══ -->
    <div class="info-ticker">
        <i class="ti ti-info-circle" aria-hidden="true"></i>
        <div class="ticker-text" id="tickerText">Senate Building exam schedule updated for Week 12 — check student
            portal</div>
        <span class="ticker-all" onclick="showToast('Loading all campus notices...')">View all →</span>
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
                <div class="w-title"><i class="ti ti-sun" aria-hidden="true"></i> Campus weather today</div>
                <div class="w-main">
                    <div>
                        <div class="w-temp">31°C</div>
                        <div class="w-desc">Partly cloudy · Abuja</div>
                    </div>
                    <div class="w-icon"><i class="ti ti-cloud-sun" aria-hidden="true"></i></div>
                </div>
                <div class="w-grid">
                    <div class="w-item"><i class="ti ti-droplet" aria-hidden="true"></i> 68% humidity</div>
                    <div class="w-item"><i class="ti ti-wind" aria-hidden="true"></i> 14 km/h</div>
                    <div class="w-item"><i class="ti ti-arrow-up" aria-hidden="true"></i> High: 34°C</div>
                    <div class="w-item"><i class="ti ti-arrow-down" aria-hidden="true"></i> Low: 26°C</div>
                </div>
            </div>

            <!-- Quick Access -->
            <div class="sc">
                <div class="sc-title"><i class="ti ti-apps" aria-hidden="true"></i> Quick access</div>
                <div id="quickLinks"></div>
            </div>

            <!-- Recent Posts -->
            <div class="sc">
                <div class="sc-title"><i class="ti ti-clock" aria-hidden="true"></i> Recent posts</div>
                <div id="recentPosts"></div>
            </div>

            <!-- Alert Subscription -->
            <div class="newsletter">
                <div class="nl-title"><i class="ti ti-bell" aria-hidden="true"></i> Alert notifications</div>
                <div class="nl-sub">Get emergency alerts and important campus updates sent to your email instantly —
                    never miss critical information.</div>
                <input type="email" class="nl-input" placeholder="student@university.edu.ng" id="emailInput" />
                <button class="nl-btn" onclick="subscribe()">Subscribe to alerts</button>
            </div>
        </aside>
    </div>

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
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert"">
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
                        <div class="char-count"><span
                                id="tc">{{ old('title') ? strlen(old('title')) : 0 }}</span>/100</div>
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
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        <div class="char-count"><span
                                id="ec">{{ old('body') ? strlen(old('body')) : 0 }}</span>/200</div>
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
    <!-- ═══ MODAL ═══ -->
    @yield('create_post')

    @if ($errors->any() || old('title'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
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

</body>

</html>
