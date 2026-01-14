<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="{{asset('resources/css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('resources/css/style.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
    <title>BlackStone</title>
</head>

<body>
    <div class="login_wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-6 col-md-6 d-flex align-items-center vh-100 justify-content-center right_form bg-white">
                    <div class="card-shadow w-75">
                        <div class="py-5 px-5 bg-transparent">
                            <div class="text-left pb-4 pt-4">
                                <h1 class="fw-700">Log in</h1>
                                <p class="colorGrayDark fs-16">Welcome back! Please enter your details.</p>
                            </div>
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
                            <form action="{{ route('login.post') }}" class="main-form p-4 w-100 ml-20" method="POST">
                                @csrf
                                <div class="mb-4 position-relative">
                                    <label class="form-label fs-14">Email Id</label>
                                    <input type="email" name="email" class="form-control customInput" placeholder="Enter Your Email Address"> @if ($errors->has('email'))
                                    <span class="error text-danger">
                                        <i>{{ $errors->first('email') }}</i>
                                    </span> @endif
                                </div>
                                <div class="form-group  mb-2 ">
                                    <div class="position-relative">
                                        <label class="form-label fs-14">Password</label>
                                        <input type="password" class="form-control customInput" name="password" id="password" placeholder="Enter Password" />
                                        <div class="eye-icon" id="togglePassword" style="position: absolute; top: 70%; right: 10px; transform: translateY(-50%); cursor: pointer;">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" id="eyeOpen">
                                                <path d="M2.062 12.3481C1.97866 12.1236 1.97866 11.8766 2.062 11.6521C2.8737 9.68397 4.25152 8.00116 6.02077 6.81701C7.79003 5.63287 9.87104 5.00073 12 5.00073C14.129 5.00073 16.21 5.63287 17.9792 6.81701C19.7485 8.00116 21.1263 9.68397 21.938 11.6521C22.0213 11.8766 22.0213 12.1236 21.938 12.3481C21.1263 14.3163 19.7485 15.9991 17.9792 17.1832C16.21 18.3674 14.129 18.9995 12 18.9995C9.87104 18.9995 7.79003 18.3674 6.02077 17.1832C4.25152 15.9991 2.8737 14.3163 2.062 12.3481Z"
                                                stroke="#252525" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="#252525" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>

                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" id="eyeClosed" style="display: none;">
                                                <path d="M10.733 5.07599C13.0624 4.7984 15.4186 5.29081 17.4419 6.47804C19.4651 7.66527 21.0442 9.48207 21.938 11.651C22.0213 11.8755 22.0213 12.1225 21.938 12.347C21.5705 13.238 21.0848 14.0755 20.494 14.837" stroke="#252525" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                                <path d="M14.084 14.158C13.5182 14.7045 12.7604 15.0069 11.9738 15C11.1872 14.9932 10.4348 14.6777 9.87854 14.1215C9.32232 13.5652 9.00681 12.8128 8.99998 12.0262C8.99314 11.2396 9.29552 10.4818 9.842 9.91602" stroke="#252525" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                                <path d="M17.479 17.499C16.1525 18.2848 14.6725 18.7761 13.1394 18.9394C11.6063 19.1028 10.056 18.9345 8.59363 18.4459C7.13131 17.9573 5.79119 17.1599 4.66421 16.1078C3.53723 15.0556 2.64975 13.7734 2.062 12.348C1.97866 12.1235 1.97866 11.8765 2.062 11.652C2.94863 9.50189 4.50867 7.69728 6.508 6.50903"
                                                stroke="#252525" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M2 2L22 22" stroke="#252525" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    @if ($errors->has('password'))
                                    <span class="error text-danger">
                                        <i>{{ $errors->first('password') }}</i>
                                    </span> @endif
                                </div>
                                <div class="text-end mt-2">
                                    <a href="{{ route('forgot.password') }}" class="fs-14 text-decoration-none">Forgot Password?</a>
                                </div>
                                <div class="submit-btn text-center mt-3 mb-2 pb-4">
                                    <button type="submit" class="btn btnRed btn-50 px-5 fw-500 w-100 fs-18 border-0">Log In</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6 d-flex align-items-center vh-100 justify-content-center right_side">
                    <div class="logo-block">
                        <img src="assets/images/logo-blackstone.png" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JS-->
    <script src="{{ asset('resources/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('resources/js/main.js') }}"></script>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
        
            togglePassword.addEventListener('click', () => {
              const isPassword = passwordInput.type === 'password';
              passwordInput.type = isPassword ? 'text' : 'password';
              eyeOpen.style.display = isPassword ? 'none' : 'inline';
              eyeClosed.style.display = isPassword ? 'inline' : 'none';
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