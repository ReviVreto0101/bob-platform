@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('Rezervation Details')</li>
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
                            <h5 class="mb-0 fw-bold">@lang('Rezervation')</h5>
                        </div>

                    </div>


                    @csrf
                    <div class="col-md-12">
                        <label for="input1" class="form-label">@lang('Beach Name')</label>
                        <input type="text" class="form-control" name="full_name" placeholder="First Name"
                            value="{{ $reservation->beach->name }}" disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Location')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ $reservation->beach->location }}" disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Customer Email')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ $reservation->name }} {{ $reservation->lastname }}" disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Customer Name')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ $reservation->email }}" disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Rezervation Date')</label>
                        <input type="email" class="form-control" name="email" placeholder="Last Name"
                            value="{{ $reservation->created_at->format('d-m-Y') }}" disabled>
                    </div>
                    <hr>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Price')</label>
                        <input type="text" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($reservation->total_price, 2) }} {{ config('app.currency_code') }}"
                            disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Commission Rate')</label>
                        <input type="text" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($reservation->commission_rate, 1) }} " disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="input2" class="form-label">@lang('Commission Price')</label>
                        <input type="text" class="form-control" name="email" placeholder="Last Name"
                            value="{{ number_format($reservation->commission_price, 2) }} {{ config('app.currency_code') }}"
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
                            <h5 class="mb-2 fw-bold">@lang('Umbrellas')</h5>

                        </div>

                    </div>
                    @foreach ($umbrellaReservations as $umbrella)
                        <div class="full-info">
                            <div class="info-list d-flex flex-column gap-3">
                                <div class="info-list-item d-flex align-items-center gap-3"><span
                                        class="fa fas-trash"></span>
                                    <p class="mb-0">@lang('Umbrella Number'): {{ $umbrella['umbrella_number'] }}</p>
                                </div>
                                <div class="info-list-item d-flex align-items-center gap-3"><span
                                        class="fa fas-trash"></span>
                                    <p class="mb-0">@lang('Date'):
                                        {{ \Carbon\Carbon::parse($umbrella['start_date'])->format('d-m-Y') }} |
                                        {{ \Carbon\Carbon::parse($umbrella['end_date'])->format('d-m-Y') }}
                                    </p>

                                </div>
                                <div class="info-list-item d-flex align-items-center gap-3"><span
                                        class="fa fas-trash"></span>
                                    <p class="mb-0">@lang('Rezervation Days'): {{ $umbrella['days_reserved'] }}
                                    </p>
                                </div>
                                <div class="info-list-item d-flex align-items-center gap-3"><span
                                        class="fa fas-trash"></span>
                                    <p class="mb-0">@lang('Price'): {{ $umbrella['umbrella_price'] }}
                                        {{ config('app.currency_code') }}
                                    </p>
                                </div>



                            </div>
                        </div>
                        <hr>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
