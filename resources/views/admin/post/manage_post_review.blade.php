@extends('admin.layouts.layout')

@section('admin_title', 'Post Review')

@section('admin_layout')

<style>
    .review-page {
        padding: 20px;
        background: #f5f7fb;
        min-height: calc(100vh - 80px);
        overflow-x: hidden;
    }

    .review-header {
        background: #fff;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .05);
    }

    .review-header h3 {
        margin: 0;
        font-weight: 700;
        color: #212529;
    }

    .review-header p {
        margin: 6px 0 0;
        color: #6c757d;
    }

    .review-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .05);
        overflow: hidden;
    }

    .review-toolbar {
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .review-toolbar .form-control,
    .review-toolbar .form-select {
        min-height: 44px;
        border-radius: 10px;
    }

    .review-item {
        padding: 22px;
        border-bottom: 1px solid #eee;
        transition: .2s ease;
    }

    .review-item:last-child {
        border-bottom: 0;
    }

    .review-item:hover {
        background: #fafbfc;
    }

    .post-title {
        color: #212529;
        font-size: 17px;
        font-weight: 700;
        text-decoration: none;
    }

    .post-title:hover {
        color: #0d6efd;
    }

    .post-excerpt {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.6;
        margin-top: 7px;
    }

    .post-meta {
        color: #6c757d;
        font-size: 12px;
        margin-top: 12px;
    }

    .author-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        background: #212529;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-verified {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-not_verified {
        background: #e2e3e5;
        color: #41464b;
    }

    .status-fake {
        background: #f8d7da;
        color: #842029;
    }

    .review-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .review-actions .btn {
        border-radius: 9px;
        min-height: 38px;
    }

    .empty-review {
        padding: 75px 20px;
        text-align: center;
        color: #6c757d;
    }

    .empty-review i {
        font-size: 48px;
        display: block;
        margin-bottom: 15px;
    }

    .stats-box {
        background: #fff;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .05);
        height: 100%;
    }

    .stats-label {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 4px;
    }

    .stats-number {
        font-size: 25px;
        font-weight: 700;
        color: #212529;
    }

    .pagination-wrapper {
        padding: 20px;
        border-top: 1px solid #eee;
    }

    @media (max-width: 768px) {
        .review-page {
            padding: 12px;
        }

        .review-header {
            padding: 18px;
        }

        .review-item {
            padding: 17px;
        }
    }
</style>

<div class="review-page">

    {{-- HEADER --}}
    <div class="review-header">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h3>
                    <i class="bi bi-clipboard-check me-2"></i>
                    Post Review
                </h3>

                <p>
                    Review submitted posts and determine their moderation status.
                </p>
            </div>

            <a href="{{ route('admin.post.manage') }}"
               class="btn btn-dark"
               style="border-radius:10px;">

                <i class="bi bi-files me-1"></i>
                All Posts

            </a>

        </div>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- ERROR MESSAGE --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            <i class="bi bi-exclamation-circle me-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- REVIEW STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">

            <div class="stats-box">

                <div class="stats-label">
                    Awaiting Review
                </div>

                <div class="stats-number">
                    {{ $pendingPosts ?? 0 }}
                </div>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stats-box">

                <div class="stats-label">
                    Verified
                </div>

                <div class="stats-number">
                    {{ $verifiedPosts ?? 0 }}
                </div>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stats-box">

                <div class="stats-label">
                    Not Verified
                </div>

                <div class="stats-number">
                    {{ $notVerifiedPosts ?? 0 }}
                </div>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stats-box">

                <div class="stats-label">
                    Fake Posts
                </div>

                <div class="stats-number">
                    {{ $fakePosts ?? 0 }}
                </div>

            </div>

        </div>

    </div>


    {{-- REVIEW LIST --}}
    <div class="review-card">

        {{-- SEARCH / FILTER --}}
        <div class="review-toolbar">

            <form method="GET"
                  action="{{ route('admin.post.review.manage') }}">

                <div class="row g-2">

                    <div class="col-lg-7">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Search posts or titles...">

                        </div>

                    </div>


                    <div class="col-lg-3">

                        <select name="status"
                                class="form-select px-2">

                            <option value="">
                                All Review Statuses
                            </option>

                            <option value="pending"
                                {{ request('status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="verified"
                                {{ request('status') === 'verified' ? 'selected' : '' }}>
                                Verified
                            </option>

                            <option value="not_verified"
                                {{ request('status') === 'not_verified' ? 'selected' : '' }}>
                                Not Verified
                            </option>

                            <option value="fake"
                                {{ request('status') === 'fake' ? 'selected' : '' }}>
                                Fake
                            </option>

                        </select>

                    </div>


                    <div class="col-lg-2">

                        <button type="submit"
                                class="btn btn-dark w-100"
                                style="min-height:44px;border-radius:10px;">

                            <i class="bi bi-filter me-1"></i>
                            Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>


        {{-- POSTS --}}
        @forelse($posts as $post)

            @php
                $moderationStatus = $post->moderation_status ?? 'pending';
                $authorName = $post->user->name ?? 'Unknown User';
            @endphp


            <div class="review-item">

                <div class="row align-items-center g-3">

                    {{-- AUTHOR --}}
                    <div class="col-auto">

                        @if($post->user?->profile_photo)

                            <img src="{{ asset('storage/' . $post->user->profile_photo) }}"
                                 class="author-avatar"
                                 alt="Profile">

                        @else

                            <div class="author-avatar">

                                {{ strtoupper(substr($authorName, 0, 1)) }}

                            </div>

                        @endif

                    </div>


                    {{-- POST DETAILS --}}
                    <div class="col-lg">

                        <a href="{{ route('post.show', $post->slug) }}"
                           class="post-title">

                            {{ $post->title }}

                        </a>


                        <div class="post-excerpt">

                            {{ \Illuminate\Support\Str::limit($post->body ?? '', 220) }}

                        </div>


                        <div class="post-meta d-flex flex-wrap gap-3">

                            <span>
                                <i class="bi bi-person me-1"></i>
                                {{ $authorName }}
                            </span>

                            <span>
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $post->created_at?->format('d M Y, h:i A') }}
                            </span>

                            <span>
                                <i class="bi bi-eye me-1"></i>
                                {{ number_format($post->views ?? 0) }}
                            </span>

                            <span>
                                <i class="bi bi-heart me-1"></i>
                                {{ number_format($post->likes ?? 0) }}
                            </span>

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-lg-auto">

                        <span class="status-badge status-{{ $moderationStatus }}">

                            @if($moderationStatus === 'verified')

                                <i class="material-symbols-rounded opacity-10">verified</i>
                                Verified

                            @elseif($moderationStatus === 'not_verified')

                                <i class="material-symbols-rounded opacity-10">verified_off</i>
                                Not Verified

                            @elseif($moderationStatus === 'fake')

                                <i class="material-symbols-rounded opacity-10">dangerous</i>
                                Fake

                            @else

                                <i class="material-symbols-rounded opacity-10">pending</i>
                                Pending

                            @endif

                        </span>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="col-lg-auto">

                        <div class="review-actions">

                            {{-- VIEW --}}
                            <a href="{{ route('post.show', $post->slug) }}"
                               class="btn btn-outline-primary"
                               title="Review Post">

                                <i class="material-symbols-rounded opacity-10">reviews</i>
                                Review

                            </a>


                            {{-- VERIFY --}}
                            @if($moderationStatus !== 'verified')

                                <form method="POST"
                                      action="{{ route('admin.post.verify', $post) }}">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-outline-success">

                                        <i class="material-symbols-rounded opacity-10">verified</i>
                                        Verify

                                    </button>

                                </form>

                            @endif


                            {{-- NOT VERIFIED --}}
                            @if($moderationStatus !== 'not_verified')

                                <form method="POST"
                                      action="{{ route('admin.post.not-verified', $post) }}">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-outline-secondary">

                                        <i class="material-symbols-rounded opacity-10">verified_off</i>
                                        Not Verified

                                    </button>

                                </form>

                            @endif


                            {{-- FAKE --}}
                            @if($moderationStatus !== 'fake')

                                <button type="button"
                                        class="btn btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#fakeReviewModal{{ $post->id }}">

                                    <i class="material-symbols-rounded opacity-10">dangerous</i>
                                    Fake

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- FAKE CONFIRMATION MODAL --}}
            <div class="modal fade"
                 id="fakeReviewModal{{ $post->id }}"
                 tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content border-0 shadow">

                        <div class="modal-header">

                            <h5 class="modal-title">

                                <i class="material-symbols-rounded opacity-10">dangerous</i>

                                Mark Post as Fake

                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal">
                            </button>

                        </div>


                        <div class="modal-body">

                            <p>
                                Are you sure you want to classify this post as
                                <strong>Fake</strong>?
                            </p>

                            <div class="alert alert-warning mb-0">

                                <strong>
                                    {{ $post->title }}
                                </strong>

                                <br>

                                <small>
                                    This action will change the moderation status
                                    of this post to Fake.
                                </small>

                            </div>

                        </div>


                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal">

                                Cancel

                            </button>


                            <form method="POST"
                                  action="{{ route('admin.post.fake', $post) }}">

                                @csrf
                                @method('PUT')

                                <button type="submit"
                                        class="btn btn-danger">

                                    <i class="bi bi-flag me-1"></i>
                                    Mark as Fake

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-review">

                <i class="bi bi-clipboard-check"></i>

                <h5 class="fw-bold">
                    No Posts to Review
                </h5>

                <p class="mb-0">
                    There are currently no posts matching your review criteria.
                </p>

            </div>

        @endforelse


        {{-- PAGINATION --}}
        @if($posts->hasPages())

            <div class="pagination-wrapper">

                {{ $posts->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>


@endsection