{{-- resources/views/Home/layouts/layout.blade.php --}}
@extends('home.layouts.layout')

@section('title', 'Manage Posts | UniCampus')

{{-- ========================================================= --}}
{{-- PAGE STYLES (scoped to .manage-post-page so they can't --}}
{{-- clash with style.css from the layout) --}}
{{-- ========================================================= --}}
@push('styles')
  <style>
    .manage-post-page {
      max-width: 1180px;
      margin: 0 auto;
      padding: 35px 20px 80px;
      color: #0f1a3c;
      font-family: inherit;
    }

    .manage-post-page * {
      box-sizing: border-box;
    }

    .manage-post-page .manage-top {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 25px;
    }

    .manage-post-page .back-button {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 15px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background: #fff;
      color: #475569;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: .2s;
      cursor: pointer;
    }

    .manage-post-page .back-button:hover {
      background: #f8fafc;
      color: #0f1a3c;
      border-color: #cbd5e1;
    }

    .manage-post-page .manage-label {
      font-size: 11px;
      font-weight: 700;
      color: #dc2626;
      text-transform: uppercase;
      letter-spacing: .08em;
      margin: 18px 0 5px;
    }

    .manage-post-page .manage-title {
      font-size: 27px;
      line-height: 1.2;
      font-weight: 700;
      color: #0f1a3c;
      margin: 0;
    }

    .manage-post-page .manage-description {
      color: #64748b;
      font-size: 14px;
      margin: 7px 0 0;
    }

    .manage-post-page .submit-post-button {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #dc2626;
      color: #fff;
      border: 0;
      border-radius: 8px;
      padding: 11px 17px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: .2s;
    }

    .manage-post-page .submit-post-button:hover {
      background: #b91c1c;
      color: #fff;
    }

    /* Alerts */
    .manage-post-page .alert {
      padding: 12px 15px;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 13px;
    }

    .manage-post-page .alert-success {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #15803d;
    }

    .manage-post-page .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    /* Summary */
    .manage-post-page .status-summary {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      margin-bottom: 25px;
    }

    .manage-post-page .status-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 17px;
    }

    .manage-post-page .status-card-label {
      color: #64748b;
      font-size: 12px;
      margin-bottom: 5px;
    }

    .manage-post-page .status-card-number {
      color: #0f1a3c;
      font-size: 24px;
      font-weight: 700;
    }

    .manage-post-page .status-card-number.pending {
      color: #d97706;
    }

    .manage-post-page .status-card-number.rejected {
      color: #dc2626;
    }

    .manage-post-page .status-card-number.unpublished {
      color: #64748b;
    }

    /* Filters */
    .manage-post-page .post-filters {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 18px;
    }

    .manage-post-page .post-filter {
      display: inline-block;
      padding: 8px 15px;
      border-radius: 20px;
      background: #fff;
      border: 1px solid #e2e8f0;
      color: #64748b;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: .2s;
    }

    .manage-post-page .post-filter:hover {
      color: #0f1a3c;
      border-color: #cbd5e1;
    }

    .manage-post-page .post-filter.active {
      background: #0f1a3c;
      border-color: #0f1a3c;
      color: #fff;
    }

    /* Post card */
    .manage-post-page .post-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 17px;
      margin-bottom: 12px;
      transition: .2s;
    }

    .manage-post-page .post-card:hover {
      border-color: #d7dce5;
      box-shadow: 0 4px 14px rgba(15, 26, 60, .04);
    }

    .manage-post-page .post-card-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .manage-post-page .post-information {
      min-width: 0;
      flex: 1;
    }

    .manage-post-page .post-meta {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 8px;
    }

    .manage-post-page .post-status {
      display: inline-flex;
      align-items: center;
      padding: 4px 9px;
      border-radius: 20px;
      font-size: 10px;
      font-weight: 700;
      white-space: nowrap;
    }

    .manage-post-page .status-published {
      background: #dcfce7;
      color: #15803d;
    }

    .manage-post-page .status-pending {
      background: #fef3c7;
      color: #b45309;
    }

    .manage-post-page .status-rejected {
      background: #fee2e2;
      color: #b91c1c;
    }

    .manage-post-page .status-unpublished {
      background: #f1f5f9;
      color: #475569;
    }

    .manage-post-page .post-date {
      color: #94a3b8;
      font-size: 11px;
    }

    .manage-post-page .post-title {
      color: #0f1a3c;
      font-size: 15px;
      line-height: 1.45;
      font-weight: 600;
      margin: 0;
    }

    .manage-post-page .post-info {
      color: #94a3b8;
      font-size: 11px;
      margin-top: 6px;
    }

    .manage-post-page .pending-note {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-top: 8px;
      color: #b45309;
      font-size: 11px;
    }

    .manage-post-page .rejected-note {
      margin-top: 9px;
      padding: 9px 11px;
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: 8px;
      color: #b91c1c;
      font-size: 11px;
    }

    /* Actions */
    .manage-post-page .post-actions {
      display: flex;
      align-items: center;
      gap: 7px;
      flex-wrap: wrap;
      flex-shrink: 0;
    }

    .manage-post-page .post-action {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 7px 11px;
      border: 1px solid #e2e8f0;
      border-radius: 7px;
      background: #fff;
      color: #475569;
      font-size: 11px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: .2s;
    }

    .manage-post-page .post-action:hover {
      background: #f8fafc;
      color: #0f1a3c;
    }

    .manage-post-page .post-action.delete {
      border-color: transparent;
      color: #dc2626;
    }

    .manage-post-page .post-action.delete:hover {
      background: #fef2f2;
      color: #b91c1c;
    }

    .manage-post-page .awaiting-review {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      color: #b45309;
      font-size: 11px;
      font-weight: 600;
      padding: 7px 4px;
    }

    /* Empty */
    .manage-post-page .empty-posts {
      background: #fff;
      border: 1px dashed #cbd5e1;
      border-radius: 12px;
      padding: 60px 20px;
      text-align: center;
    }

    .manage-post-page .empty-posts i {
      font-size: 34px;
      color: #cbd5e1;
    }

    .manage-post-page .empty-posts p {
      margin: 12px 0;
      color: #64748b;
      font-size: 13px;
    }

    /* Pagination */
    .manage-post-page .pagination-wrapper {
      margin-top: 25px;
    }

    .manage-post-page .pagination-wrapper nav {
      display: flex;
      justify-content: center;
    }

    .manage-post-page .pagination-wrapper svg {
      width: 18px;
      height: 18px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .manage-post-page {
        padding: 22px 14px 60px;
      }

      .manage-post-page .manage-top {
        align-items: flex-start;
        flex-direction: column;
      }

      .manage-post-page .submit-post-button {
        width: 100%;
        justify-content: center;
      }

      .manage-post-page .status-summary {
        grid-template-columns: repeat(2, 1fr);
      }

      .manage-post-page .post-card-inner {
        align-items: flex-start;
        flex-direction: column;
      }

      .manage-post-page .post-actions {
        width: 100%;
      }
    }

    @media (max-width: 480px) {
      .manage-post-page .status-summary {
        gap: 8px;
      }

      .manage-post-page .status-card {
        padding: 13px;
      }

      .manage-post-page .status-card-number {
        font-size: 20px;
      }

      .manage-post-page .manage-title {
        font-size: 23px;
      }
    }
  </style>
@endpush


{{-- ========================================================= --}}
{{-- PAGE CONTENT (replaces hero / ticker / sidebar area) --}}
{{-- ========================================================= --}}
@section('page_content')

  <main class="manage-post-page">

    {{-- TOP --}}
    <div class="manage-top">
      <div>
        <a href="javascript:void(0)" onclick="window.history.back()" class="back-button">
          <i class="ti ti-arrow-left"></i>
          Back
        </a>

        <div class="manage-label">Your Content</div>

        <h1 class="manage-title">Manage Your Posts</h1>

        <p class="manage-description">
          Track your posts and their verification status.
        </p>
      </div>

      {{-- Opens the "Submit a campus post" modal that lives in the layout --}}
      <button type="button" class="submit-post-button" onclick="openModal()">
        <i class="ti ti-plus"></i>
        Submit a Post
      </button>
    </div>


    {{-- ALERTS --}}
    {{-- The layout already shows session messages as a toast, so these inline
    alerts are optional. Remove them if you'd rather not show both. --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif


    {{-- STATUS SUMMARY --}}
    <div class="status-summary">
      <div class="status-card">
        <div class="status-card-label">Verified & Published</div>
        <div class="status-card-number">{{ $publishedCount }}</div>
      </div>

      <div class="status-card">
        <div class="status-card-label">Pending Verification</div>
        <div class="status-card-number pending">{{ $pendingCount }}</div>
      </div>

      <div class="status-card">
        <div class="status-card-label">Unpublished</div>
        <div class="status-card-number unpublished">{{ $unpublishedCount }}</div>
      </div>

      <div class="status-card">
        <div class="status-card-label">Rejected</div>
        <div class="status-card-number rejected">{{ $rejectedCount }}</div>
      </div>
    </div>


    {{-- FILTERS --}}
    <div class="post-filters">
      <a href="{{ route('manage.post') }}" class="post-filter {{ !request('status') ? 'active' : '' }}">All</a>

      <a href="{{ route('manage.post', ['status' => 'published']) }}"
        class="post-filter {{ request('status') === 'published' ? 'active' : '' }}">Verified & Published</a>

      <a href="{{ route('manage.post', ['status' => 'pending']) }}"
        class="post-filter {{ request('status') === 'pending' ? 'active' : '' }}">Pending Verification</a>

      <a href="{{ route('manage.post', ['status' => 'unpublished']) }}"
        class="post-filter {{ request('status') === 'unpublished' ? 'active' : '' }}">Unpublished</a>

      <a href="{{ route('manage.post', ['status' => 'rejected']) }}"
        class="post-filter {{ request('status') === 'rejected' ? 'active' : '' }}">Rejected</a>
    </div>


    {{-- POSTS --}}
    @forelse($posts as $post)

      <div class="post-card">
        <div class="post-card-inner">

          {{-- POST INFORMATION --}}
          <div class="post-information">

            <div class="post-meta">

              @if($post->status === 'pending' && $post->is_published)
                <span class="post-status status-pending">Pending Verification</span>

              @elseif($post->status === 'published' && $post->is_published)
                <span class="post-status status-published">Verified & Published</span>

              @elseif($post->status === 'rejected')
                <span class="post-status status-rejected">Rejected</span>

              @else
                <span class="post-status status-unpublished">Unpublished</span>
              @endif

              <span class="post-date">
                {{ $post->category->name ?? 'General' }}
                ·
                {{ $post->created_at->format('M d, Y') }}
              </span>
            </div>

            <h3 class="post-title">{{ $post->title }}</h3>

            <div class="post-info">
              <i class="ti ti-eye"></i>
              {{ number_format($post->views ?? 0) }} views
            </div>

            @if($post->status === 'pending' && $post->is_published)
              <div class="pending-note">
                <i class="ti ti-clock"></i>
                Your post is visible to users and is pending verification by the administrator.
              </div>
            @endif

            @if($post->status === 'rejected')
              <div class="rejected-note">
                <strong>Verification result:</strong>
                Your post was not approved. Please modify it and resubmit it for verification.
              </div>
            @endif

          </div>


          {{-- ACTIONS --}}
          <div class="post-actions">

            @if($post->status === 'pending')
              <span class="awaiting-review">
                <i class="ti ti-clock"></i>
                Pending Verification
              </span>

            @else
              {{-- Opens the edit modal, pre-filled with this post's data --}}
              <button type="button" class="post-action" onclick="openEditModal(this)"
                data-action="{{ route('user.post.update', $post->id) }}" data-id="{{ $post->id }}"
                data-title="{{ $post->title }}" data-category="{{ $post->category_id }}" data-body="{{ $post->body }}"
                data-has-image="{{ $post->featured_image ? '1' : '0' }}"
                data-resubmit="{{ $post->status === 'rejected' ? '1' : '0' }}">
                <i class="ti ti-edit"></i>
                {{ $post->status === 'rejected' ? 'Edit & Resubmit' : 'Modify' }}
              </button>
            @endif

            <form action="{{ route('user.post.destroy', $post->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this post?');">
              @csrf
              @method('DELETE')

              <button type="submit" class="post-action delete">
                <i class="ti ti-trash"></i>
                Delete
              </button>
            </form>

          </div>
        </div>
      </div>

    @empty

      <div class="empty-posts">
        <i class="ti ti-file-off"></i>
        <p>You haven't submitted any posts yet.</p>
      </div>

    @endforelse


    {{-- PAGINATION --}}
    @if($posts->hasPages())
      <div class="pagination-wrapper">
        {{ $posts->links() }}
      </div>
    @endif

  </main>


  {{-- ========================================================= --}}
  {{-- EDIT POST MODAL (same look as the "Submit a campus post" --}}
  {{-- modal in the layout, reusing its CSS classes) --}}
  {{-- ========================================================= --}}
  <div class="modal-overlay" id="editModalOverlay" onclick="handleEditOverlayClick(event)">
    <div class="modal">

      <div class="modal-head">
        <div class="modal-title">
          <i class="ti ti-edit" aria-hidden="true"></i> Edit post
        </div>
        <button type="button" class="modal-close" onclick="closeEditModal()" aria-label="Close">
          <i class="ti ti-x" aria-hidden="true"></i>
        </button>
      </div>

      <div class="modal-body">

        {{-- Validation errors (named bag "editPost") --}}
        @if ($errors->editPost->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul>
              @foreach ($errors->editPost->all() as $error)
                <li class="py-2 px-3">{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div id="editResubmitNote" class="rejected-note" style="display:none; margin: 0 0 14px;">
          This post was not approved. Update it below and it will be sent back for verification.
        </div>

        <form id="editPostForm" action="{{ old('_edit_post_id') ? route('user.post.update', old('_edit_post_id')) : '' }}"
          method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <input type="hidden" name="_edit_post_id" id="editPostId" value="{{ old('_edit_post_id') }}">

          <div class="form-row">
            <label class="form-label">Post title *</label>
            <input type="text" class="form-input @error('title', 'editPost') is-invalid @enderror" id="editPostTitle"
              name="title" value="{{ old('_edit_post_id') ? old('title') : '' }}"
              placeholder="E.g. Library extended hours this week..." maxlength="100"
              oninput="updateCount(this,'etc',100)" />
            <div class="char-count">
              <span id="etc">{{ old('_edit_post_id') && old('title') ? strlen(old('title')) : 0 }}</span>/100
            </div>
            @error('title', 'editPost')
              <small class="text-red-500 small">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-row-2">
            <div>
              <label class="form-label">Category *</label>
              <select class="form-input @error('category_id', 'editPost') is-invalid @enderror" name="category_id"
                id="editPostCategory">
                <option value="">-- Select Category --</option>
                {{-- Your manage-post controller must pass $categories --}}
                @foreach($categories as $category)

                  <option value="{{ $category->id }}">
                    {{ $category->name }}
                  </option>

                @endforeach
              </select>
              @error('category_id', 'editPost')
                <small class="text-red-500">{{ $message }}</small>
              @enderror
            </div>

            <div class="input-group input-group-static">
              <label class="form-label">Replace image (optional)</label>
              <input type="file" name="featured_image" accept="image/*"
                class="form-input @error('featured_image', 'editPost') is-invalid @enderror">
              <small id="editCurrentImage" style="display:none; color:#64748b; font-size:11px;">
                An image is already attached. Choose a file only if you want to replace it.
              </small>
              @error('featured_image', 'editPost')
                <small class="text-red-500">{{ $message }}</small>
              @enderror
            </div>
          </div>

          <div class="form-row" style="margin-bottom:0;">
            <label class="form-label">Summary *</label>
            <textarea class="form-input @error('body', 'editPost') is-invalid @enderror" id="editPostBody" name="body"
              placeholder="Write a brief summary of the information you want to share..." maxlength="200"
              oninput="updateCount(this,'eec',200)">{{ old('_edit_post_id') ? old('body') : '' }}</textarea>
            <div class="char-count">
              <span id="eec">{{ old('_edit_post_id') && old('body') ? strlen(old('body')) : 0 }}</span>/200
            </div>
            @error('body', 'editPost')
              <small class="text-red-500">{{ $message }}</small>
            @enderror
          </div>

          <button type="submit" class="btn-submit">
            <i class="ti ti-send" aria-hidden="true"></i>
            <span id="editSubmitLabel">Save changes</span>
          </button>
        </form>
      </div>

      <div class="modal-foot">
        <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
      </div>

    </div>
  </div>

@endsection


@push('scripts')
  <script>
    (function () {
      const overlay = document.getElementById('editModalOverlay');

      function setCount(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value.length;
      }

      window.openEditModal = function (btn) {
        const d = btn.dataset;

        document.getElementById('editPostForm').action = d.action;
        document.getElementById('editPostId').value = d.id;

        document.getElementById('editPostTitle').value = d.title || '';
        document.getElementById('editPostBody').value = d.body || '';
        document.getElementById('editPostCategory').value = d.category || '';

        setCount('etc', d.title || '');
        setCount('eec', d.body || '');

        document.getElementById('editCurrentImage').style.display =
          d.hasImage === '1' ? 'block' : 'none';

        const resubmit = d.resubmit === '1';
        document.getElementById('editResubmitNote').style.display = resubmit ? 'block' : 'none';
        document.getElementById('editSubmitLabel').textContent =
          resubmit ? 'Save & resubmit' : 'Save changes';

        overlay.classList.add('show');
      };

      window.closeEditModal = function () {
        overlay.classList.remove('show');
      };

      window.handleEditOverlayClick = function (e) {
        if (e.target === overlay) window.closeEditModal();
      };

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.closeEditModal();
      });

      // Re-open the modal if the update failed validation
      @if ($errors->editPost->any())
        overlay.classList.add('show');
      @endif
      })();
  </script>
@endpush


{{-- ========================================================= --}}
{{-- FOOTER (same footer as the rest of the site) --}}
{{-- ========================================================= --}}
@section('footer')
  @include('home.footer')
@endsection