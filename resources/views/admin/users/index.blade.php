@extends('admin.layouts.layout')

@section('admin_title')

Manage User

@endsection

@section('admin_layout')

<div class="container-fluid px-3" style="max-width: 100%; overflow-x: hidden;">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <div>

        <h3 class="mb-0 h4 font-weight-bolder">
            Manage Users
        </h3>

        <p class="mb-0 text-sm">
            View and manage all registered users.
        </p>

    </div>

    <div>

        <span class="badge bg-primary">

            Total Users: {{ $users->total() }}

        </span>

    </div>

</div>


{{-- Success Message --}}
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show text-white"
         role="alert">

        <span class="text-white">

            {{ session('success') }}

        </span>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif


{{-- Error Message --}}
@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show text-white"
         role="alert">

        <span class="text-white">

            {{ session('error') }}

        </span>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif


<div class="card shadow-sm"
     style="width: 100%; max-width: 100%;">

    <div class="card-body px-3">

        <div class="table-responsive"
             style="width: 100%; max-width: 100%;">

            <table class="table table-hover align-items-center mb-0">

                <thead>

                    <tr>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            S/N
                        </th>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Name
                        </th>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Email
                        </th>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Role
                        </th>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Date Registered
                        </th>

                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>

                                <p class="text-sm font-weight-bold mb-0">

                                    {{ $users->firstItem() + $loop->index }}

                                </p>

                            </td>


                            <td>

                                <div class="d-flex align-items-center py-1">

                                    <div class="avatar avatar-sm me-3 bg-gradient-primary">

                                        <span class="text-white text-sm">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </span>

                                    </div>


                                    <div class="d-flex flex-column justify-content-center">

                                        <h6 class="mb-0 text-sm">

                                            {{ $user->name }}

                                        </h6>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <p class="text-sm mb-0 text-break">

                                    {{ $user->email }}

                                </p>

                            </td>


                            <td>

                                @if($user->role === 'admin')

                                    <span class="badge badge-sm bg-gradient-danger">

                                        Admin

                                    </span>

                                @elseif($user->role === 'student')

                                    <span class="badge badge-sm bg-gradient-success">

                                        Student

                                    </span>

                                @else

                                    <span class="badge badge-sm bg-gradient-info">

                                        User

                                    </span>

                                @endif

                            </td>


                            <td>

                                <span class="text-secondary text-sm">

                                    {{ $user->created_at->format('d M, Y') }}

                                </span>

                            </td>


                            <td class="align-middle text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                       class="btn btn-sm btn-info mb-0">

                                        View

                                    </a>


@if(auth()->id() !== $user->id)

<button type="button"
        class="btn btn-sm btn-danger mb-0"
        data-bs-toggle="modal"
        data-bs-target="#deleteUserModal{{ $user->id }}">

    Delete

</button>


{{-- Delete Confirmation Modal --}}
<div class="modal fade"
     id="deleteUserModal{{ $user->id }}"
     tabindex="-1"
     aria-labelledby="deleteUserModalLabel{{ $user->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="deleteUserModalLabel{{ $user->id }}">

                    Confirm User Deletion

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>


            <div class="modal-body">

                <p class="mb-0">

                    Are you sure you want to delete

                    <strong>{{ $user->name }}</strong>?

                </p>

                <p class="text-danger text-sm mt-2 mb-0">

                    This action cannot be undone.

                </p>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Cancel

                </button>


                <form action="{{ route('admin.users.destroy', $user->id) }}"
                      method="POST">

                    @csrf

                    @method('DELETE')


                    <button type="submit"
                            class="btn btn-danger">

                        Yes, Delete User

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-4">

                                <p class="text-secondary mb-0">

                                    No registered users found.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($users->hasPages())

            <div class="d-flex justify-content-center mt-4">

                {{ $users->links() }}

            </div>

        @endif

    </div>

</div>
```

</div>

@endsection
