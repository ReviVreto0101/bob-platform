@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang('All Beaches')</li>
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

                            <th>@lang('Beach Name')</th>
                            <th>@lang('Location')</th>
                            <th>@lang('Number of Umbrella')</th>
                            <th>@lang('Commission')</th>
                            <th>@lang('Invoice Interval Days')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($beaches as $item)
                            <tr>

                                <td>{{ $item->name }}</td>
                                <td>{{ $item->location }}</td>
                                <td>{{ $item->umbrella_number }}</td>
                                <td>{{ intval($item->commision->commission ?? 0) }} <span class="badge badge--success">%
                                        <spam>
                                </td>
                                <td>{{ $item->invoiceInterval->interval_days ?? 0 }}</td>
                                <td>
                                    <a href="{{ route('admin.beaches.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="las la-edit"></i>
                                    </a>

                                    <button href="javascript:void(0)" class="btn btn-sm btn-outline-danger confirmationBtn"
                                        data-action="{{ route('admin.beaches.destroy', $item->id) }}">
                                        <i class="las la-trash"></i>
                                    </button>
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
