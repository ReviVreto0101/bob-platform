@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('All Invoices')</li>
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
                            <th>@lang('Invoice Number')</th>
                            <th>@lang('Total Reservation')</th>
                            <th>@lang('Total Price')</th>
                            <th>@lang('Commission Price')</th>
                            <th>@lang('Created at')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Actions')</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $item)
                            <tr>
                                <td>{{ $item->beach->name ?? 'Null' }}</td>
                                <td>{{ $item->invoice_number }}</td>
                                <td>{{ $item->reservation_count }}</td>
                                <td>{{ $item->total_price }}</td>
                                <td>{{ $item->commission_price }}</td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>@php echo $item->statusBadge() @endphp</td>

                                <td>
                                    <a href="{{ route('admin.invoices.invoice', $item->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="las  la-file-pdf"></i>
                                    </a>
                                    <a href="{{ route('admin.invoices.show', $item->id) }}"
                                        class="btn btn-sm btn-outline-success"> <i class="las la-eye"></i></a>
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
