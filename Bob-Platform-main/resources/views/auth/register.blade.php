@extends('sites.layouts.master')

@section('title', 'Register')


@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection

@section('content')
    <style>
        body {
            background: url('/assets/images/login-background.png') no-repeat center center fixed;
            background-size: cover;
        }

        .login-container .content-form {
            width: 446px;
            height: 100%;

        }

        .social-login {
            margin-bottom: 100px;
        }

        footer {
            display: none;
        }
    </style>

    <div class="login-container">
        <div class="login-form content-form">
            <h3 class="text-center">@lang ("Register")</h3>

            @if (session('notify') && session('notify')[0][0] == 'success')
                <div class="alert alert-success">
                    <h2>@lang('Success Message!')</h2>
                    <p>@lang('Registration successful. You need to verify your email and activate your account.')</p>
                    <a class="btn btn-primary" href="{{ route('auth.login.form') }}">@lang('Go to Login')</a>
                </div>
            @else
                <div class="form-holder d-flex align-items-center justify-content-center flex-column">
                    <form action="{{ route('auth.register') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <input type="text" name="full_name" id="full_name" class="form-control"
                                placeholder="Full Name" value="{{ old('full_name') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="email" name="email" id="email" class="form-control" placeholder="Email"
                                value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group position-relative mb-3">
                            <input type="password" name="password" id="password-field" class="form-control"
                                placeholder="Password" required>
                            <img class="password-eye" data-input="password-field" src="/assets/images/password-eye.png"
                                alt="Password Eye">
                        </div>

                        <div class="form-group position-relative mb-4">
                            <input type="password" name="password_confirmation" id="confirm-password-field"
                                class="form-control" placeholder="Confirm Password" required>
                            <img class="password-eye" data-input="confirm-password-field"
                                src="/assets/images/password-eye.png" alt="Toggle Confirm Password">
                        </div>

                        <div class="form-group mb-4">
                            <button type="submit" class="btn login-button text-white">@lang ("Register")</button>
                        </div>

                        <hr>
                        <div class="form-group text-center or-login-text">
                            <div>@lang('or')</div>
                        </div>
                        <div class="social-login">
                            <a href="{{ route('auth.socialite', ['google']) }}" class="login-google d-flex"><img
                                    alt="google" src="/assets/images/google.png" />
                                <p>@lang('Google')</p>
                            </a>
                            <a href="{{ route('auth.socialite', ['facebook']) }}" class="login-facebook d-flex"><img
                                    alt="facebook" src="/assets/images/facebook-icon.png" />
                                <p>@lang('Facebook')</p>
                            </a>
                        </div>

                        <div class="form-group text-center mb-2">
                            <a class="register-here d-flex align-items-center justify-content-center text-white"
                                href="{{ route('auth.login.form') }}">@lang('Login') </a>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
    <div class="copyright-bottom">
        <p>@lang('©2024 BOB. All rights reserved')</p>
    </div>

@endsection
