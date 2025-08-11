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
            display: flex;
            align-items: center;
            flex-direction: column;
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
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-bottom: 40px;
        }

        .verification-code input {
            height: 57px;
            width: 50px;
            border: 1px solid #ced4da;
            border-radius: 15px;
        }

        form .submit-button {
            background-color: #072F54;
            color: white;
            width: 350px;
            max-width: 100%;
            height: 63px;
            border-radius: 6px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            letter-spacing: 0.1px;
            font-weight: 600;
        }

        .submit-button:disabled {
            background-color: #ced4da;
            cursor: not-allowed;
        }

        .login-email {
            margin-top: 91px;
            margin-bottom: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-email svg {
            width: 56px;
            height: 54px;
            max-width: 100%;
        }

        .login-form h3 {
            font-size: 26px;
            font-style: normal;
            font-weight: 600;
            /* line-height: 30px; */
            line-height: normal;
            letter-spacing: 0.1px;
            margin-bottom: 36px;
        }

        .login-form p {
            color: #969AB8;
            text-align: center;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: 0.1px;
            margin-bottom: 55px;
        }

        .verification-code input[type=text] {
            text-align: center;
            color: #000;
            font-size: 25px;
            font-weight: 500;
            font-style: normal;

        }

        .verification-code input[type="text"].filled {
            border: 1px solid #01A78F;

        }

        .copyright-bottom {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 14px;
        }

        /*mobile Respsosive*/

        /* @media screen and (max-width: 649px) {
        .login-container .login-form {
            width: 95%;
            max-width: 100%;
        }
    } */
    </style>

    <div class="login-container">
        <div class="login-form">
            <div class="login-email">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="54" viewBox="0 0 56 54" fill="none">
                    <path
                        d="M51.3333 12.375H21C18.4333 12.375 16.3333 14.4 16.3333 16.875V37.125C16.3333 38.3185 16.825 39.4631 17.7002 40.307C18.5753 41.1509 19.7623 41.625 21 41.625H51.3333C53.9233 41.625 56 39.6225 56 37.125V16.875C56 15.6815 55.5083 14.5369 54.6332 13.693C53.758 12.8491 52.571 12.375 51.3333 12.375ZM51.3333 37.125H21V20.6325L36.1667 28.125L51.3333 20.6325V37.125ZM36.1667 24.3225L21 16.875H51.3333L36.1667 24.3225ZM11.6667 37.125C11.6667 37.5075 11.7367 37.8675 11.7833 38.25H2.33333C1.04533 38.25 0 37.2375 0 36C0 34.7625 1.04533 33.75 2.33333 33.75H11.6667V37.125ZM7 15.75H11.7833C11.7367 16.1325 11.6667 16.4925 11.6667 16.875V20.25H7C5.71667 20.25 4.66667 19.2375 4.66667 18C4.66667 16.7625 5.71667 15.75 7 15.75ZM2.33333 27C2.33333 25.7625 3.38333 24.75 4.66667 24.75H11.6667V29.25H4.66667C3.38333 29.25 2.33333 28.2375 2.33333 27Z"
                        fill="#1877F2" />
                </svg>
            </div>
            <h3 class="text-center">@lang('The email was sent')<br>@lang('successfully')</h3>
            <p>{{ __('Please check your email') }} {{ maskEmail($email) }}<br>{{ __('and enter the verification code.') }}
            </p>



            <form method="POST" action="{{ route('auth.password.code.verify') }}">
                @csrf

                <div class="verification-code">
                    <input type="text" maxlength="1" required autofocus class="code" oninput="checkInput(this)">
                    <input type="text" maxlength="1" required oninput="checkInput(this)">
                    <input type="text" maxlength="1" required oninput="checkInput(this)">
                    <input type="text" maxlength="1" required oninput="checkInput(this)">
                    <input type="text" maxlength="1" required oninput="checkInput(this)">
                    <input type="text" maxlength="1" required oninput="checkInput(this)">
                </div>


                <!-- Hidden input to store the concatenated code -->
                <input type="hidden" name="code" id="code">

                <input type="hidden" name="email" value="{{ $email }}">

                <button type="submit" class="submit-button" disabled>@lang('Continue')</button>
            </form>

        </div>
    </div>

    <div class="copyright-bottom">
        <p>@lang('©2024 BOB. All rights reserved.')</p>
    </div>

    <script>
        const inputs = document.querySelectorAll('.verification-code input');
        const submitButton = document.querySelector('.submit-button');
        const hiddenCodeInput = document.getElementById('code');

        function updateCodeField() {
            hiddenCodeInput.value = Array.from(inputs).map(input => input.value).join('');
            submitButton.disabled = ![...inputs].every(input => input.value.length === 1);
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }

                updateCodeField();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault(); // Stop the default paste action

                const pasteData = e.clipboardData.getData('text').split('');
                let i = 0;

                inputs.forEach((input) => {
                    if (i < pasteData.length) {
                        input.value = pasteData[i++];
                    } else {
                        input.value = '';
                    }
                });

                updateCodeField();
            });
        });

        function checkInput(input) {
            if (input.value) {
                input.classList.add('filled');
            } else {
                input.classList.remove('filled');
            }

        }
    </script>

@endsection
