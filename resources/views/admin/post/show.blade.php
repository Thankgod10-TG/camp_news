@extends('admin.layouts.layout')

@section('admin_title', 'View Post')

@section('admin_layout')

    <style>
        .post-show-wrapper {
            padding: 20px;
            background: #f5f7fb;
            min-height: calc(100vh - 80px);
            overflow-x: hidden;
        }

        .post-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, .06);
            overflow: hidden;
        }

        .post-header {
            padding: 25px;
            border-bottom: 1px solid #eee;
        }

        .post-title {
            font-size: 28px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 12px;
        }

        .post-meta {
            color: #6c757d;
            font-size: 14px;
        }

        .post-body {
            padding: 30px 25px;
            line-height: 1.8;
            color: #343a40;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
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

        .action-area {
            padding: 20px 25px;
            border-top: 1px solid #eee;
            background: #fafafa;
        }

        .user-card {
            background: #fff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, .06);
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #212529;
            color: #fff;
            font-size: 24px;
            font-weight: 700;
        }

        .back-btn {
            border-radius: 10px;
        }
    </style>

    <div class="post-show-wrapper">

        {{-- BACK BUTTON --}}
        <div class="mb-3">
            <a href="{{ route('admin.post.manage') }}" class="btn btn-light back-btn">

                <i class="bi bi-arrow-left me-1"></i>
                Back to Posts

            </a>
        </div>


        <div class="row g-4">

            {{-- POST --}}
            <div class="col-lg-8">

                <div class="post-card">

                    <div class="post-header">

                        @php
                            $status = $post->moderation_status ?? 'pending';
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                            <div class="flex-grow-1">

                                <h1 class="post-title">
                                    {{ $post->title }}
                                </h1>

                                <div class="post-meta">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $post->created_at?->format('d M Y, h:i A') }}

                                </div>

                            </div>


                            <div>

                                <span class="status-badge status-{{ $status }}">

                                    @if($status === 'verified')

                                        <i class="bi bi-check-circle me-1"></i>
                                        Verified

                                    @elseif($status === 'not_verified')

                                        <i class="bi bi-dash-circle me-1"></i>
                                        Not Verified

                                    @elseif($status === 'fake')

                                        <i class="bi bi-exclamation-octagon me-1"></i>
                                        Fake

                                    @else

                                        <i class="bi bi-clock me-1"></i>
                                        Pending

                                    @endif

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- CONTENT --}}
                    <div class="post-body">

                        {{ $post->content ?? $post->body ?? $post->description ?? '' }}

                    </div>


                    {{-- ACTIONS --}}
                    <div class="action-area">

                        <div class="d-flex flex-wrap gap-2">

                            {{-- VERIFY --}}
                            @if($status !== 'verified')

                                <form method="POST" action="{{ route('admin.post.verify', $post) }}">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="btn btn-success">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Verify Post

                                    </button>

                                </form>

                            @endif


                            {{-- NOT VERIFIED --}}
                            @if($status !== 'not_verified')

                                <form method="POST" action="{{ route('admin.post.not-verified', $post) }}">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="btn btn-secondary">

                                        <i class="bi bi-dash-circle me-1"></i>
                                        Not Verified

                                    </button>

                                </form>

                            @endif


                            {{-- FAKE --}}
                            @if($status !== 'fake')

                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#fakePostModal">

                                    <i class="bi bi-flag me-1"></i>
                                    Mark as Fake

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- USER INFORMATION --}}
            <div class="col-lg-4">

                <div class="user-card">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person me-2"></i>
                        Post Author
                    </h5>


                    <div class="d-flex align-items-center gap-3">

                        @if($post->user?->profile_photo)

                            <img src="{{ asset('storage/' . $post->user->profile_photo) }}" class="user-avatar" alt="Profile">

                        @else

                            <div class="user-avatar">

                                {{ strtoupper(substr($post->user->name ?? 'U', 0, 1)) }}

                            </div>

                        @endif


                        <div>

                            <h6 class="fw-bold mb-1">
                                {{ $post->user->name ?? 'Unknown User' }}
                            </h6>

                            <small class="text-muted">
                                {{ $post->user->email ?? 'No email available' }}
                            </small>

                            <div class="post-meta d-flex flex-wrap gap-3">

                                <span>
                                    <i class="bi bi-eye me-1"></i>
                                    {{ number_format($post->views ?? 0) }} Views
                                </span>

                                <span>
                                    <i class="bi bi-heart me-1"></i>
                                    {{ number_format($post->likes ?? 0) }} Likes
                                </span>

                            </div>

                        </div>

                    </div>


                    <hr class="my-4">

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Published
                        </small>

                        <strong>
                            {{ $post->created_at?->format('d M Y, h:i A') }}
                        </strong>

                    </div>


                    @if($post->updated_at)

                        <div>

                            <small class="text-muted d-block">
                                Last Updated
                            </small>

                            <strong>
                                {{ $post->updated_at->format('d M Y, h:i A') }}
                            </strong>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- FAKE POST CONFIRMATION MODAL --}}
    <div class="modal fade" id="fakePostModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="bi bi-exclamation-triangle text-danger me-2"></i>

                        Mark Post as Fake

                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    Are you sure you want to mark

                    <strong>{{ $post->title }}</strong>

                    as a fake post?

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <form method="POST" action="{{ route('admin.post.fake', $post) }}">

                        @csrf
                        @method('PUT')

                        <button type="submit" class="btn btn-danger">

                            <i class="bi bi-flag me-1"></i>

                            Mark as Fake

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection