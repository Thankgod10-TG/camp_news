@extends('admin.layouts.layout')

@section('admin_title')
    Post Moderation
@endsection

@section('admin_layout')

<style>

    /* =========================================================
       POST MODERATION
    ========================================================= */

    .moderation-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .moderation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .moderation-title {
        font-size: 25px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .moderation-subtitle {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 0;
    }

    .moderation-header-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .moderation-header-icon i {
        color: #fff;
        font-size: 20px;
    }

    /* =========================================================
       BENTO STATISTICS
    ========================================================= */

    .moderation-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .moderation-stat {
        background: #fff;
        border-radius: 17px;
        padding: 18px;
        border: 1px solid rgba(0, 0, 0, .05);
        box-shadow: 0 7px 22px rgba(0, 0, 0, .055);
        transition: .25s ease;
    }

    .moderation-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, .09);
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .stat-icon i {
        color: #fff;
        font-size: 15px;
    }

    .stat-number {
        font-size: 23px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .stat-label {
        font-size: 11px;
        color: #6b7280;
    }

    /* =========================================================
       MAIN BENTO
    ========================================================= */

    .moderation-main {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0, 0, 0, .05);
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
        overflow: hidden;
    }

    /* =========================================================
       TOOLBAR
    ========================================================= */

    .moderation-toolbar {
        padding: 22px 25px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .toolbar-title {
        font-size: 17px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .toolbar-description {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 0;
    }

    .moderation-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .moderation-search {
        min-width: 230px;
    }

    /* =========================================================
       POST ROW
    ========================================================= */

    .moderation-list {
        padding: 5px 25px 15px;
    }

    .moderation-post {
        display: grid;
        grid-template-columns: 55px minmax(0, 1fr) auto;
        align-items: center;
        gap: 18px;
        padding: 20px 5px;
        border-bottom: 1px solid #eeeeee;
        transition: .2s ease;
    }

    .moderation-post:last-child {
        border-bottom: none;
    }

    .moderation-post:hover {
        background: #fafafa;
        border-radius: 13px;
        padding-left: 12px;
        padding-right: 12px;
    }

    /* =========================================================
       AUTHOR AVATAR
    ========================================================= */

    .author-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .author-initial {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    /* =========================================================
       POST CONTENT
    ========================================================= */

    .moderation-post-title {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 5px;
    }

    .moderation-post-title a {
        color: inherit;
        text-decoration: none;
    }

    .moderation-post-title a:hover {
        color: #e91e63;
    }

    .moderation-excerpt {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
        margin-bottom: 7px;
    }

    .moderation-meta {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .moderation-meta span {
        color: #8b95a5;
        font-size: 11px;
    }

    .moderation-meta i {
        margin-right: 4px;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .moderation-status {
        margin-bottom: 8px;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-verified {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-not-verified {
        background: #e2e3e5;
        color: #41464b;
    }

    .status-fake {
        background: #f8d7da;
        color: #842029;
    }

    .moderation-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
    }

    /* =========================================================
       ACTIONS
    ========================================================= */

    .moderation-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .moderation-action {
        width: 36px;
        height: 36px;
        padding: 0;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .moderation-empty {
        text-align: center;
        padding: 70px 20px;
    }

    .empty-icon {
        width: 75px;
        height: 75px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
    }

    .empty-icon i {
        color: #fff;
        font-size: 28px;
    }

    .moderation-empty h5 {
        font-weight: 700;
    }

    .moderation-empty p {
        color: #6b7280;
        font-size: 13px;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1200px) {

        .moderation-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

    }

    @media (max-width: 768px) {

        .moderation-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .moderation-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .moderation-toolbar {
            align-items: stretch;
        }

        .moderation-search {
            width: 100%;
            min-width: 0;
        }

        .moderation-post {
            grid-template-columns: 50px minmax(0, 1fr);
        }

        .moderation-actions {
            grid-column: 2;
            justify-content: flex-start;
        }

    }

    @media (max-width: 480px) {

        .moderation-stats {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="container-fluid px-3 moderation-wrapper">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="moderation-header">

        <div>

            <h3 class="moderation-title">
                Post Moderation
            </h3>

            <p class="moderation-subtitle">
                Review, verify and manage posts submitted to Campus News.
            </p>

        </div>


        <div class="moderation-header-icon bg-gradient-primary">

            <i class="fas fa-shield-alt"></i>

        </div>

    </div>


    {{-- =====================================================
         SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show text-white"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =====================================================
         ERROR MESSAGE
    ====================================================== --}}

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show text-white"
             role="alert">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =====================================================
         BENTO STATISTICS
    ====================================================== --}}

    <div class="moderation-stats">


        {{-- ALL POSTS --}}

        <div class="moderation-stat">

            <div class="stat-icon bg-gradient-primary">

                <i class="fas fa-newspaper"></i>

            </div>

            <div class="stat-number">
                {{ $totalPosts }}
            </div>

            <div class="stat-label">
                All Posts
            </div>

        </div>


        {{-- PENDING --}}

        <div class="moderation-stat">

            <div class="stat-icon bg-gradient-warning">

                <i class="fas fa-clock"></i>

            </div>

            <div class="stat-number">
                {{ $pendingPosts }}
            </div>

            <div class="stat-label">
                Pending Review
            </div>

        </div>


        {{-- VERIFIED --}}

        <div class="moderation-stat">

            <div class="stat-icon bg-gradient-success">

                <i class="fas fa-check-circle"></i>

            </div>

            <div class="stat-number">
                {{ $verifiedPosts }}
            </div>

            <div class="stat-label">
                Verified
            </div>

        </div>


        {{-- NOT VERIFIED --}}

        <div class="moderation-stat">

            <div class="stat-icon bg-gradient-secondary">

                <i class="fas fa-minus-circle"></i>

            </div>

            <div class="stat-number">
                {{ $notVerifiedPosts }}
            </div>

            <div class="stat-label">
                Not Verified
            </div>

        </div>


        {{-- FAKE --}}

        <div class="moderation-stat">

            <div class="stat-icon bg-gradient-danger">

                <i class="fas fa-flag"></i>

            </div>

            <div class="stat-number">
                {{ $fakePosts }}
            </div>

            <div class="stat-label">
                Flagged as Fake
            </div>

        </div>

    </div>


    {{-- =====================================================
         MAIN MODERATION CARD
    ====================================================== --}}

    <div class="moderation-main">


        {{-- TOOLBAR --}}

        <div class="moderation-toolbar">

            <div>

                <div class="toolbar-title">
                    Submitted Posts
                </div>

                <p class="toolbar-description">
                    Review every post submitted by registered users.
                </p>

            </div>


            <div class="moderation-filters">


                {{-- SEARCH --}}

                <form method="GET"
                      action="{{ route('admin.post.manage') }}"
                      class="moderation-search">

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="fas fa-search"></i>

                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search posts or authors...">

                    </div>

                </form>


                {{-- FILTER --}}

                <form method="GET"
                      action="{{ route('admin.post.manage') }}">

                    <select name="moderation_status"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">
                            All Status
                        </option>

                        <option value="pending"
                            {{ request('moderation_status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="verified"
                            {{ request('moderation_status') === 'verified' ? 'selected' : '' }}>
                            Verified
                        </option>

                        <option value="not_verified"
                            {{ request('moderation_status') === 'not_verified' ? 'selected' : '' }}>
                            Not Verified
                        </option>

                        <option value="fake"
                            {{ request('moderation_status') === 'fake' ? 'selected' : '' }}>
                            Fake
                        </option>

                    </select>

                </form>

            </div>

        </div>


        {{-- =================================================
             POSTS
        ================================================== --}}

        <div class="moderation-list">

            @forelse($posts as $post)


                <div class="moderation-post">


                    {{-- AUTHOR AVATAR --}}

                    <div class="author-avatar bg-gradient-primary">

                        @if(optional($post->user)->profile_photo)

                            <img src="{{ asset('storage/' . $post->user->profile_photo) }}"
                                 alt="{{ optional($post->user)->name }}">

                        @else

                            <div class="author-initial">

                                {{ strtoupper(
                                    substr(
                                        optional($post->user)->name ?? 'U',
                                        0,
                                        1
                                    )
                                ) }}

                            </div>

                        @endif

                    </div>


                    {{-- POST INFORMATION --}}

                    <div>

                        <div class="moderation-post-title">

                            <a href="{{ route('admin.post.show', $post->id) }}">

                                {{ $post->title }}

                            </a>

                        </div>


                        <div class="moderation-excerpt">

                            {{ \Illuminate\Support\Str::limit(
                                strip_tags(
                                    $post->content
                                    ?? $post->body
                                    ?? $post->description
                                    ?? ''
                                ),
                                160
                            ) }}

                        </div>


                        <div class="moderation-meta">

                            <span>

                                <i class="fas fa-user"></i>

                                {{ optional($post->user)->name ?? 'Unknown Author' }}

                            </span>


                            <span>

                                <i class="fas fa-calendar"></i>

                                {{ $post->created_at?->format('d M Y, h:i A') }}

                            </span>

                        </div>

                    </div>


                    {{-- MODERATION CONTROLS --}}

                    <div class="text-end">


                        {{-- STATUS --}}

                        <div class="moderation-status">

                            @switch($post->moderation_status)

                                @case('verified')

                                    <span class="moderation-badge status-verified">

                                        <i class="fas fa-check-circle"></i>

                                        VERIFIED

                                    </span>

                                    @break


                                @case('not_verified')

                                    <span class="moderation-badge status-not-verified">

                                        <i class="fas fa-minus-circle"></i>

                                        NOT VERIFIED

                                    </span>

                                    @break


                                @case('fake')

                                    <span class="moderation-badge status-fake">

                                        <i class="fas fa-flag"></i>

                                        FAKE

                                    </span>

                                    @break


                                @default

                                    <span class="moderation-badge status-pending">

                                        <i class="fas fa-clock"></i>

                                        PENDING

                                    </span>

                            @endswitch

                        </div>


                        {{-- ACTION BUTTONS --}}

                        <div class="moderation-actions">


                            {{-- VIEW --}}

                            <a href="{{ route('admin.post.show', $post->id) }}"
                               class="btn btn-outline-info moderation-action"
                               title="Review Post">

                                <i class="material-symbols-rounded opacity-10">article</i>

                            </a>


                            {{-- VERIFY --}}

                            @if($post->moderation_status !== 'verified')

                                <form action="{{ route('admin.post.verify', $post->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-outline-success moderation-action"
                                            title="Verify Post">

                                        <i class="material-symbols-rounded opacity-10">verified</i>

                                    </button>

                                </form>

                            @endif


                            {{-- NOT VERIFIED --}}

                            @if($post->moderation_status !== 'not_verified')

                                <form action="{{ route('admin.post.not-verified', $post->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-outline-secondary moderation-action"
                                            title="Mark Not Verified">

                                        <i class="material-symbols-rounded opacity-10">verified_off</i>

                                    </button>

                                </form>

                            @endif


                            {{-- FAKE --}}

                            @if($post->moderation_status !== 'fake')

                                <button type="button"
                                        class="btn btn-outline-warning moderation-action"
                                        title="Mark as Fake"
                                        data-bs-toggle="modal"
                                        data-bs-target="#fakePostModal{{ $post->id }}">

                                    <i class="material-symbols-rounded opacity-10">dangerous</i>

                                </button>

                            @endif


                            {{-- DELETE --}}

                            <button type="button"
                                    class="btn btn-outline-danger moderation-action"
                                    title="Delete Post"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deletePostModal{{ $post->id }}">

                                <i class="material-symbols-rounded opacity-10">delete</i>

                            </button>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     MARK FAKE MODAL
                ================================================== --}}

                <div class="modal fade"
                     id="fakePostModal{{ $post->id }}"
                     tabindex="-1"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title text-warning">

                                    <i class="fas fa-flag me-2"></i>

                                    Mark Post as Fake

                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>

                            </div>


                            <div class="modal-body text-center py-4">

                                <i class="fas fa-exclamation-triangle text-warning mb-3"
                                   style="font-size:45px;">
                                </i>

                                <h6>
                                    Mark this post as fake?
                                </h6>

                                <p class="text-sm text-secondary mb-0">

                                    <strong>
                                        {{ $post->title }}
                                    </strong>

                                    <br>

                                    The post will be clearly identified as fake
                                    in the administration system.

                                </p>

                            </div>


                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary mb-0"
                                        data-bs-dismiss="modal">

                                    Cancel

                                </button>


                                <form action="{{ route('admin.post.fake', $post->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-warning mb-0">

                                        <i class="fas fa-flag me-2"></i>

                                        Mark as Fake

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     DELETE MODAL
                ================================================== --}}

                <div class="modal fade"
                     id="deletePostModal{{ $post->id }}"
                     tabindex="-1"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title text-danger">

                                    <i class="fas fa-trash me-2"></i>

                                    Delete Post

                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>

                            </div>


                            <div class="modal-body text-center py-4">

                                <i class="fas fa-trash-alt text-danger mb-3"
                                   style="font-size:45px;">
                                </i>

                                <h6>
                                    Are you sure?
                                </h6>

                                <p class="text-sm text-secondary mb-0">

                                    You are about to permanently delete:

                                    <br>

                                    <strong>
                                        {{ $post->title }}
                                    </strong>

                                    <br><br>

                                    <span class="text-danger">
                                        This action cannot be undone.
                                    </span>

                                </p>

                            </div>


                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary mb-0"
                                        data-bs-dismiss="modal">

                                    Cancel

                                </button>


                                <form action="{{ route('admin.post.destroy', $post->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger mb-0">

                                        <i class="fas fa-trash me-2"></i>

                                        Yes, Delete Post

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>


            @empty


                <div class="moderation-empty">

                    <div class="empty-icon bg-gradient-primary">

                        <i class="fas fa-check-double"></i>

                    </div>

                    <h5>
                        No Posts Found
                    </h5>

                    <p>
                        There are no posts matching your current filter.
                    </p>

                </div>


            @endforelse

        </div>


        {{-- =================================================
             PAGINATION
        ================================================== --}}

        @if($posts->hasPages())

            <div class="px-4 pb-4">

                {{ $posts->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection

