@extends('business.layouts.master')
@section('content')
<div class="container">
    <h1>Llogaria ime</h1>
    <p><b>Mirësevjen</b> {{ $user->full_name ?? '' }}, {{ $user->email ?? '' }}</p>
    <!-- Simple HTML Form -->
    @include('business.account.partials.navbar')
    <div class="row">
        <div class="col-md-8">
            <form id="user-info-form" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="name">Emri i plote:</label>
                    <div class="input-group">
                        <input type="text" id="full_name" name="full_name" class="form-control"
                            value="{{ old('name', $user->full_name ?? '') }}" required disabled>
                        <div class="input-group-append">
                            <a href="#" class="btn btn-link change-link" data-id="full_name">Ndrysho</a>
                            <button type="button" class="btn btn-primary save-button" data-id="full_name"
                                style="display: none;">Ruaj</button>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <div class="input-group">
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email', $user->email ?? '') }}" required disabled>
                        <div class="input-group-append">
                            <a href="#" class="btn btn-link change-link" data-id="email">Ndrysho</a>
                            <button type="button" class="btn btn-primary save-button" data-id="email"
                                style="display: none;">Ruaj</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="phone">Nr i telefonit:</label>
                    <div class="input-group">
                        <input type="text" id="phone" name="phone" class="form-control"
                            value="{{ old('phone', $user->phone ?? '') }}" required disabled>
                        <div class="input-group-append">
                            <a href="#" class="btn btn-link change-link" data-id="phone">Ndrysho</a>
                            <button type="button" class="btn btn-primary save-button" data-id="phone"
                                style="display: none;">Ruaj</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="id_card">Karta ID:</label>
                    <div class="input-group">
                        <input type="file" id="id_card" name="id_card" class="form-control" style="display: none;">
                        <div class="input-group-append" id="upload-button-container">
                            <a href="#" class="btn btn-link" id="upload-link">Ngarko</a>
                            <button type="button" class="btn btn-primary save-button" data-id="id_card"
                                style="display: none;">Ruaj</button>
                        </div>
                    </div>
                    <span id="file-name" class="text-muted">
                        @if (isset($user->id_card_path))
                            <a href="{{ asset('storage/' . $user->id_card_path) }}"
                                target="_blank">{{ basename($user->id_card_path) }}</a>
                        @endif
                    </span>
                </div>
                <div class="form-group">
                    <label for="address">Adresa:</label>
                    <div class="input-group">
                        <input type="text" id="address" name="address" class="form-control"
                            value="{{ old('address', $user->address ?? '') }}" required disabled>
                        <div class="input-group-append">
                            <a href="#" class="btn btn-link change-link" data-id="address">Ndrysho</a>
                            <button type="button" class="btn btn-primary save-button" data-id="address"
                                style="display: none;">Ruaj</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.change-link').on('click', function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            $('#' + id).prop('disabled', false);
            $(this).hide();
            $('.save-button[data-id="' + id + '"]').show();
        });

        $('#upload-link').on('click', function(event) {
            event.preventDefault();
            $('#id_card').click();
        });

        $('#id_card').on('change', function() {
            if ($(this).val()) {
                $('#upload-link').hide();
                $('.save-button[data-id="id_card"]').show();
                var fileName = $(this)[0].files[0].name;
                $('#file-name').text(fileName);
            }
        });

        $('.save-button').on('click', function() {
            var id = $(this).data('id');
            var input = $('#' + id);
            var formData = new FormData($('#user-info-form')[0]);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            if (id === 'id_card') {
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
                success: function(response) {
                    if (response.success) {
                        input.prop('disabled', true);
                        if (id !== 'id_card') {
                            $('.save-button[data-id="' + id + '"]').hide();
                            $('.change-link[data-id="' + id + '"]').show();
                        } else {
                            $('.save-button[data-id="id_card"]').hide();
                            $('#upload-link').show();
                        }
                    } else {
                        alert('Failed to update data.');
                    }
                },
                error: function(e) {
                    alert('An error occurred', e);
                }
            });
        });
    });
</script>
