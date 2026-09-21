@extends('home.layouts.extended_layout')

@section('home_main_content')

    <style>
        /* =========================================================
                       POST DETAILS PAGE
                    ========================================================= */

        .post-page {
            max-width: 1250px;
            margin: 0 auto;
            padding: 30px 20px 70px;
        }

        .post-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 28px;
        }

        .post-main {
            min-width: 0;
        }

        .post-sidebar {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }


        /* =========================================================
                       BACK BUTTON
                    ========================================================= */

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-bottom: 18px;
            padding: 8px 13px;

            border: 1px solid #e2e8f0;
            border-radius: 8px;

            background: #fff;
            color: #475569;

            text-decoration: none;

            font-size: 13px;
            font-weight: 600;

            transition: .2s ease;
        }

        .back-btn:hover {
            background: #f8fafc;
            color: #0b1730;
        }


        /* =========================================================
                       HERO
                    ========================================================= */

        .post-hero {
            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 14px;

            overflow: hidden;

            margin-bottom: 20px;
        }

        .post-image {
            width: 100%;
            height: 330px;

            object-fit: cover;
            display: block;
        }

        .post-image-placeholder {
            height: 260px;

            background: linear-gradient(135deg,
                    #0b1730,
                    #1d3557);

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff;
        }

        .post-image-placeholder i {
            font-size: 70px;
            opacity: .75;
        }


        /* =========================================================
                       HERO CONTENT
                    ========================================================= */

        .post-hero-content {
            padding: 28px;
        }


        /* =========================================================
                       CATEGORY + STATUS
                    ========================================================= */

        .post-tags {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 7px;

            margin-bottom: 12px;
        }

        .post-category,
        .post-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 10px;
            font-weight: 700;
        }

        .post-category {
            background: #edf6ff;
            border: 1px solid #b8d8f7;
            color: #1765aa;
        }

        .post-status.status-verified {
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            color: #047857;
        }

        .post-status.status-pending {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #c2410c;
        }

        .post-status.status-rejected {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .post-status i {
            font-size: 12px;
        }


        /* =========================================================
                       TITLE
                    ========================================================= */

        .post-title {
            margin: 0 0 14px;

            color: #0b1730;

            font-size: 36px;
            line-height: 1.18;

            font-weight: 900;

            letter-spacing: -.8px;
        }


        /* =========================================================
                       SUMMARY
                    ========================================================= */

        .post-summary {
            color: #64748b;

            font-size: 14px;
            line-height: 1.7;
        }


        /* =========================================================
                       POST INFORMATION
                    ========================================================= */

        .post-info-grid {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 12px;

            margin-top: 22px;
        }

        .post-info-box {
            display: flex;
            align-items: flex-start;

            gap: 11px;

            padding: 14px;

            border: 1px solid #e5e7eb;
            border-radius: 10px;

            background: #fafafa;
        }

        .post-info-icon {
            width: 36px;
            height: 36px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: #fff1f2;
            color: #c8102e;
        }

        .post-info-label {
            color: #94a3b8;

            font-size: 10px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: .05em;

            margin-bottom: 3px;
        }

        .post-info-value {
            color: #0b1730;

            font-size: 13px;
            font-weight: 600;

            line-height: 1.4;
        }


        /* =========================================================
                       TAGS
                    ========================================================= */

        .tags-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 8px;

            margin-top: 22px;
        }

        .tag {
            display: inline-flex;

            padding: 5px 10px;

            border-radius: 20px;

            background: #f1f5f9;
            color: #475569;

            font-size: 10px;
            font-weight: 700;
        }

        .tag.navy {
            background: #eaf0f8;
            color: #0b1730;
        }


        /* =========================================================
                       ARTICLE
                    ========================================================= */

        .post-description-card {
            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 14px;

            padding: 28px;

            margin-bottom: 20px;
        }

        .section-heading {
            margin: 0 0 18px;

            padding-bottom: 13px;

            border-bottom: 1px solid #e5e7eb;

            color: #0b1730;

            font-size: 19px;
            font-weight: 800;
        }

        .section-heading i {
            margin-right: 5px;
        }

        .post-description {
            color: #334155;

            font-size: 14px;
            line-height: 1.85;
        }

        .post-description img {
            max-width: 100%;
            height: auto;

            border-radius: 8px;
        }

        .post-description p {
            margin-bottom: 15px;
        }

        .post-description h1,
        .post-description h2,
        .post-description h3,
        .post-description h4 {
            color: #0b1730;
            margin-top: 22px;
            margin-bottom: 10px;
        }

        .post-description ul,
        .post-description ol {
            margin-bottom: 16px;
            padding-left: 25px;
        }


        /* =========================================================
                       STATUS BOX
                    ========================================================= */

        .post-status-box {
            border: 1px solid #f7c1c1;

            background: #fff8f8;

            border-radius: 12px;

            overflow: hidden;
        }

        .post-status-title {
            padding: 13px 15px;

            border-bottom: 1px solid #f7c1c1;

            color: #c8102e;

            font-size: 13px;
            font-weight: 800;
        }

        .post-status-body {
            padding: 15px;

            color: #64748b;

            font-size: 13px;
            line-height: 1.7;
        }


        /* =========================================================
                       SIDEBAR CARD
                    ========================================================= */

        .sc {
            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            padding: 17px;
        }

        .sc-title {
            display: flex;
            align-items: center;

            gap: 7px;

            padding-bottom: 11px;
            margin-bottom: 12px;

            border-bottom: 1px solid #e5e7eb;

            color: #0b1730;

            font-size: 13px;
            font-weight: 800;
        }

        .sc-title i {
            color: #c8102e;
        }


        /* =========================================================
                       AUTHOR
                    ========================================================= */

        .post-author {
            display: flex;
            align-items: center;

            gap: 11px;
        }

        .author-avatar {
            width: 43px;
            height: 43px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #0b1730;
            color: #ffffff;

            font-size: 13px;
            font-weight: 800;
        }

        .author-name {
            color: #0b1730;

            font-size: 13px;
            font-weight: 700;
        }

        .author-role {
            color: #94a3b8;

            font-size: 11px;

            margin-top: 2px;
        }


        /* =========================================================
                       SHARE
                    ========================================================= */

        .share-btn {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 8px;

            margin-bottom: 8px;

            padding: 9px 11px;

            border: 1px solid #e2e8f0;
            border-radius: 7px;

            background: #ffffff;

            color: #475569;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;

            text-align: left;
        }

        .share-btn:hover {
            background: #f8fafc;
        }


        /* =========================================================
                       RECENT POSTS
                    ========================================================= */

        .recent-post {
            display: flex;
            align-items: flex-start;

            gap: 10px;

            padding: 10px 0;

            border-bottom: 1px solid #f1f5f9;

            text-decoration: none;
        }

        .recent-post:last-child {
            border-bottom: none;
        }

        .recent-post-image {
            width: 48px;
            height: 48px;

            flex-shrink: 0;

            overflow: hidden;

            border-radius: 7px;

            background: #f1f5f9;
        }

        .recent-post-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;
        }

        .recent-post-placeholder {
            width: 48px;
            height: 48px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 7px;

            background: #fff1f2;

            color: #c8102e;

            font-size: 20px;
        }

        .recent-post-content {
            min-width: 0;
        }

        .recent-post-title {
            color: #0b1730;

            font-size: 12px;
            line-height: 1.4;

            font-weight: 700;
        }

        .recent-post-meta {
            color: #94a3b8;

            font-size: 10px;

            margin-top: 4px;
        }


        .no-posts {
            color: #94a3b8;

            font-size: 12px;

            text-align: center;

            padding: 15px 0;
        }


        /* =========================================================
                       RESPONSIVE
                    ========================================================= */

        @media (max-width: 900px) {

            .post-layout {
                grid-template-columns: 1fr;
            }

            .post-sidebar {
                display: grid;

                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 650px) {

            .post-page {
                padding: 20px 14px 50px;
            }

            .post-title {
                font-size: 27px;
            }

            .post-image {
                height: 220px;
            }

            .post-hero-content,
            .post-description-card {
                padding: 20px;
            }

            .post-info-grid {
                grid-template-columns: 1fr;
            }

            .post-sidebar {
                display: flex;
            }

        }
    </style>


    <div class="post-page">


        {{-- ========================================================= --}}
        {{-- BACK --}}
        {{-- ========================================================= --}}

        <a href="javascript:void(0)" onclick="window.history.back()" class="back-btn">

            <i class="ti ti-arrow-left"></i>

            Back

        </a>


        <div class="post-layout">


            {{-- ===================================================== --}}
            {{-- MAIN POST --}}
            {{-- ===================================================== --}}

            <main class="post-main">


                {{-- ================================================= --}}
                {{-- POST HERO --}}
                {{-- ================================================= --}}

                <div class="post-hero">


                    {{-- IMAGE --}}

                    @if($post->featured_image)

                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="post-image">

                    @else

                        <div class="post-image-placeholder">

                            <i class="ti ti-article"></i>

                        </div>

                    @endif


                    <div class="post-hero-content">


                        {{-- ================================================= --}}
                        {{-- CATEGORY + STATUS --}}
                        {{-- ================================================= --}}

                        <div class="post-tags">


                            {{-- CATEGORY --}}

                            @if($post->category)

                                <span class="post-category">

                                    <i class="ti ti-category"></i>

                                    {{ $post->category->name }}

                                </span>

                            @else

                                <span class="post-category">

                                    <i class="ti ti-category"></i>

                                    Campus News

                                </span>

                            @endif


                            {{-- STATUS --}}

                            @if($post->status === 'published')

                                <span class="post-status status-verified">

                                    <i class="ti ti-circle-check"></i>

                                    Verified

                                </span>

                            @elseif($post->status === 'pending')

                                <span class="post-status status-pending">

                                    <i class="ti ti-clock"></i>

                                    Pending Verification

                                </span>

                            @elseif($post->status === 'rejected')

                                <span class="post-status status-rejected">

                                    <i class="ti ti-x"></i>

                                    Not Verified

                                </span>

                            @endif

                        </div>


                        {{-- ================================================= --}}
                        {{-- TITLE --}}
                        {{-- ================================================= --}}

                        <h1 class="post-title">

                            {{ $post->title }}

                        </h1>


                        {{-- ================================================= --}}
                        {{-- SHORT DESCRIPTION --}}
                        {{-- ================================================= --}}

                        @if(!empty($post->body))

                                            <div class="post-summary">

                                                {{ \Illuminate\Support\Str::limit(
                                strip_tags($post->body),
                                280
                            ) }}

                                            </div>

                        @endif


                        {{-- ================================================= --}}
                        {{-- POST INFORMATION --}}
                        {{-- ================================================= --}}

                        <div class="post-info-grid">


                            {{-- AUTHOR --}}

                            <div class="post-info-box">

                                <div class="post-info-icon">

                                    <i class="ti ti-user"></i>

                                </div>

                                <div>

                                    <div class="post-info-label">
                                        Author
                                    </div>

                                    <div class="post-info-value">

                                        {{ $post->user->name ?? 'Campus Administration' }}

                                    </div>

                                </div>

                            </div>


                            {{-- DATE --}}

                            <div class="post-info-box">

                                <div class="post-info-icon">

                                    <i class="ti ti-calendar"></i>

                                </div>

                                <div>

                                    <div class="post-info-label">
                                        Posted
                                    </div>

                                    <div class="post-info-value">

                                        {{ $post->created_at->format('F j, Y') }}

                                    </div>

                                </div>

                            </div>


                            {{-- VIEWS --}}

                            <div class="post-info-box">

                                <div class="post-info-icon">

                                    <i class="ti ti-eye"></i>

                                </div>

                                <div>

                                    <div class="post-info-label">
                                        Views
                                    </div>

                                    <div class="post-info-value">

                                        {{ number_format($post->views ?? 0) }}

                                    </div>

                                </div>

                            </div>


                            {{-- LIKES --}}

                            <div class="post-info-box">

                                <div class="post-info" style="
                display:flex !important;
                flex-direction:row !important;
                align-items:center !important;
                gap:11px !important;
                width:100% !important;
            ">

                                    <button type="button" class="like-post-btn" data-post-id="{{ $post->id }}"
                                        data-like-url="{{ route('post.like', $post->id) }}"
                                        data-liked="{{ $post->likes()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }}"
                                        style="
                    width:36px !important;
                    height:36px !important;
                    min-width:36px !important;
                    flex-shrink:0 !important;
                    border:none !important;
                    border-radius:8px !important;
                    background:#fff1f2 !important;
                    color:#c8102e !important;
                    display:flex !important;
                    align-items:center !important;
                    justify-content:center !important;
                    padding:0 !important;
                    margin:0 !important;
                    cursor:pointer !important;
                    font-size:18px !important;
                ">
                                        <i class="ti {{ $post->likes()->where('user_id', auth()->id())->exists() ? 'ti-heart-filled' : 'ti-heart' }}"
                                            style="
                        font-size:18px !important;
                        line-height:1 !important;
                    "></i>
                                    </button>

                                    <div style="
                    display:flex !important;
                    flex-direction:column !important;
                    align-items:flex-start !important;
                    justify-content:center !important;
                    gap:0 !important;
                    margin:0 !important;
                    padding:0 !important;
                ">

                                        <div style="
                        color:#94a3b8 !important;
                        font-size:10px !important;
                        font-weight:700 !important;
                        text-transform:uppercase !important;
                        letter-spacing:.05em !important;
                        line-height:1.3 !important;
                        margin:0 0 3px 0 !important;
                        padding:0 !important;
                    ">
                                            Likes
                                        </div>

                                        <div style="
                        color:#0b1730 !important;
                        font-size:13px !important;
                        font-weight:600 !important;
                        line-height:1.4 !important;
                        margin:0 !important;
                        padding:0 !important;
                    ">
                                            <span id="likes-count-{{ $post->id }}">
                                                {{ number_format($post->likes ?? 0) }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>


                        {{-- ================================================= --}}
                        {{-- TAGS --}}
                        {{-- ================================================= --}}

                        <div class="tags-row">

                            @if($post->category)

                                <span class="tag navy">

                                    {{ $post->category->name }}

                                </span>

                            @endif


                            <span class="tag">

                                Campus Post

                            </span>


                            @if($post->status === 'published')

                                <span class="tag">

                                    Verified

                                </span>

                            @elseif($post->status === 'pending')

                                <span class="tag">

                                    Pending Verification

                                </span>

                            @endif

                        </div>


                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- FULL POST --}}
                {{-- ================================================= --}}

                <div class="post-description-card">

                    <h2 class="section-heading">

                        <i class="ti ti-align-left"></i>

                        Post Details

                    </h2>


                    <div class="post-description">

                        {!! $post->body !!}

                    </div>

                </div>


            </main>


            {{-- ===================================================== --}}
            {{-- SIDEBAR --}}
            {{-- ===================================================== --}}

            <aside class="post-sidebar">


                {{-- ================================================= --}}
                {{-- STATUS --}}
                {{-- ================================================= --}}

                <div class="post-status-box">

                    <div class="post-status-title">

                        <i class="ti ti-article"></i>

                        Post Status

                    </div>


                    <div class="post-status-body">

                        @if($post->status === 'published')

                            <strong style="color:#15803d;">

                                This post has been verified and published.

                            </strong>

                        @elseif($post->status === 'pending')

                            <strong style="color:#b45309;">

                                This post is currently pending verification.

                            </strong>

                        @elseif($post->status === 'rejected')

                            <strong style="color:#b91c1c;">

                                This post was not verified.

                            </strong>

                        @else

                            This post is currently

                            <strong>

                                {{ ucfirst($post->status ?? 'unavailable') }}

                            </strong>.

                        @endif

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- AUTHOR --}}
                {{-- ================================================= --}}

                <div class="sc">

                    <div class="sc-title">

                        <i class="ti ti-user"></i>

                        Post Author

                    </div>


                    <div class="post-author">

                        <div class="author-avatar">

                            {{ strtoupper(
        substr(
            $post->user->name ?? 'UN',
            0,
            2
        )
    ) }}

                        </div>


                        <div>

                            <div class="author-name">

                                {{ $post->user->name ?? 'Campus Administration' }}

                            </div>

                            <div class="author-role">

                                Campus Contributor

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- SHARE --}}
                {{-- ================================================= --}}

                <div class="sc">

                    <div class="sc-title">

                        <i class="ti ti-share"></i>

                        Share this post

                    </div>


                    <button type="button" class="share-btn" onclick="copyPostLink()">

                        <i class="ti ti-link"></i>

                        Copy link

                    </button>


                    <button type="button" class="share-btn" onclick="sharePostWhatsApp()">

                        <i class="ti ti-brand-whatsapp"></i>

                        Share on WhatsApp

                    </button>


                    <button type="button" class="share-btn" onclick="sharePostEmail()">

                        <i class="ti ti-mail"></i>

                        Share via email

                    </button>

                </div>


                {{-- ================================================= --}}
                {{-- RECENT POSTS --}}
                {{-- ================================================= --}}

                <div class="sc">

                    <div class="sc-title">

                        <i class="ti ti-clock"></i>

                        Recent Posts

                    </div>


                    <div>

                        @forelse($recentPosts as $recent)

                                            <a href="{{ route('post_details.show', $recent->slug) }}" class="recent-post">


                                                {{-- IMAGE --}}

                                                @if($recent->featured_image)

                                                    <div class="recent-post-image">

                                                        <img src="{{ asset('storage/' . $recent->featured_image) }}" alt="{{ $recent->title }}">

                                                    </div>

                                                @else

                                                    <div class="recent-post-placeholder">

                                                        <i class="ti ti-article"></i>

                                                    </div>

                                                @endif


                                                {{-- CONTENT --}}

                                                <div class="recent-post-content">

                                                    <div class="recent-post-title">

                                                        {{ \Illuminate\Support\Str::limit(
                                $recent->title,
                                55
                            ) }}

                                                    </div>


                                                    <div class="recent-post-meta">

                                                        {{ $recent->created_at->diffForHumans() }}

                                                        ·

                                                        {{ number_format($recent->views ?? 0) }} views

                                                    </div>

                                                </div>


                                            </a>

                        @empty

                            <div class="no-posts">

                                No recent posts available.

                            </div>

                        @endforelse

                    </div>

                </div>


            </aside>


        </div>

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


        function sharePostWhatsApp() {

            const url = encodeURIComponent(window.location.href);

            const text = encodeURIComponent(
                "{{ $post->title }}"
            );

            window.open(
                "https://wa.me/?text=" + text + "%20" + url,
                "_blank"
            );

        }


        function sharePostEmail() {

            const subject = encodeURIComponent(
                "{{ $post->title }}"
            );

            const body = encodeURIComponent(
                "Check out this campus post: " + window.location.href
            );

            window.location.href =
                "mailto:?subject=" + subject + "&body=" + body;

        }

    </script>

@endsection