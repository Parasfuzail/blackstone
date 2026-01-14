<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlackStone</title>
    <link href="{{ asset('resources/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login_wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-6 col-md-6 d-flex align-items-center vh-100 justify-content-center right_form bg-white">
                    <div class="card-shadow w-75">
                        <div class="py-5 px-5 bg-transparent">
                            <div class="text-left pb-4 pt-4">
                                <h1 class="fw-700">Forgot Password</h1>
                                <p class="colorGrayDark fs-16">Enter your email to receive a password reset link.</p>
                            </div>
                            
                            @if(session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('send.otp') }}" method="POST" class="main-form p-4 w-100">
                                @csrf
                                <div class="mb-4 position-relative">
                                    <label class="form-label fs-14">Email Address</label>
                                    <input type="email" name="email" class="form-control customInput" placeholder="Enter your email" required>
                                    @if ($errors->has('email'))
                                        <span class="error text-danger"><i>{{ $errors->first('email') }}</i></span>
                                    @endif
                                </div>

                                <div class="submit-btn text-center mt-4">
                                    <button type="submit" class="btn btnRed btn-50 px-5 fw-500 w-100 fs-18 border-0">
                                        Send Reset OTP
                                    </button>
                                </div>
                            </form>
                            <div class="text-center mt-3">
                                <a href="{{ route('login.index') }}" class="fs-14 text-decoration-none">← Back to Login</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6 d-flex align-items-center vh-100 justify-content-center right_side">
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('resources/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
