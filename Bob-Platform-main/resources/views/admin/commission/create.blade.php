@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('New Commission')</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card col-md-8">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.commissions.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mt-2">

                    <div class="col-md-12 mt-2">
                        <label for="input7" class="form-control-label mb-1">@lang('Beach')</label>

                        <select id="input7" class="form-select mb-1" name="beach_id">
                            <option>Select Beach</option>
                            @forelse ($beaches as $beach)
                                <option value="{{ $beach->id }}" data-business-name="{{ $beach->business->name ?? '' }}">
                                    {{ $beach->name }}
                                </option>
                            @empty
                                <option disabled>@lang('No Beaches Available')</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="col-md-12 mt-2" hidden>
                        <div class="form-group">
                            <label class="mb-1">@lang('Business Name')</label>
                            <input class="form-control" type="text" name="business_name"
                                value="{{ old('business_name') }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label class="mb-1">@lang('Commission')</label>
                        <div class="input-group mb-3">

                            <input type="number" class="form-control" name="commission" required
                                value="{{ old('commission') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>




                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="form-group text-end mb-0">
                            <button type="submit" class="btn btn-primary">@lang('Save')</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('input7').addEventListener('change', function() {

            const selectedOption = this.options[this.selectedIndex];

            const businessName = selectedOption.getAttribute('data-business-name');
            const businessNameInput = document.querySelector('input[name="business_name"]');


            if (businessName) {
                businessNameInput.value = businessName;
                businessNameInput.parentElement.parentElement.hidden = false;
            } else {
                businessNameInput.value = '';
                businessNameInput.parentElement.parentElement.hidden = true;
            }
        });
    </script>
@endsection
