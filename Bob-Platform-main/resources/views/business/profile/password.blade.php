@extends('business.layouts.master')

@section('content')
    <div class="staff-section">
        <!-- Search Bar -->
        <h4>@lang("Change Password")</h4>

        <div class="card-body col-md-12 mt-4">
            <form method="POST" action="{{ route('business.profile.password.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="col-md-12 mt-2">
                    <div class="form-group">
                        <label class="form-control-label">@lang("New Password")</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                </div>

                <div class="col-md-12 mt-2">
                    <div class="form-group">
                        <label class="form-control-label">@lang("Confirm Password")</label>
                        <input class="form-control" type="password" name="password_confirmation" required>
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
