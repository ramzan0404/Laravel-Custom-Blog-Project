<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    ```
    <title>Login - Purple Admin</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets/auth/css/style.css') }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/auth/images/favicon.png') }}">
    ```

</head>

<body>

    ```
    <div class="container-scroller">

        <div class="container-fluid page-body-wrapper full-page-wrapper">

            <div class="content-wrapper d-flex align-items-center auth">

                <div class="row flex-grow">

                    <div class="col-lg-4 mx-auto">

                        <div class="auth-form-light text-left p-5">
                        
                            <h1 class="text-center text-primary" >Welcome to Ultimate Blogs Login</h1>
                            <h4>Hello! Let's get started</h4>
                            <h6 class="font-weight-light">Sign in to continue.</h6>

                            <form class="pt-3" method="POST" action="{{ route('login') }}">

                                @csrf

                                <!-- Email -->
                                <div class="form-group">

                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        placeholder="Email Address" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="text-danger small">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <!-- Password -->
                                <div class="form-group">

                                    <input type="password" name="password" id="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        placeholder="Password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="text-danger small">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <!-- Sign In Button -->
                                <div class="mt-3 d-grid gap-2">

                                    <button type="submit"
                                        class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                        SIGN IN
                                    </button>

                                </div>

                                <!-- Remember Me & Forgot Password -->
                                <div class="my-2 d-flex justify-content-between align-items-center">

                                    <div class="form-check">

                                        <label class="form-check-label text-muted">

                                            <input type="checkbox" name="remember" id="remember"
                                                class="form-check-input" {{ old('remember') ? 'checked' : '' }}>

                                            Keep me signed in

                                        </label>

                                    </div>

                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="auth-link text-primary">
                                            Forgot password?
                                        </a>
                                    @endif

                                </div>

                                <!-- Facebook Button -->
                                <div class="mb-2 d-grid gap-2">

                                    <button type="button" class="btn btn-block btn-facebook auth-form-btn">
                                        <i class="mdi mdi-facebook me-2"></i>
                                        Connect using Facebook
                                    </button>

                                </div>

                                <!-- Register Link -->
                                @if (Route::has('register'))
                                    <div class="text-center mt-4 font-weight-light">

                                        Don't have an account?

                                        <a href="{{ route('register') }}" class="text-primary">
                                            Create
                                        </a>

                                    </div>
                                @endif

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- plugins:js -->
    <script src="{{ asset('assets/auth/vendors/js/vendor.bundle.base.js') }}"></script>

    <!-- inject:js -->
    <script src="{{ asset('assets/auth/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/auth/js/misc.js') }}"></script>
    <script src="{{ asset('assets/auth/js/settings.js') }}"></script>
    <script src="{{ asset('assets/auth/js/todolist.js') }}"></script>
    <script src="{{ asset('assets/auth/js/jquery.cookie.js') }}"></script>
    ```

</body>

</html>
