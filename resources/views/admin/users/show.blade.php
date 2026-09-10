@extends('admin.layouts.layout')

@section('admin_title')

User Details

@endsection

@section('admin_layout')

<div class="container-fluid px-3 overflow-hidden">
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="mb-0 h4 font-weight-bolder">
            User Details
        </h3>

        <p class="mb-0 text-sm">
            View registered user information and activities.
        </p>

    </div>

    <a href="{{ route('admin.users.index') }}"
       class="btn btn-secondary btn-sm">

        Back to Users

    </a>

</div>


{{-- User Statistics --}}
<div class="row mx-0 mb-4">

    <div class="col-lg-4 col-md-6 px-2 mb-3">

        <div class="card h-100">

            <div class="card-body text-center">

                <p class="text-sm mb-1">
                    Total Posts
                </p>

                <h3 class="font-weight-bolder mb-0">

                    {{ $user->posts_count }}

                </h3>

            </div>

        </div>

    </div>


    <div class="col-lg-4 col-md-6 px-2 mb-3">

        <div class="card h-100">

            <div class="card-body text-center">

                <p class="text-sm mb-1">
                    User Role
                </p>

                <h5 class="font-weight-bolder mb-0">

                    {{ ucfirst($user->role) }}

                </h5>

            </div>

        </div>

    </div>


    <div class="col-lg-4 col-md-6 px-2 mb-3">

        <div class="card h-100">

            <div class="card-body text-center">

                <p class="text-sm mb-1">
                    Member Since
                </p>

                <h6 class="font-weight-bolder mb-0">

                    {{ $user->created_at->format('d M, Y') }}

                </h6>

            </div>

        </div>

    </div>

</div>


{{-- User Information --}}
<div class="card">

    <div class="card-header pb-0 px-4">

        <h6>User Information</h6>

    </div>


    <div class="card-body px-4">

        <div class="row mx-0">

            {{-- User Initial --}}
            <div class="col-12 text-center mb-4">

                <div class="avatar avatar-xl bg-gradient-primary rounded-circle mx-auto d-flex align-items-center justify-content-center">

                    <span class="text-white h3 mb-0 ">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </span>

                </div>

            </div>


            {{-- User ID --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    User ID
                </label>

                <div class="form-control px-2 bg-light">

                    {{ $user->id }}

                </div>

            </div>


            {{-- Full Name --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <div class="form-control  px-2 bg-light">

                    {{ $user->name }}

                </div>

            </div>


            {{-- Email --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <div class="form-control  px-2 bg-light text-break">

                    {{ $user->email }}

                </div>

            </div>


            {{-- Role --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    User Role
                </label>

                <div class="form-control  px-2 bg-light">

                    @if($user->role === 'admin')

                        <span class="badge bg-gradient-danger">
                            Admin
                        </span>

                    @elseif($user->role === 'student')

                        <span class="badge bg-gradient-success">
                            Student
                        </span>

                    @else

                        <span class="badge bg-gradient-info">
                            User
                        </span>

                    @endif

                </div>

            </div>


            {{-- Email Verification --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Email Verification Status
                </label>

                <div class="form-control  px-2 bg-light">

                    @if($user->email_verified_at)

                        <span class="badge bg-gradient-success">
                            Verified
                        </span>

                    @else

                        <span class="badge bg-gradient-warning">
                            Not Verified
                        </span>

                    @endif

                </div>

            </div>


            {{-- Total Posts --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Total Posts
                </label>

                <div class="form-control  px-2 bg-light">

                    {{ $user->posts_count }}

                </div>

            </div>


            {{-- Date Registered --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Date Registered
                </label>

                <div class="form-control  px-2 bg-light">

                    {{ $user->created_at->format('d M, Y h:i A') }}

                </div>

            </div>


            {{-- Last Updated --}}
            <div class="col-md-6 px-2 mb-3">

                <label class="form-label">
                    Last Updated
                </label>

                <div class="form-control  px-2 bg-light">

                    {{ $user->updated_at->format('d M, Y h:i A') }}

                </div>

            </div>

        </div>

    </div>


    <div class="card-footer text-end px-4">

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-secondary">

            Back

        </a>


        @if(auth()->id() !== $user->id)

            <form action="{{ route('admin.users.destroy', $user->id) }}"
                  method="POST"
                  class="d-inline">

                @csrf

                @method('DELETE')

                <button type="submit"
                        class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this user?')">

                    Delete User

                </button>

            </form>

        @endif

    </div>

</div>
</div>

@endsection
