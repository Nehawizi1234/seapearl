<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Forgot Password — {{ config('app.name', 'Sea Pearl') }}</title>

 <link rel="shortcut icon" type="image/png" href="{{asset('assets/images/favicons/favicon-16x16.png')}}" />
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
</head>

<body class="vh-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <a href="{{ route('page.main') }}">
                                            <img src="{{ asset('assets/images/resources/origsea.png') }}"
                                                 alt="Sea Pearl"
                                                 style="height: 82px;">
                                        </a>
                                    </div>

                                    <h4 class="text-center mb-4">Forgot Password</h4>

                                    <p class="text-center mb-4" style="color:#6b7280; font-size:14px;">
                                        Forgot your password? No problem. Just let us know your email
                                        address and we will email you a password reset link.
                                    </p>

                                    {{-- Session Status --}}
                                    @if (session('status'))
                                        <div class="alert alert-success mb-3">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('password.email') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Email</strong></label>
                                            <input type="email"
                                                   name="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   value="{{ old('email') }}"
                                                   required autofocus
                                                   placeholder="hello@example.com">

                                            @error('email')
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                Email Password Reset Link
                                            </button>
                                        </div>

                                        <div class="text-center mt-3">
                                            <a href="{{ route('login') }}">← Back to Login</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="{{ asset('backend/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('backend/js/custom.min.js') }}"></script>
    <script src="{{ asset('backend/js/dlabnav-init.js') }}"></script>
</body>

</html>