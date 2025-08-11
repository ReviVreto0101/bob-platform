@extends('business.layouts.master')
@section('content')
    <div class="staff-section">
        <!-- Search Bar -->
        <h4>@lang("Edit Staff")</h4>


        <div class="card-body col-md-12 mt-4 profile-business">
            <form method="POST" action="{{ route('business.staff.update', [$user->id]) }}" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2 col-12">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="text" name="business_id" value="{{ $businesId }}" hidden>
                            <input type="text" name="beach_id" value="{{ $beach->id ?? null }}" hidden>
                            <label>@lang("Full Name")</label>
                            <input class="form-control" type="text" name="full_name" required
                                value="{{ $user->full_name }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Email")</label>
                            <input class="form-control" type="email" name="email" required value="{{ $user->email }}"
                                required>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Phone")</label>
                            <input class="form-control" type="number" name="phone" required value="{{ $user->phone }}"
                                required>
                        </div>
                        <div class="col-md-12 mt-2 beach-bars" id="role-container">
                            <label for="beach" class="form-control-label">@lang("Role")</label>
                            <select id="role" class="form-select" name="role" required>
                                <option value="" disabled selected>@lang("Select Role")</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @if ($role->name == $user->businesses->first()->pivot->role) selected @endif>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="accordion mt-4" id="moduleAccordion">
                            <label for="permission" class="form-control-label">@lang("Permission")</label>
                            @foreach ($modules as $moduleName => $permissions)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ $moduleName }}">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $moduleName }}" aria-expanded="true"
                                            aria-controls="collapse-{{ $moduleName }}">
                                            {{ ucfirst($moduleName) }} Module ({{ count($permissions) }} Routes)
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $moduleName }}" class="accordion-collapse collapse show"
                                        aria-labelledby="heading-{{ $moduleName }}" data-bs-parent="#moduleAccordion">
                                        <div class="accordion-body">
                                            <!-- Select All Checkbox -->
                                            <div class="form-group">
                                                <label for="select-all-{{ $moduleName }}">Select all in
                                                    {{ ucfirst($moduleName) }}</label>
                                                <input type="checkbox" class="form-check-input select-all"
                                                    data-module="{{ $moduleName }}" id="select-all-{{ $moduleName }}">

                                            </div>
                                            <hr>
                                            @php
                                                $userPermissions =
                                                    $user->businesses->first()->pivot->permissions ?? '{}';
                                                $permissionsArray = json_decode($userPermissions, true) ?? [];
                                            @endphp
                                            <ul class="list-group">
                                                @foreach ($permissions as $permission)
                                                    <li class="list-group-item">
                                                        <div class="form-check">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox"
                                                                name="{{ $permission }}"
                                                                id="permission-{{ $moduleName }}-{{ $permission }}"
                                                                {{ isset($permissionsArray[$permission]) && $permissionsArray[$permission] ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="permission-{{ $moduleName }}-{{ $permission }}">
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
                const isChecked = this.checked;
                const moduleName = this.dataset.module;

                console.log(`Select All for ${moduleName} is now ${isChecked}`);
                document.querySelectorAll(`input[name^="${moduleName}."]`).forEach(function(
                    permissionCheckbox) {
                    console.log(
                        `Before: Checkbox ${permissionCheckbox.id} is ${permissionCheckbox.checked}`
                    );
                    permissionCheckbox.checked = isChecked;
                    console.log(
                        `After: Checkbox ${permissionCheckbox.id} is ${permissionCheckbox.checked}`
                    );
                });
            });
        });
    });
</script>
