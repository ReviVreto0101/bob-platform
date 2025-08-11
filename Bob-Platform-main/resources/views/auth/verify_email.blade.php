


@extends('sites.layouts.master')
@section('title', 'Verifikimi i Kodit')

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection

@section('content')
    <style>
        body {
            background: url('/assets/images/login-background.png') no-repeat center center fixed;
            background-size: cover;
        }

        footer {
            display: none;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .login-form {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-form h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-form p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .verification-code {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .verification-code input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 18px;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }

        .submit-button {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            border-radius: 6px;
            width: 100%;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-button:disabled {
            background-color: #ced4da;
            cursor: not-allowed;
        }

        .icon {
            font-size: 48px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .copyright-bottom {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 14px;
        }
    </style>

    <div class="login-container">
        <div class="login-form">
            <div class="icon">📧</div>
           


            @if ($status == 'Invalid')
    <div>
        <h2>Token invalid</h2>
        <p>The verification token provided is either expired or incorrect.</p>

        <a href="{{ route('auth.login.form') }}"> Login </a>

    </div>
@elseif($status == 'Success')
    <div>
        <h2>Account already verified</h2>
        <p>Your account is complete</p>

        <a href="{{ route('auth.login.form') }}"> Login </a>
    </div>
@else
    </div>
    <h2>Token used</h2>
    <p>he verification token has already been used. </p>

    <a href="{{ route('auth.login.form') }}"> Login </a>
    </div>
@endif

        </div>
    </div>

    <div class="copyright-bottom">
        <p>©2024 BOB. Të gjitha të drejtat e rezervuara</p>
    </div>

   

@endsection




