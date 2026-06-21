@extends('home.layouts.layout')
@section('home_main_content')
    <main>

        <!-- Emergency Section -->
        <div class="sec-label"><i class="ti ti-alert-triangle" aria-hidden="true"></i> Emergency & priority
            alerts</div>
        <div class="emerg-section">
            <div class="emerg-head">
                <div class="emerg-head-title">
                    <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                    Active alerts requiring your attention
                </div>
                <button class="view-all-btn" onclick="showToast('Loading all emergency alerts...')">View all
                    alerts</button>
            </div>

            <div class="emerg-card" onclick="showToast('Opening: Water Supply Interruption')">
                <div class="emerg-icon ei-red"><i class="ti ti-droplet-off" aria-hidden="true"></i></div>
                <div class="emerg-info">
                    <div class="emerg-title">Water supply interruption — Main campus hostels</div>
                    <div class="emerg-desc">Water tankers have been dispatched to Hostels A, B and C. Students are
                        advised to conserve water until supply is restored. Engineering team is currently on-site.
                    </div>
                    <div class="emerg-foot">
                        <span class="emerg-badge eb-critical">Critical</span>
                        <span class="emerg-time"><i class="ti ti-clock" aria-hidden="true"></i> Posted 11:30 AM
                            today</span>
                    </div>
                </div>
            </div>

            <div class="emerg-card" onclick="showToast('Opening: Power Maintenance Notice')">
                <div class="emerg-icon ei-amber"><i class="ti ti-bolt" aria-hidden="true"></i></div>
                <div class="emerg-info">
                    <div class="emerg-title">Scheduled power outage — Engineering faculty, 3 PM – 5 PM today</div>
                    <div class="emerg-desc">NEDC maintenance will cause a 2-hour outage across the Engineering
                        faculty complex. Save all work before 2:45 PM. Generator backup will not cover computer labs
                        during this window.</div>
                    <div class="emerg-foot">
                        <span class="emerg-badge eb-warning">Warning</span>
                        <span class="emerg-time"><i class="ti ti-clock" aria-hidden="true"></i> Posted 9:00 AM
                            today</span>
                    </div>
                </div>
            </div>

            <div class="emerg-card" onclick="showToast('Opening: Campus Security Advisory')">
                <div class="emerg-icon ei-blue"><i class="ti ti-shield" aria-hidden="true"></i></div>
                <div class="emerg-info">
                    <div class="emerg-title">Security advisory: increased vigilance near back gate after 8 PM</div>
                    <div class="emerg-desc">Security unit advises students to avoid the rear perimeter near Block F
                        after 8 PM until new lighting is installed. Use main gate and front routes after dark.</div>
                    <div class="emerg-foot">
                        <span class="emerg-badge eb-info">Advisory</span>
                        <span class="emerg-time"><i class="ti ti-clock" aria-hidden="true"></i> Posted May
                            27</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events -->
        <div class="sec-label"><i class="ti ti-calendar-event" aria-hidden="true"></i> Upcoming campus events
        </div>
        <div class="events-grid" id="eventsGrid"></div>

        <!-- News Posts -->
        <div class="sec-label"><i class="ti ti-article" aria-hidden="true"></i> Campus news & information</div>
        <div class="filter-bar">
            <button class="fb active" onclick="filterPosts('all', this)">All</button>
            <button class="fb" onclick="filterPosts('academic', this)">Academic</button>
            <button class="fb" onclick="filterPosts('welfare', this)">Student welfare</button>
            <button class="fb" onclick="filterPosts('sports', this)">Sports</button>
            <button class="fb" onclick="filterPosts('admin', this)">Admin</button>
        </div>
        <div id="postsContainer"></div>
        <button class="load-btn" id="loadBtn" onclick="loadMore()">
            <i class="ti ti-refresh" aria-hidden="true" style="font-size:14px;"></i> Load more posts
        </button>
    </main>
@endsection
