<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Purple Admin</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->

    <!-- inject:css -->
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets/auth/css/style.css') }}">
    <!-- End layout styles -->

    <link rel="shortcut icon" href="{{ asset('assets/auth/images/favicon.png') }}" />
</head>

<body>

    <div class="container-scroller">

        <div class="container-fluid page-body-wrapper full-page-wrapper">

            <div class="content-wrapper d-flex align-items-center auth">

                <div class="row flex-grow">

                    <div class="col-lg-4 mx-auto">

                        <div class="auth-form-light text-left p-5">

                            <h1 class="card-title text-center text-primary">Register here</h1>

                            <h6 class="font-weight-light mt-3 text-center">
                                Signing up is easy. It only takes a few steps
                            </h6>

                            <form method="POST" action="{{ route('register') }}" class="pt-3">

                                @csrf

                                {{-- Name --}}
                                <div class="form-group">

                                    <input type="text"
                                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                                        id="exampleInputUsername1" placeholder="Name" name="name"
                                        value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                {{-- Email --}}
                                <div class="form-group">

                                    <input type="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Email" name="email"
                                        value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                {{-- Password --}}
                                <div class="form-group">

                                    <input type="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        id="exampleInputPassword1" placeholder="Password" name="password" required
                                        autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                {{-- Confirm Password --}}
                                <div class="form-group">

                                    <input type="password" class="form-control form-control-lg"
                                        id="exampleInputPassword2" placeholder="Confirm Password"
                                        name="password_confirmation" required autocomplete="new-password">

                                </div>

                                <div class="mb-4">

                                    <div class="form-check">

                                        <label class="form-check-label text-muted">

                                            <input type="checkbox" class="form-check-input">

                                            I agree to all Terms & Conditions

                                        </label>

                                    </div>

                                </div>

                                <div class="mt-3 d-grid gap-2">

                                    <button type="submit"
                                        class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                        SIGN UP
                                    </button>

                                </div>

                                <div class="text-center mt-4 font-weight-light">

                                    Already have an account?

                                    <a href="{{ route('login') }}" class="text-primary">
                                        Login
                                    </a>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <!-- content-wrapper ends -->

        </div>

        <!-- page-body-wrapper ends -->

    </div>

    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="{{ asset('assets/auth/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->

    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->

    <!-- inject:js -->
    <script src="{{ asset('assets/auth/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/auth/js/misc.js') }}"></script>
    <script src="{{ asset('assets/auth/js/settings.js') }}"></script>
    <script src="{{ asset('assets/auth/js/todolist.js') }}"></script>
    <script src="{{ asset('assets/auth/js/jquery.cookie.js') }}"></script>
    <!-- endinject -->

</body>

</html>
