<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--favicon-->
    <link rel="icon" href="{{asset('assets/images/favicon-32x32.png')}}" type="image/png" />

    <!-- Bootstrap CSS -->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/bootstrap-extended.css')}}" rel="stylesheet">

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link href="{{asset('assets/css/app.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/icons.css')}}" rel="stylesheet">

    <title>Login Page</title>

    <style>
        /* Optional: Disable chrome yellow autofill background */
        input:-webkit-autofill {
            transition: background-color 9999s ease-in-out 0s;
        }
    </style>

</head>

<body class="bg-login">
    <div class="wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <div class="container-fluid">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                    <div class="col mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="border p-4 rounded">

                                    <div class="mb-4 text-center">
                                        <img src="{{asset('assets/images/logo-img.png')}}" width="180" alt="" />
                                    </div>

                                    <div class="text-center mb-4">
                                        Welcome! Please log in with your credentials.
                                    </div>

                                    <hr />

                                    @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                    @if(session('error'))
                                        <div class="alert alert-danger alert-dismissible" role="alert">
                                            <div class="alert-message">
                                                {{ session('error') }}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Login Form -->
                                    <div class="form-body">
                                        <form class="row g-3" method="POST" action="{{ route('loginStore') }}"
                                              autocomplete="off">

                                            @csrf

                                            <!-- Fake fields to prevent autofill -->
                                            <input type="text" name="fakeusernameremembered" style="display:none">
                                            <input type="password" name="fakepasswordremembered" style="display:none">

                                            <div class="col-12">
                                                <label class="form-label">Username</label>
                                                <input class="form-control @error('username') is-invalid @enderror"
                                                       type="text"
                                                       name="username"
                                                       value="{{ old('username') }}"
                                                       placeholder="Enter Username"
                                                       autocomplete="username"
                                                       required>

                                                @error('username')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-12">
                                                <label for="inputChoosePassword" class="form-label">Enter Password</label>

                                                <div class="input-group" id="show_hide_password">
                                                    <input type="password"
                                                           class="form-control border-end-0 @error('password') is-invalid @enderror"
                                                           id="inputChoosePassword"
                                                           placeholder="Enter Password"
                                                           name="password"
                                                           autocomplete="new-password"
                                                           required>

                                                    <a href="javascript:;" class="input-group-text bg-transparent">
                                                        <i class="bx bx-hide"></i>
                                                    </a>

                                                    @error('password')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bx bxs-lock-open"></i> Sign in
                                                    </button>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    <!-- End Login Form -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
    <!-- jQuery -->
    <script src="{{asset('assets/js/jquery.min.js')}}"></script>

    <!-- Password show/hide -->
    <script>
        $(document).ready(function () {
            $("#show_hide_password a").on('click', function (event) {
                event.preventDefault();
                let input = $('#show_hide_password input');
                let icon = $('#show_hide_password i');

                if (input.attr("type") === "text") {
                    input.attr('type', 'password');
                    icon.addClass("bx-hide").removeClass("bx-show");
                } else {
                    input.attr('type', 'text');
                    icon.removeClass("bx-hide").addClass("bx-show");
                }
            });
        });
    </script>

    <!-- App JS -->
    <script src="{{asset('assets/js/app.js')}}"></script>

</body>

</html>
