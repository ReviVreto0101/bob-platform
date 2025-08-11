@extends('admin.layouts.master')

@section('content')



@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("New Service")</li>
                </ol>
            </nav>
        </div>

    </div>

    <div class="card col-md-8">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mt-2">
                    <div class="col-md-12 mb-2">
                        <label for="input7" class="form-label">@lang("Service Group")</label>

                        <select id="input7" class="form-select" name="group_id">
                            @forelse ($groups as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->name }}
                                </option>
                            @empty
                            @endforelse
                        </select>

                    </div>
                    <div class="col-md-12">
                        <div class="form-group">

                            <label>@lang("Title")</label>
                            <input class="form-control" type="text" name="name" required value="{{ old('name') }}">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-1 mt-3">
                            <label for="formFile" class="form-label">@lang("Image")</label>
                            <input class="form-control" type="file" id="formFile" accept="image/*" name="image">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-check-label" for="flexSwitchCheckDefault1">@lang("Status")</label>
                        <div class="form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault1"
                                checked name="status">

                        </div>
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




@section('scripts')
    <script>
        $('#statusToggle').on('change', function() {
            this.previousElementSibling.value = this.checked ? 1 : 0;
        });
    </script>
@endsection
