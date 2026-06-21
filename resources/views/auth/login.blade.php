<x-guest-layout>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                            <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center"
                                style="background-image: url('{{ asset('admin_asset/img/illustrations/illustration-signup.jpg') }}'); background-size: cover;">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                            <div class="card card-plain">
                                <div class="card-header bg-gray-100">
                                    <h4 class="font-weight-bolder">Sign In</h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf

                                        <!-- Email -->
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Email" value="{{ old('email') }}" required autofocus
                                                autocomplete="username">
                                        </div>

                                        @error('email')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror

                                        <!-- Password -->
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Password" required autocomplete="current-password">
                                        </div>

                                        @error('password')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror

                                        <!-- Remember Me -->
                                        <div class="form-check form-switch d-flex align-items-center mb-3">
                                            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">

                                            <label class="form-check-label mb-0 ms-3" for="remember">
                                                Remember me
                                            </label>
                                        </div>


                                        <!-- Forgot Password -->
                                        @if (Route::has('password.request'))
                                            <div class="text-end mt-2">
                                                <a href="{{ route('password.request') }}" class="text-sm text-primary">
                                                    Forgot your password?
                                                </a>
                                            </div>
                                        @endif

                                        <!-- Login Button -->
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-lg bg-gradient-dark w-100 mt-4 mb-0">
                                                Log In
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-2 text-sm mx-auto">
                                        Don't have an account?
                                        <a href="{{ route('register') }}"
                                            class="text-primary text-gradient font-weight-bold">
                                            Sign Up
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
