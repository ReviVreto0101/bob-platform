@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('Invoice Details')</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-6">
            <div class="card rounded-4 border-4  border-gradient-1">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="">
                            <h5 class="mb-0 fw-bold">@lang('Invoice')</h5>
                        </div>

                    </div>
                    <hr>
                    @csrf
                    <div class="col-md-12 mt-4">
                        <label for="input1" class="form-label">@lang('Invoice Number')</label>
                        <input type="text" class="form-control" name="full_name" placeholder="First Name"
                            value="{{ $invoice->invoice_number }}" disabled>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="input2" class="form-label">@lang('Total Reservation Number')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ $invoice->reservation_count }}" disabled>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="input2" class="form-label">@lang('Total Reservation Price')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($invoice->total_price, 2) }} {{ config('app.currency_code') }}"
                            disabled>
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="input2" class="form-label">@lang('Commission')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($invoice->commission_rate, 1) }} %" disabled>
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="input2" class="form-label">@lang('Commission Price')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($invoice->commission_price, 2) }} {{ config('app.currency_code') }}"
                            disabled>
                    </div>

                   
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="">
                            <h5 class="mb-0 fw-bold">@lang('Beach')</h5>
                        </div>

                    </div>
                    <hr>

                    <div class="full-info mt-4">
                        <div class="info-list d-flex flex-column">
                            <div class="info-list-item d-flex align-items-center"><span class="fa fas-trash"></span>
                                <p class="mb-0"><strong>@lang('Beach Name'):</strong> {{ $invoice->beach->name }}</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center mt-3"><span class="fa fas-trash"></span>
                                <p class="mb-0"><strong>@lang('Beach Location'):</strong> {{ $invoice->beach->location }}</p>
                            </div>
                            <div class="info-list-item d-flex align-items-center mt-3"><span class="fa fas-trash"></span>
                                <p class="mb-0"><strong>@lang('Beach Address'):</strong> {{ $invoice->beach->address }}</p>
                            </div>






                        </div>
                    </div>
                    <hr>

                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableUsers" class="table table-striped table-bordered" style="width:100%">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="">
                                <h5 class="mb-0 fw-bold">@lang('Reservations')</h5>
                            </div>

                        </div>
                        <thead>
                            <tr>
                                <th>@lang('Reservation Number')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Action')</th>

                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($invoice->reservations as $item)
                                <tr>
                                    <td><span class="badge badge--success">{{ $item->reservation_number }}<span< /td>
                                    <td><span class="badge badge--dark">{{ number_format($item->total_price, 2) }}
                                            {{ config('app.currency_code') }}</span></td>
                                    <td><a href="{{ route('admin.reservations.view', $item->id) }}"
                                            class="btn btn-sm btn-outline-success"> <i class="las la-eye"></i></a></td>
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


    </div>
@endsection
