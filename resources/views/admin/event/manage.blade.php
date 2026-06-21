@extends('admin.layouts.layout')
@section('admin_title')
    Manage Event
@endsection
@section('admin_layout')
    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card my-4">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible text-white fade show" role="alert">
                                <span class="alert-text">
                                    {{ session('success') }}
                                </span>

                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>

                            </div>
                        @endif
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="text-white text-capitalize ps-3">Event</h6>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive overflow-visible p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Event Info</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Category</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Status</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Create at</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Published</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                                    @foreach ($events as $event)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div>
                                                        @if ($event->image)
                                                            <img src="{{ asset('storage/' . $event->image) }}"
                                                                class="avatar avatar-sm me-3 border-radius-lg"
                                                                alt="user1">
                                                        @else
                                                            <span class="text-muted">No Image</span>
                                                        @endif
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $event->title }}</h6>
                                                        <p class="text-xs text-secondary mb-0">
                                                            {{ Str::limit(strip_tags($event->description), 100) }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ Str::upper($event->category->name) }}</p>
                                            </td>
                                            <td class="align-middle text-center text-sm position-relative">
                                                <div class="dropdown">
                                                    <a href="#" class="border-0 text-decoration-none"
                                                        data-bs-toggle="dropdown" aria-expanded="false">

                                                        @if ($event->status == 'approved')
                                                            <span
                                                                class="badge badge-sm bg-gradient-success d-inline-flex align-items-center gap-1">
                                                                Approved
                                                                <i class="material-symbols-rounded fs-6">arrow_drop_down</i>
                                                            </span>
                                                        @elseif($event->status == 'pending')
                                                            <span
                                                                class="badge badge-sm bg-gradient-warning text-dark d-inline-flex align-items-center gap-1">
                                                                Pending
                                                                <i class="material-symbols-rounded fs-6">arrow_drop_down</i>
                                                            </span>
                                                        @elseif($event->status == 'rejected')
                                                            <span
                                                                class="badge badge-sm bg-gradient-primary d-inline-flex align-items-center gap-1">
                                                                Rejected
                                                                <i class="material-symbols-rounded fs-6">arrow_drop_down</i>
                                                            </span>
                                                        @elseif($event->status == 'cancelled')
                                                            <span
                                                                class="badge badge-sm bg-gradient-danger d-inline-flex align-items-center gap-1">
                                                                Cancelled
                                                                <i class="material-symbols-rounded fs-6">arrow_drop_down</i>
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge badge-sm bg-gradient-secondary d-inline-flex align-items-center gap-1">
                                                                Draft
                                                                <i class="material-symbols-rounded fs-6">arrow_drop_down</i>
                                                            </span>
                                                        @endif

                                                    </a>

                                                    <ul class="dropdown-menu dropdown-menu-end position-absolute">
                                                        <li>
                                                            <form action="{{ route('event.status', $event->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit"
                                                                    class="dropdown-item text-success">Approved</button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('event.status', $event->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="pending">
                                                                <button type="submit"
                                                                    class="dropdown-item text-warning">Pending</button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('event.status', $event->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="rejected">
                                                                <button type="submit"
                                                                    class="dropdown-item text-primary">Rejected</button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('event.status', $event->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="cancelled">
                                                                <button type="submit"
                                                                    class="dropdown-item text-danger">Cancelled</button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('event.status', $event->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="draft">
                                                                <button type="submit"
                                                                    class="dropdown-item text-secondary">Draft</button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span
                                                    class="text-secondary text-xs font-weight-bold">{{ $event->created_at }}</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                @if ($event->is_published === true)
                                                    <span class="badge badge-sm bg-gradient-success">Published</span>
                                                @else
                                                    <span class="badge badge-sm bg-gradient-warning text-dark">Not
                                                        Published</span>
                                                @endif

                                            </td>
                                            <td class="align-start">
                                                <!--Edit Button -->
                                                <a href="javascript:;" class="text-secondary font-weight-bold text-xs"
                                                    data-bs-toggle="modal" data-bs-target="#edit_event{{ $event->id }}"
                                                    data-original-title="Edit user">
                                                    <i class="material-symbols-rounded opacity-10">edit</i>
                                                </a>

                                                <!--Show Button -->
                                                <a href="javascript:;" data-bs-toggle="modal"
                                                    data-bs-target="#show_event{{ $event->id }}"
                                                    data-original-title="show event">
                                                    <i class="material-symbols-rounded opacity-10">article</i>
                                                </a>

                                                <!--Publish Button -->
                                                <form action="{{ route('event.publish', $event->id) }}"
                                                    style="all: unset" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    @if ($event->is_published)
                                                        <button type="submit"
                                                            style="background: none; border: none; padding: 0; cursor: pointer;"
                                                            class="text-warning">
                                                            <i class="material-symbols-rounded">unpublished</i>
                                                        </button>
                                                    @else
                                                        <button type="submit"
                                                            style="background: none; border: none; padding: 0; cursor: pointer;"
                                                            class="text-success">
                                                            <i class="material-symbols-rounded">publish</i>
                                                        </button>
                                                    @endif
                                                </form>

                                                <!--Delete Button -->
                                                <a href="javascript:;"
                                                    class="border-0 bg-transparent text-primary font-weight-bold text-xs"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $event->id }}">

                                                    <i class="material-symbols-rounded opacity-10">delete</i>
                                                </a>

                                                <!-- Edit event Modal -->
                                                <div class="col-md-4 w-100">
                                                    <div class="modal fade" id="edit_event{{ $event->id }}"
                                                        tabindex="-1" role="dialog" aria-labelledby="modal-form"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered " role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body p-0">
                                                                    <div class="card card-plain">
                                                                        <div class="card-header pb-0 text-left">
                                                                            <h6>Edit event</h6>
                                                                        </div>
                                                                        <div class="card-body">
                                                                            @if ($errors->any() && old('modal_id') == 'edit_event' . $event->id)
                                                                                <div class="alert alert-danger text-white">
                                                                                    <ul class="mb-0">

                                                                                        @foreach ($errors->all() as $error)
                                                                                            <li>{{ $error }}</li>
                                                                                        @endforeach

                                                                                    </ul>
                                                                                </div>
                                                                            @endif
                                                                            <form
                                                                                action="{{ route('event.update', $event->id) }}"
                                                                                method="POST"
                                                                                enctype="multipart/form-data"
                                                                                role="form text-left">
                                                                                @csrf
                                                                                @method('PUT')

                                                                                <div
                                                                                    class="input-group input-group-dynamic my-3">
                                                                                    <input type="text" name="title"
                                                                                        value="{{ old('title', $event->title) }}"
                                                                                        class="form-control"
                                                                                        onfocusout="defocused(this)">
                                                                                </div>

                                                                                <div
                                                                                    class="input-group input-group-dynamic">
                                                                                    <textarea class=" form-control" name="description" rows="5" placeholder="Describe the event..."
                                                                                        spellcheck="false">{{ old('description', $event->description) }}</textarea>
                                                                                </div>

                                                                                <div> {{-- Show current image if it exists --}}
                                                                                    @if ($event->image)
                                                                                        <div class="mb-2 mt-3">
                                                                                            <img src="{{ asset('storage/' . $event->image) }}"
                                                                                                alt="Current Image"
                                                                                                width="150">
                                                                                            <p class="text-sm text-muted">
                                                                                                Current image — upload a new
                                                                                                one to replace it</p>
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                                <div
                                                                                    class="input-group input-group-dynamic my-3">
                                                                                    <input type="file" name="image"
                                                                                        class="form-control">
                                                                                </div>

                                                                                {{-- Location --}}
                                                                                <div
                                                                                    class="input-group input-group-dynamic my-3 is-filled">
                                                                                    <label
                                                                                        class="form-label">Location</label>
                                                                                    <input type="text" name="location"
                                                                                        value="{{ old('location', $event->location) }}"
                                                                                        class="form-control">
                                                                                </div>

                                                                                {{-- Organizer --}}
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">Organizer</label>
                                                                                            <input type="text"
                                                                                                name="organizer"
                                                                                                value="{{ old('organizer', $event->organizer) }}"
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">Attendees</label>
                                                                                            <input type="number"
                                                                                                name="max_attendees"
                                                                                                value="{{ old('max_attendees', $event->max_attendees) }}"
                                                                                                min="1"
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div
                                                                                    class="input-group input-group-static mb-4 mt-4">
                                                                                    <label for="exampleFormControlSelect1"
                                                                                        class="ms-0">Event
                                                                                        Type</label>
                                                                                    <select class="form-control"
                                                                                        name="category_id"
                                                                                        id="exampleFormControlSelect1">
                                                                                        <option value="">-- Select
                                                                                            Category --</option>
                                                                                        @foreach ($categories as $category)
                                                                                            <option
                                                                                                value="{{ $category->id }}"
                                                                                                {{ $event->category_id == $category->id ? 'selected' : '' }}>
                                                                                                {{ $category->name }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>

                                                                                {{-- Event Link --}}
                                                                                <div
                                                                                    class="input-group input-group-dynamic my-3 is-filled">
                                                                                    <label class="form-label">Event Link
                                                                                        (optional)
                                                                                    </label>
                                                                                    <input type="url"
                                                                                        name="event_link"
                                                                                        value="{{ old('event_link', $event->event_link) }}"
                                                                                        class="form-control">
                                                                                </div>

                                                                                {{-- Event Date --}}
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">Event
                                                                                                Date</label>
                                                                                            <input type="date"
                                                                                                name="event_date"
                                                                                                value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}"
                                                                                                placeholder=" "
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">Registration
                                                                                                Deadline</label>
                                                                                            <input type="date"
                                                                                                name="registration_deadline"
                                                                                                value="{{ old('registration_deadline', optional($event->registration_deadline)->format('Y-m-d')) }}"
                                                                                                placeholder=" "
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                {{-- Start Time & End Time --}}
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">Start
                                                                                                Time</label>
                                                                                            <input type="time"
                                                                                                name="start_time"
                                                                                                value="{{ old('start_time', $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '') }}"
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div
                                                                                            class="input-group input-group-static my-3 is-filled">
                                                                                            <label
                                                                                                class="form-label ms-0">End
                                                                                                Time</label>
                                                                                            <input type="time"
                                                                                                name="end_time"
                                                                                                value="{{ old('end_time', $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '') }}"
                                                                                                class="form-control">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn btn-secondary"
                                                                                        data-bs-dismiss="modal">
                                                                                        Close
                                                                                    </button>

                                                                                    <input type="submit"
                                                                                        class="btn bg-gradient-success"
                                                                                        value="Save" />

                                                                                </div>
                                                                                <input type="hidden" name="modal_id"
                                                                                    value="edit_event{{ $event->id }}">
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Preview event Modal -->
                                                <div class="col-md-4 w-100">
                                                    <div class="modal fade" id="show_event{{ $event->id }}"
                                                        tabindex="-1" role="dialog" aria-labelledby="modal-form"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-slideout " role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body p-0">
                                                                    <div class="card card-plain">
                                                                        <div class="card-header pb-3 text-left">
                                                                            <h6> View event </h6>
                                                                        </div>
                                                                        <div class="card-body">
                                                                            <div class="card text-center">
                                                                                <div
                                                                                    class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                                                                    <a class="d-block blur-shadow-image">
                                                                                        <img src="{{ asset('storage/' . $event->image) }}"
                                                                                            alt="img-blur-shadow"
                                                                                            width="300"
                                                                                            class="img-fluid shadow border-radius-lg">
                                                                                    </a>
                                                                                    <div class="colored-shadow"
                                                                                        style="background-image: url(&quot;https://demos.creative-tim.com/test/material-dashboard-pro/assets/img/products/product-1-min.jpg&quot;);">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="card-body text-start">

                                                                                    <h5 class="font-weight-bold mt-3">
                                                                                        {{ $event->title }}
                                                                                    </h5>
                                                                                    <p class="mb-2">
                                                                                        {{ $event->description }}
                                                                                    </p>
                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">
                                                                                            Location:
                                                                                        </span>
                                                                                        {{ $event->location }}
                                                                                    </p>
                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">Event
                                                                                            Organizer:
                                                                                        </span>{{ $event->organizer }}
                                                                                    </p>
                                                                                    <p class="mb-2">
                                                                                        @if ($event->event_link)
                                                                                            <span class="text-bold">
                                                                                                Event Link:
                                                                                            </span>
                                                                                            <a href="{{ $event->event_link }}">{{ $event->event_link }}</a>
                                                                                        @else
                                                                                            <span class="text-bold">
                                                                                                Event Link:
                                                                                            </span>
                                                                                            <span>Link not available</span>
                                                                                        @endif
                                                                                    </p>

                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">
                                                                                            Event Date:
                                                                                        </span>
                                                                                        {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                                                                                        |
                                                                                        @if ($event->max_attendees)
                                                                                            <span class="text-bold">
                                                                                                Max Attendees:
                                                                                            </span>
                                                                                            {{ $event->max_attendees }}
                                                                                        @endif
                                                                                    </p>

                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">Start Time
                                                                                        </span>{{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }}
                                                                                        |

                                                                                        <span class="text-bold">End Time
                                                                                        </span>{{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}

                                                                                    </p>

                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">
                                                                                            Registration Deadline:
                                                                                        </span>
                                                                                        {{ \Carbon\Carbon::parse($event->registration_deadline)->format('d M Y') }}
                                                                                    </p>

                                                                                    <p class="mb-2">
                                                                                        <span class="text-bold">Created
                                                                                            at:
                                                                                        </span>{{ $event->created_at->format('m/d/y') }}
                                                                                    </p>

                                                                                    <p><span class="text-bold">Slug:
                                                                                        </span> {{ $event->slug }}
                                                                                    </p>
                                                                                </div>
                                                                                <hr class="dark horizontal my-0">
                                                                                <div class="card-footer d-flex gap-2">

                                                                                    <div>
                                                                                        <small>Visibility</small><br>
                                                                                        @if ($event->visibility == 'staff')
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-dark ">
                                                                                                Staff
                                                                                            </span>
                                                                                        @elseif($event->visibility == 'public')
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-dark">
                                                                                                Public
                                                                                            </span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-dark">
                                                                                                Student
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>

                                                                                    <div>
                                                                                        <small>Category</small><br>
                                                                                        <span
                                                                                            class="badge badge-sm bg-gradient-dark ">
                                                                                            {{ Str::upper($event->category->name) }}
                                                                                        </span>

                                                                                    </div>
                                                                                    <div>
                                                                                        <small>Status</small><br>
                                                                                        @if ($event->status == 'published')
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-success">
                                                                                                Approved
                                                                                            </span>
                                                                                        @elseif($event->status == 'pending')
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-warning text-dark">
                                                                                                Pending
                                                                                            </span>
                                                                                        @elseif($event->status == 'rejected')
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-danger">
                                                                                                Rejected
                                                                                            </span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-secondary">
                                                                                                Draft
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                    <div>
                                                                                        <small>Published</small><br>
                                                                                        @if ($event->is_published === true)
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-success">Published</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge badge-sm bg-gradient-warning text-dark">Not
                                                                                                Published</span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Delete event Modal -->
                                                <div class="modal fade" id="deleteModal{{ $event->id }}"
                                                    tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Delete event</h5>

                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                </button>
                                                            </div>

                                                            <div class="modal-body text-center">
                                                                Are you sure you want to delete this event?
                                                            </div>

                                                            <div class="modal-footer">

                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    Cancel
                                                                </button>

                                                                <form action="{{ route('event.delete', $event->id) }}"
                                                                    method="POST">

                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button type="submit" class="btn btn-danger">
                                                                        Yes, Delete
                                                                    </button>
                                                                </form>

                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                let modalID = "{{ old('modal_id') }}";

                if (modalID) {

                    let modal = new bootstrap.Modal(
                        document.getElementById(modalID)
                    );

                    modal.show();
                }

            });
        </script>
    @endif
@endsection
