@extends('sites.layouts.master')

@section('title', 'Llogaria Ime')
@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection
@section('content')
<div class="white-background">
    <div class="container beach-bar-page">
        <div class="row">
            <div class="user-profile-info-form">
                <h1>@lang("My account")</h1>
                <p><b>@lang("Welcome")</b> {{ $user->full_name ?? '' }}, {{ $user->email ?? '' }}</p>
                <!-- Simple HTML Form -->
                {{-- @include('user.partials.navbar') --}}
                <h5>@lang("My profile")</h5>
                <form id="user-info-form" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group first-group">
                        <div class="name-and-cancel">
                            <label for="name">@lang("Full Name")</label>
                            <button type="button" class="btn cancel-button" data-id="full_name" style="display: none;">@lang("Cancel")</button>
                        </div>
                        <div class="input-group">
                            <!-- Full Name (Read-only by default) -->
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                value="{{ old('name', $user->full_name ?? '') }}" required disabled>

                            <!-- First Name (Hidden by default) -->
                            <input type="text" id="first_name" name="first_name" class="form-control"
                                style="display: none;" placeholder="@lang('Name')">

                            <!-- Last Name (Hidden by default) -->
                            <input type="text" id="last_name" name="last_name" class="form-control"
                                style="display: none;" placeholder="@lang('Surname')">

                            <!-- Buttons -->
                            <div class="input-group-append">
                                <a href="#" class="btn change-link" data-id="full_name">@lang("Change")</a>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn save-button btn-save" data-id="full_name" style="display: none;">@lang("Save")</button>

                    <hr>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <div class="input-group">
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $user->email ?? '') }}" required disabled>
                            <div class="input-group-append">
                                <a href="#" class="btn change-link" data-id="email">@lang("Change")</a>
                                <button type="button" class="btn save-button" data-id="email"
                                    style="display: none;">@lang("Save")</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="phone">@lang("Phone number")</label>
                        <div class="input-group">
                            <input type="text" id="phone" name="phone" class="form-control"
                                value="{{ old('phone', $user->phone ?? '') }}" required disabled>
                            <div class="input-group-append">
                                <a href="#" class="btn change-link" data-id="phone">@lang("Change")</a>
                                <button type="button" class="btn save-button" data-id="phone"
                                    style="display: none;">@lang("Save")</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="id_card">@lang("ID card"):</label>
                        <div class="input-group">
                            <input type="file" id="id_card" name="id_card" class="form-control" style="display: none;">
                            
                            <div class="input-group-append" id="upload-button-container">
                                <button href="#" class="btn" id="upload-link">@lang("Upload")</button>
                                <button type="button" class="btn save-button" data-id="id_card"
                                style="display: none;">@lang("Save")</button>
                            </div>
                        </div>

                        <span id="file-name" class="text-muted" class="form-control" placeholder="Choose file..." readonly>
                            @if (isset($user->id_card_path))
                                <a href="{{ asset('storage/' . $user->id_card_path) }}"
                                    target="_blank">{{ basename($user->id_card_path) }}</a>
                            @endif
                        </span>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="address">@lang("Address")</label>
                        <div class="input-group">
                            <input type="text" id="address" name="address" class="form-control"
                                value="{{ old('address', $user->address ?? '') }}" required disabled>
                            <div class="input-group-append">
                                <a href="#" class="btn change-link" data-id="address">@lang("Change")</a>
                                <button type="button" class="btn save-button" data-id="address"
                                    style="display: none;">@lang("Save")</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
 $(document).ready(function () {
    // Enable editing of fields
    $('.change-link').on('click', function (event) {
        event.preventDefault();
        var id = $(this).data('id');
        var input = $('#' + id);

        // Special case for splitting full name
        if (id === 'full_name') {
            const fullName = input.val();
            const nameParts = fullName.split(' ');
            const firstName = nameParts[0] || '';
            const lastName = nameParts.slice(1).join(' ') || '';

            // Show first and last name fields
            $('#first_name').val(firstName).show();
            $('#last_name').val(lastName).show();
            input.hide();
        } else {
            input.prop('disabled', false);
        }

        $(this).hide();
        $('.save-button[data-id="' + id + '"]').show();
        $('.cancel-button[data-id="' + id + '"]').show();
    });

    // Upload file handler
    $('#upload-link').on('click', function (event) {
        event.preventDefault();
        $('#id_card').click();
    });

    // File input change handler
    $('#id_card').on('change', function () {
        if ($(this).val()) {
            $('#upload-link').hide();
            $('.save-button[data-id="id_card"]').show();
            var fileName = $(this)[0].files[0].name;
            $('#file-name').text(fileName);

        }
    });

    // Cancel changes
    $('.cancel-button').on('click', function () {
        var id = $(this).data('id');
        var input = $('#' + id);

        // Special case for full name
        if (id === 'full_name') {
            $('#first_name, #last_name').hide();
            input.show();
        } else {
            input.prop('disabled', true);
        }

        $(this).hide();
        $('.save-button[data-id="' + id + '"]').hide();
        $('.change-link[data-id="' + id + '"]').show();
    });

    // Save changes
    $('.save-button').on('click', function () {
        var id = $(this).data('id');
        console.log(id);
        var input = $('#' + id);
        var formData = new FormData($('#user-info-form')[0]);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        // Special case for full name
        if (id === 'full_name') {
            const firstName = $('#first_name').val();
            const lastName = $('#last_name').val();
            const fullName = `${firstName} ${lastName}`.trim();
            formData.append('full_name', fullName);
            input.val(fullName); // Update the full name field
        } else if (id === 'id_card') {
            console.log('file', )
            formData.append('id_card', input[0].files[0]);
        } else {
            formData.append(id, input.val());
        }

        $.ajax({
            url: "{{ route('user.update') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    if (id === 'full_name') {
                        $('#first_name, #last_name').hide();
                        input.show();
                    }
                    input.prop('disabled', true);
                    $('.save-button[data-id="' + id + '"]').hide();
                    $('.cancel-button[data-id="' + id + '"]').hide();
                    $('.change-link[data-id="' + id + '"]').show();
                } else {
                    alert('Failed to update data.');
                }
            },
            error: function (e) {
                alert('An error occurred', e);
            }
        });
    });
});
</script>
