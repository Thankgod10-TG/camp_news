<div class="hero-inner">

    {{-- ==========================================
    ANNOUNCEMENT CAROUSEL CSS
    ========================================== --}}

    <style>
        .campus-announcement-carousel {
            position: relative;
            width: 100%;
            min-width: 0;
        }

        .announcement-slider {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .announcement-slides {
            position: relative;
            width: 100%;
            margin: 0 auto;
        }

        /*
    |--------------------------------------------------------------------------
    | Only ONE announcement is visible
    |--------------------------------------------------------------------------
    */

        .announcement-slide {
            display: none;
            width: 100%;
            animation: announcementFade .45s ease;
        }

        .announcement-slide.active {
            display: block;
        }

        @keyframes announcementFade {

            from {
                opacity: 0;
                transform: translateX(15px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }

        }


        /*
    |--------------------------------------------------------------------------
    | Carousel controls
    |--------------------------------------------------------------------------
    */

        .announcement-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);

            width: 34px;
            height: 34px;

            display: none;
            align-items: center;
            justify-content: center;

            border: none;
            border-radius: 50%;

            background: #ffffff;
            color: #16324F;

            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);

            cursor: pointer;

            z-index: 10;

            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }

        .announcement-control:hover {
            transform: translateY(-50%) scale(1.08);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .18);
        }

        .announcement-control i {
            font-size: 18px;
            line-height: 1;
        }

        .announcement-prev {
            left: 4px;
        }

        .announcement-next {
            right: 8px;
        }


        /*
    |--------------------------------------------------------------------------
    | Indicators
    |--------------------------------------------------------------------------
    */

        .announcement-indicators {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 7px;

            margin-top: 18px;
        }

        .announcement-dot {
            width: 7px;
            height: 7px;

            padding: 0;
            border: none;
            border-radius: 50%;

            background: rgba(74, 106, 136, .35);

            cursor: pointer;

            transition:
                width .2s ease,
                background .2s ease;
        }

        .announcement-dot.active {
            width: 20px;
            border-radius: 10px;
            background: #E31837;
        }


        /*
    |--------------------------------------------------------------------------
    | Mobile
    |--------------------------------------------------------------------------
    */

        @media (max-width: 768px) {

            .announcement-prev {
                left: 2px;
            }

            .announcement-next {
                right: 4px;
            }

            .announcement-control {
                width: 30px;
                height: 30px;
            }

        }
    </style>

    {{-- ==========================================
    LEFT SIDE: LATEST ADMINISTRATIVE ANNOUNCEMENTS
    ========================================== --}}

    <div class="campus-announcement-carousel">

        <div class="hero-badge">
            <i class="ti ti-speakerphone" aria-hidden="true"></i>
            Latest campus announcements
        </div>

        @if(isset($latestAnnouncements) && $latestAnnouncements->count())

            @php
                $announcementCount = min($latestAnnouncements->count(), 3);
            @endphp

            <div class="announcement-slider" id="announcementSlider">

                {{-- SLIDES --}}
                <div class="announcement-slides">

                    @foreach($latestAnnouncements->take(3) as $announcement)

                                        <div class="announcement-slide {{ $loop->first ? 'active' : '' }}">

                                            <div class="announcement-item">

                                                {{-- TITLE --}}
                                                <div class="hero-title">
                                                    {{ $announcement->title }}
                                                </div>


                                                {{-- DESCRIPTION --}}
                                                <div class="hero-sub">

                                                    {{ \Illuminate\Support\Str::limit(
                                    strip_tags(
                                        $announcement->content
                                        ?? $announcement->body
                                        ?? $announcement->description
                                        ?? ''
                                    ),
                                    220
                                ) }}

                                                </div>


                                                {{-- META --}}
                                                <div class="hero-meta">

                                                    @php
                                                        $authorName = optional($announcement->user)->name
                                                            ?? 'Campus Administration';
                                                    @endphp

                                                    {{-- AUTHOR AVATAR --}}
                                                    <div class="hero-av">
                                                        {{ strtoupper(substr($authorName, 0, 2)) }}
                                                    </div>


                                                    {{-- AUTHOR / DATE --}}
                                                    <div class="hero-meta-txt">

                                                        <strong>
                                                            {{ $authorName }}
                                                        </strong>

                                                        <span style="color:#4A6A88;">
                                                            ·
                                                        </span>

                                                        {{ $announcement->created_at?->format('M d, Y') }}

                                                        @if(!empty($announcement->status))

                                                            <span style="color:#4A6A88;">
                                                                ·
                                                            </span>

                                                            {{ ucfirst($announcement->status) }}

                                                        @endif

                                                    </div>


                                                    {{-- PRIORITY --}}
                                                    @if(!empty($announcement->priority))

                                                        @php
                                                            $priority = strtolower($announcement->priority);
                                                        @endphp

                                                        <span class="htag {{ in_array($priority, ['urgent', 'high', 'important']) ? 'red' : '' }}">
                                                            {{ ucfirst($announcement->priority) }}
                                                        </span>

                                                    @endif


                                                    {{-- CATEGORY --}}
                                                    @if($announcement->category)

                                                        <span class="htag">

                                                            @if(!empty($announcement->category->icon))

                                                                <i class="ti ti-{{ $announcement->category->icon }} me-1" aria-hidden="true">
                                                                </i>

                                                            @endif

                                                            {{ $announcement->category->name }}

                                                        </span>

                                                    @endif

                                                </div>


                                                {{-- READ FULL ANNOUNCEMENT --}}
                                                <a href="{{ route('announcement_details.show', $announcement->slug) }}" class="hero-cta" style="
                               text-decoration:none;
                               display:inline-flex;
                               align-items:center;
                               gap:6px;
                           ">
                                                    Read full announcement
                                                    <i class="ti ti-arrow-right" aria-hidden="true" style="font-size:15px;">
                                                    </i>
                                                </a>

                                            </div>

                                        </div>

                    @endforeach

                </div>


                {{-- CONTROLS --}}
                @if($announcementCount > 1)

                    <button type="button" class="announcement-control announcement-prev" onclick="changeAnnouncement(-1)"
                        aria-label="Previous announcement">

                        <i class="ti ti-chevron-left"></i>

                    </button>


                    <button type="button" class="announcement-control announcement-next" onclick="changeAnnouncement(1)"
                        aria-label="Next announcement">

                        <i class="ti ti-chevron-right"></i>

                    </button>

                @endif


                {{-- INDICATORS --}}
                @if($announcementCount > 1)

                    <div class="announcement-indicators">

                        @foreach($latestAnnouncements->take(3) as $announcement)

                            <button type="button" class="announcement-dot {{ $loop->first ? 'active' : '' }}"
                                onclick="showAnnouncement({{ $loop->index }})"
                                aria-label="Show announcement {{ $loop->iteration }}">
                            </button>

                        @endforeach

                    </div>

                @endif

            </div>


        @else

            {{-- NO ANNOUNCEMENTS --}}

            <div class="announcement-item">

                <div class="hero-title">
                    No announcements yet
                </div>

                <div class="hero-sub">
                    There are currently no administrative announcements available.
                    New announcements will appear here when they are published.
                </div>

                <div class="hero-meta">

                    <div class="hero-av">
                        CA
                    </div>

                    <div class="hero-meta-txt">
                        <strong>
                            Campus Administration
                        </strong>
                    </div>

                </div>

                <a href="" class="hero-cta" style="
                       text-decoration:none;
                       display:inline-flex;
                       align-items:center;
                       gap:6px;
                   ">

                    View announcements

                    <i class="ti ti-arrow-right" aria-hidden="true" style="font-size:15px;">
                    </i>

                </a>

            </div>

        @endif

    </div>






    {{-- ==========================================
    RIGHT SIDE: LIVE CAMPUS STATUS
    ========================================== --}}

    <div class="hero-status">

        <div class="hs-title">

            Live campus status

            <span id="liveClock"></span>

        </div>


        <div class="status-row">

            <div class="sdot sdot-red"></div>

            <div class="status-text">
                Water supply interrupted — Hostels A, B, C
            </div>

            <div class="status-time">
                Now
            </div>

        </div>


        <div class="status-row">

            <div class="sdot sdot-amber"></div>

            <div class="status-text">
                Power maintenance — Engineering Block 3–5 PM
            </div>

            <div class="status-time">
                2h ago
            </div>

        </div>


        <div class="status-row">

            <div class="sdot sdot-blue"></div>

            <div class="status-text">
                Library extended hours: 7 AM – 11 PM this week
            </div>

            <div class="status-time">
                Today
            </div>

        </div>


        <div class="status-row">

            <div class="sdot sdot-green"></div>

            <div class="status-text">
                Health centre fully operational — walk-ins welcome
            </div>

            <div class="status-time">
                Today
            </div>

        </div>


        <div class="status-row">

            <div class="sdot sdot-amber"></div>

            <div class="status-text">
                GST exam timetable revised — check portal
            </div>

            <div class="status-time">
                Yesterday
            </div>

        </div>

    </div>

    {{-- ==========================================
    ANNOUNCEMENT CAROUSEL JAVASCRIPT
    ========================================== --}}

    <script>

        let currentAnnouncement = 0;

        const announcementSlides =
            document.querySelectorAll('.announcement-slide');

        const announcementDots =
            document.querySelectorAll('.announcement-dot');


        function showAnnouncement(index) {

            if (!announcementSlides.length) {
                return;
            }

            if (index >= announcementSlides.length) {
                index = 0;
            }

            if (index < 0) {
                index = announcementSlides.length - 1;
            }

            currentAnnouncement = index;


            announcementSlides.forEach((slide, i) => {

                slide.classList.toggle(
                    'active',
                    i === currentAnnouncement
                );

            });


            announcementDots.forEach((dot, i) => {

                dot.classList.toggle(
                    'active',
                    i === currentAnnouncement
                );

            });

        }


        function changeAnnouncement(direction) {

            showAnnouncement(
                currentAnnouncement + direction
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Automatic rotation
        |--------------------------------------------------------------------------
        */

        if (announcementSlides.length > 1) {

            setInterval(function () {

                changeAnnouncement(1);

            }, 6000);

        }

    </script>

</div>