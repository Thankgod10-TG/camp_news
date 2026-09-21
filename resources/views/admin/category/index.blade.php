@extends('admin.layouts.layout')

@section('admin_title')
    Categories
@endsection

@section('admin_layout')

    <div class="container-fluid px-3">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="mb-1 h4 font-weight-bolder">
                    Categories
                </h3>

                <p class="mb-0 text-sm text-secondary">
                    Manage event and announcement categories.
                </p>
            </div>

            <button type="button" class="btn bg-gradient-primary btn-sm" data-bs-toggle="modal"
                data-bs-target="#createCategoryModal">

                <i class="material-symbols-rounded me-1">
                    add
                </i>

                Add Category

            </button>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show text-white">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        {{-- ERROR MESSAGE --}}
        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show text-white">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        {{-- VALIDATION ERRORS --}}
        @if($errors->any())

            <div class="alert alert-danger text-white">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif


        {{-- CATEGORY TABLE --}}
        <div class="card">

            <div class="card-header pb-0">

                <h6 class="mb-0">
                    All Categories
                </h6>

            </div>


            <div class="card-body px-0 pb-2">

                <div class="category-table-wrapper">

                    <table class="table align-items-center mb-0">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Type
                                </th>

                                <th>
                                    Description
                                </th>

                                <th class="text-center">
                                    Icon
                                </th>

                                <th class="text-center">
                                    Status
                                </th>

                                <th class="text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($categories as $category)

                                                <tr>

                                                    {{-- NUMBER --}}
                                                    <td>

                                                        <span class="text-xs font-weight-bold px-3">

                                                            {{ $categories->firstItem() + $loop->index }}

                                                        </span>

                                                    </td>


                                                    {{-- CATEGORY --}}
                                                    <td>

                                                        <div class="d-flex flex-column">

                                                            <h6 class="mb-0 text-sm">

                                                                {{ $category->name }}

                                                            </h6>

                                                            <span class="text-xs text-secondary">

                                                                {{ $category->slug }}

                                                            </span>

                                                        </div>

                                                    </td>


                                                    {{-- TYPE --}}
                                                    <td>

                                                        @if($category->type === 'event')

                                                            <span class="badge bg-gradient-info">
                                                                Event
                                                            </span>

                                                        @else

                                                            <span class="badge bg-gradient-warning">
                                                                Announcement
                                                            </span>

                                                        @endif

                                                    </td>


                                                    {{-- DESCRIPTION --}}
                                                    <td>

                                                        <p class="category-description text-xs text-secondary mb-0">

                                                            {{ $category->description
                                ? Str::limit($category->description, 60, '...')
                                : 'No description'
                                                                }}

                                                        </p>

                                                    </td>


                                                    {{-- ICON --}}
                                                    <td class="text-center">

                                                        @if($category->icon)

                                                            <i class="{{ $category->icon }}" style="font-size:20px;">
                                                            </i>

                                                        @else

                                                            <span class="text-xs text-secondary">
                                                                —
                                                            </span>

                                                        @endif

                                                    </td>


                                                    {{-- STATUS --}}
                                                    <td class="text-center">

                                                        @if($category->is_active)

                                                            <span class="badge bg-gradient-success">
                                                                Active
                                                            </span>

                                                        @else

                                                            <span class="badge bg-gradient-secondary">
                                                                Inactive
                                                            </span>

                                                        @endif

                                                    </td>


                                                    {{-- ACTIONS --}}
                                                    <td class="text-center">

                                                        {{-- EDIT --}}
                                                        <button type="button" class="btn btn-link text-secondary p-1 mb-0"
                                                            data-bs-toggle="modal" data-bs-target="#editCategory{{ $category->id }}">

                                                            <i class="material-symbols-rounded">
                                                                edit
                                                            </i>

                                                        </button>


                                                        {{-- STATUS --}}
                                                        <form action="{{ route('admin.category.status', $category->id) }}" method="POST"
                                                            class="d-inline">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit" class="btn btn-link p-1 mb-0
                                                                    {{ $category->is_active ? 'text-warning' : 'text-success' }}"
                                                                title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}">

                                                                <i class="material-symbols-rounded">

                                                                    {{ $category->is_active
                                ? 'visibility_off'
                                : 'visibility'
                                                                        }}

                                                                </i>

                                                            </button>

                                                        </form>


                                                        {{-- DELETE --}}
                                                        <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete this category?');">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-link text-danger p-1 mb-0">

                                                                <i class="material-symbols-rounded">
                                                                    delete
                                                                </i>

                                                            </button>

                                                        </form>

                                                    </td>

                                                </tr>


                                                {{-- EDIT MODAL --}}
                                                <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">

                                                    <div class="modal-dialog modal-dialog-centered">

                                                        <div class="modal-content category-modal-content">

                                                            <form action="{{ route('admin.category.update', $category->id) }}" method="POST">

                                                                @csrf
                                                                @method('PUT')

                                                                {{-- Modal Header --}}
                                                                <div class="modal-header category-modal-header">

                                                                    <div class="category-header-content">

                                                                        <div class="category-header-icon">
                                                                            <i class="ti ti-edit"></i>
                                                                        </div>

                                                                        <div>
                                                                            <h5 class="modal-title category-modal-title">
                                                                                Edit Category
                                                                            </h5>

                                                                            <p class="category-modal-subtitle">
                                                                                Update the category information below
                                                                            </p>
                                                                        </div>

                                                                    </div>

                                                                    <button type="button" class="category-close" data-bs-dismiss="modal"
                                                                        aria-label="Close">

                                                                        <i class="ti ti-x"></i>

                                                                    </button>

                                                                </div>


                                                                {{-- Modal Body --}}
                                                                <div class="modal-body category-modal-body">

                                                                    {{-- Category Name + Category Type --}}
                                                                    <div class="row">

                                                                        <div class="col-md-6">

                                                                            <div class="input-group is-filled input-group-static my-3">

                                                                                <label class="form-label ms-0">
                                                                                    Category Name
                                                                                    <span class="required-star">*</span>
                                                                                </label>

                                                                                <input type="text" name="name" class="form-control"
                                                                                    value="{{ old('name', $category->name) }}"
                                                                                    placeholder="e.g. Academic, Sports, Seminar" required>

                                                                            </div>

                                                                        </div>


                                                                        <div class="col-md-6">

                                                                            <div class="input-group is-filled input-group-static my-3">

                                                                                <label class="form-label ms-0">
                                                                                    Category Type
                                                                                    <span class="required-star">*</span>
                                                                                </label>

                                                                                <select name="type" class="form-control category-select-simple"
                                                                                    required>

                                                                                    <option value="event" {{ old('type', $category->type) === 'event' ? 'selected' : '' }}>
                                                                                        Event
                                                                                    </option>

                                                                                    <option value="announcement" {{ old('type', $category->type) === 'announcement' ? 'selected' : '' }}>
                                                                                        Announcement
                                                                                    </option>

                                                                                </select>

                                                                            </div>

                                                                        </div>

                                                                    </div>


                                                                    {{-- Icon + Description --}}
                                                                    <div class="row">

                                                                        <div class="col-md-6">

                                                                            <div class="input-group is-filled input-group-static my-3">

                                                                                <label class="form-label ms-0">
                                                                                    Icon
                                                                                    <span class="optional-label">
                                                                                        Optional
                                                                                    </span>
                                                                                </label>

                                                                                <input type="text" name="icon" class="form-control"
                                                                                    value="{{ old('icon', $category->icon) }}"
                                                                                    placeholder="ti ti-calendar">

                                                                            </div>

                                                                            <div class="category-help-text">

                                                                                <i class="ti ti-info-circle"></i>

                                                                                <span>
                                                                                    Example:
                                                                                    <strong>ti ti-calendar</strong>
                                                                                </span>

                                                                            </div>

                                                                        </div>


                                                                        <div class="col-md-6">

                                                                            <div class="input-group is-filled input-group-static my-3">

                                                                                <label class="form-label ms-0">
                                                                                    Description
                                                                                    <span class="optional-label">
                                                                                        Optional
                                                                                    </span>
                                                                                </label>

                                                                                <textarea name="description"
                                                                                    class="form-control category-description-input" rows="3"
                                                                                    maxlength="1000" placeholder="Describe this category..."
                                                                                    spellcheck="false">{{ old('description', $category->description) }}</textarea>

                                                                            </div>

                                                                            <div class="category-character-count">
                                                                                Maximum 1000 characters
                                                                            </div>

                                                                        </div>

                                                                    </div>


                                                                    {{-- Active Status --}}
                                                                    <div class="category-status-box">

                                                                        <div class="category-status-icon">
                                                                            <i class="ti ti-circle-check"></i>
                                                                        </div>

                                                                        <div class="category-status-text">

                                                                            <strong>Active Category</strong>

                                                                            <span>
                                                                                This category will remain available on the platform.
                                                                            </span>

                                                                        </div>

                                                                        <div class="form-check form-switch category-switch">

                                                                            <input class="form-check-input" type="checkbox" name="is_active"
                                                                                value="1" id="editCategoryActive{{ $category->id }}" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>

                                                                        </div>

                                                                    </div>

                                                                </div>


                                                                {{-- Modal Footer --}}
                                                                <div class="modal-footer category-modal-footer">

                                                                    <button type="button" class="category-cancel-btn" data-bs-dismiss="modal">

                                                                        Cancel

                                                                    </button>

                                                                    <button type="submit" class="category-create-btn">

                                                                        <i class="ti ti-device-floppy"></i>

                                                                        Update Category

                                                                    </button>

                                                                </div>

                                                            </form>

                                                        </div>
                                                    </div>

                                                </div>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center py-5">

                                        <i class="material-symbols-rounded text-secondary" style="font-size:45px;">

                                            category

                                        </i>

                                        <h6 class="mt-2">
                                            No categories found
                                        </h6>

                                        <p class="text-sm text-secondary">
                                            Create your first category.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- PAGINATION --}}
            @if($categories->hasPages())

                <div class="card-footer">

                    {{ $categories->links() }}

                </div>

            @endif

        </div>

    </div>


    {{-- CREATE CATEGORY MODAL --}}

    {{-- CREATE CATEGORY MODAL --}}
    <div class="modal fade category-modal" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content category-modal-content">

                {{-- HEADER --}}
                <div class="modal-header category-modal-header">

                    <div class="category-header-content">

                        <div class="category-header-icon">
                            <i class="ti ti-category-2"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="createCategoryModalLabel">

                                Create New Category

                            </h5>

                            <p>
                                Add a category for your events or announcements.
                            </p>
                        </div>

                    </div>

                    <button type="button" class="category-close" data-bs-dismiss="modal" aria-label="Close">

                        <i class="ti ti-x"></i>

                    </button>

                </div>


                {{-- FORM --}}
                <form action="{{ route('admin.category.store') }}" method="POST">

                    @csrf
                    <div class="modal-body category-modal-body">

                        {{-- =====================================================
                        CATEGORY NAME + CATEGORY TYPE
                        ====================================================== --}}
                        <div class="row">

                            {{-- CATEGORY NAME --}}
                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-static my-3">

                                    <label class="form-label ms-0">
                                        Category Name
                                        <span class="required-star">*</span>
                                    </label>

                                    <input type="text" name="name" class="form-control"
                                        placeholder="e.g. Academic, Sports, Seminar" value="{{ old('name') }}" required>

                                </div>

                            </div>


                            {{-- CATEGORY TYPE --}}
                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-static my-3">

                                    <label class="form-label ms-0">
                                        Category Type
                                        <span class="required-star">*</span>
                                    </label>

                                    <select name="type" class="form-control category-select-simple" required>

                                        <option value="">
                                            -- Select Category Type --
                                        </option>

                                        <option value="event" {{ old('type') === 'event' ? 'selected' : '' }}>

                                            Event

                                        </option>

                                        <option value="announcement" {{ old('type') === 'announcement' ? 'selected' : '' }}>

                                            Announcement

                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        {{-- =====================================================
                        ICON + DESCRIPTION
                        ====================================================== --}}
                        <div class="row">

                            {{-- ICON --}}
                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-static my-3">

                                    <label class="form-label ms-0">
                                        Icon
                                        <span class="optional-label">Optional</span>
                                    </label>

                                    <input type="text" name="icon" class="form-control" placeholder="ti ti-calendar"
                                        value="{{ old('icon') }}">

                                </div>

                                <div class="category-help-text">

                                    <i class="ti ti-info-circle"></i>

                                    <span>
                                        Example:
                                        <strong>ti ti-calendar</strong>
                                    </span>

                                </div>

                            </div>


                            {{-- DESCRIPTION --}}
                            <div class="col-md-6">

                                <div class="input-group is-filled input-group-static my-3">

                                    <label class="form-label ms-0">
                                        Description
                                        <span class="optional-label">Optional</span>
                                    </label>

                                    <textarea name="description" class="form-control category-description-input" rows="3"
                                        maxlength="1000" placeholder="Describe this category..."
                                        spellcheck="false">{{ old('description') }}</textarea>

                                </div>

                                <div class="category-character-count">
                                    Maximum 100 characters
                                </div>

                            </div>

                        </div>


                        {{-- =====================================================
                        ACTIVE STATUS
                        ====================================================== --}}
                        <div class="category-status-box">

                            <div class="category-status-icon">

                                <i class="ti ti-circle-check"></i>

                            </div>


                            <div class="category-status-text">

                                <strong>
                                    Active Category
                                </strong>

                                <span>
                                    This category will be available immediately.
                                </span>

                            </div>


                            <div class="form-check form-switch category-switch">

                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    id="categoryActive" checked>

                            </div>

                        </div>

                    </div>


                    {{-- FOOTER --}}
                    <div class="modal-footer category-modal-footer">

                        <button type="button" class="category-cancel-btn" data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button type="submit" class="category-create-btn">

                            <i class="ti ti-plus"></i>

                            Create Category

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <style>
        /* =========================================
       CREATE CATEGORY MODAL
       ========================================= */

        .category-modal .modal-dialog {
            max-width: 650px;
            margin: 1.75rem auto;
        }

        .category-modal-content {
            border: none !important;
            border-radius: 18px !important;
            overflow: hidden;
            background: #ffffff;
            box-shadow:
                0 25px 70px rgba(15, 23, 42, 0.20),
                0 8px 25px rgba(15, 23, 42, 0.08);
        }


        /* =========================================
       HEADER
       ========================================= */

        .category-modal-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 28px;
            border-bottom: 1px solid #eef2f6 !important;
            background: linear-gradient(135deg,
                    #ffffff 0%,
                    #f8fafc 100%);
        }

        .category-header-content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .category-header-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg,
                    #0C2340,
                    #17446f);
            color: #ffffff;
            box-shadow: 0 6px 15px rgba(12, 35, 64, 0.18);
        }

        .category-header-icon i {
            font-size: 23px;
        }

        .category-modal-header .modal-title {
            margin: 0;
            color: #0C2340;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
        }

        .category-modal-header p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.4;
        }

        .category-close {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 10px;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            transition: all .2s ease;
        }

        .category-close i {
            font-size: 19px;
        }

        .category-close:hover {
            background: #fee2e2;
            color: #dc2626;
            transform: rotate(90deg);
        }


        /* =========================================
       BODY
       ========================================= */

        .category-modal-body {
            padding: 28px;
        }

        .category-form-group {
            margin-bottom: 22px;
        }

        .category-form-group:last-child {
            margin-bottom: 0;
        }

        .category-label {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .category-label>span:not(.optional) {
            color: #dc2626;
        }

        .category-label .optional {
            margin-left: 5px;
            padding: 3px 7px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #94a3b8;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }


        /* =========================================
       INPUTS
       ========================================= */

        .category-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .category-input-icon {
            position: absolute;
            left: 14px;
            z-index: 2;
            color: #94a3b8;
            font-size: 18px;
            pointer-events: none;
        }

        .category-input {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 44px !important;
            border: 1px solid #dce3eb !important;
            border-radius: 10px !important;
            outline: none !important;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 13px !important;
            box-shadow: none !important;
            transition: all .2s ease;
        }

        .category-input::placeholder {
            color: #a0aec0;
        }

        .category-input:hover {
            border-color: #b8c4d1 !important;
        }

        .category-input:focus {
            border-color: #0C2340 !important;
            box-shadow: 0 0 0 3px rgba(12, 35, 64, 0.08) !important;
        }


        /* SELECT */

        .category-select {
            appearance: auto;
            cursor: pointer;
        }


        /* =========================================
       HELP TEXT
       ========================================= */

        .category-help {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11px;
        }

        .category-help i {
            font-size: 14px;
        }

        .category-help strong {
            color: #64748b;
            font-weight: 700;
        }


        /* =========================================
       TEXTAREA
       ========================================= */

        .category-textarea-wrapper {
            position: relative;
        }

        .category-textarea {
            display: block;
            width: 100%;
            min-height: 115px;
            padding: 13px 14px !important;
            border: 1px solid #dce3eb !important;
            border-radius: 10px !important;
            outline: none !important;
            resize: vertical;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 13px !important;
            line-height: 1.6;
            box-shadow: none !important;
            transition: all .2s ease;
        }

        .category-textarea::placeholder {
            color: #a0aec0;
        }

        .category-textarea:focus {
            border-color: #0C2340 !important;
            box-shadow: 0 0 0 3px rgba(12, 35, 64, 0.08) !important;
        }

        .category-character-count {
            margin-top: 5px;
            text-align: right;
            color: #94a3b8;
            font-size: 10px;
        }


        /* =========================================
       ACTIVE STATUS
       ========================================= */

        .category-status-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            margin-top: 24px;
            border: 1px solid #dbe7df;
            border-radius: 12px;
            background: #f5fbf7;
        }

        .category-status-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #dcfce7;
            color: #15803d;
        }

        .category-status-icon i {
            font-size: 19px;
        }

        .category-status-text {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 2px;
        }

        .category-status-text strong {
            color: #166534;
            font-size: 13px;
            font-weight: 700;
        }

        .category-status-text span {
            color: #65a30d;
            font-size: 11px;
        }


        /* SWITCH */

        .category-switch {
            margin: 0 !important;
            padding: 0 !important;
        }

        .category-switch .form-check-input {
            width: 42px;
            height: 22px;
            margin: 0 !important;
            cursor: pointer;
        }


        /* =========================================
       FOOTER
       ========================================= */

        .category-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 28px 22px;
            border-top: 1px solid #eef2f6 !important;
            background: #ffffff;
        }

        .category-cancel-btn {
            min-width: 95px;
            height: 43px;
            padding: 0 18px;
            border: 1px solid #dbe2ea;
            border-radius: 9px;
            background: #ffffff;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s ease;
        }

        .category-cancel-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .category-create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 155px;
            height: 43px;
            padding: 0 20px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg,
                    #0C2340,
                    #17446f);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 5px 14px rgba(12, 35, 64, 0.20);
            transition: all .2s ease;
        }

        .category-create-btn i {
            font-size: 17px;
        }

        .category-create-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(12, 35, 64, 0.28);
        }

        .category-create-btn:active {
            transform: translateY(0);
        }


        /* =========================================
       MOBILE
       ========================================= */

        @media (max-width: 576px) {

            .category-modal .modal-dialog {
                margin: 10px;
            }

            .category-modal-header {
                padding: 18px;
            }

            .category-header-icon {
                width: 42px;
                height: 42px;
                min-width: 42px;
            }

            .category-modal-header .modal-title {
                font-size: 17px;
            }

            .category-modal-body {
                padding: 20px 18px;
            }

            .category-modal-footer {
                padding: 15px 18px 18px;
            }

            .category-cancel-btn,
            .category-create-btn {
                flex: 1;
                min-width: 0;
            }

        }
    </style>


    <style>
        .category-table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
        }

        .category-table-wrapper table {
            width: 100%;
            min-width: 900px;
        }

        .category-description {
            display: block;
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 768px) {

            .category-table-wrapper {
                overflow-x: auto;
                overflow-y: visible;
            }

            .category-table-wrapper table {
                min-width: 850px;
            }

        }
    </style>

@endsection