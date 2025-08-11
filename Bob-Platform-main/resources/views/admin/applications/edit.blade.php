@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Application Details")</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card rounded-4 border-4  border-gradient-1">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="">
                            <h5 class="mb-0 fw-bold">@lang("Edit Application")</h5>
                        </div>

                    </div>

                    <form action="{{ route('admin.applications.update', [$application->id]) }}" class="row g-4"
                        method="POST">

                        @csrf

                        <div class="col-md-6">
                            <label for="input1" class="form-label">@lang("Full Name")</label>
                            <input type="text" class="form-control" name="first_name" placeholder="First Name"
                                value="{{ $application->first_name }}">
                        </div>
                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Last Name")</label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last Name"
                                value="{{ $application->last_name }}">
                        </div>
                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Business Email")</label>
                            <input type="email" class="form-control" name="business_email" placeholder="Email"
                                value="{{ $application->email }}">
                        </div>

                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Business Phone")</label>
                            <input type="text" class="form-control" name="phone" placeholder="Phone"
                                value="{{ $application->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Business Name")</label>
                            <input type="text" class="form-control" name="business_name" placeholder="Business Name"
                                value="{{ $application->business_name }}">
                        </div>
                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Business Address")</label>
                            <input type="text" class="form-control" name="business_location"
                                placeholder="Business Address" value="{{ $application->business_location }}">
                        </div>

                        <div class="col-md-12">
                            <label for="input2" class="form-label">@lang("Type")</label>
                            <input type="type" class="form-control" name="type" placeholder="Type" disabled
                                value="{{ $application->type }}">
                        </div>

                        <div class="col-md-12 mt-2">
                            <label for="input7" class="form-label">@lang("Status")</label>

                            <select id="statusSelect" class="form-select" name="status">
                                <option value="1" {{ $application->status == 1 ? 'selected' : '' }}>@lang("Accept")
                                </option>
                                <option value="2" {{ $application->status == 2 ? 'selected' : '' }}>@lang("Reject")
                                </option>
                                <option value="0" {{ $application->status == 0 ? 'selected' : '' }}>@lang("Pending")
                                </option>
                            </select>
                        </div>



                        <div id="user-form" class="user-form" style="display: none;">
                            <hr>
                            <div class="">
                                <h5 class="mb-0 fw-bold">@lang("Add User to Business")</h5>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="form-group">

                                        <label>@lang("Full Name")</label>
                                        <input class="form-control" type="text" name="full_name" required
                                            value="{{ old('full_name') }}">
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="form-group">
                                        <label class="form-control-label">@lang("Email")</label>
                                        <input class="form-control" type="text" name="email" required
                                            value="{{ old('email') }}">
                                    </div>
                                </div>

                                {{--  <div class="col-md-12 mt-2">
                                    <label for="input7" class="form-control-label">@lang("Role")</label>

                                    <select id="input7" class="form-select" name="role">
                                        @forelse (roles() as $role)
                                            <option value="{{ $role->name }}">
                                                {{ $role->name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>  --}}
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4 btn-sm">Save</button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusSelect = document.getElementById("statusSelect");
            const userForm = document.getElementById("user-form");
            const fullNameInput = document.querySelector("input[name='full_name']");
            const emailInput = document.querySelector("input[name='email']");

            function toggleUserForm() {
                if (statusSelect.value == "1") {
                    userForm.style.display = "block";

                    fullNameInput.setAttribute("required", "required");
                    emailInput.setAttribute("required", "required");
                } else {
                    userForm.style.display = "none";

                    fullNameInput.removeAttribute("required");
                    emailInput.removeAttribute("required");
                }
            }

            toggleUserForm();
            statusSelect.addEventListener("change", toggleUserForm);
        });
    </script>
@endsection
