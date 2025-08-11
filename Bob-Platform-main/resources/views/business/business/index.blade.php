@extends('business.layouts.master')
@section('content')
    <div class="staff-section">
        <!-- Search Bar -->
        <h4>@lang("Business Details")</h4>


        <div class="card-body col-md-12 mt-4 profile-business">
            <form method="POST" action="{{ route('business.business.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mt-4 col-12">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input class="form-control" type="text" name="id" value="{{ $business->id }}" hidden>
                            <label>@lang("Full Name")</label>
                            <input class="form-control" type="text" name="name" required
                                value="{{ $business->name }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Email")</label>
                            <input class="form-control" type="email" name="email" required
                                value="{{ $business->email }}" required>
                        </div>
                    </div>
                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Phone")</label>
                            <input class="form-control" type="number" name="phone" required
                                value="{{ $business->phone }}" required>
                        </div>
                    </div>
                    <div class="col-md-12 mt-4">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Address")</label>
                            <input class="form-control" type="text" name="location" required
                                value="{{ $business->location }}" required>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="form-group text-end mb-0">
                                <button type="submit" class="btn btn-primary">@lang("Save")</button>
                            </div>
                        </div>
                    </div>
            </form>
        </div>


    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const roleSelect = document.getElementById('role');
        const moduleAccordion = document.getElementById('moduleAccordion');


        roleSelect.addEventListener('change', function() {

            if (roleSelect.value) {
                moduleAccordion.hidden = false;
            } else {
                moduleAccordion.hidden = true;

            }
        });

        if (!roleSelect.value) {
            moduleAccordion.hidden = true;
        }
    });
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.select-all').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const moduleName = this.dataset.module;
                const isChecked = this.checked;
                document.querySelectorAll(`input[name^="permissions[${moduleName}."]`).forEach(
                    function(permissionCheckbox) {
                        permissionCheckbox.checked = isChecked;
                    });
            });
        });
    });
</script>
