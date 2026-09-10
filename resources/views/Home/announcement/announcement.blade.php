@extends('home.layouts.extended_layout')
@section('home_main_content')
    <div class="page-layout">
        <main>

            <!-- KEY INFO BOX -->
            <div class="highlight-box hb-red">
                <div class="hb-icon"><i class="ti ti-calendar-event" aria-hidden="true" style="color:#C8102E;"></i></div>
                <div>
                    <div class="hb-title">Key dates at a glance</div>
                    <div class="hb-desc">
                        Registration portal opens: <strong>June 2, 2026</strong> &nbsp;·&nbsp;
                        Official resumption: <strong>June 9, 2026</strong> &nbsp;·&nbsp;
                        Fresh student orientation: <strong>June 7–8, 2026</strong>
                    </div>
                </div>
            </div>

            <!-- ARTICLE -->
            <div class="article-card">
                <div class="article-body">

                    <p>The Academic Planning Committee, at its extraordinary sitting of May 27, 2026, has confirmed the
                        resumption date for the second semester of the 2025/2026 academic session. All returning students
                        are expected to be on campus no later than <strong>Sunday, June 8, 2026</strong>, for the semester
                        to commence on <strong>Monday, June 9, 2026</strong>.</p>

                    <h2>Course registration</h2>
                    <p>The student portal will open for course registration from <strong>Tuesday, June 2, 2026</strong>.
                        Students are strongly advised to register their courses before arriving on campus to avoid
                        congestion at the registry. Walk-in registration will attract a late registration fee of ₦2,000 per
                        day from June 14.</p>

                    <blockquote>
                        "Students who have outstanding fees from the first semester must clear their balance before the
                        portal will permit course registration. Visit the bursary or use the online payment gateway."
                    </blockquote>

                    <h2>Returning students — checklist</h2>
                    <ul>
                        <li>Log in to the student portal and confirm your personal details are current</li>
                        <li>Clear any outstanding bursary balance before June 2</li>
                        <li>Register your courses online between June 2 and June 13</li>
                        <li>Report to your faculty officer if any carry-over courses are missing</li>
                        <li>Check your hostel allocation — new allocations are posted on the portal</li>
                    </ul>

                    <h2>Fresh students — separate orientation schedule</h2>
                    <p>Students newly admitted for the 2025/2026 session should note that orientation runs on <strong>June
                            7–8, 2026</strong>, and is compulsory. The orientation schedule, venue assignments, and
                        reporting instructions have been sent to your registered email. Physical copies are available at the
                        admissions office.</p>

                    <h3>Orientation programme highlights</h3>
                    <ul>
                        <li>June 7, 9:00 AM — Welcome address by the Vice Chancellor, Main Auditorium</li>
                        <li>June 7, 11:00 AM — Faculty induction sessions (venue by faculty)</li>
                        <li>June 7, 2:00 PM — Student Union orientation and campus tour</li>
                        <li>June 8, 9:00 AM — ICT systems and student portal training</li>
                        <li>June 8, 12:00 PM — Library orientation and ID card collection</li>
                        <li>June 8, 3:00 PM — Health, safety, and hostel rules briefing</li>
                    </ul>

                    <h2>Postgraduate students</h2>
                    <p>Postgraduate students resuming for the second semester should note that thesis and dissertation
                        submission deadlines remain unchanged. Contact the Postgraduate School directly for any academic
                        calendar queries specific to your programme.</p>

                    <h2>Important contacts</h2>
                    <ul>
                        <li><strong>Academic Registry:</strong> registry@university.edu.ng · ext. 2100</li>
                        <li><strong>Bursary Office:</strong> bursary@university.edu.ng · ext. 2300</li>
                        <li><strong>Student Affairs:</strong> dsa@university.edu.ng · ext. 2200</li>
                        <li><strong>ICT Helpdesk:</strong> ict@university.edu.ng · ext. 1100</li>
                    </ul>

                    <p>All students are reminded that absenteeism beyond the first week of the semester without documented
                        medical or official leave will result in loss of attendance credit for the affected courses. The
                        university wishes all students a productive second semester.</p>

                </div>

                <div class="tags-row">
                    <span class="tag red">Urgent</span>
                    <span class="tag navy">Academic</span>
                    <span class="tag">All students</span>
                    <span class="tag">Resumption</span>
                    <span class="tag">Course registration</span>
                </div>
            </div>

            <!-- AUTHOR -->
            <div class="author-box">
                <div class="author-av">VC</div>
                <div>
                    <div class="author-name">Vice Chancellor's Office</div>
                    <div class="author-role">Official communications — University of [Name], Abuja · Verified</div>
                    <a class="author-link" href="#" onclick="showToast('Opening official page...')">View all official
                        notices →</a>
                </div>
            </div>

            <!-- MORE ANNOUNCEMENTS -->
            <div class="sec-label"><i class="ti ti-speakerphone" aria-hidden="true"></i> Other recent announcements</div>
            <div id="moreAnn"></div>

        </main>

        <aside class="sidebar">

            <!-- STATUS -->
            <div class="sc" style="border-color:#F7C1C1;background:#FFF8F8;">
                <div class="sc-title" style="border-color:#F7C1C1;">
                    <i class="ti ti-alert-triangle" aria-hidden="true" style="color:var(--red);"></i>
                    This is an active notice
                </div>
                <p style="font-size:13px;color:var(--text-2);line-height:1.6;margin-bottom:12px;">Posted by the Vice
                    Chancellor's Office on May 28, 2026. This notice affects <strong>all registered students</strong>.</p>
                <div
                    style="background:#FCEBEB;border-radius:var(--radius-md);padding:10px 12px;font-size:12px;color:#791F1F;font-weight:600;text-align:center;">
                    <i class="ti ti-clock" aria-hidden="true"
                        style="font-size:14px;vertical-align:-2px;margin-right:4px;"></i>
                    Registration opens in 5 days
                </div>
            </div>

            <!-- SHARE -->
            <div class="sc">
                <div class="sc-title"><i class="ti ti-share" aria-hidden="true"></i> Share this notice</div>
                <button class="share-btn" onclick="showToast('Link copied to clipboard!')">
                    <i class="ti ti-link" aria-hidden="true"></i> Copy link
                </button>
                <button class="share-btn" onclick="showToast('Opening WhatsApp share...')">
                    <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Share on WhatsApp
                </button>
                <button class="share-btn" onclick="showToast('Opening email share...')">
                    <i class="ti ti-mail" aria-hidden="true"></i> Share via email
                </button>
            </div>

            <!-- RECENT NOTICES -->
            <div class="sc">
                <div class="sc-title"><i class="ti ti-clock" aria-hidden="true"></i> Recent notices</div>
                <div id="recentNotices"></div>
            </div>

            <!-- ALERT SUBSCRIBE -->
            <div class="alert-sub">
                <div class="as-title"><i class="ti ti-bell" aria-hidden="true"></i> Get instant alerts</div>
                <div class="as-sub">Be the first to receive urgent campus notices directly in your inbox.</div>
                <input type="email" class="as-input" placeholder="student@university.edu.ng" id="emailInput" />
                <button class="as-btn" onclick="subscribe()">Subscribe to alerts</button>
            </div>

        </aside>
    </div>
@endsection
