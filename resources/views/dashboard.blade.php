@extends('home.layouts.layout')
@section('home_main_content')
    <main>
       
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


                {{-- CATEGORY FILTERS --}}

                <div class="filter-bar">

                    <button class="fb active" type="button" onclick="filterNewsPosts('all', this)">
                        All
                    </button>

                    @foreach($categories->where('type', 'announcement') as $category)

                        <button class="fb" type="button" onclick="filterNewsPosts('{{ $category->slug }}', this)">
                            {{ $category->name }}
                        </button>

                    @endforeach

                </div>


                {{-- POSTS --}}

                <div id="postsContainer">

                    @forelse($campusPosts as $post)

                                    <article class="news-card" data-category="{{ $post->category->slug ?? '' }}">

                                        {{-- IMAGE --}}

@if($post->featured_image)
    <div class="news-image">
        <img
            src="{{ asset('storage/' . $post->featured_image) }}"
            alt="{{ $post->title }}"
        >
    </div>
@else
    <div class="news-image"
         style="display:flex; align-items:center; justify-content:center; flex-direction:column; background:#f1f5f9; color:#94a3b8;">
        <i class="ti ti-photo-off" style="font-size:24px;"></i>
        <span style="font-size:10px; font-weight:600; margin-top:4px;">No image</span>
    </div>
@endif


                                        <div class="news-content">


                                            {{-- CATEGORY + VERIFICATION STATUS TAGS --}}

                                            <div class="news-tags">

                                                {{-- CATEGORY --}}

                                                <span class="news-category">
                                                    {{ $post->category->name ?? 'Campus News' }}
                                                </span>

                                                {{-- STATUS --}}

                                                @if($post->status === 'pending')

                                                    <span class="post-status pending">
                                                        <i class="ti ti-clock" aria-hidden="true"></i>
                                                        Pending Verification
                                                    </span>

                                                @elseif($post->status === 'published')

                                                    <span class="post-status verified">
                                                        <i class="ti ti-circle-check" aria-hidden="true"></i>
                                                        Verified
                                                    </span>

                                                @endif

                                            </div>


                                            {{-- TITLE --}}

                                            <h3 class="news-title">

                                                {{ $post->title }}

                                            </h3>


                                            {{-- EXCERPT --}}

                                            <div class="news-excerpt">

                                                {{ \Illuminate\Support\Str::limit(
                            strip_tags($post->body),
                            220
                        ) }}

                                            </div>


                                            {{-- META --}}

                                            <div class="news-meta">

                                                <span>

                                                    <i class="ti ti-user"></i>

                                                    {{ $post->user->name ?? 'Campus Admin' }}

                                                </span>


                                                <span>

                                                    <i class="ti ti-clock"></i>

                                                    {{ $post->created_at->diffForHumans() }}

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

                </div> {{-- closes #postsContainer --}}
            </div> {{-- closes .news-section --}}
        </div> {{-- closes .dashboard-left --}}
    </main>
@endsection
@push('scripts')
<script>
    function filterNewsPosts(slug, btn) {

        // active button
        document.querySelectorAll('.filter-bar .fb').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // show / hide the real posts
        const container = document.getElementById('postsContainer');
        const cards = container.querySelectorAll('.news-card');
        let visible = 0;

        cards.forEach(card => {
            const match = slug === 'all' || card.dataset.category === slug;
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        // "nothing here" message when a category has no posts
        let empty = document.getElementById('filterEmpty');

        if (visible === 0) {
            if (!empty) {
                empty = document.createElement('div');
                empty.id = 'filterEmpty';
                empty.className = 'empty-state';
                empty.innerHTML = '<i class="ti ti-article-off"></i><div>No posts in this category yet.</div>';
                container.appendChild(empty);
            }
            empty.style.display = '';
        } else if (empty) {
            empty.style.display = 'none';
        }
    }
</script>
@endpush