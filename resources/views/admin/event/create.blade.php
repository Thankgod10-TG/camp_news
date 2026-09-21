@extends('admin.layouts.layout')
@section('admin_title')
    Create Event
@endsection
@section('admin_layout')
    <div class="ms-3">
        <div class="d-flex justify-content-between align-item-center w-90">
            <h3 class="mb-0 h4 font-weight-bolder">Create Event</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible text-white fade show" role="alert">

                    <span class="alert-icon align-middle">
                        <span class="material-symbols-rounded text-md">thumb_up_off_alt </span>
                    </span>

                    <span class="alert-text">
                        {{ session('success') }}
                    </span>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>
            @endif

        </div>

        <form action="{{ route('store.event') }}" method="POST" enctype="multipart/form-data" class="w-90">
            @csrf
            {{-- Title --}}
            <div class="input-group input-group-dynamic my-3">
                <label class="form-label">Event Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control">
            </div>

            {{-- Description --}}
            <div class="input-group input-group-dynamic my-3">
                <textarea class="form-control" name="description" rows="5" placeholder="Describe the event..." spellcheck="false">{{ old('description') }}</textarea>
            </div>

            {{-- Image --}}
            <div class="input-group input-group-dynamic my-3">
                <input type="file" name="image" class="form-control">
            </div>

            {{-- Location --}}
            <div class="input-group input-group-dynamic my-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" value="{{ old('location') }}" class="form-control">
            </div>

            {{-- Organizer --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group input-group-static my-3">
                        <label class="form-label ms-0">Organizer</label>
                        <input type="text" name="organizer" value="{{ old('organizer') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group input-group-static my-3">
                        <label class="form-label ms-0">Attendees</label>
                        <input type="number" name="max_attendees" value="{{ old('max_attendees') }}" min="1"
                            class="form-control">
                    </div>
                </div>
            </div>

            <div class="input-group input-group-static mb-4 mt-4">
                <label for="exampleFormControlSelect1" class="ms-0">Event Type</label>
                <select class="form-control" name="category_id" id="exampleFormControlSelect1">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event Link --}}
            <div class="input-group input-group-dynamic my-3">
                <label class="form-label">Event Link (optional)</label>
                <input type="url" name="event_link" value="{{ old('event_link') }}" class="form-control">
            </div>


            {{-- Event Date --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group is-filled input-group-static my-3">
                        <label class="form-label ms-0">Event Date</label>
                        <input type="date" name="event_date" value="{{ old('event_date') }}" placeholder=" "
                            class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="input-group is-filled input-group-static my-3">
                        <label class="form-label ms-0">Registration Deadline</label>
                        <input type="date" name="registration_deadline" value="{{ old('registration_deadline') }}"
                            placeholder=" " class="form-control">
                    </div>
                </div>
            </div>

            {{-- Start Time & End Time --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group is-filled input-group-static my-3">
                        <label class="form-label ms-0">Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group is-filled input-group-static my-3">
                        <label class="form-label ms-0">End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-control">
                    </div>
                </div>
            </div>

            <input type="submit" class="btn btn-primary w-100">
        </form>
    </div>
@endsection
