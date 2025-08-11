@extends('sites.layouts.master')

@section('title', 'Business Form')
@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection

@section('content')

<section class="business-apply">
    <form method="POST" action="{{ route('sites.add.business.application') }}"
        class="needs-validation business-apply-form" novalidate>
        @csrf
        <div class="business-top-section">
            <h4>@lang("Fill out the form to help us get to know you better")</h4>
            <p>@lang("We will contact you to create the customized solution for you!")</p>
        </div>
        <input type="text" hidden name="type" value="form">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="first_name" class="form-label">@lang("First Name"):</label>
                <input type="text" placeholder="@lang('Your Name')" class="form-control" name="first_name"
                    id="first_name" required value="{{ old('first_name') }}">

            </div>

            <div class="col-md-6">
                <label for="last_name" class="form-label">@lang("Last Name"):</label>
                <input type="text" placeholder="@lang('Your last name')" class="form-control" name="last_name"
                    id="last_name" required value="{{ old('last_name') }}">

            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">@lang("Email"):</label>
            <input type="email" class="form-control" placeholder="@lang('Email')" name="email" id="email" required
                value="{{ old('email') }}">

        </div>
        <div class="form-group form-phone-bottom
                        mb-3">
            <label class="form-label" for="phone">@lang("Phone")</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text"><img src="/assets/images/al-prefix.png" />&nbsp; +355</div>
                </div>
                <input type="number" class="form-control" id="phone" name="phone" placeholder="06xxxxxxxxxx" required
                    value="{{ old('phone') }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="business_name" class="form-label">@lang("Business name"):</label>
            <input type="text" class="form-control" placeholder="@lang('Enter the name of the business')"
                name="business_name" id="business_name" required value="{{ old('business_name') }}">

        </div>

        <div class="mb-3">
            <label for="business_location" class="form-label">@lang("Business location:"):</label>
            <input type="text" class="form-control" placeholder="@lang('Set the location')" name="business_location"
                id="business_location" required value="{{ old('business_location') }}">

        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="terms" id="terms" required>
            <label for="terms" class="form-check-label">@lang("I accept the Terms and Conditions from BOB")</label>

        </div>

        <button type="submit" class="btn btn-primary">@lang("Send")</button>
    </form>
</section>
@endsection