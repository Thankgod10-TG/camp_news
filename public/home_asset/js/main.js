  // ── DATA ──────────────────────────────────────────────────────────

    const events = [
      { date:'Jun 3, 2026',  title:'Faculty convocation rehearsal', desc:'Mandatory attendance for all graduating students. Academic regalia required.',   badge:'eb-campus', bl:'On campus',   featured:false },
      { date:'Jun 5, 2026',  title:'SUG general assembly',           desc:'Student Union quarterly meeting. Agenda: welfare matters. Open to all students.',  badge:'eb-campus', bl:'Main Hall',   featured:true  },
      { date:'Jun 9, 2026',  title:'Semester resumption — all students', desc:'Official campus reopening. Registration portal active from June 2.',           badge:'eb-campus', bl:'All students',featured:false },
      { date:'Jun 14, 2026', title:'Free ICT skills workshop',       desc:'Hands-on Microsoft Office, email, and online research. Open to all levels.',       badge:'eb-hybrid', bl:'ICT Block',   featured:false },
    ];

    const allPosts = [
      { id:1, emoji:'📚', bg:'#E6F1FB',  title:'Second semester course registration: step-by-step guide',    excerpt:'Portal opens June 2. Here is exactly how to register your courses, add and drop units, and avoid the most common errors students make.',    category:'academic', tag:'Academic',        tagCls:'blue',  author:'Academic Registry', date:'May 28', read:'5 min', likes:284, liked:false },
      { id:2, emoji:'🏥', bg:'#EAF3DE',  title:'Health centre now offers free mental health consultations',   excerpt:'The campus health centre has expanded services to include confidential counselling sessions every Tuesday and Thursday. No appointment needed.',  category:'welfare',  tag:'Student welfare', tagCls:'green', author:'Health Services',  date:'May 27', read:'3 min', likes:198, liked:false },
      { id:3, emoji:'🏆', bg:'#FAEEDA',  title:'UniCampus football team wins regional championship',          excerpt:'The university football team defeated rivals 3–1 in the final, clinching the regional title for the first time in eight years.',                  category:'sports',   tag:'Sports',          tagCls:'amber', author:'Sports Dept',      date:'May 26', read:'4 min', likes:412, liked:false },
      { id:4, emoji:'📋', bg:'#FCEBEB',  title:'New bursary payment schedule for second semester',            excerpt:'Bursary has released the approved disbursement schedule. Students on scholarship should log in to the portal to check their specific dates.',  category:'admin',    tag:'Admin',           tagCls:'red',   author:'Bursary Office',   date:'May 25', read:'3 min', likes:356, liked:false },
      { id:5, emoji:'🎓', bg:'#EEEDFE',  title:'Postgraduate admission for 2026/2027 session now open',      excerpt:'Applications for MSc and PhD programmes are now being accepted. Deadline is July 31, 2026. Check the postgraduate school website for requirements.', category:'academic', tag:'Academic',        tagCls:'blue',  author:'PG School',       date:'May 24', read:'4 min', likes:167, liked:false },
      { id:6, emoji:'🍽️', bg:'#EAF3DE',  title:'New subsidised cafeteria opens at Social Sciences faculty',  excerpt:'A student cafeteria has opened in the Social Sciences complex. Meals from ₦500. Open 7AM–8PM Monday to Friday throughout the semester.',        category:'welfare',  tag:'Student welfare', tagCls:'green', author:'Student Affairs',  date:'May 23', read:'2 min', likes:523, liked:false },
    ];

    const quickLinks = [
      { icon:'ti-alert-triangle', cls:'qi-red',    text:'Emergency alerts'   },
      { icon:'ti-file-description',cls:'qi-blue',   text:'Exam timetable'     },
      { icon:'ti-calendar',       cls:'qi-purple',  text:'Academic calendar'  },
      { icon:'ti-cash',           cls:'qi-amber',   text:'Fee payment portal' },
      { icon:'ti-heart-rate-monitor',cls:'qi-green',text:'Health centre'      },
    ];

    const notices = [
      'Senate Building exam schedule updated for Week 12 — check student portal',
      'Graduation gown collection: June 10–12, ICT Building foyer',
      'SUG elections: voter registration closes May 31 — do not miss out',
      'New NELFUND disbursement — eligible students check portal now',
      'Cafeteria at Faculty of Social Sciences now open — ₦500 subsidised meals',
    ];

    // ── STATE ─────────────────────────────────────────────────────────

    let visible = 4;
    let filter  = 'all';
    let liked   = {};

    // ── RENDER EVENTS ─────────────────────────────────────────────────

    function renderEvents() {
      document.getElementById('eventsGrid').innerHTML = events.map(e => `
        <div class="ev-card${e.featured ? ' featured' : ''}">
          <div class="ev-date">
            <i class="ti ti-calendar" aria-hidden="true"></i>${e.date}
          </div>
          <div class="ev-title">${e.title}</div>
          <div class="ev-desc">${e.desc}</div>
          <div class="ev-foot">
            <span class="ebadge ${e.badge}">${e.bl}</span>
            <button class="rsvp-btn" onclick="showToast('RSVP confirmed for: ${e.title}')">RSVP</button>
          </div>
        </div>
      `).join('');
    }

    // ── RENDER POSTS ─────────────────────────────────────────────────

    function getFiltered() {
      const q = document.getElementById('searchInput').value.toLowerCase();
      return allPosts.filter(p =>
        (filter === 'all' || p.category === filter) &&
        (!q || p.title.toLowerCase().includes(q) || p.excerpt.toLowerCase().includes(q))
      );
    }

    function renderPosts() {
      const posts = getFiltered().slice(0, visible);
      const container = document.getElementById('postsContainer');

      if (!posts.length) {
        container.innerHTML = `<div style="padding:2.5rem;text-align:center;color:#aaa;font-size:14px;">No posts match your search or filter.</div>`;
        document.getElementById('loadBtn').style.display = 'none';
        return;
      }

      container.innerHTML = posts.map(p => `
        <div class="post-card">
          <div class="pthumb" style="background:${p.bg}">${p.emoji}</div>
          <div class="pbody">
            <div class="ptags"><span class="ptag ${p.tagCls}">${p.tag}</span></div>
            <div class="ptitle">${p.title}</div>
            <div class="pexcerpt">${p.excerpt}</div>
            <div class="pmeta">
              <span>${p.author}</span>
              <span class="dot">·</span>
              <span>${p.date}</span>
              <span class="dot">·</span>
              <span>${p.read} read</span>
              <span class="likes${liked[p.id] ? ' on' : ''}" onclick="toggleLike(${p.id})">
                <i class="ti ti-heart" aria-hidden="true"></i>
                <span>${p.likes + (liked[p.id] ? 1 : 0)}</span>
              </span>
            </div>
          </div>
        </div>
      `).join('');

      document.getElementById('loadBtn').style.display =
        getFiltered().length > visible ? 'flex' : 'none';
    }

    // ── RENDER SIDEBAR ────────────────────────────────────────────────

    function renderQuickLinks() {
      document.getElementById('quickLinks').innerHTML = quickLinks.map(l => `
        <div class="ql" onclick="showToast('Opening ${l.text}...')">
          <div class="ql-icon ${l.cls}"><i class="ti ${l.icon}" aria-hidden="true"></i></div>
          <span class="ql-text">${l.text}</span>
          <i class="ti ti-chevron-right ql-arrow" aria-hidden="true"></i>
        </div>
      `).join('');
    }

    function renderRecent() {
      document.getElementById('recentPosts').innerHTML = allPosts.slice(0, 5).map((p, i) => `
        <div class="rp" onclick="showToast('Opening: ${p.title}')">
          <div class="rp-num">0${i + 1}</div>
          <div>
            <div class="rp-t">${p.title}</div>
            <div class="rp-d">${p.date} · ${p.read} read</div>
          </div>
        </div>
      `).join('');
    }

    // ── INTERACTIONS ──────────────────────────────────────────────────

    function filterPosts(cat, btn) {
      filter  = cat;
      visible = 4;
      document.querySelectorAll('.fb').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      renderPosts();
    }

    function loadMore() { visible += 4; renderPosts(); }

    function toggleLike(id) { liked[id] = !liked[id]; renderPosts(); }

    function subscribe() {
      const val = document.getElementById('emailInput').value.trim();
      if (!val || !val.includes('@') || !val.includes('.')) {
        showToast('Please enter a valid university email address.');
        return;
      }
      showToast('Subscribed! You will receive campus alerts instantly.');
      document.getElementById('emailInput').value = '';
    }

    // ── DROPDOWN ──────────────────────────────────────────────────────

    function toggleDD() {
      const dd   = document.getElementById('profileDD');
      const av   = document.getElementById('profileAv');
      const open = dd.classList.contains('show');
      dd.classList.toggle('show');
      av.classList.toggle('open');
      if (!open) setTimeout(() => document.addEventListener('click', outsideClick), 0);
    }

    function outsideClick(e) {
      if (!document.getElementById('profileWrap').contains(e.target)) closeDD();
    }

    function closeDD() {
      document.getElementById('profileDD').classList.remove('show');
      document.getElementById('profileAv').classList.remove('open');
      document.removeEventListener('click', outsideClick);
    }

    // ── MODAL ─────────────────────────────────────────────────────────

    function openModal() {
      closeDD();
      document.getElementById('modalOverlay').classList.add('show');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      document.getElementById('modalOverlay').classList.remove('show');
      document.body.style.overflow = '';
    }

    function handleOverlayClick(e) {
      if (e.target === document.getElementById('modalOverlay')) closeModal();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    function updateCount(el, id, max) {
      document.getElementById(id).textContent = el.value.length;
    }

    function submitPost() {
      const title   = document.getElementById('postTitle').value.trim();
      const cat     = document.getElementById('postCat').value;
      const excerpt = document.getElementById('postExcerpt').value.trim();
      if (!title)   { showToast('Please add a post title.'); return; }
      if (!cat)     { showToast('Please select a category.'); return; }
      if (!excerpt) { showToast('Please write a summary.'); return; }
      closeModal();
      showToast('Post submitted for review. You will be notified once approved.');
      document.getElementById('postTitle').value   = '';
      document.getElementById('postCat').value     = '';
      document.getElementById('postExcerpt').value = '';
      document.getElementById('tc').textContent    = '0';
      document.getElementById('ec').textContent    = '0';
    }

    // ── TOAST ─────────────────────────────────────────────────────────

    // let toastTimer;
    // function showToast(msg) {
    //   const t = document.getElementById('toast');
    //   t.textContent = msg;
    //   t.classList.add('show');
    //   clearTimeout(toastTimer);
    //   toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
    // }

    // ── TICKER ────────────────────────────────────────────────────────

    let nIdx = 0;
    setInterval(() => {
      nIdx = (nIdx + 1) % notices.length;
      document.getElementById('tickerText').textContent = notices[nIdx];
    }, 4000);

    // ── LIVE CLOCK ────────────────────────────────────────────────────

    setInterval(() => {
      document.getElementById('liveClock').textContent =
        new Date().toLocaleTimeString('en-NG', { hour: '2-digit', minute: '2-digit' });
    }, 1000);

    // ── SEARCH ────────────────────────────────────────────────────────

    document.getElementById('searchInput').addEventListener('input', () => {
      visible = 4;
      renderPosts();
    });

    // ── INIT ─────────────────────────────────────────────────────────

    renderEvents();
    renderPosts();
    renderQuickLinks();
    renderRecent();