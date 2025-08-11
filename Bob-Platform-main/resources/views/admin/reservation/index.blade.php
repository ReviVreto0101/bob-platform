@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('All Reservations')</li>
                </ol>
            </nav>
        </div>

    </div>


    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableUsers" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>@lang('Beach')</th>
                            <th>@lang('Location')</th>

                            <th>@lang('Costumer')</th>
                            <th>@lang('Phone')</th>
                            <th>@lang('Email')</th>
                            <th>@lang('Price')</th>
                            <th>@lang('Commission')</th>
                            <th>@lang('Commission Price')</th>
                            <th>@lang('Method')</th>
                            <th>@lang('Action')</th>


                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $item)
                            <tr>
                                <td>{{ $item->beach->name }}</td>
                                <td>{{ $item->beach->location }}</td>

                                <td>{{ $item->name }} {{ $item->lastname }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->email }}</td>
                                <td><span class="badge badge--dark">{{ number_format($item->total_price, 2) }}
                                        {{ config('app.currency_code') }} </span></td>
                                <td><span
                                        class="badge badge--dark">{{ number_format($item->commission_rate, 1) }}
                                        %</span>
                                </td>
                                <td><span
                                        class="badge badge--dark">{{ number_format($item->commission_price, 2) }}
                                        {{ config('app.currency_code') }} </span>
                                </td>
                                <td>{!! $item->cash_pay == '1'
                                    ? '<span class="badge badge--dark">Cash</span>'
                                    : '<span class="badge badge--primary ">Card</span>' !!}</td>


                                <td>
                                    <a href="{{ route('admin.reservations.view', $item->id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="las la-eye"></i>
                                    </a>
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
    <x-confirmation-modal></x-confirmation-modal>
    <script>
        $(document).ready(function() {
            $('#tableUsers').DataTable();
        });
    </script>
@endsection
