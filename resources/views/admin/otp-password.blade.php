<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>BlackStone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="{{ asset('resources/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/style.css') }}">
    <style>
        .otp-box {
            width: 60px;
            height: 60px;
            font-size: 24px;
            border-radius: 8px;
            border: 2px solid #ccc;
            transition: all 0.2s ease-in-out;
        }
        .otp-box:focus {
            border-color: #dc3545;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
            outline: none;
        }
        .otp-inputs {
            justify-content: center;
        }
        .alert {
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="login_wrapper">
        <div class="container-fluid">
            <div class="row">
                <!-- OTP Form Column -->
                <div class="col-xl-6 col-md-6 d-flex align-items-center vh-100 justify-content-center bg-white">
                    <div class="card-shadow w-75">
                        <div class="py-5 px-4">
                            <h1 class="fw-700 mb-3">Verify OTP</h1>
                            <p class="colorGrayDark fs-16 mb-4">Enter the One-Time Password (OTP) sent to your email.</p>

                            @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alertError">
                                <div class="alert-body">
                                    {{ session('error') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert" id="alertSuccess">
                                <div class="alert-body">
                                    {{ session('success') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            <form action="{{ route('otp.verification') }}" method="POST" id="otpForm">
                                @csrf

                                <div class="d-flex mb-4 otp-inputs" style="gap: 15px;">
                                    @for ($i = 0; $i
                                    < 4; $i++) <input type="text" class="form-control text-center otp-box" name="otp[]" maxlength="1" required inputmode="numeric" pattern="[0-9]*">
                                        @endfor
                                </div>

                                @if ($errors->has('otp'))
                                <span class="text-danger"><i>{{ $errors->first('otp') }}</i></span> @endif

                                <input type="hidden" name="email" value="{{ old('email', request('email')) }}">
                                <input type="hidden" name="otp_combined" id="otp_combined">

                                <div class="submit-btn text-center mt-4">
                                    <button type="submit" class="btn btnRed w-100 fs-18 fw-500 py-2">Verify OTP</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Logo or Illustration Column -->
                <div class="col-xl-6 col-md-6 d-none d-md-flex align-items-center vh-100 justify-content-center right_side bg-light">
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('resources/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputs = document.querySelectorAll('.otp-box');

            inputs.forEach((input, index) => {
                input.addEventListener('input', function () {
                    if (this.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });

            document.getElementById('otpForm').addEventListener('submit', function (e) {
                let otp = '';
                inputs.forEach(input => otp += input.value);
                document.getElementById('otp_combined').value = otp;
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                ['alertSuccess', 'alertError'].forEach(function(id) {
                    var alert = document.getElementById(id);
                    if (alert) {
                        var bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                });
            }, 2000);
        });
    </script>
</body>

</html>