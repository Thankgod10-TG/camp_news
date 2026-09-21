@extends('home.layouts.extended_layout')

@section('home_main_content')

<div class="events-page">

    {{-- ========================================================= --}}
    {{-- PAGE HEADER --}}
    {{-- ========================================================= --}}

    <div class="page-header">

        <div>

            <a href="javascript:void(0)"
               onclick="window.history.back()"
               class="back-button" style="margin-top: 30px">

                <i class="ti ti-arrow-left"></i>

                Back

            </a>

            <h1 class="page-title">
                Campus Events
            </h1>

            <p class="page-subtitle">
                Discover upcoming events, activities and programmes happening across campus.
            </p>

        </div>


        <div class="event-count">

            {{ $events->total() }}

            {{ $events->total() == 1 ? 'Event' : 'Events' }}

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- EVENTS --}}
    {{-- ========================================================= --}}

    @if($events->count())

        <div class="event-list">

            @foreach($events as $event)

                <article class="event-card">


                    {{-- ================================================= --}}
                    {{-- IMAGE --}}
                    {{-- ================================================= --}}

                    @if($event->image)

                        <div class="event-image">

                            <img
                                src="{{ asset('storage/' . $event->image) }}"
                                alt="{{ $event->title }}"
                            >

                        </div>

                    @else

                        <div class="event-image event-placeholder">

                            <i class="ti ti-calendar-event"></i>

                        </div>

                    @endif


                    {{-- ================================================= --}}
                    {{-- CONTENT --}}
                    {{-- ================================================= --}}

                    <div class="event-content">


                        {{-- CATEGORY + STATUS --}}

                        <div class="event-meta">

                            @if($event->category)

                                <span class="event-category">

                                    {{ $event->category->name }}

                                </span>

                            @endif


                            @if($event->status === 'approved' && $event->is_published)

                                <span class="event-status status-active">

                                    Published

                                </span>

                            @elseif($event->status === 'pending')

                                <span class="event-status status-pending">

                                    Pending

                                </span>

                            @elseif($event->status === 'cancelled')

                                <span class="event-status status-cancelled">

                                    Cancelled

                                </span>

                            @endif

                        </div>


                        {{-- ================================================= --}}
                        {{-- TITLE --}}
                        {{-- ================================================= --}}

                        <h2 class="event-title">

                            <a href="{{ route('event.show', $event->slug) }}">

                                {{ $event->title }}

                            </a>

                        </h2>


                        {{-- ================================================= --}}
                        {{-- DESCRIPTION --}}
                        {{-- ================================================= --}}

                        <p class="event-excerpt">

                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($event->description),
                                220
                            ) }}

                        </p>


                        {{-- ================================================= --}}
                        {{-- EVENT INFORMATION --}}
                        {{-- ================================================= --}}

                        <div class="event-information">


                            {{-- DATE --}}

                            <div class="event-info">

                                <div class="event-info-icon">

                                    <i class="ti ti-calendar"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Date
                                    </div>

                                    <div class="event-info-value">

                                        @if($event->event_date)

                                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}

                                        @else

                                            TBA

                                        @endif

                                    </div>

                                </div>

                            </div>


                            {{-- TIME --}}

                            <div class="event-info">

                                <div class="event-info-icon">

                                    <i class="ti ti-clock"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Time
                                    </div>

                                    <div class="event-info-value">

                                        @if($event->start_time)

                                            {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }}

                                        @else

                                            TBA

                                        @endif

                                        @if($event->end_time)

                                            -

                                            {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}

                                        @endif

                                    </div>

                                </div>

                            </div>


                            {{-- LOCATION --}}

                            <div class="event-info">

                                <div class="event-info-icon">

                                    <i class="ti ti-map-pin"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Location
                                    </div>

                                    <div class="event-info-value">

                                        {{ $event->location ?: 'To be announced' }}

                                    </div>

                                </div>

                            </div>


                            {{-- ORGANIZER --}}

                            <div class="event-info">

                                <div class="event-info-icon">

                                    <i class="ti ti-user"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Organizer
                                    </div>

                                    <div class="event-info-value">

                                        {{ $event->organizer ?: ($event->user->name ?? 'University') }}

                                    </div>

                                </div>

                            </div>


                        </div>


                        {{-- ================================================= --}}
                        {{-- FOOTER --}}
                        {{-- ================================================= --}}

                        <div class="event-footer">


                            <div class="event-author">


                                <div class="author-avatar">

                                    {{ strtoupper(
                                        substr(
                                            $event->user->name ?? 'U',
                                            0,
                                            2
                                        )
                                    ) }}

                                </div>


                                <div>

                                    <div class="author-name">

                                        {{ $event->user->name ?? 'University Administration' }}

                                    </div>


                                    <div class="event-date-created">

                                        Posted

                                        {{ $event->created_at->format('M d, Y') }}

                                    </div>

                                </div>

                            </div>


                            {{-- VIEW EVENT --}}

                            <a
                                href="{{ route('event_details.show', $event->slug) }}"
                                class="view-event"
                            >

                                View Event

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

        <div class="event-pagination">

            {{ $events->links() }}

        </div>


    @else


        {{-- ========================================================= --}}
        {{-- EMPTY STATE --}}
        {{-- ========================================================= --}}

        <div class="empty-events">

            <div class="empty-icon">

                <i class="ti ti-calendar-event"></i>

            </div>


            <h2>
                No events available
            </h2>


            <p>

                There are currently no published events.

                Please check back later for upcoming campus activities.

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

/* =========================================================
   EVENTS PAGE
========================================================= */

.events-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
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


.event-count {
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
   LIST
========================================================= */

.event-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
}


/* =========================================================
   CARD
========================================================= */

.event-card {
    display: flex;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    transition: .2s ease;
}


.event-card:hover {
    border-color: #d1d5db;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
}


/* =========================================================
   IMAGE
========================================================= */

.event-image {
    width: 250px;
    min-width: 250px;
    height: 260px;
    overflow: hidden;
    background: #f5f5f5;
}


.event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


.event-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(
        135deg,
        #172554,
        #c8102e
    );
    color: #ffffff;
    font-size: 55px;
}


/* =========================================================
   CONTENT
========================================================= */

.event-content {
    flex: 1;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
}


/* =========================================================
   META
========================================================= */

.event-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 10px;
}


.event-category,
.event-status {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
}


.event-category {
    background: #eef2ff;
    color: #3730a3;
}


.status-active {
    background: #dcfce7;
    color: #15803d;
}


.status-pending {
    background: #fef3c7;
    color: #b45309;
}


.status-cancelled {
    background: #fee2e2;
    color: #b91c1c;
}


/* =========================================================
   TITLE
========================================================= */

.event-title {
    margin: 0 0 10px;
    font-size: 21px;
    line-height: 1.35;
    font-weight: 800;
}


.event-title a {
    color: #171717;
    text-decoration: none;
}


.event-title a:hover {
    color: #c8102e;
}


/* =========================================================
   EXCERPT
========================================================= */

.event-excerpt {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
    line-height: 1.7;
}


/* =========================================================
   EVENT INFORMATION
========================================================= */

.event-information {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 17px;
}


.event-info {
    display: flex;
    align-items: center;
    gap: 8px;
}


.event-info-icon {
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


.event-info-label {
    font-size: 9px;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .03em;
}


.event-info-value {
    margin-top: 2px;
    font-size: 11px;
    color: #374151;
    font-weight: 600;
    line-height: 1.3;
}


/* =========================================================
   FOOTER
========================================================= */

.event-footer {
    margin-top: auto;
    padding-top: 18px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}


.event-author {
    display: flex;
    align-items: center;
    gap: 9px;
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

    font-size: 10px;
    font-weight: 800;
}


.author-name {
    font-size: 11px;
    font-weight: 700;
    color: #374151;
}


.event-date-created {
    margin-top: 2px;
    font-size: 10px;
    color: #9ca3af;
}


/* =========================================================
   VIEW BUTTON
========================================================= */

.view-event {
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
}


.view-event:hover {
    background: #a50d25;
    color: #ffffff;
}


.view-event i {
    font-size: 15px;
}


/* =========================================================
   PAGINATION
========================================================= */

.event-pagination {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-events {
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


.empty-events h2 {
    margin: 0 0 8px;
    font-size: 21px;
}


.empty-events p {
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


    .event-card {
        flex-direction: column;
    }


    .event-image {
        width: 100%;
        min-width: 100%;
        height: 210px;
    }


    .event-content {
        padding: 18px;
    }


    .event-information {
        grid-template-columns: 1fr;
    }


    .event-footer {
        align-items: flex-start;
        flex-direction: column;
    }


    .view-event {
        width: 100%;
        justify-content: center;
    }

}

</style>

@endsection