@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Update Role")</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.roles.update', [$role->id]) }}" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="form-group">

                            <label>@lang("Role Name")</label>
                            <input class="form-control" type="text" name="name" required value="{{ $role->name }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-control-label">@lang("Slug")</label>
                            <input class="form-control" type="text" name="slug" required value="{{ $role->slug }}">
                        </div>
                    </div>
                </div>
                <div class="accordion mt-4" id="moduleAccordion">
                    @foreach ($modules as $moduleName => $permissions)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{ $moduleName }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $moduleName }}" aria-expanded="false"
                                    aria-controls="collapse-{{ $moduleName }}">
                                    {{ ucfirst($moduleName) }} Module ({{ count($permissions) }} Routes)
                                </button>
                            </h2>
                            <div id="collapse-{{ $moduleName }}" class="accordion-collapse collapse"
                                aria-labelledby="heading-{{ $moduleName }}" data-bs-parent="#moduleAccordion">
                                <div class="accordion-body">
                                    <!-- Select All Checkbox -->
                                    <div class="form-group">
                                        <input type="checkbox" class="form-check-input select-all"
                                            data-module="{{ $moduleName }}" id="select-all-{{ $moduleName }}">
                                        <label for="select-all-{{ $moduleName }}">Select all in
                                            {{ ucfirst($moduleName) }}</label>
                                    </div>
                                    <hr>
                                    <!-- Permissions List -->
                                    <ul class="list-group">
                                        @foreach ($permissions as $permission)
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input permission-checkbox"
                                                        name="{{ $permission }}"
                                                        id="permission-{{ $moduleName }}-{{ $permission }}"
                                                        {{ array_key_exists($permission, $role->permissions ?? []) && $role->permissions[$permission] ? 'checked' : '' }}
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

    <x-confirmation-modal></x-confirmation-modal>

    <script>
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
@endsection
