@extends('home.layouts.layout')
@section('home_main_content')
    <main>
        <style>
            .events-section {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .event-card {
                width: 100%;
                min-width: 0;
                box-sizing: border-box;

                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;

                overflow: hidden;

                transition: .2s ease;
            }

            .event-card:hover {
                border-color: #cbd5e1;
                box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
            }

            .event-info {
                padding: 20px;
            }

            .event-title {
                margin-bottom: 8px;

                color: #0b1730;
                font-size: 17px;
                line-height: 1.4;
                font-weight: 800;
            }

            .event-desc {
                margin-bottom: 16px;

                color: #64748b;
                font-size: 13px;
                line-height: 1.6;
            }

            .event-meta {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px 14px;
            }

            .event-meta span {
                display: inline-flex;
                align-items: center;
                gap: 5px;

                color: #475569;
                font-size: 11px;
            }

            .event-meta i {
                color: #c8102e;
                font-size: 14px;
            }

            /* =========================================================
           CAMPUS NEWS SECTION
        ========================================================= */

            .sec-label {
                display: flex;
                align-items: center;
                gap: 8px;

                margin: 28px 0 14px;

                color: #0b1730;
                font-size: 14px;
                font-weight: 800;
            }

            .sec-label i {
                color: #c8102e;
                font-size: 18px;
            }


            /* =========================================================
           FILTER BAR
        ========================================================= */

            .filter-bar {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;

                margin-bottom: 18px;
            }

            .fb {
                padding: 7px 14px;

                border: 1px solid #dbe2ea;
                border-radius: 20px;

                background: #ffffff;
                color: #475569;

                font-size: 11px;
                font-weight: 700;

                cursor: pointer;

                transition: .2s ease;
            }

            .fb:hover {
                border-color: #c8102e;
                color: #c8102e;
            }

            .fb.active {
                background: #c8102e;
                border-color: #c8102e;
                color: #ffffff;
            }


            /* =========================================================
           POSTS CONTAINER
        ========================================================= */

            #postsContainer {
                display: grid;

                grid-template-columns: repeat(2, minmax(0, 1fr));

                gap: 18px;

                width: 100%;
            }


            /* =========================================================
           NEWS CARD
        ========================================================= */

            .news-card {
                width: 100%;
                min-width: 0;

                display: flex;
                flex-direction: column;

                overflow: hidden;

                background: #ffffff;

                border: 1px solid #e2e8f0;
                border-radius: 14px;

                box-sizing: border-box;

                transition:
                    transform .2s ease,
                    box-shadow .2s ease,
                    border-color .2s ease;
            }

            .news-card:hover {
                transform: translateY(-2px);

                border-color: #cbd5e1;

                box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
            }


            /* =========================================================
           NEWS IMAGE
        ========================================================= */

            .news-image {
                width: 100%;
                height: 190px;

                overflow: hidden;

                background: #f1f5f9;
            }

            .news-image img {
                width: 100%;
                height: 100%;

                display: block;

                object-fit: cover;

                transition: transform .3s ease;
            }

            .news-card:hover .news-image img {
                transform: scale(1.03);
            }


            /* =========================================================
           NEWS CONTENT
        ========================================================= */

            .news-content {
                display: flex;
                flex-direction: column;

                flex: 1;

                padding: 18px 19px;
            }


            /* =========================================================
           CATEGORY
        ========================================================= */

            .news-category {
                display: inline-flex;
                align-self: flex-start;

                padding: 5px 9px;

                margin-bottom: 9px;

                border-radius: 5px;

                background: #fff1f2;

                color: #c8102e;

                font-size: 10px;
                font-weight: 800;

                text-transform: uppercase;

                letter-spacing: .04em;
            }


            /* =========================================================
           TITLE
        ========================================================= */

            .news-title {
                margin: 0 0 8px;

                color: #0b1730;

                font-size: 18px;
                line-height: 1.4;

                font-weight: 800;
            }

            .news-title a {
                color: inherit;
                text-decoration: none;
            }

            .news-title a:hover {
                color: #c8102e;
            }


            /* =========================================================
           EXCERPT
        ========================================================= */

            .news-excerpt {
                margin-bottom: 16px;

                color: #64748b;

                font-size: 13px;
                line-height: 1.65;
            }


            /* =========================================================
           META
        ========================================================= */

            .news-meta {
                display: flex;
                align-items: center;
                flex-wrap: wrap;

                gap: 8px 14px;

                margin-top: auto;

                padding-top: 13px;

                border-top: 1px solid #f1f5f9;
            }

            .news-meta span {
                display: inline-flex;
                align-items: center;
                gap: 5px;

                color: #64748b;

                font-size: 10px;
                line-height: 1.4;
            }

            .news-meta i {
                color: #c8102e;

                font-size: 13px;
            }


            /* =========================================================
           EMPTY STATE
        ========================================================= */

            .empty-state {
                grid-column: 1 / -1;

                width: 100%;

                padding: 45px 20px;

                text-align: center;

                border: 1px solid #e2e8f0;
                border-radius: 14px;

                background: #ffffff;

                color: #64748b;

                box-sizing: border-box;
            }

            .empty-state i {
                display: block;

                margin-bottom: 10px;

                color: #c8102e;

                font-size: 42px;
            }

            .empty-state div {
                font-size: 13px;
            }


            /* =========================================================
           LOAD MORE
        ========================================================= */

            .load-btn {
                display: flex;

                align-items: center;
                justify-content: center;

                gap: 7px;

                width: 100%;

                margin-top: 20px;

                padding: 12px 18px;

                border: 1px solid #dbe2ea;
                border-radius: 9px;

                background: #ffffff;

                color: #0b1730;

                font-size: 12px;
                font-weight: 700;

                cursor: pointer;

                transition: .2s ease;
            }

            .load-btn:hover {
                border-color: #c8102e;

                background: #fff8f8;

                color: #c8102e;
            }

            .load-btn i {
                transition: transform .3s ease;
            }

            .load-btn:hover i {
                transform: rotate(180deg);
            }


            /* =========================================================
           TABLET
        ========================================================= */

            @media (max-width: 850px) {

                #postsContainer {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

            }


            /* =========================================================
           MOBILE
        ========================================================= */

            @media (max-width: 650px) {

                #postsContainer {
                    grid-template-columns: 1fr;
                }

                .news-image {
                    height: 210px;
                }

                .news-content {
                    padding: 17px;
                }

                .news-title {
                    font-size: 17px;
                }

                .filter-bar {
                    overflow-x: auto;
                    flex-wrap: nowrap;

                    padding-bottom: 4px;
                }

                .fb {
                    flex-shrink: 0;
                }

            }

            @media (max-width: 750px) {

                .events-section {
                    grid-template-columns: 1fr;
                }

            }
        </style>

        <div class="sec-label">
            <i class="ti ti-alert-triangle" aria-hidden="true"></i>
            Emergency & priority alerts
        </div>

        <div class="emerg-section">

            <div class="emerg-head">

                <div class="emerg-head-title">
                    <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                    Active alerts requiring your attention
                </div>

                <button class="view-all-btn" type="button" onclick="showToast('Loading all emergency alerts...')">
                    View all alerts
                </button>

            </div>

            @if($emergencyAlerts->count())

                @foreach($emergencyAlerts as $alert)

                    <div class="emerg-card">

                        <div class="emerg-icon ei-red">
                            <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                        </div>

                        <div class="emerg-info">

                            <div class="emerg-title">
                                {{ $alert->title }}
                            </div>

                            <div class="emerg-desc">
                                {{ \Illuminate\Support\Str::limit(
                        strip_tags($alert->body ?? ''),
                        250
                    ) }}
                            </div>

                            <div class="emerg-foot">

                                <span class="emerg-badge eb-critical">
                                    Emergency
                                </span>

                                <span class="emerg-time">
                                    <i class="ti ti-clock" aria-hidden="true"></i>

                                    Posted {{ $alert->created_at->format('g:i A') }}

                                    {{ $alert->created_at->isToday()
                        ? 'today'
                        : $alert->created_at->format('M d, Y') }}

                                </span>

                            </div>

                        </div>

                    </div>

                @endforeach

            @else

                <div class="emerg-card">

                    <div class="emerg-info">

                        <div class="emerg-title">
                            No emergency alerts
                        </div>

                        <div class="emerg-desc">
                            There are currently no active emergency announcements.
                        </div>

                    </div>

                </div>

            @endif


        </div>

        <!-- Events -->
        <div class="dashboard-layout">

            {{-- ==========================================
            LEFT SIDE
            =========================================== --}}

            <div class="dashboard-left">

                <!-- Events -->

                <div class="sec-label">
                    <i class="ti ti-calendar-event" aria-hidden="true"></i>
                    Upcoming campus events
                </div>

                <div class="events-section">

                    @forelse($upcomingEvents as $event)

                        <div class="event-card">

                            <div class="event-info">

                                <div class="event-title">
                                    {{ $event->title }}
                                </div>

                                @if(!empty($event->description))

                                                    <div class="event-desc">
                                                        {{ \Illuminate\Support\Str::limit(
                                        strip_tags($event->description),
                                        180
                                    ) }}
                                                    </div>

                                @endif

                                <div class="event-meta">

                                    @if(!empty($event->event_date))

                                        <span>
                                            <i class="ti ti-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                                        </span>

                                    @endif

                                    @if(!empty($event->start_time))

                                        <span>
                                            <i class="ti ti-clock"></i>

                                            {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }}

                                            @if(!empty($event->end_time))
                                                -
                                                {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                                            @endif

                                        </span>

                                    @endif

                                    @if(!empty($event->location))

                                        <span>
                                            <i class="ti ti-map-pin"></i>
                                            {{ $event->location }}
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">

                            <i class="ti ti-calendar-off"></i>

                            <div>
                                No upcoming campus events.
                            </div>

                        </div>

                    @endforelse

                </div>


                {{-- ==========================================
                CAMPUS NEWS
                =========================================== --}}

                <div class="news-section">

                    <div class="sec-label">

                        <i class="ti ti-article" aria-hidden="true"></i>

                        Campus news & information

                    </div>


                    <div class="filter-bar">

                        <button class="fb active" type="button" onclick="filterPosts('all', this)">
                            All
                        </button>


                        @foreach($categories->where('type', 'announcement') as $category)

                            <button class="fb" type="button" onclick="filterPosts('{{ $category->slug }}', this)">
                                {{ $category->name }}
                            </button>

                        @endforeach

                    </div>


                    <div id="postsContainer">

                        @forelse($campusPosts as $post)

                                            <article class="news-card">

                                                @if($post->featured_image)

                                                    <div class="news-image">

                                                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">

                                                    </div>

                                                @endif


                                                <div class="news-content">

                                                    <div class="news-category">

                                                        {{ $post->category->name ?? 'Campus News' }}

                                                    </div>


                                                    <h3 class="news-title">

                                                        {{ $post->title }}

                                                    </h3>


                                                    <div class="news-excerpt">

                                                        {{ \Illuminate\Support\Str::limit(
                                strip_tags($post->body),
                                220
                            ) }}

                                                    </div>


                                                    <div class="news-meta">

                                                        <span>

                                                            <i class="ti ti-user"></i>

                                                            {{ $post->user->name ?? 'Campus Admin' }}

                                                        </span>


                                                        <span>

                                                            <i class="ti ti-clock"></i>

                                                            {{ ($post->published_at ?? $post->created_at)->diffForHumans() }}

                                                        </span>


                                                        <span>

                                                            <i class="ti ti-eye"></i>

                                                            {{ number_format($post->views) }}

                                                        </span>

                                                    </div>

                                                </div>

                                            </article>

                        @empty

                            <div class="empty-state">

                                <i class="ti ti-article-off"></i>

                                <div>
                                    No campus news or information available.
                                </div>

                            </div>

                        @endforelse

                    </div>


                    <!-- <button class="load-btn" id="loadBtn" onclick="loadMore()">

                        <i class="ti ti-refresh" aria-hidden="true"></i>

                        Load more posts

                    </button> -->

                </div>

            </div>
        </div>
    </main>
@endsection