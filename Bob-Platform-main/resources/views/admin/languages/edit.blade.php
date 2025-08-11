@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Language Keywords of") {{ __($lang->name) }}</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">

                <button type="button" data-bs-toggle="modal" data-bs-target="#addModal"
                    class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm"><i class="fa fa-plus"></i> @lang("Add New Key")
                </button>

                {{--  <a class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm" data-bs-toggle="modal"
                    data-bs-target="#createModal"><i class="material-icons-outlined">add</i>@lang("Add New Language")</a>  --}}



            </div>
        </div>
    </div>
    <div id="app">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="col-12">
                        <form action="{{ url()->current() }}" method="GET" class="form-inline">
                            <div class="d-flex justify-content-end mt-4">
                                <input type="text" name="keyword" class="form-control bg--white"
                                    placeholder="@lang('Search by Keyword')" value="{{ request()->get('keyword') }}"
                                    style="width: 300px">
                                <button class="btn btn--primary input-group-text" type="submit"><i
                                        class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive--sm table-responsive">
                            <table class="table table--light tabstyle--two custom-data-table white-space-wrap"
                                id="myTable">
                                <thead>
                                    <tr>
                                        <th>
                                            @lang("Key")
                                        </th>
                                        <th>
                                            {{ __($lang->name) }}
                                        </th>

                                        <th class="w-85">@lang("Action")</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse($paginatedJson as $k => $language)
                                        <tr>
                                            <td class="white-space-wrap">{{ $k }}</td>
                                            <td class="text-left white-space-wrap">{{ $language }}</td>

                                            <td>
                                                <a title="@lang('Edit')" href="javascript:void(0)"
                                                    data-bs-target="#editModal" data-bs-toggle="modal"
                                                    data-title="{{ $k }}" data-key="{{ $k }}"
                                                    data-value="{{ $language }}"
                                                    class="editModal btn btn-sm btn-outline-success ms-1">
                                                    <i class="la la-pencil"></i>
                                                </a>

                                                <button href="javascript:void(0)"
                                                    class="btn btn-sm btn-outline-danger confirmationBtn"
                                                    data-action="{{ route('admin.languages.delete.key', $lang->id) }}"
                                                    data-key-name="key" data-value-name="value"
                                                    data-key-initial="{{ $k }}"
                                                    data-value-initial="{{ $language }}">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-center">{{ __($emptyMessage) }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            {!! $paginatedJson->links() !!}
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="addModalLabel"> @lang("Add New Key")</h4>
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal" aria-label="Close"><i
                                class="las la-times"></i></button>
                    </div>

                    <form action="{{ route('admin.languages.store.key', $lang->id) }}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group mt-2">
                                <label for="key" class="fw-bold">@lang("Key")</label>
                                <input type="text" class="form-control" id="key" name="key"
                                    value="{{ old('key') }}" required>

                            </div>
                            <div class="form-group mt-2">
                                <label for="value" class="fw-bold">@lang("Value")</label>
                                <input type="text" class="form-control" id="value" name="value"
                                    value="{{ old('value') }}" required>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-primary"> @lang("Save")</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>


        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="editModalLabel">@lang("Edit")</h4>
                        <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal"
                            aria-label="Close"><i class="las la-times"></i></button>
                    </div>

                    <form action="{{ route('admin.languages.update.key', $lang->id) }}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group ">
                                <label for="inputName" class="fw-bold form-title"></label>
                                <input type="text" class="form-control" name="value" required>
                            </div>
                            <input type="hidden" name="key">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-success">@lang("Save")</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <x-confirmation-modal></x-confirmation-modal>



        {{-- Import Modal --}}
        <div class="modal fade" id="importModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">@lang("Import Language")</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><i
                                class="las la-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center text--danger">@lang("If you import keywords, Your current keywords will be removed and replaced by imported keyword")</p>
                        <div class="form-group">
                            <select class="form-control select_lang" required>
                                <option value="">@lang("Select One")</option>
                                @foreach ($list_lang as $data)
                                    <option value="{{ $data->id }}"
                                        @if ($data->id == $lang->id) class="d-none" @endif>{{ __($data->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang("Close")</button>
                        <button type="button" class="btn btn--primary import_lang"> @lang("Import Now")</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on('click', '.editModal', function() {
                var modal = $('#editModal');
                modal.find('.form-title').text($(this).data('title'));
                modal.find('input[name=key]').val($(this).data('key'));
                modal.find('input[name=value]').val($(this).data('value'));
            });
        </script>
    @endsection
