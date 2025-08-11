@extends('admin.layouts.master')


@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">


        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Business Application")</li>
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
                            <th>@lang("Name")</th>
                            <th>@lang("Lastname")</th>
                            <th>@lang("Email")</th>
                            <th>@lang("Business Name")</th>
                            <th>@lang("Phone")</th>
                            <th>@lang("Type")</th>
                            <th>@lang("Date")</th>
                            <th>@lang("Action")</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td>{{ $application->first_name }}</td>
                                <td>{{ $application->last_name }}</td>
                                <td>{{ $application->email }}</td>
                                <td>{{ $application->business_name }}</td>
                                <td>{{ $application->phone }}</td>
                                <td>@php echo $application->statusBadge($application->type); @endphp</td>
                             
                                <td>{{ formatDate($application->created_at) }}</td>

                                <td>

                                    <a href="{{ route('admin.applications.edit', $application->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="las la-edit"></i>
                                    </a>

                                    <button href="javascript:void(0)" class="btn btn-sm btn-outline-danger confirmationBtn"
                                        data-action="{{ route('admin.applications.remove', $application->id) }}">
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
