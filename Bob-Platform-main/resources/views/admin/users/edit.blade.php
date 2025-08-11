@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("User Profile")</li>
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
                            <h5 class="mb-0 fw-bold">@lang("Edit Profile")</h5>
                        </div>

                    </div>

                    <form method="POST" action="{{ route('admin.users.update', [$user->id]) }}" class="row g-4">
                        @csrf
                        <div class="col-md-6">
                            <label for="input1" class="form-label">@lang("Full Name")</label>
                            <input type="text" class="form-control" name="full_name" placeholder="First Name"
                                value="{{ $user->full_name }}">
                        </div>
                        <div class="col-md-6">
                            <label for="input2" class="form-label">@lang("Email")</label>
                            <input type="email" class="form-control" name="email" placeholder="Last Name"
                                value="{{ $user->email }}">
                        </div>

                        <div class="col-md-12">
                            <label for="input7" class="form-label">@lang("Role")</label>

                            <select id="input7" class="form-select" name="role">
                                @forelse ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ optional($user->roles->first())->id == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @empty
                                @endforelse
                            </select>

                        </div>


                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4 btn-sm">@lang("Save")</button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="">
                            <h5 class="mb-0 fw-bold">@lang("About")</h5>
                        </div>
                    </div>
                    <div class="full-info">
                        <div class="info-list d-flex flex-column gap-3">
                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">account_circle</span>
                                <p class="mb-0">@lang("Full Name"): {{ $user->full_name }}</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">done</span>
                                <p class="mb-0">@lang("Status"): active</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">code</span>
                                <p class="mb-0">@lang("Role"): {{ $user->role->first()->name ?? '' }}</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">flag</span>
                                <p class="mb-0">@lang("Address"): {{ $user->address }}</p>
                            </div>

                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">send</span>
                                <p class="mb-0">@lang("Email"): {{ $user->email }}</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center gap-3"><span
                                    class="material-icons-outlined">call</span>
                                <p class="mb-0">@lang("Phone") {{ $user->phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
