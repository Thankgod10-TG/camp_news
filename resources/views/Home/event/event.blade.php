@extends('home.layouts.extended_layout')

@section('home_main_content')

<style>

    .event-page {
        max-width: 1250px;
        margin: 0 auto;
        padding: 30px 20px 70px;
    }

    .event-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 28px;
    }

    .event-main {
        min-width: 0;
    }

    .event-sidebar {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    /* BACK */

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
    }

    .back-btn:hover {
        background: #f8fafc;
        color: #0b1730;
    }

    /* HERO */

    .event-hero {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .event-image {
        width: 100%;
        height: 330px;
        object-fit: cover;
        display: block;
    }

    .event-image-placeholder {
        height: 260px;
        background: linear-gradient(
            135deg,
            #0b1730,
            #1d3557
        );
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }

    .event-image-placeholder i {
        font-size: 70px;
        opacity: .75;
    }

    .event-hero-content {
        padding: 28px;
    }

    .event-category {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 20px;
        background: #fff1f2;
        color: #c8102e;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 12px;
    }

    .event-title {
        margin: 0 0 14px;
        color: #0b1730;
        font-size: 36px;
        line-height: 1.18;
        font-weight: 900;
        letter-spacing: -.8px;
    }

    .event-summary {
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    /* EVENT INFO */

    .event-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 22px;
    }

    .event-info-box {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fafafa;
    }

    .event-info-icon {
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

    .event-info-label {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 3px;
    }

    .event-info-value {
        color: #0b1730;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
    }

    /* ARTICLE */

    .event-description-card {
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

    .event-description {
        color: #334155;
        font-size: 14px;
        line-height: 1.85;
    }

    .event-description img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }

    /* TAGS */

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

    /* STATUS */

    .event-status-box {
        border: 1px solid #f7c1c1;
        background: #fff8f8;
        border-radius: 12px;
        overflow: hidden;
    }

    .event-status-title {
        padding: 13px 15px;
        border-bottom: 1px solid #f7c1c1;
        color: #c8102e;
        font-size: 13px;
        font-weight: 800;
    }

    .event-status-body {
        padding: 15px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    /* SIDEBAR CARD */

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

    /* ORGANIZER */

    .organizer {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .organizer-avatar {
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

    .organizer-name {
        color: #0b1730;
        font-size: 13px;
        font-weight: 700;
    }

    .organizer-role {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 2px;
    }

    /* SHARE */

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

    /* REGISTER */

    .register-btn {
        width: 100%;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 12px 15px;
        border: none;
        border-radius: 8px;
        background: #c8102e;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .register-btn:hover {
        background: #a50d25;
        color: #ffffff;
    }

    .register-note {
        margin-top: 9px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.5;
        text-align: center;
    }

    /* RECENT EVENTS */

    .recent-event {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        text-decoration: none;
    }

    .recent-event:last-child {
        border-bottom: none;
    }

    .recent-event-date {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #fff1f2;
        color: #c8102e;
    }

    .recent-event-day {
        font-size: 14px;
        line-height: 1;
        font-weight: 800;
    }

    .recent-event-month {
        margin-top: 2px;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .recent-event-content {
        min-width: 0;
    }

    .recent-event-title {
        color: #0b1730;
        font-size: 12px;
        line-height: 1.4;
        font-weight: 700;
    }

    .recent-event-location {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 3px;
    }

    .no-events {
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
        padding: 15px 0;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {

        .event-layout {
            grid-template-columns: 1fr;
        }

        .event-sidebar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 650px) {

        .event-page {
            padding: 20px 14px 50px;
        }

        .event-title {
            font-size: 27px;
        }

        .event-image {
            height: 220px;
        }

        .event-hero-content,
        .event-description-card {
            padding: 20px;
        }

        .event-info-grid {
            grid-template-columns: 1fr;
        }

        .event-sidebar {
            display: flex;
        }

    }

</style>


<div class="event-page">

    {{-- ========================================================= --}}
    {{-- BACK --}}
    {{-- ========================================================= --}}

    <a href="javascript:void(0)"
       onclick="window.history.back()"
       class="back-btn">

        <i class="ti ti-arrow-left"></i>

        Back

    </a>


    <div class="event-layout">


        {{-- ===================================================== --}}
        {{-- MAIN EVENT --}}
        {{-- ===================================================== --}}

        <main class="event-main">


            {{-- ================================================= --}}
            {{-- EVENT HERO --}}
            {{-- ================================================= --}}

            <div class="event-hero">


                {{-- IMAGE --}}

                @if($event->image)

                    <img src="{{ asset('storage/' . $event->image) }}"
                         alt="{{ $event->title }}"
                         class="event-image">

                @else

                    <div class="event-image-placeholder">

                        <i class="ti ti-calendar-event"></i>

                    </div>

                @endif


                <div class="event-hero-content">


                    {{-- CATEGORY --}}

                    @if($event->category)

                        <span class="event-category">

                            <i class="ti ti-category"></i>

                            {{ $event->category->name }}

                        </span>

                    @endif


                    {{-- TITLE --}}

                    <h1 class="event-title">

                        {{ $event->title }}

                    </h1>


                    {{-- SHORT DESCRIPTION --}}

                    @if(!empty($event->description))

                        <div class="event-summary">

                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($event->description),
                                260
                            ) }}

                        </div>

                    @endif


                    {{-- EVENT INFORMATION --}}

                    <div class="event-info-grid">


                        {{-- DATE --}}

                        <div class="event-info-box">

                            <div class="event-info-icon">

                                <i class="ti ti-calendar"></i>

                            </div>

                            <div>

                                <div class="event-info-label">
                                    Event Date
                                </div>

                                <div class="event-info-value">

                                    {{ \Carbon\Carbon::parse($event->event_date)->format('F j, Y') }}

                                </div>

                            </div>

                        </div>


                        {{-- TIME --}}

                        <div class="event-info-box">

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

                                    @endif

                                    @if($event->end_time)

                                        -

                                        {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}

                                    @endif

                                </div>

                            </div>

                        </div>


                        {{-- LOCATION --}}

                        <div class="event-info-box">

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

                        <div class="event-info-box">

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


                        {{-- REGISTRATION DEADLINE --}}

                        @if($event->registration_deadline)

                            <div class="event-info-box">

                                <div class="event-info-icon">

                                    <i class="ti ti-calendar-check"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Registration Deadline
                                    </div>

                                    <div class="event-info-value">

                                        {{ \Carbon\Carbon::parse($event->registration_deadline)->format('F j, Y') }}

                                    </div>

                                </div>

                            </div>

                        @endif


                        {{-- MAX ATTENDEES --}}

                        @if($event->max_attendees)

                            <div class="event-info-box">

                                <div class="event-info-icon">

                                    <i class="ti ti-users"></i>

                                </div>

                                <div>

                                    <div class="event-info-label">
                                        Maximum Attendees
                                    </div>

                                    <div class="event-info-value">

                                        {{ number_format($event->max_attendees) }}

                                    </div>

                                </div>

                            </div>

                        @endif

                    </div>


                    {{-- TAGS --}}

                    <div class="tags-row">

                        @if($event->category)

                            <span class="tag navy">

                                {{ $event->category->name }}

                            </span>

                        @endif


                        @if($event->visibility)

                            <span class="tag">

                                {{ ucfirst($event->visibility) }}

                            </span>

                        @endif


                        @if($event->status)

                            <span class="tag">

                                {{ ucfirst($event->status) }}

                            </span>

                        @endif

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- EVENT DESCRIPTION --}}
            {{-- ================================================= --}}

            <div class="event-description-card">

                <h2 class="section-heading">

                    <i class="ti ti-align-left"></i>

                    About This Event

                </h2>


                <div class="event-description">

                    {!! $event->description !!}

                </div>

            </div>


        </main>


        {{-- ===================================================== --}}
        {{-- SIDEBAR --}}
        {{-- ===================================================== --}}

        <aside class="event-sidebar">


            {{-- ================================================= --}}
            {{-- STATUS --}}
            {{-- ================================================= --}}

            <div class="event-status-box">

                <div class="event-status-title">

                    <i class="ti ti-calendar-event"></i>

                    Event Status

                </div>


                <div class="event-status-body">

                    @if($event->status === 'approved' && $event->is_published)

                        <strong style="color:#15803d;">
                            This event is active and published.
                        </strong>

                    @elseif($event->status === 'pending')

                        <strong style="color:#b45309;">
                            This event is pending approval.
                        </strong>

                    @elseif($event->status === 'cancelled')

                        <strong style="color:#b91c1c;">
                            This event has been cancelled.
                        </strong>

                    @else

                        This event is currently
                        <strong>
                            {{ ucfirst($event->status ?? 'unavailable') }}
                        </strong>.

                    @endif

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- REGISTER / EVENT LINK --}}
            {{-- ================================================= --}}

            @if($event->event_link)

                <div class="sc">

                    <div class="sc-title">

                        <i class="ti ti-external-link"></i>

                        Event Registration

                    </div>


                    <a href="{{ $event->event_link }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="register-btn">

                        <i class="ti ti-user-plus"></i>

                        Register / Join Event

                    </a>


                    @if($event->registration_deadline)

                        <div class="register-note">

                            Registration closes on

                            {{ \Carbon\Carbon::parse($event->registration_deadline)->format('F j, Y') }}

                        </div>

                    @endif

                </div>

            @endif


            {{-- ================================================= --}}
            {{-- ORGANIZER --}}
            {{-- ================================================= --}}

            <div class="sc">

                <div class="sc-title">

                    <i class="ti ti-user"></i>

                    Organizer

                </div>


                <div class="organizer">

                    <div class="organizer-avatar">

                        {{ strtoupper(
                            substr(
                                $event->user->name ?? 'UN',
                                0,
                                2
                            )
                        ) }}

                    </div>


                    <div>

                        <div class="organizer-name">

                            {{ $event->organizer ?: ($event->user->name ?? 'University Administration') }}

                        </div>


                        <div class="organizer-role">

                            Event Organizer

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

                    Share this event

                </div>


                <button type="button"
                        class="share-btn"
                        onclick="copyEventLink()">

                    <i class="ti ti-link"></i>

                    Copy link

                </button>


                <button type="button"
                        class="share-btn"
                        onclick="shareWhatsApp()">

                    <i class="ti ti-brand-whatsapp"></i>

                    Share on WhatsApp

                </button>


                <button type="button"
                        class="share-btn"
                        onclick="shareEmail()">

                    <i class="ti ti-mail"></i>

                    Share via email

                </button>

            </div>


            {{-- ================================================= --}}
            {{-- RECENT EVENTS --}}
            {{-- ================================================= --}}

            <div class="sc">

                <div class="sc-title">

                    <i class="ti ti-clock"></i>

                    Recent Events

                </div>


                <div>

                    @forelse($recentEvents as $recent)

                        <a href="{{ route('event.show', $recent->slug) }}"
                           class="recent-event">


                            <div class="recent-event-date">

                                <div class="recent-event-day">

                                    {{ \Carbon\Carbon::parse($recent->event_date)->format('d') }}

                                </div>

                                <div class="recent-event-month">

                                    {{ \Carbon\Carbon::parse($recent->event_date)->format('M') }}

                                </div>

                            </div>


                            <div class="recent-event-content">

                                <div class="recent-event-title">

                                    {{ $recent->title }}

                                </div>


                                <div class="recent-event-location">

                                    <i class="ti ti-map-pin"></i>

                                    {{ $recent->location ?: 'Campus' }}

                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="no-events">

                            No recent events available.

                        </div>

                    @endforelse

                </div>

            </div>


        </aside>

    </div>

</div>


<script>

    function copyEventLink() {

        navigator.clipboard.writeText(window.location.href)
            .then(function () {

                if (typeof showToast === 'function') {

                    showToast('Event link copied to clipboard!');

                } else {

                    alert('Event link copied to clipboard!');

                }

            });

    }


    function shareWhatsApp() {

        const url = encodeURIComponent(window.location.href);

        const text = encodeURIComponent(
            "{{ $event->title }}"
        );

        window.open(
            "https://wa.me/?text=" + text + "%20" + url,
            "_blank"
        );

    }


    function shareEmail() {

        const subject = encodeURIComponent(
            "{{ $event->title }}"
        );

        const body = encodeURIComponent(
            "Check out this event: " + window.location.href
        );

        window.location.href =
            "mailto:?subject=" + subject + "&body=" + body;

    }

</script>

@endsection