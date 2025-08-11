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



        .login-form h3 {
            margin-top: 80px;
            font-size: 26px;
            font-style: normal;
            line-height: normal;
            letter-spacing: 0.1px;
        }

        .form-group {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group input[type="password"] {
            width: 343px;
            height: 54px;
            max-width: 100%;

        }

        input[type="password"]::placeholder {
            color: #969AB8;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: 0.1px;
        }

        .form-group button {
            width: 343px;
            height: 57.615px;
            flex-shrink: 0;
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
            <h3 class="text-center mb-4">@lang("Enter new Password")</h3>


            <form action="{{ route('auth.password.reset.temporary', [$user->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $user->email }}">
                <input type="hidden" name="code" value="">
                <div class="form-group mb-3">
                    <input type="password" name="password" id="password" class="form-control" placeholder="@lang('Password')" 
                        required>
                </div>
                <div class="form-group mb-5">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        placeholder="@lang('Re-enter password')" required>
                </div>

                <div class="form-group ">
                    <button type="submit" class="btn login-button text-white">@lang("Save")</button>
                </div>

            </form>
        </div>
    </div>


    <div class="copyright-bottom">
        <p>@lang("©2024 BOB. All rights reserved.")</p>
    </div>
@endsection
