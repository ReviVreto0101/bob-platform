@extends('sites.layouts.master')
@section('title', 'Vendos Fjalëkalimin e Ri')

@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection

@section('content')

<style>
    body {
        background: url('/assets/images/login-background.png') no-repeat center center fixed;
        background-size: cover;
    }

    .login-form {
        display: flex;
        align-items: center;
        flex-direction: column;
    }

    .login-form svg {
        margin-top: 114px;
        margin-bottom: 22px;
      
    }

    .form-group button {
        width: 279px;
        height: 57.615px;
        background: #072F54;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 0.1px;
        max-width: 100%;
    }

    footer {
        display: none;
    }

    .login-form span {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 30px;
        display: block;
    }
</style>


<div class="login-container">
    <div class="login-form">
        <svg width="56" height="55" viewBox="0 0 56 55" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="mdi:password-outline">
                <path id="Vector"
                    d="M27.9933 38.9583C26.7556 38.9583 25.5687 38.4754 24.6935 37.6159C23.8183 36.7563 23.3267 35.5905 23.3267 34.375C23.3267 31.8312 25.4033 29.7916 27.9933 29.7916C29.231 29.7916 30.418 30.2745 31.2932 31.1341C32.1683 31.9936 32.66 33.1594 32.66 34.375C32.66 35.5905 32.1683 36.7563 31.2932 37.6159C30.418 38.4754 29.231 38.9583 27.9933 38.9583ZM41.9933 45.8333V22.9166H13.9933V45.8333H41.9933ZM41.9933 18.3333C43.231 18.3333 44.418 18.8162 45.2932 19.6757C46.1683 20.5353 46.66 21.7011 46.66 22.9166V45.8333C46.66 47.0489 46.1683 48.2147 45.2932 49.0742C44.418 49.9337 43.231 50.4166 41.9933 50.4166H13.9933C12.7556 50.4166 11.5687 49.9337 10.6935 49.0742C9.81833 48.2147 9.32666 47.0489 9.32666 45.8333V22.9166C9.32666 20.3729 11.4033 18.3333 13.9933 18.3333H16.3267V13.75C16.3267 10.711 17.5558 7.79655 19.7437 5.64769C21.9317 3.49884 24.8991 2.29163 27.9933 2.29163C29.5254 2.29163 31.0425 2.588 32.458 3.16384C33.8734 3.73967 35.1596 4.58369 36.2429 5.64769C37.3263 6.7117 38.1856 7.97486 38.7719 9.36504C39.3582 10.7552 39.66 12.2452 39.66 13.75V18.3333H41.9933ZM27.9933 6.87496C26.1368 6.87496 24.3563 7.59929 23.0436 8.8886C21.7308 10.1779 20.9933 11.9266 20.9933 13.75V18.3333H34.9933V13.75C34.9933 11.9266 34.2558 10.1779 32.9431 8.8886C31.6303 7.59929 29.8498 6.87496 27.9933 6.87496Z"
                    fill="#1877F2" />
            </g>
        </svg>
        <h3 class="text-center mb-4">@lang("The password was changed")<br>@lang("successfully.")</h3>




        <div class="form-group text-center sign-in-button">
            <a href="{{ route('auth.login.form') }}">
                <button class="btn login-button text-white">@lang("Login")</button></a>
        </div>


    </div>
</div>


<div class="copyright-bottom">
    <p>@lang("©2024 BOB. All rights reserved.")</p>
</div>
@endsection