@extends('admin.layouts.layout')
@section('admin_title')
    Create Announcement
@endsection
@section('admin_layout')
    <div class="ms-3">
        <div class="d-flex justify-content-between align-item-center w-90">
            <h3 class="mb-0 h4 font-weight-bolder">Create Announcement</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session()->has('status'))
                <div class="alert alert-success alert-dismissible text-white fade show" role="alert">

                    <span class="alert-icon align-middle">
                        <span class="material-symbols-rounded text-md">thumb_up_off_alt </span>
                    </span>

                    <span class="alert-text">
                        {{ session('message') }}
                    </span>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>
            @endif

        </div>

        <form action="{{ route('store.announcement') }}" method="POST" enctype="multipart/form-data" class="w-90">
            @csrf
            <div class="input-group input-group-dynamic my-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control">
            </div>
            <div class="input-group input-group-dynamic">
                <textarea class="form-control" name="body"  rows="5" placeholder="what's new.." spellcheck="false">{{ old('body') }}</textarea>
            </div>
            <div class="input-group input-group-dynamic my-3">
                <input type="file" name="image" class="form-control">
            </div>
            <div class="input-group input-group-static mb-4 mt-4">
                <label for="exampleFormControlSelect1" class="ms-0">Announcement Type</label>
                <select class="form-control" name="category_id" id="exampleFormControlSelect1">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="submit" class="btn btn-primary w-100">
        </form>
    </div>
@endsection
