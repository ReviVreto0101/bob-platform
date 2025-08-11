@extends('business.layouts.master')
@section('content')
    <div class="staff-section">
        <!-- Search Bar -->
        <h4>@lang("Add New Staff")</h4>

        <div class="card-body col-md-12 mt-4 profile-business">
            <form method="POST" action="{{ route('business.staff.create') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2 col-12">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="text" name="business_id" value="{{ $businesId }}" hidden>
                            <input type="text" name="beach_id" value="{{ $beach->id ?? null }}" hidden>
                            <label>@lang("Full Name")</label>
                            <input class="form-control" type="text" name="full_name" required
                                value="{{ old('full_name') }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Email")</label>
                            <input class="form-control" type="email" name="email" required value="{{ old('email') }}"
                                required>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Phone")</label>
                            <input class="form-control" type="number" name="phone" required value="{{ old('email') }}"
                                required>
                        </div>  
                    </div>
                        <div class="col-md-12 mt-2 beach-bars" id="role-container">
                            <label for="beach" class="mb-2 form-control-label">@lang("Role")</label>
                            <select id="role" class="form-select" name="role" required>
                                <option value="" disabled selected>@lang("Select Role")</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="accordion mt-2 col-md-6" id="moduleAccordion" hidden>
                            <label for="beach" class="form-control-label mb-1">@lang("Permission")</label>
                            @foreach ($modules as $moduleName => $permissions)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ $moduleName }}">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $moduleName }}"
                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                            aria-controls="collapse-{{ $moduleName }}">
                                            {{ ucfirst($moduleName) }} Module ({{ count($permissions) }} Routes)
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $moduleName }}"
                                        class="accordion-collapse collapse col-md-12 {{ $loop->first ? 'show' : '' }}"
                                        aria-labelledby="heading-{{ $moduleName }}" data-bs-parent="#moduleAccordion">
                                        <div class="accordion-body col-md-12">
                                            <!-- Select All Checkbox -->
                                            <div class="form-group">
                                                <label for="select-all-{{ $moduleName }}">@lang("Select all in")                                                   {{ ucfirst($moduleName) }}</label>
                                                <input type="checkbox" class="form-check-input select-all"
                                                    data-module="{{ $moduleName }}" id="select-all-{{ $moduleName }}">

                                            </div>
                                            <hr>

                                            <!-- List of Permissions (Routes) -->
                                            <ul class="list-group">
                                                @foreach ($permissions as $permission)
                                                    <li class="list-group-item">
                                                        <div class="form-check">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox"
                                                                name="permissions[{{ $permission }}]"
                                                                id="permission-{{ $permission }}"
                                                                {{ array_key_exists($permission, $role->permissions ?? []) && $role->permissions[$permission] == true ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="permission-{{ $permission }}">
                                                                {{ ucwords(str_replace('.', ' ', $permission)) }}
                                                            </label>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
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
