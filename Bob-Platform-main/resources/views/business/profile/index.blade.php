@extends('business.layouts.master')

@section('content')
    <div class="staff-section">
        <!-- Search Bar -->
        <h4>@lang("My Account")</h4>

        <div class="card-body col-md-12 mt-4 profile-business">
            <form method="POST" action="{{ route('business.profile.update', [$user->id]) }}" enctype="multipart/form-data"
                id="changePasswordForm">
                @csrf

                <div class="row mt-2 col-12">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>@lang("Full Name")</label>
                            <input class="form-control" type="text" name="full_name" required
                                value="{{ $user->full_name }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Email")</label>
                            <input class="form-control" type="email" name="email" required value="{{ $user->email }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Phone")</label>
                            <input class="form-control" type="number" name="phone" required value="{{ $user->phone }}">
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Address")</label>
                            <input class="form-control" type="text" name="address" required value="{{ $user->address }}">
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="form-group text-end mb-0">
                                <button type="submit" class="btn btn-primary">@lang("Save")</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
