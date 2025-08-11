@extends('sites.layouts.master')
@section('title', 'Forgot Password')

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection

@section('content')
    <style>
        body {
            background: url('/assets/images/login-background.png') no-repeat center center fixed;
            background-size: cover;
        }



        .login-form h3 {
            font-weight: 600;
            letter-spacing: 0.1px;
            margin-top: 80px;
            font-size: 26px;
            line-height: normal;
        }

        .login-form p {
            color: #969AB8;
            font-size: 14px;
            margin-bottom: 48px;
            font-style: normal;

        }

        .form-group {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group input[type='email'] {
            height: 54px;
            width: 343px;
            max-width: 100%;

        }

        input[type='email'] ::placeholder {
            color: #969AB8;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: 0.1px;
        }

        .form-group button {
            width: 343px;
            max-width: 100%;
            height: 54.424px;
            flex-shrink: 0;
            background: #072F54;
            font-weight: 600;
            letter-spacing: 0.1px;

        }

        footer {
            display: none;
        }
    </style>

    <div class="login-container">
        <div class="login-form">
            <h3 class="text-center mb-4">@lang("Forgot your password?")</h3>

            <p class="text-center">
                @lang("Enter your email to receive a reset code.")
            </p>


            <form action="{{ route('auth.password.code.sent') }}" method="POST" class="forgot-password-form">
                @csrf

                <div class="form-group mb-3">
                    <input type="email" name="email" id="email" class="form-control email"
                        placeholder="@lang('Your Email')" value="{{ old('email') }}" required>
                </div>

                <div class="form-group text-center sign-in-button">
                    <button type="submit" class="btn  text-white">@lang("Sent")</button>
                </div>

            </form>
        </div>
    </div>
    <div class="copyright-bottom">
        <p>@lang("©2024 BOB. All rights reserved.")</p>
    </div>
@endsection
