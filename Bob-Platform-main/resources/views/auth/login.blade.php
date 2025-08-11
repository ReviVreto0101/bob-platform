@extends('sites.layouts.master')
@section('title', 'Login')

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
        height: 728px;
        max-width: 100%;
    }


    footer {
        display: none;
    }
</style>

<div class="login-container">
    <div class="login-form content-form">
        <h3 class="text-center">@lang("Login")</h3>
        <div class="form-holder d-flex align-items-center justify-content-center flex-column">
            <form action="{{ route('auth.login') }}" method="POST">
                @csrf

                <div class="form-group mb-3 ">
                    <input type="email" name="email" id="email" class="form-control" placeholder="Email"
                        value="{{ old('email') }}" required>
                </div>
                <div class="form-group position-relative mb-4">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Fjalëkalimi"
                        required>
                    <img class="password-eye" src="/assets/images/password-eye.png" alt="Password Eye">
                </div>
                <div class="form-group sign-in-button mb-3">
                    <button type="submit" class="btn login-button text-white">@lang("Login")</button>
                </div>
                <div class="form-group text-center mb-4">
                    <a class="forgot-password" href="{{ route('auth.password.code.request') }}">@lang("Forgotten your password?")
                      
                    </a>
                </div>
                <hr class="hr">
                <div class="form-group text-center or-login-text">
                    <div>or</div>
                </div>
                <div class="social-login">
                    <a href="{{ route('auth.socialite', ['google']) }}" class="login-google d-flex"><img alt="google"
                            src="/assets/images/google.png" />
                        <p>@lang("Google")</p>
                    </a>
                    <a href="{{ route('auth.socialite', ['facebook']) }}" class="login-facebook d-flex mb-4"><img
                            alt="facebook" src="/assets/images/facebook-icon.png" />
                        <p>@lang("Facebook")</p>
                    </a>
                </div>
                <div class="form-group text-center dont-have-account mb-2">
                    <p>@lang("If you don't have an account")</p>
                </div>
                <div class="form-button">
                    <a class="register-here d-flex align-items-center justify-content-center text-white"
                        href="{{ route('auth.register.form') }}">@lang("Register")</a>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="copyright-bottom">
    <p>@lang("©2024 BOB. All rights reserved")</p>
</div>
@endsection