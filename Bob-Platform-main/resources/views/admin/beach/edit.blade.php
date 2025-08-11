@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('Edit Beach')</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card col-md-8">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.beaches.update', $beach->id) }}" enctype="multipart/form-data">
                @csrf

                <div class="row mt-2">



                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="mb-1">@lang('Beach Name')</label>
                            <input class="form-control" type="text" name="name" value="{{ $beach->name }}">
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="mb-1">@lang('Beach Location')</label>
                            <input class="form-control" type="text" name="location" value="{{ $beach->location }}">
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="mb-1">@lang('Beach Address')</label>
                            <input class="form-control" type="text" name="address" value="{{ $beach->address }}">
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label class="mb-1">@lang('Commision Rate')</label>
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" name="commission" required
                                value="{{ $beach->commision->commission ?? 0 }}">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label class="mb-1">@lang('Invoice Interval Days')</label>
                            <input class="form-control" type="number" name="interval"
                                value="{{ $beach->invoiceInterval->interval_days ?? 0 }}">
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
