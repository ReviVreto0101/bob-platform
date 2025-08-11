@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Manage Services and Groups")</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('admin.services.create') }}" type="button"
                    class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm"><i
                        class="material-icons-outlined">add</i>@lang("Add New Service")</a>

            </div>
            <div class="btn-group">

                <a class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm" data-bs-toggle="modal"
                    data-bs-target="#createModal"><i class="material-icons-outlined">add</i>@lang("Add New Service Group")</a>
            </div>


        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs" id="serviceCategoryTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="services-tab" data-bs-toggle="tab" data-bs-target="#services"
                        type="button" role="tab" aria-controls="services"
                        aria-selected="true">@lang("Services")</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories"
                        type="button" role="tab" aria-controls="categories"
                        aria-selected="false">@lang("Service Groups")</button>
                </li>
            </ul>
            <div class="tab-content mt-4" id="serviceCategoryTabContent">
                <!-- Services Table -->
                <div class="tab-pane fade show active" id="services" role="tabpanel" aria-labelledby="services-tab">
                    <div class="table-responsive">
                        <table id="tableServices" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>@lang("Name")</th>
                                    <th>@lang("Group")</th>
                                    <th>@lang("Image")</th>
                                    <th>@lang("Status")</th>
                                    <th>@lang("Action")</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($services as $service)
                                    <tr>
                                        <td>{{ $service->name }}</td>
                                        <td>{{ $service->group->name ?? null }}</td>
                                        <td><img src="{{ route('sites.images.show', ['folder' => 'services', 'filename' => $service->image]) }}" alt="{{ $service->name }}" style="width:50px">
                                        </td>
                                        <td>{!! $service->statusBadge() !!}</td>
                                        <td>
                                            <a href="{{ route('admin.services.edit', $service->id) }}"
                                                class="btn btn-sm btn-outline-success">
                                                <i class="las la-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger confirmationBtn"
                                                data-action="{{ route('admin.services.destroy', $service->id) }}">
                                                <i class="las la-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __('No services available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Categories Table -->
                <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                    <div class="table-responsive">
                        <table id="tableCategories" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>@lang("Name")</th>
                                    <th>@lang("Action")</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($groups as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>

                                        <td>{!! $category->statusBadge() !!}</td>
                                        <td>


                                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-success ms-1 editBtn"
                                                data-url="{{ route('admin.services.updateGroup', $category->id) }}"
                                                data-lang="{{ json_encode($category->only('name')) }}"
                                                data-status={{ $category->status }}>
                                                <i class="la la-pen"></i>
                                            </a>

                                            <button class="btn btn-sm btn-outline-danger confirmationBtn"
                                                data-action="{{ route('admin.services.destroyGroup', $category->id) }}">
                                                <i class="las la-trash"></i>
                                            </button>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">
                                            {{ __('No categories available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="createModalLabel"> @lang("Add New Service Group")</h4>
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="las la-times"></i></button>
                </div>
                <form class="form-horizontal" method="post" action="{{ route('admin.services.addGroup') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row form-group mt-2">
                            <label>@lang("Name")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                    required>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <label class="form-check-label" for="flexSwitchCheckDefault1">Status</label>
                            <div class="form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    id="flexSwitchCheckDefault1" checked name="status">

                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-outline-primary" id="btn-save"
                            value="add">@lang("Save")</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="editModalLabel">@lang("Edit Service Group")</h4>
                    <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal" aria-label="Close"><i
                            class="las la-times"></i></button>
                </div>
                <form method="post">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group mt-2">
                            <label>@lang("Name")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-check-label" for="flexSwitchCheckDefault1">Status</label>
                            <div class="form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="editToogle"
                                    name="status">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-outline-success" id="btn-save"
                            value="add">@lang("Save")</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal></x-confirmation-modal>
    <script>
        $(document).ready(function() {
            $('#tableServices').DataTable();
            $('#tableCategories').DataTable();
        });

        $('.editBtn').on('click', function() {
            var modal = $('#editModal');
            var url = $(this).data('url');
            var lang = $(this).data('lang');
            var code = $(this).data('code');

            var status = $(this).data('status');


            if (status === 1) {
                $('#editToogle').prop('checked', true);
            } else {
                $('#editToogle').prop('checked', false);
            }
            modal.find('form').attr('action', url);
            modal.find('input[name=name]').val(lang.name);
            modal.find('input[name=code]').val(lang.code);

            modal.find('select[name=text_align]').val(lang.text_align);
            if (lang.is_default == 1) {
                modal.find('.modal-body #setDefault').val(1);
            } else {
                modal.find('.modal-body #setDefault').val(0);
            }

            if (lang.status == 1) {
                modal.find('.modal-body #setStatus').val(1);
            } else {
                modal.find('.modal-body #setStatus').val(0);
            }
            modal.modal('show');
        });
    </script>
@endsection
