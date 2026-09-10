<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Posts — UniCampus</title>
    <link rel="stylesheet" href="{{ asset('home_asset/css/style.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body { font-family: -apple-system, 'Segoe UI', Roboto, sans-serif; }
  .hidden { display: none !important; }
  @keyframes toastIn { from { opacity: 0; transform: translate(-50%, 12px); } to { opacity: 1; transform: translate(-50%, 0); } }
  #toast.show { animation: toastIn 0.25s ease-out; }
</style>
</head>
<body class="bg-[#f4f5f9] min-h-screen">

  <!-- TOP NAV -->
  <header class="bg-[#0f1a3c] text-white">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-red-600 flex items-center justify-center font-bold">U</div>
        <div>
          <p class="font-semibold leading-tight">UniCampus</p>
          <p class="text-xs text-slate-400 leading-tight">Student Information Portal</p>
        </div>
      </div>
      <nav class="hidden md:flex items-center gap-8 text-sm text-slate-300">
        <a href="#" class="hover:text-white">Home</a>
        <a href="#" class="hover:text-white">Alerts</a>
        <a href="#" class="hover:text-white">News</a>
        <a href="#" class="hover:text-white">Events</a>
        <a href="#" class="hover:text-white">Resources</a>
      </nav>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-red-600 flex items-center justify-center font-semibold">S</div>
      </div>
    </div>
  </header>

  <!-- PAGE HEADER -->
  <div class="max-w-7xl mx-auto px-6 pt-8 pb-4 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
      <p class="text-xs font-semibold tracking-wide text-red-600 uppercase mb-1">Your content</p>
      <h1 class="text-2xl font-bold text-[#0f1a3c]">Manage your posts</h1>
      <p class="text-sm text-slate-500 mt-1">Track status, publish when ready, or pull a post down anytime.</p>
    </div>
    <button onclick="openComposer()" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition flex items-center gap-2 self-start sm:self-auto">
      <span class="text-lg leading-none">+</span> Submit a post
    </button>
  </div>

  <!-- STATUS SUMMARY -->
  <div class="max-w-7xl mx-auto px-6 mb-6">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      <div class="bg-white rounded-xl border border-slate-200 px-4 py-3">
        <p class="text-xs text-slate-500">Published</p>
        <p id="count-published" class="text-xl font-bold text-[#0f1a3c]">0</p>
      </div>
      <div class="bg-white rounded-xl border border-slate-200 px-4 py-3">
        <p class="text-xs text-slate-500">Pending review</p>
        <p id="count-pending" class="text-xl font-bold text-amber-600">0</p>
      </div>
      <div class="bg-white rounded-xl border border-slate-200 px-4 py-3">
        <p class="text-xs text-slate-500">Unpublished</p>
        <p id="count-unpublished" class="text-xl font-bold text-slate-500">0</p>
      </div>
      <div class="bg-white rounded-xl border border-slate-200 px-4 py-3">
        <p class="text-xs text-slate-500">Rejected</p>
        <p id="count-rejected" class="text-xl font-bold text-red-600">0</p>
      </div>
    </div>
  </div>

  <!-- FILTER TABS -->
  <div class="max-w-7xl mx-auto px-6 mb-4">
    <div class="flex gap-2 flex-wrap" id="filter-tabs">
      <button data-filter="all" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-[#0f1a3c] text-white">All</button>
      <button data-filter="published" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-slate-300">Published</button>
      <button data-filter="pending" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-slate-300">Pending</button>
      <button data-filter="unpublished" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-slate-300">Unpublished</button>
      <button data-filter="rejected" class="filter-btn px-4 py-1.5 rounded-full text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-slate-300">Rejected</button>
    </div>
  </div>

  <!-- POSTS LIST -->
  <main class="max-w-7xl mx-auto px-6 pb-20">
    <div id="posts-list" class="flex flex-col gap-3">

      <!-- Post 1 -->
      <div class="post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4"
           data-id="1" data-status="published" data-edit-count="0" data-max-edits="2"
           data-title="Resumption date confirmed: second semester begins June 9, 2026"
           data-category="Academic"
           data-content="The Academic Planning Committee has confirmed the official resumption date for all returning students. Registration opens June 2.">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Published</span>
            <span class="text-xs text-slate-400">Academic · May 28, 2026</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">Resumption date confirmed: second semester begins June 9, 2026</p>
          <p class="views-line text-xs text-slate-400 mt-1">1342 views</p>
          <p class="feedback-line text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      </div>

      <!-- Post 2 -->
      <div class="post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4"
           data-id="2" data-status="pending" data-edit-count="0" data-max-edits="2"
           data-title="Lost ID card near the library — if found please contact front desk"
           data-category="Resources"
           data-content="Lost my student ID near the library steps yesterday evening. If found, please drop it off at the front desk. Reward offered.">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Pending review</span>
            <span class="text-xs text-slate-400">Resources · Jun 20, 2026</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">Lost ID card near the library — if found please contact front desk</p>
          <p class="views-line text-xs text-slate-400 mt-1 hidden"></p>
          <p class="feedback-line text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      </div>

      <!-- Post 3 -->
      <div class="post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4"
           data-id="3" data-status="unpublished" data-edit-count="1" data-max-edits="2"
           data-title="Study group for GST201 forming, Thursdays at the ICT building"
           data-category="Academic"
           data-content="Starting a weekly study group for GST201. We meet Thursdays at 5pm in the ICT building foyer. All welcome.">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">Unpublished</span>
            <span class="text-xs text-slate-400">Academic · Jun 12, 2026</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">Study group for GST201 forming, Thursdays at the ICT building</p>
          <p class="views-line text-xs text-slate-400 mt-1 hidden"></p>
          <p class="feedback-line text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      </div>

      <!-- Post 4 -->
      <div class="post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4"
           data-id="4" data-status="rejected" data-edit-count="2" data-max-edits="2"
           data-title="Selling textbooks — Intro to Microeconomics, 3rd edition"
           data-category="Resources"
           data-content="Selling a barely used copy of Intro to Microeconomics, 3rd edition. DM if interested."
           data-feedback="Marketplace posts go in Resources but need a price listed.">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700">Rejected</span>
            <span class="text-xs text-slate-400">Resources · Jun 5, 2026</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">Selling textbooks — Intro to Microeconomics, 3rd edition</p>
          <p class="views-line text-xs text-slate-400 mt-1 hidden"></p>
          <p class="feedback-line text-xs text-red-600 mt-1">Reviewer feedback: Marketplace posts go in Resources but need a price listed.</p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      </div>

      <!-- Post 5 -->
      <div class="post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4"
           data-id="5" data-status="published" data-edit-count="0" data-max-edits="2"
           data-title="Hostel B water pressure low this week, reported to maintenance"
           data-category="Alerts"
           data-content="Water pressure in Hostel B has been low since Monday. Maintenance has been notified and is looking into it.">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Published</span>
            <span class="text-xs text-slate-400">Alerts · Jun 18, 2026</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">Hostel B water pressure low this week, reported to maintenance</p>
          <p class="views-line text-xs text-slate-400 mt-1">540 views</p>
          <p class="feedback-line text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      </div>

    </div>

    <div id="empty-state" class="hidden text-center py-16 bg-white rounded-xl border border-dashed border-slate-300 mt-3">
      <p class="text-slate-500 text-sm">No posts here yet.</p>
      <button onclick="openComposer()" class="mt-3 text-red-600 text-sm font-semibold hover:underline">Submit your first post →</button>
    </div>
  </main>

  <!-- COMPOSER MODAL -->
  <div id="composer-modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-40 p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-[#0f1a3c]">Submit a post</h2>
        <button onclick="closeComposer()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
      </div>
      <div class="flex flex-col gap-3">
        <input id="composer-title" type="text" placeholder="Post title" class="border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400">
        <select id="composer-category" class="border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400">
          <option>Academic</option>
          <option>Events</option>
          <option>Alerts</option>
          <option>Resources</option>
        </select>
        <textarea id="composer-content" rows="4" placeholder="What's happening on campus?" class="border border-slate-200 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400"></textarea>
      </div>
      <div class="flex justify-end gap-2 mt-5">
        <button onclick="closeComposer()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
        <button onclick="submitPost()" class="px-4 py-2 text-sm font-semibold bg-red-600 hover:bg-red-700 text-white rounded-lg">Submit for review</button>
      </div>
    </div>
  </div>

  <!-- EDIT MODAL -->
  <div id="edit-modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-40 p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl">
      <div class="flex items-center justify-between mb-1">
        <h2 class="text-lg font-bold text-[#0f1a3c]">Modify post</h2>
        <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
      </div>
      <p id="edit-quota-note" class="text-xs text-slate-500 mb-4"></p>
      <input type="hidden" id="edit-post-id">
      <div class="flex flex-col gap-3">
        <input id="edit-title" type="text" placeholder="Post title" class="border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400">
        <select id="edit-category" class="border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400">
          <option>Academic</option>
          <option>Events</option>
          <option>Alerts</option>
          <option>Resources</option>
        </select>
        <textarea id="edit-content" rows="4" placeholder="What's happening on campus?" class="border border-slate-200 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400"></textarea>
      </div>
      <div class="flex justify-end gap-2 mt-5">
        <button onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
        <button onclick="saveEdit()" class="px-4 py-2 text-sm font-semibold bg-red-600 hover:bg-red-700 text-white rounded-lg">Save changes</button>
      </div>
    </div>
  </div>

  <!-- TOAST (always present in DOM, hidden via class) -->
  <div id="toast" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-[#1a1a2e] text-[#f0f0f4] text-sm px-5 py-3 rounded-full z-50 shadow-lg"></div>

  <script>
    // ---- toast ----
    let toastTimer = null;
    function showToast(message) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.classList.remove('hidden');
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('show');
      }, 2600);
    }

    // ---- status badge styles ----
    const statusMeta = {
      published:   { label: 'Published',   classes: 'bg-green-100 text-green-700' },
      pending:     { label: 'Pending review', classes: 'bg-amber-100 text-amber-700' },
      unpublished: { label: 'Unpublished', classes: 'bg-slate-100 text-slate-600' },
      rejected:    { label: 'Rejected',    classes: 'bg-red-100 text-red-700' },
    };
    let activeFilter = 'all';
    let nextId = 6;

    function renderCounts() {
      const cards = document.querySelectorAll('.post-card');
      const counts = { published: 0, pending: 0, unpublished: 0, rejected: 0 };
      cards.forEach(c => { const s = c.dataset.status; if (counts[s] !== undefined) counts[s]++; });
      document.getElementById('count-published').textContent = counts.published;
      document.getElementById('count-pending').textContent = counts.pending;
      document.getElementById('count-unpublished').textContent = counts.unpublished;
      document.getElementById('count-rejected').textContent = counts.rejected;
    }

    function renderActions(card) {
      const status = card.dataset.status;
      const id = card.dataset.id;
      const editCount = Number(card.dataset.editCount);
      const maxEdits = Number(card.dataset.maxEdits);
      let html = '';

      if (status === 'published') {
        html += `<button onclick="unpublishPost(${id})" class="px-3 py-1.5 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Unpublish</button>`;
      } else if (status === 'unpublished') {
        html += `<button onclick="publishPost(${id})" class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-red-600 hover:bg-red-700 text-white">Publish</button>`;
      } else if (status === 'pending') {
        html += `<span class="text-xs text-slate-400 px-1">Awaiting moderator</span>`;
      } else if (status === 'rejected') {
        html += `<button onclick="resubmitPost(${id})" class="px-3 py-1.5 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Edit & resubmit</button>`;
      }

      const editsLeft = maxEdits - editCount;
      const editDisabled = editsLeft <= 0;
      html += `<button onclick="${editDisabled ? '' : `openEditModal(${id})`}" ${editDisabled ? 'disabled title="Edit limit reached"' : ''} class="px-3 py-1.5 text-sm font-medium rounded-lg border ${editDisabled ? 'border-slate-100 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:bg-slate-50'}">Modify${editDisabled ? '' : ` (${editsLeft} left)`}</button>`;
      html += `<button onclick="deletePost(${id})" class="px-3 py-1.5 text-sm font-medium rounded-lg text-red-600 hover:bg-red-50">Delete</button>`;

      card.querySelector('.actions').innerHTML = html;
    }

    function applyStatus(card, status) {
      card.dataset.status = status;
      const meta = statusMeta[status];
      const badge = card.querySelector('.status-badge');
      badge.textContent = meta.label;
      badge.className = `status-badge text-xs font-semibold px-2 py-0.5 rounded-full ${meta.classes}`;
      renderActions(card);
    }

    function applyFilter() {
      document.querySelectorAll('.post-card').forEach(card => {
        const matches = activeFilter === 'all' || card.dataset.status === activeFilter;
        card.classList.toggle('hidden', !matches);
      });
      const anyVisible = [...document.querySelectorAll('.post-card')].some(c => !c.classList.contains('hidden'));
      document.getElementById('empty-state').classList.toggle('hidden', anyVisible);
    }

    function renderAll() {
      document.querySelectorAll('.post-card').forEach(renderActions);
      applyFilter();
      renderCounts();
    }

    function findCard(id) {
      return document.querySelector(`.post-card[data-id="${id}"]`);
    }

    function publishPost(id) {
      const card = findCard(id);
      applyStatus(card, 'published');
      applyFilter();
      renderCounts();
      showToast('Post published');
    }

    function unpublishPost(id) {
      const card = findCard(id);
      applyStatus(card, 'unpublished');
      applyFilter();
      renderCounts();
      showToast('Post unpublished');
    }

    function resubmitPost(id) {
      const card = findCard(id);
      applyStatus(card, 'pending');
      card.querySelector('.feedback-line').classList.add('hidden');
      delete card.dataset.feedback;
      applyFilter();
      renderCounts();
      showToast('Post resubmitted for review');
    }

    function deletePost(id) {
      const card = findCard(id);
      card.remove();
      applyFilter();
      renderCounts();
      showToast('Post deleted');
    }

    // ---- filters ----
    document.getElementById('filter-tabs').addEventListener('click', (e) => {
      const btn = e.target.closest('.filter-btn');
      if (!btn) return;
      activeFilter = btn.dataset.filter;
      document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('bg-[#0f1a3c]', 'text-white');
        b.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600');
      });
      btn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600');
      btn.classList.add('bg-[#0f1a3c]', 'text-white');
      applyFilter();
    });

    // ---- composer ----
    function openComposer() {
      document.getElementById('composer-modal').classList.remove('hidden');
    }
    function closeComposer() {
      document.getElementById('composer-modal').classList.add('hidden');
      document.getElementById('composer-title').value = '';
      document.getElementById('composer-content').value = '';
    }
    function submitPost() {
      const title = document.getElementById('composer-title').value.trim();
      const category = document.getElementById('composer-category').value;
      const content = document.getElementById('composer-content').value.trim();
      if (!title || !content) {
        showToast('Add a title and some content first');
        return;
      }

      const id = nextId++;
      const card = document.createElement('div');
      card.className = 'post-card bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4';
      card.dataset.id = id;
      card.dataset.status = 'pending';
      card.dataset.editCount = '0';
      card.dataset.maxEdits = '2';
      card.dataset.title = title;
      card.dataset.category = category;
      card.dataset.content = content;
      card.innerHTML = `
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <span class="status-badge text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Pending review</span>
            <span class="text-xs text-slate-400">${category} · Today</span>
          </div>
          <p class="post-title font-medium text-[#0f1a3c] leading-snug">${title}</p>
          <p class="views-line text-xs text-slate-400 mt-1 hidden"></p>
          <p class="feedback-line text-xs text-red-600 mt-1 hidden"></p>
        </div>
        <div class="actions flex items-center gap-2 flex-shrink-0"></div>
      `;
      document.getElementById('posts-list').prepend(card);
      renderActions(card);

      closeComposer();
      applyFilter();
      renderCounts();
      showToast('Post submitted for review');
    }

    // ---- edit modal ----
    function openEditModal(id) {
      const card = findCard(id);
      if (!card) return;
      const maxEdits = Number(card.dataset.maxEdits);
      const editCount = Number(card.dataset.editCount);
      const editsLeft = maxEdits - editCount;
      if (editsLeft <= 0) {
        showToast("You've reached the edit limit for this post");
        return;
      }
      document.getElementById('edit-post-id').value = id;
      document.getElementById('edit-title').value = card.dataset.title;
      document.getElementById('edit-category').value = card.dataset.category;
      document.getElementById('edit-content').value = card.dataset.content;
      document.getElementById('edit-quota-note').textContent =
        `You have ${editsLeft} of ${maxEdits} edits remaining for this post.`;
      document.getElementById('edit-modal').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('edit-modal').classList.add('hidden');
    }

    function saveEdit() {
      const id = document.getElementById('edit-post-id').value;
      const card = findCard(id);
      if (!card) return;

      const maxEdits = Number(card.dataset.maxEdits);
      let editCount = Number(card.dataset.editCount);

      if (editCount >= maxEdits) {
        showToast("You've reached the edit limit for this post");
        closeEditModal();
        return;
      }

      const title = document.getElementById('edit-title').value.trim();
      const content = document.getElementById('edit-content').value.trim();
      const category = document.getElementById('edit-category').value;
      if (!title || !content) {
        showToast('Add a title and some content first');
        return;
      }

      card.dataset.title = title;
      card.dataset.category = category;
      card.dataset.content = content;
      card.querySelector('.post-title').textContent = title;
      card.querySelector('.text-xs.text-slate-400').textContent = `${category} · ${card.querySelector('.text-xs.text-slate-400').textContent.split('·')[1].trim()}`;

      editCount += 1;
      card.dataset.editCount = editCount;

      // an edited published or unpublished post goes back to pending review
      if (card.dataset.status === 'published' || card.dataset.status === 'unpublished') {
        applyStatus(card, 'pending');
      } else {
        renderActions(card);
      }

      closeEditModal();
      applyFilter();
      renderCounts();

      const remaining = maxEdits - editCount;
      showToast(remaining > 0 ? `Post updated — ${remaining} edit${remaining === 1 ? '' : 's'} left` : 'Post updated — edit limit reached');
    }

    renderAll();
  </script>
</body>
</html>
