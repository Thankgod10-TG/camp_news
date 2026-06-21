<x-guest-layout>
    <div class="page-header align-items-start min-vh-100" style="background-image: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80');">
      <span class="mask bg-gradient-dark opacity-6"></span>
    <div class="container">
        <div class="row min-vh-100 justify-content-center align-items-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">

                <div class="card shadow-lg border-0">
                    <div class="card-header text-center bg-gradient-dark py-4">
                        <h4 class="text-white mb-0">Reset Password</h4>
                        <p class="text-white-50 mb-0 small">
                            Enter your email address to receive a password reset link.
                        </p>
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show text-white" role="alert">
                                <strong>Success!</strong> {{ session('status') }}
                                <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                                    aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <!-- Email -->
                            <div class="input-group input-group-outline mb-3">
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="Email Address" value="{{ old('email') }}" required autofocus
                                    autocomplete="email">
                            </div>

                            @error('email')
                                <small class="text-danger d-block mb-3">
                                    {{ $message }}
                                </small>
                            @enderror

                            <button type="submit" class="btn bg-gradient-dark w-100 py-2">
                                Send Reset Link
                            </button>
                        </form>
                    </div>

                    <div class="card-footer text-center bg-white border-0 pb-4">
                        <p class="mb-0 text-sm">
                            Remember your password?
                            <a href="{{ route('login') }}" class="text-primary font-weight-bold">
                                Sign In
                            </a>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
</x-guest-layout>
