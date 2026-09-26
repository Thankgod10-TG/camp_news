@extends('home.layouts.extended_layout')
@section('home_main_content')
    <style>
        .page-layout main {
            min-width: 0;
        }

        .article-card {
            min-width: 0;
            max-width: 100%;
            overflow: hidden;
        }

        .article-body {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
            word-wrap: break-word;
            word-break: break-word;
        }

        .article-body p,
        .article-body div,
        .article-body span,
        .article-body a {
            max-width: 100%;
            overflow-wrap: anywhere;
            word-wrap: break-word;
            word-break: break-word;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
        }

        .article-body table {
            max-width: 100%;
            width: 100%;
            overflow-x: auto;
            display: block;
        }
    </style>
    <div class="page-layout">
        <main>

            <!-- KEY INFO BOX -->
            <div class="highlight-box hb-red">
                <div class="hb-icon"><i class="ti ti-calendar-event" aria-hidden="true" style="color:#C8102E;"></i></div>
                <div>
                    <div class="hb-title">Key dates at a glance</div>
                    <div class="hb-desc">
                        Registration portal opens: <strong>June 2, 2026</strong> &nbsp;·&nbsp;
                        Official resumption: <strong>June 9, 2026</strong> &nbsp;·&nbsp;
                        Fresh student orientation: <strong>June 7–8, 2026</strong>
                    </div>
                </div>
            </div>

<!-- ARTICLE -->
<div class="article-card">

    {{-- ANNOUNCEMENT IMAGE --}}
    @if($announcement->image)
        <div style="
            width:100%;
            margin-bottom:28px;
            overflow:hidden;
            border-radius:12px;
            background:#f1f5f9;
        ">
            <img
                src="{{ asset('storage/' . $announcement->image) }}"
                alt="{{ $announcement->title }}"
                style="
                    display:block;
                    width:100%;
                    max-width:100%;
                    height:auto;
                    max-height:500px;
                    object-fit:cover;
                "
            >
        </div>
    @endif

    <div class="article-body">

        <h1 style="
            margin: 0 0 28px;
            padding-bottom: 18px;
            color: #0b1730;
            font-size: 34px;
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -0.8px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        ">
            {{ $announcement->title }}
        </h1>

        {!! $announcement->body !!}

    </div>

    <div class="tags-row">
        @if($announcement->category)
            <span class="tag navy">
                {{ $announcement->category->name }}
            </span>
        @endif

        <span class="tag">
            {{ ucfirst($announcement->visibility) }}
        </span>
    </div>

</div>


            <!-- AUTHOR -->
            <div class="author-av">
                {{ strtoupper(substr($announcement->user->name ?? 'U', 0, 2)) }}
            </div>

            <div>
                <div class="author-name">
                    {{ $announcement->user->name ?? 'Unknown Author' }}
                </div>

                <div class="author-role">
                    Official campus announcement · Verified
                </div>
            </div>


            <!-- MORE ANNOUNCEMENTS -->

            <div class="sec-label">
                <i class="ti ti-speakerphone" aria-hidden="true"></i>
                OTHER RECENT ANNOUNCEMENTS
            </div>

            <div class="more-announcements">

                @forelse($recentAnnouncements as $recent)

                    <a href="{{ route('announcement_details.show', $recent->slug) }}" class="recent-announcement-card">

                        <div class="recent-announcement-info">

                            <h3 class="recent-announcement-title">
                                {{ $recent->title }}
                            </h3>

                            <div class="recent-announcement-date">
                                {{ $recent->created_at->format('M d, Y') }} || {{ $recent->created_at->format('h:i A') }}
                            </div>

                        </div>


                        <div class="recent-announcement-right">

                            @php
                                $category = strtolower($recent->category->name ?? 'general');

                                if ($category === 'emergency') {
                                    $badgeClass = 'critical';
                                    $badgeText = 'Emergency';
                                } elseif ($category === 'academic') {
                                    $badgeClass = 'warning';
                                    $badgeText = 'Academic';
                                } elseif ($category === 'administrative') {
                                    $badgeClass = 'advisory';
                                    $badgeText = 'Advisory';
                                } else {
                                    $badgeClass = 'info';
                                    $badgeText = 'Info';
                                }
                            @endphp

                            <span class="announcement-badge {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>

                            <i class="ti ti-arrow-right announcement-arrow"></i>

                        </div>

                    </a>

                @empty

                    <div class="no-recent-announcements">
                        No other recent announcements available.
                    </div>

                @endforelse

            </div>



        </main>

        <aside class="sidebar">

            <!-- STATUS -->
            <div class="sc" style="border-color:#F7C1C1;background:#FFF8F8;">

                <div class="sc-title" style="border-color:#F7C1C1;">

                    <i class="ti ti-alert-triangle" aria-hidden="true" style="color:var(--red);"></i>

                    {{ $announcement->status === 'published'
        ? 'This is an active notice'
        : 'Notice' }}

                </div>

                <p style="font-size:13px;color:var(--text-2);line-height:1.6;margin-bottom:12px;">

                    Posted by
                    <strong>
                        {{ $announcement->user->name ?? 'University Administration' }}
                    </strong>

                    on
                    <strong>
                        {{ $announcement->created_at->format('F j, Y') }}
                    </strong>.

                    @if($announcement->visibility === 'public')
                        This notice is available to everyone.
                    @elseif($announcement->visibility === 'students')
                        This notice affects registered students.
                    @elseif($announcement->visibility === 'staff')
                        This notice is intended for staff.
                    @endif

                </p>

            </div>

            <!-- SHARE -->
            <div class="sc">

                <div class="sc-title">

                    <i class="ti ti-share"></i>

                    Share this post

                </div>


                <button type="button" class="share-btn" onclick="copyPostLink()">

                    <i class="ti ti-link"></i>

                    Copy link

                </button>


                <button type="button" class="share-btn" onclick="shareAnnouncementWhatsApp()">

                    <i class="ti ti-brand-whatsapp"></i>

                    Share on WhatsApp

                </button>


                <button type="button" class="share-btn" onclick="shareAnnouncementEmail()">

                    <i class="ti ti-mail"></i>

                    Share via email

                </button>

            </div>

            <!-- RECENT NOTICES -->
            <div class="sc">

                <div class="sc-title">
                    <i class="ti ti-clock" aria-hidden="true"></i>
                    Recent notices
                </div>

                <div class="recent-notices">

                    @forelse($recentAnnouncements as $index => $recent)

                        <a href="{{ route('announcement.show', $recent->slug) }}" class="recent-notice">

                            <div class="recent-notice-number">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="recent-notice-content">

                                <div class="recent-notice-title">
                                    {{ $recent->title }}
                                </div>

                                <div class="recent-notice-date">
                                    {{ $recent->created_at->format('M d') }}
                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="recent-notice-empty">
                            No recent notices available.
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- ALERT SUBSCRIBE
            <div class="alert-sub">
                <div class="as-title"><i class="ti ti-bell" aria-hidden="true"></i> Get instant alerts</div>
                <div class="as-sub">Be the first to receive urgent campus notices directly in your inbox.</div>
                <input type="email" class="as-input" placeholder="student@university.edu.ng" id="emailInput" />
                <button class="as-btn" onclick="subscribe()">Subscribe to alerts</button>
            </div> -->

        </aside>
    </div>
    <script>

        function copyPostLink() {

            navigator.clipboard.writeText(window.location.href)
                .then(function () {

                    if (typeof showToast === 'function') {

                        showToast('Post link copied to clipboard!');

                    } else {

                        alert('Post link copied to clipboard!');

                    }

                })
                .catch(function () {

                    alert('Unable to copy post link.');

                });

        }


        function shareAnnouncementWhatsApp() {

            const url = encodeURIComponent(window.location.href);

            const text = encodeURIComponent(
                "{{ $announcement->title }}"
            );

            window.open(
                "https://wa.me/?text=" + text + "%20" + url,
                "_blank"
            );

        }


        function shareAnnouncementEmail() {

            const subject = encodeURIComponent(
                "{{ $announcement->title }}"
            );

            const body = encodeURIComponent(
                "Check out this campus post: " + window.location.href
            );

            window.location.href =
                "mailto:?subject=" + subject + "&body=" + body;

        }

    </script>
@endsection