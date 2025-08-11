@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("All Businesses")</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('admin.businesses.create') }}" type="button"
                    class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm"><i
                        class="material-icons-outlined">add</i>@lang("Add New Business")</a>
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
                            <th>@lang("Email")</th>
                            <th>@lang("Phone")</th>
                            <th>@lang("Location")</th>
                            <th>@lang("Status")</th>
                            <th>@lang("Action")</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($businesses as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->location }}</td>

                                <td>@php echo $item->statusBadge(); @endphp</td>

                                <td>
                                    <a href="{{ route('admin.businesses.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="las la-edit"></i>
                                    </a>

                                    <button href="javascript:void(0)" class="btn btn-sm btn-outline-danger confirmationBtn"
                                        data-action="{{ route('admin.businesses.destroy', $item->id) }}">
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
