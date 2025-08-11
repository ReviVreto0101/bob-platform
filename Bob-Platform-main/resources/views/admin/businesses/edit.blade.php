@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("Update Business")</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card ">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.businesses.update', [$business->id]) }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="form-group">

                                    <label>@lang("Business Name")</label>
                                    <input class="form-control" type="text" name="business_name" required
                                        value="{{ $business->name }}">
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label class="form-control-label">@lang("Email")</label>
                                    <input class="form-control" type="text" name="email" required
                                        value="{{ $business->email }}">
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label class="form-control-label">@lang("Phone")</label>
                                    <input class="form-control" type="text" name="phone" required
                                        value="{{ $business->phone }}">
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="form-group">
                                    <label class="form-control-label">@lang("Location")</label>
                                    <input class="form-control" type="text" name="location" required
                                        value="{{ $business->location }}">
                                </div>
                            </div>


                            {{--  <div class="col-md-12 mt-2">
                        <label for="input7" class="form-control-label">@lang("Business User")</label>

                        <select id="input7" class="form-select" name="user_id">
                            @forelse ($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->full_name }} | {{ $user->email }}
                                </option>
                            @empty
                            @endforelse
                        </select>
                    </div>  --}}

                            <div class="col-md-12 mt-2">
                                <label for="input7" class="form-control-label">@lang("Status")</label>
                                <select id="input7" class="form-select" name="status">
                                    <option value="0" {{ $business->status == 0 ? 'selected' : '' }}>
                                        @lang("Deactive")
                                    </option>
                                    <option value="1" {{ $business->status == 1 ? 'selected' : '' }}>
                                        @lang("Active")
                                    </option>
                                </select>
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
        </div>
    </div>
@endsection
