<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">
    <title>@lang('Reset Password') | {{ $ApplicationSetting->item_name }}</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}" />
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" />
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}" />
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/frontend.css') }}" rel="stylesheet">
    @if(session('locale') == 'ar')
        <link href="{{ asset('assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('assets/plugins/alertifyjs/css/themes/bootstrap.min.css') }}" rel="stylesheet">
    @endif
    <style>
        .invalid-feedback{
            position: absolute;
            top: 40px;
            font-weight: bold;
        }
        .toast-success {
            background-color: #28a745;
        }
        input.parsley-error {
            border-color: #ff4d4d;
            box-shadow: 0 0 5px #ff4d4d;
        }

        input.parsley-success {
            border-color: #28a745;
            box-shadow: 0 0 5px #28a745;
        }

        .parsley-errors-list {
            list-style-type: none;
            padding: 0;
            margin: 5px 0 0;
            color: #ff4d4d;
            font-size: 0.875rem;
            position: absolute;
            top: 35px;
            display: block;
            width: 100%;
        }

        .parsley-errors-list li:before {
            content: "⚠ ";
            margin-right: 5px;
            font-size: 1rem;
        }

        input.parsley-success+.input-group-prepend .input-group-text {
            color: #28a745;
        }

        input.parsley-error+.input-group-prepend .input-group-text {
            color: #ff4d4d;
        }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="login-box">
        <div class="card card-outline card-info">
            <div class="card-header bg-info text-center">
                <a class="h1"><span class="identColor"><b>{{ $ApplicationSetting->item_name }}</b></span> clinic</a>
            </div>
            <div class="card-body">
                <p class="login-box-msg m-0 p-0">{{ __('Reset Password') }}</p>
                <br/>
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" data-parsley-validate>
                    @csrf
                    <div class="input-group mb-3">
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="{{ __('Email Address') }}"
                               value="{{ old('email') }}"
                               required
                               data-parsley-required="true"
                               data-parsley-type="email"
                               data-parsley-required-message="@lang('Please enter valid email')"
                               data-parsley-trigger="focusout">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="social-auth-links text-center mt-2 mb-3">
                        <button type="submit" class="btn btn-block btn-info">
                            <i class="fas fa-paper-plane mr-2"></i> {{ __('Send Password Reset Link') }}
                        </button>
                    </div>
                </form>
                <p class="mt-3 mb-1">
                    <a href="{{ route('login') }}">{{ __('Back to login') }}</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    @if(session('locale') == 'ar')
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    @else
        <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    @endif
    <script src="{{ asset('assets/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('assets/js/parsely.min.js') }}"></script>
    @if (session('status'))
    <script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "timeOut": "5000"
            };
            toastr.success("Email sent successfully");
        });
    </script>
    @endif
</body>
</html>
