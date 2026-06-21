@extends('home.layouts.layout')
@section('create_post')
    <div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
        <div class="modal">
            <div class="modal-head">
                <div class="modal-title">
                    <i class="ti ti-edit" aria-hidden="true"></i> Submit a campus post
                </div>
                <button class="modal-close" onclick="closeModal()" aria-label="Close">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <label class="form-label">Post title *</label>
                    <input type="text" class="form-input" name="title" id="postTitle"
                        placeholder="E.g. Library extended hours this week..." maxlength="100"
                        oninput="updateCount(this,'tc',100)" />
                    <div class="char-count"><span id="tc">0</span>/100</div>
                </div>
                <div class="form-row-2">
                    <div>
                        <label class="form-label">Category *</label>
                        <select class="form-input" id="postCat">
                            <option value="">Select category</option>
                            <option>Academic</option>
                            <option>Student welfare</option>
                            <option>Sports</option>
                            <option>Admin</option>
                            <option>Emergency</option>
                            <option>Community</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Post type</label>
                        <select class="form-input" id="postType">
                            <option>General info</option>
                            <option>Announcement</option>
                            <option>Event notice</option>
                            <option>Emergency (admin only)</option>
                        </select>
                    </div>
                </div>
                <div class="form-row" style="margin-bottom:0;">
                    <label class="form-label">Summary *</label>
                    <textarea class="form-input" name="content" id="postExcerpt"
                        placeholder="Write a brief summary of the information you want to share..." maxlength="200"
                        oninput="updateCount(this,'ec',200)"></textarea>
                    <div class="char-count"><span id="ec">0</span>/200</div>
                </div>
            </div>
            <div class="modal-foot">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <div class="modal-actions">
                    <button class="btn-draft" onclick="showToast('Draft saved!')">Save draft</button>
                    <button class="btn-submit" onclick="submitPost()">
                        <i class="ti ti-send" aria-hidden="true"></i> Submit post
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
