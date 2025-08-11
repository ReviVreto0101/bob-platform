@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("All Languages")</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">

                <a class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm" data-bs-toggle="modal"
                    data-bs-target="#createModal"><i class="material-icons-outlined">add</i>@lang("Add New Language")</a>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableUsers" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>@lang("Name")</th>
                            <th>@lang("Code")</th>
                            <th>@lang("Default")</th>
                            <th>@lang("Status")</th>
                            <th>@lang("Action")</th>


                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($languages as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->code }}</td>
                                <td>@php echo $item->statusBadge($item->is_default,"default"); @endphp</td>


                                <td>@php echo $item->statusBadge($item->status,'status'); @endphp</td>
                                <td>

                                    <a href="{{ route('admin.languages.key', $item->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="las la-language"></i>
                                    </a>

                                    <a href="javascript:void(0)" class="btn btn-sm btn-outline-success ms-1 editBtn"
                                        data-url="{{ route('admin.languages.update', $item->id) }}"
                                        data-lang="{{ json_encode($item->only('name', 'code', 'text_align', 'is_default', 'status')) }}">
                                        <i class="la la-pen"></i>
                                    </a>

                                    @if ($item->code != 'al' && $item->code != 'en')
                                        <button href="javascript:void(0)"
                                            class="btn btn-sm btn-outline-danger confirmationBtn"
                                            data-action="{{ route('admin.languages.remove', $item->id) }}">
                                            <i class="las la-trash"></i>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="createModalLabel"> @lang("Add New Language")</h4>
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal" aria-label="Close"><i
                            class="las la-times"></i></button>
                </div>
                <form class="form-horizontal" method="post" action="{{ route('admin.languages.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row form-group mt-2">
                            <label>@lang("Language Name")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                    required>
                            </div>
                        </div>

                        <div class="row form-group mt-2">
                            <label>@lang("Language Code")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('code') }}" name="code"
                                    required>
                            </div>
                        </div>

                        <div class="row form-group mt-2">
                            <label>@lang("Default Language")</label>
                            <div class="col-sm-12">
                                <select name="is_default" id="setDefault" class="form-control">
                                    <option value="1">@lang("Default")</option>
                                    <option value="0">@lang("Not Default")</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group mt-2">
                            <label>@lang("Status")</label>
                            <div class="col-sm-12">
                                <select name="status" id="setDefault" class="form-control">
                                    <option value="1">@lang("Active")</option>
                                    <option value="0">@lang("Inactive")</option>
                                </select>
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
                    <h4 class="modal-title" id="editModalLabel">@lang("Edit Language")</h4>
                    <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal" aria-label="Close"><i
                            class="las la-times"></i></button>
                </div>
                <form method="post">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group mt-2">
                            <label>@lang("Language Name")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                    required>
                            </div>
                        </div>

                        <div class="form-group mt-2">
                            <label>@lang("Language Name")</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" value="{{ old('code') }}" name="code"
                                    required>
                            </div>
                        </div>
                        <div class="form-group mt-2">
                            <label>@lang("Default Language")</label>
                            <div class="col-sm-12">
                                <select name="is_default" id="setDefault" class="form-control">
                                    <option value="1">@lang("Default")</option>
                                    <option value="0">@lang("Not Default")</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group mt-2">
                            <label>@lang("Status")</label>
                            <div class="col-sm-12">
                                <select name="status" id="setStatus" class="form-control">
                                    <option value="1">@lang("Active")</option>
                                    <option value="0">@lang("Inactive")</option>
                                </select>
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
            $('#tableUsers').DataTable();
        });

        $('.editBtn').on('click', function() {
            var modal = $('#editModal');
            var url = $(this).data('url');
            var lang = $(this).data('lang');
            var code = $(this).data('code');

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
