
@extends('admin.layouts.layout')

@section('admin_title')
    Settings
@endsection

@section('admin_layout')

    <style>
        /* =========================================================
           SETTINGS PAGE
        ========================================================= */

        .settings-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        /* =========================================================
           BENTO GRID
        ========================================================= */

        .settings-bento {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 20px;
            width: 100%;
        }

        .bento-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease forwards;
        }

        .bento-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.09);
        }

        /* =========================================================
           GRID POSITIONS
        ========================================================= */

        .bento-profile {
            grid-column: span 8;
        }

        .bento-account {
            grid-column: span 4;
        }

        .bento-security {
            grid-column: span 5;
        }

        .bento-preferences {
            grid-column: span 7;
        }

        .bento-danger {
            grid-column: span 12;
        }

        /* =========================================================
           BENTO HEADER
        ========================================================= */

        .bento-header {
            padding: 25px 28px 12px;
        }

        .bento-body {
            padding: 15px 28px 28px;
        }

        .bento-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bento-icon i {
            font-size: 18px;
        }

        .bento-title {
            font-size: 19px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 3px;
        }

        .bento-description {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 0;
        }

        /* =========================================================
           ADMIN PROFILE
        ========================================================= */

        .profile-content {
            display: flex;
            align-items: flex-end;
            gap: 25px;
        }

        .profile-fields {
            flex: 1;
            min-width: 0;
        }

        .profile-save {
            width: 155px;
            flex-shrink: 0;
        }

        /* =========================================================
           ACCOUNT OVERVIEW
        ========================================================= */

        .account-card {
            text-align: center;
            min-height: 100%;
        }

        .profile-avatar {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            margin: 0 auto 12px;
            overflow: hidden;
            border: 4px solid #ffffff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            position: relative;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-initial {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 38px;
            font-weight: 700;
        }

        .avatar-upload-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #e91e63, #ec407a);
            transition: all 0.2s ease;
        }

        .avatar-upload-label:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(233, 30, 99, 0.25);
        }

        .account-name {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-top: 8px;
            margin-bottom: 3px;
        }

        .account-email {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .account-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .account-meta-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px 8px;
        }

        .account-meta-box small {
            display: block;
            color: #6b7280;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .account-meta-box strong {
            font-size: 13px;
            color: #1f2937;
        }

        /* =========================================================
           PREFERENCES
        ========================================================= */

        .preference-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            transition: all 0.2s ease;
        }

        .preference-box:hover {
            background: #f1f3f5;
        }

        .preference-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 3px;
            color: #1f2937;
        }

        .preference-description {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 0;
        }

        /* =========================================================
           DANGER ZONE
        ========================================================= */

        .danger-card {
            border: 1px solid rgba(220, 53, 69, 0.25);
            background: #fffafa;
        }

        .danger-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        /* =========================================================
           ANIMATION
        ========================================================= */

        @keyframes fadeInUp {

            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1200px) {

            .bento-profile {
                grid-column: span 7;
            }

            .bento-account {
                grid-column: span 5;
            }

            .bento-security,
            .bento-preferences {
                grid-column: span 6;
            }

        }

        @media (max-width: 768px) {

            .settings-bento {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .bento-profile,
            .bento-account,
            .bento-security,
            .bento-preferences,
            .bento-danger {
                grid-column: span 1;
            }

            .profile-content {
                flex-direction: column;
                align-items: stretch;
            }

            .profile-save {
                width: 100%;
            }

            .danger-content {
                flex-direction: column;
                align-items: flex-start;
            }

        }
    </style>


    <div class="container-fluid px-3 settings-wrapper">

        {{-- =====================================================
        PAGE HEADER
        ====================================================== --}}

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

            <div>

                <h3 class="mb-1 h4 font-weight-bolder">
                    Settings
                </h3>

                <p class="mb-0 text-sm text-secondary">
                    Manage your account and platform preferences.
                </p>

            </div>

            <div class="settings-icon bg-gradient-primary">

                <i class="fas fa-cog text-white"></i>

            </div>

        </div>


        {{-- =====================================================
        SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show text-white" role="alert">

                <span class="text-white">
                    {{ session('success') }}
                </span>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>

        @endif


        {{-- =====================================================
        VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="alert alert-danger alert-dismissible fade show text-white" role="alert">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>

        @endif


        {{-- =====================================================
        BENTO GRID
        ====================================================== --}}

        <div class="settings-bento">


            {{-- =================================================
            ADMINISTRATOR PROFILE
            ================================================== --}}

            <div class="bento-card bento-profile">

                <div class="bento-header">

                    <div class="d-flex align-items-center">

                        <div class="bento-icon bg-gradient-primary me-3">

                            <i class="fas fa-user text-white"></i>

                        </div>

                        <div>

                            <h5 class="bento-title">
                                Administrator Profile
                            </h5>

                            <p class="bento-description">
                                Update your administrator account information.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="bento-body">

                    <form action="{{ route('admin.settings.profile.update') }}" method="POST">

                        @csrf
                        @method('PUT')


                        <div class="profile-content">

                           
                            <div class="profile-fields">

                                {{-- FULL NAME --}}
                                <div class="input-group is-filled input-group-dynamic my-3">

                                    <label class="form-label">
                                        Full Name
                                    </label>

                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', auth()->user()->name) }}" required>

                                </div>


                                {{-- EMAIL --}}
                                <div class="input-group is-filled input-group-dynamic my-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', auth()->user()->email) }}" required>

                                </div>


                                {{-- ADDRESS --}}
                                <div class="input-group input-group-dynamic my-3">

                                    <label class="form-label">
                                        Address
                                    </label>

                                    <textarea name="address" class="form-control"
                                        rows="2">{{ old('address', auth()->user()->address) }}</textarea>

                                </div>


                                {{-- PHONE --}}
                                <div class="input-group is-filled input-group-dynamic my-3">

                                    <label class="form-label">
                                        Phone Number
                                    </label>

                                    <input type="tel" name="phone" class="form-control"
                                        value="{{ old('phone', auth()->user()->phone) }}" placeholder="e.g. 08012345678">

                                </div>


                                {{-- WHATSAPP --}}
                                <div class="input-group is-filled input-group-dynamic my-3">

                                    <label class="form-label">
                                        WhatsApp Number
                                    </label>

                                    <input type="tel" name="whatsapp" class="form-control"
                                        value="{{ old('whatsapp', auth()->user()->whatsapp) }}"
                                        placeholder="e.g. 08012345678">

                                </div>

                            </div>
                           



                            <div class="profile-save">

                                <button type="submit" class="btn bg-gradient-primary w-100 mb-0">

                                    <i class="fas fa-save me-2"></i>

                                    Save Profile

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            {{-- =================================================
            ACCOUNT OVERVIEW
            ================================================== --}}

            <div class="bento-card bento-account account-card">

                <div class="bento-body">


                    {{-- PROFILE PHOTO --}}

                    <form action="{{ route('admin.settings.profile-photo.update') }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')


                        <label for="profile_photo" class="profile-avatar d-flex align-items-center justify-content-center"
                            style="cursor:pointer;">

                            @if(auth()->user()->profile_photo)

                                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                    alt="{{ auth()->user()->name }}" id="avatarPreview">

                            @else

                                <div class="avatar-initial bg-gradient-primary" id="avatarInitial">

                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                                </div>

                            @endif

                        </label>


                        <input type="file" name="profile_photo" id="profile_photo" class="d-none"
                            accept="image/jpeg,image/png,image/jpg,image/webp">


                        <label for="profile_photo" class="avatar-upload-label">

                            <i class="fas fa-camera me-2"></i>

                            Choose Photo

                        </label>


                        <button type="submit" id="uploadPhotoBtn" class="btn btn-success btn-sm mb-0" style="display:none;">

                            <i class="fas fa-upload me-1"></i>

                            Save Photo

                        </button>

                    </form>


                    {{-- ACCOUNT NAME --}}

                    <div class="account-name">

                        {{ auth()->user()->name }}

                    </div>


                    {{-- EMAIL --}}

                    <div class="account-email">

                        {{ auth()->user()->email }}

                    </div>


                    {{-- ROLE --}}

                    <span class="badge bg-gradient-danger">

                        {{ ucfirst(auth()->user()->role) }}

                    </span>


                    <div class="account-meta">

                        <div class="account-meta-box">

                            <small>
                                Member Since
                            </small>

                            <strong>
                                {{ auth()->user()->created_at->format('M Y') }}
                            </strong>

                        </div>


                        <div class="account-meta-box">

                            <small>
                                Account Status
                            </small>

                            <strong class="text-success">
                                Active
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
            ACCOUNT SECURITY
            ================================================== --}}

            <div class="bento-card bento-security">

                <div class="bento-header">

                    <div class="d-flex align-items-center">

                        <div class="bento-icon bg-gradient-danger me-3">

                            <i class="fas fa-lock text-white"></i>

                        </div>

                        <div>

                            <h5 class="bento-title">
                                Account Security
                            </h5>

                            <p class="bento-description">
                                Change your account password.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="bento-body">

                    <form action="{{ route('admin.settings.password.update') }}" method="POST">

                        @csrf
                        @method('PUT')


                        {{-- CURRENT PASSWORD --}}

                        <div class="input-group input-group-dynamic my-3">

                            <label class="form-label">
                                Current Password
                            </label>

                            <input type="password" name="current_password" class="form-control" required>

                        </div>


                        {{-- NEW PASSWORD --}}

                        <div class="input-group input-group-dynamic my-3">

                            <label class="form-label">
                                New Password
                            </label>

                            <input type="password" name="password" class="form-control" required>

                        </div>


                        {{-- CONFIRM PASSWORD --}}

                        <div class="input-group input-group-dynamic my-3">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input type="password" name="password_confirmation" class="form-control" required>

                        </div>


                        <button type="submit" class="btn bg-gradient-danger w-100 mb-0">

                            <i class="fas fa-key me-2"></i>

                            Update Password

                        </button>

                    </form>

                </div>

            </div>


            {{-- =================================================
            PLATFORM PREFERENCES
            ================================================== --}}

            <div class="bento-card bento-preferences">

                <div class="bento-header">

                    <div class="d-flex align-items-center">

                        <div class="bento-icon bg-gradient-success me-3">

                            <i class="fas fa-sliders-h text-white"></i>

                        </div>

                        <div>

                            <h5 class="bento-title">
                                Platform Preferences
                            </h5>

                            <p class="bento-description">
                                Configure general platform settings.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="bento-body">

                    <form action="{{ route('admin.settings.preferences.update') }}" method="POST">

                        @csrf
                        @method('PUT')


                        <div class="row">


                            {{-- PLATFORM NAME --}}

                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-dynamic is-filled my-3">

                                    <label class="form-label">
                                        Platform Name
                                    </label>

                                    <input type="text" name="platform_name" class="form-control"
                                        value="{{ old('platform_name', 'Campus News') }}" required>

                                </div>

                            </div>


                            {{-- PLATFORM EMAIL --}}

                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-dynamic is-filled my-3">

                                    <label class="form-label">
                                        Platform Email
                                    </label>

                                    <input type="email" name="platform_email" class="form-control"
                                        value="{{ old('platform_email') }}" placeholder="admin@campusnews.com">

                                </div>

                            </div>

                        </div>


                        <div class="row mt-2">


                            {{-- REGISTRATION --}}

                            <div class="col-md-6 mb-3">

                                <div class="preference-box">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>

                                            <div class="preference-title">
                                                Allow New User Registration
                                            </div>

                                            <p class="preference-description">
                                                Allow new users to register.
                                            </p>

                                        </div>


                                        <div class="form-check form-switch mb-0">

                                            <input class="form-check-input" type="checkbox" name="registration" value="1"
                                                id="registration" checked>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- MAINTENANCE --}}

                            <div class="col-md-6 mb-3">

                                <div class="preference-box">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>

                                            <div class="preference-title">
                                                Maintenance Mode
                                            </div>

                                            <p class="preference-description">
                                                Temporarily disable the platform.
                                            </p>

                                        </div>


                                        <div class="form-check form-switch mb-0">

                                            <input class="form-check-input" type="checkbox" name="maintenance" value="1"
                                                id="maintenance">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="text-end mt-2">

                            <button type="submit" class="btn bg-gradient-success mb-0">

                                <i class="fas fa-save me-2"></i>

                                Save Preferences

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            {{-- =================================================
            DANGER ZONE
            ================================================== --}}

            <div class="bento-card bento-danger danger-card">

                <div class="bento-body">

                    <div class="danger-content">


                        <div class="d-flex align-items-center">

                            <div class="bento-icon bg-gradient-danger me-3">

                                <i class="fas fa-exclamation-triangle text-white"></i>

                            </div>


                            <div>

                                <h5 class="bento-title text-danger">
                                    Danger Zone
                                </h5>

                                <p class="bento-description">
                                    Clear cached application data and refresh the platform.
                                </p>

                            </div>

                        </div>


                        {{-- MODAL BUTTON --}}

                        <button type="button" class="btn btn-outline-danger mb-0" data-bs-toggle="modal"
                            data-bs-target="#clearCacheModal">

                            <i class="fas fa-trash-alt me-2"></i>

                            Clear Cache

                        </button>

                    </div>

                </div>

            </div>


        </div>

    </div>


    {{-- =========================================================
    CLEAR CACHE MODAL
    ========================================================= --}}

    <div class="modal fade" id="clearCacheModal" tabindex="-1" aria-labelledby="clearCacheModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">


                {{-- MODAL HEADER --}}

                <div class="modal-header">

                    <h5 class="modal-title text-danger" id="clearCacheModalLabel">

                        <i class="fas fa-exclamation-triangle me-2"></i>

                        Clear Platform Cache

                    </h5>


                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>

                </div>


                {{-- MODAL BODY --}}

                <div class="modal-body">

                    <div class="text-center py-3">

                        <div class="mb-3">

                            <i class="fas fa-trash-alt text-danger" style="font-size: 48px;">
                            </i>

                        </div>


                        <h5 class="mb-2">
                            Are you sure?
                        </h5>


                        <p class="text-sm text-secondary mb-0">

                            You are about to clear the application's cached data.
                            This action will refresh the platform cache.

                        </p>

                    </div>

                </div>


                {{-- MODAL FOOTER --}}

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary mb-0" data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <form action="{{ route('admin.settings.cache.clear') }}" method="POST" class="d-inline">

                        @csrf

                        <button type="submit" class="btn btn-danger mb-0">

                            <i class="fas fa-trash-alt me-2"></i>

                            Yes, Clear Cache

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
    PROFILE PHOTO SCRIPT
    ========================================================= --}}

    @push('scripts')

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const photoInput = document.getElementById('profile_photo');
                const uploadButton = document.getElementById('uploadPhotoBtn');
                const avatarPreview = document.getElementById('avatarPreview');
                const avatarInitial = document.getElementById('avatarInitial');

                if (!photoInput) {
                    return;
                }

                photoInput.addEventListener('change', function () {

                    const file = this.files[0];

                    if (!file) {

                        if (uploadButton) {
                            uploadButton.style.display = 'none';
                        }

                        return;
                    }


                    /* Preview selected image */

                    const reader = new FileReader();

                    reader.onload = function (event) {

                        if (avatarPreview) {

                            avatarPreview.src = event.target.result;

                        } else {

                            const avatarContainer =
                                document.querySelector('.profile-avatar');

                            if (avatarContainer) {

                                if (avatarInitial) {
                                    avatarInitial.remove();
                                }

                                const image = document.createElement('img');

                                image.id = 'avatarPreview';

                                image.src = event.target.result;

                                image.alt = 'Profile Photo';

                                image.style.width = '100%';

                                image.style.height = '100%';

                                image.style.objectFit = 'cover';

                                avatarContainer.insertBefore(
                                    image,
                                    avatarContainer.firstChild
                                );

                            }

                        }


                        if (uploadButton) {
                            uploadButton.style.display = 'inline-block';
                        }

                    };

                    reader.readAsDataURL(file);

                });

            });

        </script>

    @endpush


@endsection