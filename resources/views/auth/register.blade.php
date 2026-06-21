<x-guest-layout>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
                            <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center"
                                style="background-image: url('{{ asset('admin_asset/img/illustrations/illustration-signup.jpg') }}'); background-size: cover;">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex justify-content-center align-items-center me-auto ms-lg-5">
                            <div class="card card-plain">
                                <div class="card-header bg-gray-100">
                                    <h4 class="font-weight-bolder">Sign Up</h4>
                                    <p class="mb-0">Enter your email and password to register</p>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('register') }}">
                                        @csrf

                                        <!-- Email -->
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="name" name="name" class="form-control"
                                                placeholder="Fullname" value="{{ old('name') }}" required autofocus
                                                autocomplete="name">
                                        </div>
                                        @error('name')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror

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

                                        <!--Confirm Password -->
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="password" name="password_confirmation" class="form-control"
                                                placeholder="Confirm Password" required autocomplete="password_confirmation">
                                        </div>

                                        @error('password_confirmation')
                                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                                        @enderror

                                        <!-- Remember Me -->
                                        <div class="form-check form-check-info text-start ps-0">
                                            <input class="form-check-input" type="checkbox" name="remember"
                                                id="remember_me">

                                            <label class="form-check-label" for="remember_me">
                                                Remember Me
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

                                        <!-- Register Button -->
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-lg bg-gradient-dark w-100 mt-4 mb-0">
                                                Register
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-2 text-sm mx-auto">
                                        Alreade have an account?
                                        <a href="{{ route('login') }}"
                                            class="text-primary text-gradient font-weight-bold">
                                            Sign In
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
