@extends('home.layouts.layout')
@section('footer')
    <footer class="footer">
        <div class="footer-inner">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                    <div class="nav-logo-icon">U</div>
                    <div class="footer-logo-name">UniCampus Portal</div>
                </div>
                <div class="footer-logo-desc">
                    The official student information platform. Keeping you informed, safe, and connected to everything
                    happening on campus — 24 hours a day.
                </div>
            </div>
            <div>
                <div class="footer-col-title">Information</div>
                <span class="footer-link" onclick="showToast('Opening Campus News...')">Campus news</span>
                <span class="footer-link" onclick="showToast('Opening Events...')">Events calendar</span>
                <span class="footer-link" onclick="showToast('Opening Announcements...')">Announcements</span>
                <span class="footer-link" onclick="showToast('Opening Emergency Alerts...')">Emergency alerts</span>
            </div>
            <div>
                <div class="footer-col-title">Student services</div>
                <span class="footer-link" onclick="showToast('Opening Student Portal...')">Student portal</span>
                <span class="footer-link" onclick="showToast('Opening Library...')">Library</span>
                <span class="footer-link" onclick="showToast('Opening Health Centre...')">Health centre</span>
                <span class="footer-link" onclick="showToast('Opening Bursary...')">Bursary</span>
            </div>
            <div>
                <div class="footer-col-title">Emergency contacts</div>
                <span class="footer-link">Hotline: 0800-CAMPUS-1</span>
                <span class="footer-link">DSA Office: ext. 2200</span>
                <span class="footer-link">ICT Helpdesk: ext. 1100</span>
                <span class="footer-link">Security: ext. 0000</span>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 UniCampus Student Information Portal. All rights reserved.</span>
            <span>Privacy Policy · Terms of Use · Accessibility</span>
        </div>
    </footer>
@endsection
