@extends('home.layouts.extended_layout')

@section('home_main_content')

<div class="announcements-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">

                <a href="javascript:void(0)"
               onclick="window.history.back()"
               class="back-button" style="margin-top: 30px">

                <i class="ti ti-arrow-left"></i>

                Back

            </a>

        <div>
            <h1 class="page-title">
                Announcements
            </h1>

            <p class="page-subtitle">
                Stay updated with the latest campus announcements and official notices.
            </p>
        </div>

        <div class="announcement-count">
            {{ $announcements->total() }} Announcements
        </div>

    </div>


    {{-- ANNOUNCEMENTS --}}
    @if($announcements->count())

        <div class="announcement-list">

            @foreach($announcements as $announcement)

                <article class="announcement-card">

                    {{-- IMAGE --}}
                    @if($announcement->image)

                        <div class="announcement-image">

                            <img
                                src="{{ asset('storage/' . $announcement->image) }}"
                                alt="{{ $announcement->title }}"
                            >

                        </div>

                    @else

                        <div class="announcement-image announcement-placeholder">

                            <i class="ti ti-speakerphone"></i>

                        </div>

                    @endif


                    {{-- CONTENT --}}
                    <div class="announcement-content">

                        {{-- CATEGORY + VISIBILITY --}}
                        <div class="announcement-meta">

                            @if($announcement->category)

                                <span class="announcement-category">
                                    {{ $announcement->category->name }}
                                </span>

                            @endif

                            <span class="announcement-visibility">
                                {{ ucfirst($announcement->visibility) }}
                            </span>

                        </div>


                        {{-- TITLE --}}
                        <h2 class="announcement-title">

                            <a href="{{ route('announcement_details.show', $announcement->slug) }}">
                                {{ $announcement->title }}
                            </a>

                        </h2>


                        {{-- DESCRIPTION --}}
                        <p class="announcement-excerpt">

                            {{ Str::limit(
                                strip_tags($announcement->body),
                                220
                            ) }}

                        </p>


                        {{-- FOOTER --}}
                        <div class="announcement-footer">

                            <div class="announcement-author">

                                <div class="author-avatar">

                                    {{ strtoupper(
                                        substr(
                                            $announcement->user->name ?? 'U',
                                            0,
                                            2
                                        )
                                    ) }}

                                </div>

                                <div>

                                    <div class="author-name">
                                        {{ $announcement->user->name ?? 'University Administration' }}
                                    </div>

                                    <div class="announcement-date">

                                        {{ $announcement->created_at->format('M d, Y') }}

                                    </div>

                                </div>

                            </div>


                            {{-- DETAILS BUTTON --}}
                            <a
                                href="{{ route('announcement_details.show', $announcement->slug) }}"
                                class="read-announcement"
                            >
                                Read Announcement

                                <i class="ti ti-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- PAGINATION --}}
        <div class="announcement-pagination">

            {{ $announcements->links() }}

        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="empty-announcements">

            <div class="empty-icon">
                <i class="ti ti-speakerphone"></i>
            </div>

            <h2>No announcements available</h2>

            <p>
                There are currently no published announcements.
                Please check back later.
            </p>

            <a
                href="{{ route('user.dashboard') }}"
                class="back-home"
            >
                Back to Home
            </a>

        </div>

    @endif

</div>


<style>

.announcements-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
}


/* HEADER */

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.page-title {
    margin: 0 0 6px;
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

.announcement-count {
    background: #fcebed;
    color: #c8102e;
    padding: 9px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}


/* LIST */

.announcement-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
}


/* CARD */

.announcement-card {
    display: flex;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    transition: 0.2s ease;
}

.announcement-card:hover {
    border-color: #d1d5db;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
}


/* IMAGE */

.announcement-image {
    width: 230px;
    min-width: 230px;
    height: 230px;
    overflow: hidden;
    background: #f5f5f5;
}

.announcement-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.announcement-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #c8102e;
    font-size: 45px;
}


/* CONTENT */

.announcement-content {
    flex: 1;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
}


/* META */

.announcement-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.announcement-category,
.announcement-visibility {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
}

.announcement-category {
    background: #eef2ff;
    color: #3730a3;
}

.announcement-visibility {
    background: #f3f4f6;
    color: #4b5563;
}


/* TITLE */

.announcement-title {
    margin: 0 0 10px;
    font-size: 21px;
    line-height: 1.35;
    font-weight: 800;
}

.announcement-title a {
    color: #171717;
    text-decoration: none;
}

.announcement-title a:hover {
    color: #c8102e;
}


/* EXCERPT */

.announcement-excerpt {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
    line-height: 1.7;
}


/* FOOTER */

.announcement-footer {
    margin-top: auto;
    padding-top: 20px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}


.announcement-author {
    display: flex;
    align-items: center;
    gap: 10px;
}

.author-avatar {
    width: 36px;
    height: 36px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #172554;
    color: #ffffff;

    font-size: 11px;
    font-weight: 800;
}

.author-name {
    font-size: 12px;
    font-weight: 700;
    color: #374151;
}

.announcement-date {
    margin-top: 2px;
    font-size: 11px;
    color: #9ca3af;
}


/* BUTTON */

.read-announcement {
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

    transition: 0.2s ease;
}

.read-announcement:hover {
    background: #a50d25;
    color: #ffffff;
}

.read-announcement i {
    font-size: 15px;
}


/* PAGINATION */

.announcement-pagination {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}


/* EMPTY */

.empty-announcements {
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

.empty-announcements h2 {
    margin: 0 0 8px;
    font-size: 21px;
}

.empty-announcements p {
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


/* MOBILE */

@media (max-width: 700px) {

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .announcement-card {
        flex-direction: column;
    }

    .announcement-image {
        width: 100%;
        min-width: 100%;
        height: 190px;
    }

    .announcement-content {
        padding: 18px;
    }

    .announcement-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .read-announcement {
        width: 100%;
        justify-content: center;
    }

}

</style>

@endsection