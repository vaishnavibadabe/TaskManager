<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Task Management App</title>
    <!-- Include compiled CSS via Vite -->
    @vite(['resources/css/login.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="row w-75 shadow-lg p-5 bg-white rounded mx-auto">
            <!-- Image Column -->
            <div class="col-md-6  align-items-center justify-content-center">
                <img src="{{ asset('images/loginbg.jpg') }}" class="img-fluid w-100" alt="login Logo">
            </div>

            <!-- Login Form Column -->
            <div class="col-md-6">
                <div class="card w-100 logincard">
                    <div class="card-header logincard-header text-center">
                        <h2>Task Manager Login</h2>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show text-small" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="email">Username<span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"> @error('email')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="password">Password<span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password"> @error('password')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            {{-- <div class="form-group mb-4">
                                <div class="d-flex">
                                    <div class="capt">
                                        <label for="captcha">Please enter the sum of these numbers: </label>
                                    </div>
                                    <span class="text-danger" id="captcha-equation">5 + 3</span>
                                    <span class="ms-3">
                                        <i class="fas fa-sync-alt captcha-refresh" style="cursor: pointer;"></i>
                                        
                                    </span></div>

                                <input type="text" class="form-control" id="captcha" name="captcha">
                                <input type="hidden" id="captcha-answer" name="captcha_answer"> @error('captcha')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div> --}}

                            <button type="submit" class="btn w-100 text-light fw-bold login-btn">Login</button>
                        </form>
                    </div>
                    <div class="text-muted text-center footer-text p-3">
                        New to our platform? <a href="#" class="text-decoration-none">Register here!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>