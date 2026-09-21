@extends('home.layouts.extended_layout')

@section('home_main_content')

    <div class="posts-page">

        {{-- ========================================================= --}}
        {{-- PAGE HEADER --}}
        {{-- ========================================================= --}}

        <div class="page-header">

            <div>

                <a href="javascript:void(0)" onclick="window.history.back()" class="back-button" style="margin-top: 30px;">

                    <i class="ti ti-arrow-left"></i>
                    Back

                </a>

                <h1 class="page-title">
                    Campus Posts
                </h1>

                <p class="page-subtitle">
                    Discover the latest posts, updates, information and activities shared across campus.
                </p>

            </div>

            <div class="post-count">

                {{ $posts->total() }}

                {{ $posts->total() == 1 ? 'Post' : 'Posts' }}

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- POSTS --}}
        {{-- ========================================================= --}}

        @if($posts->count())

            <div class="post-list">

                @foreach($posts as $post)

                    <article class="post-card">

                        {{-- ================================================= --}}
                        {{-- IMAGE --}}
                        {{-- ================================================= --}}

                        @if($post->featured_image)

                            <div class="post-image">

                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">

                            </div>

                        @else

                            <div class="post-image post-placeholder">

                                <i class="ti ti-article"></i>

                            </div>

                        @endif


                        {{-- ================================================= --}}
                        {{-- CONTENT --}}
                        {{-- ================================================= --}}

                        <div class="post-content">


                            {{-- ================================================= --}}
                            {{-- CATEGORY + STATUS --}}
                            {{-- ================================================= --}}

                            <div class="post-tags">

                                {{-- CATEGORY --}}

                                @if($post->category)

                                    <span class="post-category">

                                        {{ $post->category->name }}

                                    </span>

                                @else

                                    <span class="post-category">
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

                            <h2 class="post-title">

                                <a href="{{ route('post_details.show', $post->slug) }}">

                                    {{ $post->title }}

                                </a>

                            </h2>


                            {{-- ================================================= --}}
                            {{-- EXCERPT --}}
                            {{-- ================================================= --}}

                            <p class="post-excerpt">

                                {{ \Illuminate\Support\Str::limit(
                        strip_tags($post->body),
                        250
                    ) }}

                            </p>


                            {{-- ================================================= --}}
                            {{-- POST INFORMATION --}}
                            {{-- ================================================= --}}

                            <div class="post-information">


                                {{-- AUTHOR --}}

                                <div class="post-info">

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

                                <div class="post-info">

                                    <div class="post-info-icon">

                                        <i class="ti ti-calendar"></i>

                                    </div>

                                    <div>

                                        <div class="post-info-label">
                                            Posted
                                        </div>

                                        <div class="post-info-value">

                                            {{ $post->created_at->format('M d, Y') }}

                                        </div>

                                    </div>

                                </div>


                                {{-- VIEWS --}}

                                <div class="post-info">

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

                                <div class="post-info">

                                    <button type="button" class="post-info-icon like-post-btn" data-post-id="{{ $post->id }}"
                                        style="border:none;background:none;cursor:pointer;padding:0;">

                                        <i class="ti ti-heart"></i>

                                    </button>

                                    <div>

                                        <div class="post-info-label">
                                            Likes
                                        </div>

                                        <div class="post-info-value">

                                            <span id="likes-count-{{ $post->id }}">
                                                {{ number_format($post->likes ?? 0) }}
                                            </span>

                                        </div>

                                    </div>

                                </div>


                            </div>


                            {{-- ================================================= --}}
                            {{-- FOOTER --}}
                            {{-- ================================================= --}}

                            <div class="post-footer">


                                <div class="post-author">

                                    <div class="author-avatar">

                                        {{ strtoupper(
                        substr(
                            $post->user->name ?? 'U',
                            0,
                            2
                        )
                    ) }}

                                    </div>


                                    <div>

                                        <div class="author-name">

                                            {{ $post->user->name ?? 'Campus Administration' }}

                                        </div>

                                        <div class="post-date-created">

                                            Posted
                                            {{ $post->created_at->format('M d, Y') }}

                                        </div>

                                    </div>

                                </div>


                                {{-- VIEW POST --}}

                                <a href="{{ route('post_details.show', $post->slug) }}" class="view-post">

                                    View Post

                                    <i class="ti ti-arrow-right"></i>

                                </a>

                            </div>


                        </div>

                    </article>

                @endforeach

            </div>


            {{-- ========================================================= --}}
            {{-- PAGINATION --}}
            {{-- ========================================================= --}}

            <div class="post-pagination">

                {{ $posts->links() }}

            </div>


        @else


            {{-- ========================================================= --}}
            {{-- EMPTY STATE --}}
            {{-- ========================================================= --}}

            <div class="empty-posts">

                <div class="empty-icon">

                    <i class="ti ti-article-off"></i>

                </div>


                <h2>
                    No posts available
                </h2>


                <p>

                    There are currently no campus posts available.

                    Please check back later for new campus information and updates.

                </p>


                <a href="{{ route('user.dashboard') }}" class="back-home">

                    Back to Home

                </a>

            </div>

        @endif

    </div>


    <style>
        /* =========================================================
           POSTS PAGE
        ========================================================= */

        .posts-page {

            width: 100%;

            max-width: 1100px;

            margin: 0 auto;

            box-sizing: border-box;

        }


        /* =========================================================
           HEADER
        ========================================================= */

        .page-header {

            display: flex;

            align-items: flex-end;

            justify-content: space-between;

            gap: 20px;

            margin-bottom: 28px;

        }


        .page-title {

            margin: 12px 0 6px;

            font-size: 30px;

            font-weight: 800;

            color: #171717;

        }


        .page-subtitle {

            margin: 0;

            color: #6b7280;

            font-size: 14px;

            line-height: 1.6;

        }


        .post-count {

            background: #fcebed;

            color: #c8102e;

            padding: 9px 14px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: 700;

            white-space: nowrap;

        }


        /* =========================================================
           BACK BUTTON
        ========================================================= */

        .back-button {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 11px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 7px;

            color: #475569;

            text-decoration: none;

            font-size: 11px;

            font-weight: 700;

        }


        .back-button:hover {

            background: #f8fafc;

            color: #c8102e;

        }


        /* =========================================================
           POST LIST
        ========================================================= */

        .post-list {

            display: flex;

            flex-direction: column;

            gap: 18px;

        }


        /* =========================================================
           POST CARD
        ========================================================= */

        .post-card {

            display: flex;

            width: 100%;

            min-width: 0;

            overflow: hidden;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            transition: .2s ease;

            box-sizing: border-box;

        }


        .post-card:hover {

            border-color: #d1d5db;

            box-shadow: 0 8px 25px rgba(0, 0, 0, .06);

        }


        /* =========================================================
           IMAGE
        ========================================================= */

        .post-image {

            width: 250px;

            min-width: 250px;

            height: 260px;

            overflow: hidden;

            background: #f5f5f5;

        }


        .post-image img {

            width: 100%;

            height: 100%;

            display: block;

            object-fit: cover;

        }


        .post-placeholder {

            display: flex;

            align-items: center;

            justify-content: center;

            background: linear-gradient(135deg,
                    #172554,
                    #c8102e);

            color: #ffffff;

            font-size: 55px;

        }


        /* =========================================================
           CONTENT
        ========================================================= */

        .post-content {

            flex: 1;

            min-width: 0;

            padding: 22px 24px;

            display: flex;

            flex-direction: column;

            box-sizing: border-box;

        }


        /* =========================================================
           CATEGORY + STATUS TAGS
        ========================================================= */

        .post-tags {

            display: flex;

            align-items: center;

            flex-wrap: wrap;

            gap: 7px;

            margin-bottom: 10px;

        }


        .post-category,
        .post-status {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            width: fit-content;

            padding: 5px 9px;

            border-radius: 14px;

            font-size: 10px;

            font-weight: 700;

            line-height: 1.2;

        }


        /* CATEGORY */

        .post-category {

            background: #edf6ff;

            border: 1px solid #b8d8f7;

            color: #1765aa;

        }


        /* VERIFIED */

        .status-verified {

            background: #ecfdf5;

            border: 1px solid #bbf7d0;

            color: #047857;

        }


        /* PENDING */

        .status-pending {

            background: #fff7ed;

            border: 1px solid #fed7aa;

            color: #c2410c;

        }


        /* REJECTED */

        .status-rejected {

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

            margin: 0 0 10px;

            font-size: 21px;

            line-height: 1.35;

            font-weight: 800;

        }


        .post-title a {

            color: #171717;

            text-decoration: none;

        }


        .post-title a:hover {

            color: #c8102e;

        }


        /* =========================================================
           EXCERPT
        ========================================================= */

        .post-excerpt {

            margin: 0;

            color: #6b7280;

            font-size: 14px;

            line-height: 1.7;

        }


        /* =========================================================
           POST INFORMATION
        ========================================================= */

        .post-information {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 10px;

            margin-top: 17px;

        }


        .post-info {

            display: flex;

            align-items: center;

            gap: 8px;

            min-width: 0;

        }


        .post-info-icon {

            width: 30px;

            height: 30px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #fff1f2;

            border-radius: 7px;

            color: #c8102e;

            font-size: 14px;

        }


        .post-info-label {

            font-size: 9px;

            font-weight: 700;

            color: #9ca3af;

            text-transform: uppercase;

            letter-spacing: .03em;

        }


        .post-info-value {

            margin-top: 2px;

            font-size: 11px;

            color: #374151;

            font-weight: 600;

            line-height: 1.3;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .post-footer {

            margin-top: auto;

            padding-top: 18px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

        }


        .post-author {

            display: flex;

            align-items: center;

            gap: 9px;

        }


        .author-avatar {

            width: 36px;

            height: 36px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #172554;

            color: #ffffff;

            font-size: 10px;

            font-weight: 800;

        }


        .author-name {

            font-size: 11px;

            font-weight: 700;

            color: #374151;

        }


        .post-date-created {

            margin-top: 2px;

            font-size: 10px;

            color: #9ca3af;

        }


        /* =========================================================
           VIEW BUTTON
        ========================================================= */

        .view-post {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 10px 15px;

            background: #c8102e;

            color: #ffffff;

            border-radius: 7px;

            font-size: 12px;

            font-weight: 700;

            text-decoration: none;

            transition: .2s ease;

            white-space: nowrap;

        }


        .view-post:hover {

            background: #a50d25;

            color: #ffffff;

        }


        .view-post i {

            font-size: 15px;

        }


        /* =========================================================
           PAGINATION
        ========================================================= */

        .post-pagination {

            margin-top: 30px;

            display: flex;

            justify-content: center;

        }


        /* =========================================================
           EMPTY STATE
        ========================================================= */

        .empty-posts {

            padding: 70px 20px;

            text-align: center;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

        }


        .empty-icon {

            font-size: 50px;

            color: #c8102e;

            margin-bottom: 15px;

        }


        .empty-posts h2 {

            margin: 0 0 8px;

            font-size: 21px;

        }


        .empty-posts p {

            margin: 0 auto 20px;

            max-width: 450px;

            color: #6b7280;

            font-size: 14px;

            line-height: 1.6;

        }


        .back-home {

            display: inline-block;

            padding: 10px 16px;

            background: #172554;

            color: #ffffff;

            border-radius: 7px;

            text-decoration: none;

            font-size: 13px;

            font-weight: 700;

        }


        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 750px) {

            .page-header {

                align-items: flex-start;

                flex-direction: column;

            }


            .post-card {

                flex-direction: column;

            }


            .post-image {

                width: 100%;

                min-width: 100%;

                height: 210px;

            }


            .post-content {

                padding: 18px;

            }


            .post-information {

                grid-template-columns: 1fr;

            }


            .post-footer {

                align-items: flex-start;

                flex-direction: column;

            }


            .view-post {

                width: 100%;

                justify-content: center;

            }

        }


        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 480px) {

            .posts-page {

                width: 100%;

            }


            .page-title {

                font-size: 25px;

            }


            .page-subtitle {

                font-size: 13px;

            }


            .post-title {

                font-size: 18px;

            }


            .post-excerpt {

                font-size: 13px;

            }


            .post-tags {

                gap: 5px;

            }


            .post-category,
            .post-status {

                font-size: 9px;

                padding: 5px 8px;

            }

        }
    </style>

@endsection