@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('Edit Profile')</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-7">
            <div class="card rounded-4 border-4  border-gradient-1">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                    </div>

                    <form method="POST" action="{{ route('admin.dashboard.update', [$user->id]) }}" class="row g-4">
                        @csrf
                        <div class="col-md-12">
                            <label for="input1" class="form-label">@lang('Full Name')</label>
                            <input type="text" class="form-control" name="full_name" placeholder="Full Name"
                                value="{{ $user->full_name }}">
                        </div>
                        <div class="col-md-12">
                            <label for="input2" class="form-label">@lang('Email')</label>
                            <input type="email" class="form-control" name="email" placeholder="Email"
                                value="{{ $user->email }}">
                        </div>
                        <div class="col-md-12">
                            <label for="input2" class="form-label">@lang('Phone')</label>
                            <input type="email" class="form-control" name="phone" placeholder="Phone"
                                value="{{ $user->phone }}">
                        </div>
                        <div class="col-md-12">
                            <label for="input2" class="form-label">@lang('Phone')</label>
                            <input type="email" class="form-control" name="address" placeholder="Address"
                                value="{{ $user->address }}">
                        </div>


                        <div class="col-md-12">
                            <div class="form-group text-end mb-0">
                                <button type="submit" class="btn btn-primary">@lang('Save')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="card rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="">
                            <h5 class="mb-0 fw-bold mt-4">@lang('Password')</h5>
                        </div>
                    </div>




                    <form method="POST" action="{{ route('admin.dashboard.password') }}" class="row g-4">
                        @csrf
                        <div class="col-md-12 ">
                            <label for="input1" class="form-label">@lang('Current Password')</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="old_password" name="current_password"
                                    placeholder="Current Password">
                                <button type="button" class="btn btn-outline-secondary toggle-password"
                                    data-target="old_password">
                                    <i class="las la-low-vision"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="input2" class="form-label">@lang('New Password')</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="password"
                                    placeholder="New Password">
                                <button type="button" class="btn btn-outline-secondary toggle-password"
                                    data-target="new_password">
                                    <i class="las la-low-vision"></i>

                                </button>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="input3" class="form-label">@lang('Confirm Password')</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password"
                                    name="password_confirmation" placeholder="Confirm Password">
                                <button type="button" class="btn btn-outline-secondary toggle-password"
                                    data-target="confirm_password">
                                    <i class="las la-low-vision"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group text-end mb-0">
                                <button type="submit" class="btn btn-primary">@lang('Save')</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                let targetInput = document.getElementById(this.getAttribute('data-target'));
                let icon = this.querySelector('i');

                if (targetInput.type === "password") {
                    targetInput.type = "text";
                    icon.classList.remove("la-low-vision");
                    icon.classList.add("la-eye");
                } else {
                    targetInput.type = "password";
                    icon.classList.remove("la-eye");
                    icon.classList.add("la-low-vision");
                }
            });
        });
    </script>
@endsection
