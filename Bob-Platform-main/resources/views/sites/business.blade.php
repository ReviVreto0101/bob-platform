@extends('sites.layouts.master')

@section('title', 'Listo Biznesin tuaj')
@section('navbar')
    @include('sites.partials.nav_theme_2')


@endsection
@section('content')
    <section class="list-youre-business container-fluid">
        <div class="banner-background-business row">
            <div class="col-sm-6">
                <div class="contact-business-page">
                    <h1><span>@lang("No.1 software")</span> @lang("for")<br> @lang("managing beach")<br> @lang('umbrellas in') <span> @lang("Albania")</span></h1>
                    <div>
                        <button type="button" class="btn call-you-business" data-toggle="modal" data-target="#callbackModal">
                            <img src="/assets/images/phone-icon.png" />@lang('We will call you')
                        </button>
                        <a href="{{ route('sites.business.application') }}" class="primary btn apply-online-business">@lang("Apply Online")</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 image-right-business">
                <img src="/assets/images/listo-biznesin-banner.png" />
            </div>
        </div>

        <div class="modal fade" id="callbackModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div id="alert-container"></div>
                        <form id="callbackForm">
                            <div class="text-center">
                                <img src="/assets/images/modal-contact.png" />
                                <h4 class="modal-title">@lang("We will call you shortly, please wait")</h4>
                            </div>
                            @csrf
                            <div class="row contact-fields-top">
                                <input type="text" hidden name="type" value="phone">
                                <div class="form-group col-md-6">
                                    <label for="first_name">@lang("First Name")</label>
                                    <input type="text" class="form-control" id="first_name"
                                        placeholder="@lang('Your first name')" name="first_name" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="last_name">@lang("Last Name")</label>
                                    <input type="text" class="form-control" id="last_name"
                                        placeholder="@lang('Your last name')" name="last_name" required>
                                </div>
                            </div>
                            <div class="form-group form-phone-bottom">
                                <label for="phone">@lang("Phone Number")</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><img src="/assets/images/al-prefix.png" />&nbsp; +355
                                        </div>
                                    </div>
                                    <input type="number" class="form-control" name="phone" id="phone"
                                        placeholder="@lang('Phone number')" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">@lang("Send")</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        </div>
        <script>
            $(document).ready(function() {
                $('#callbackForm').on('submit', function(event) {
                    event.preventDefault();
                    $.ajax({
                        url: "{{ route('sites.add.business.application.phone') }}",
                        method: "POST",
                        data: $(this).serialize(),
                        success: function(response) {
                            Swal.fire({
                                toast: true,
                                position: 'top-right',
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 4000
                            });

                            $('#callbackForm')[0].reset();
                            $('#callbackModal').hide();
                            $('.modal-backdrop').remove();
                            $('body').removeClass('modal-open');


                        },
                        error: function(xhr) {
                            var errors = xhr.responseJSON.errors;
                            var errorMessage = '<div class="alert alert-danger"><ul>';
                            $.each(errors, function(key, value) {
                                errorMessage += '<li>' + value + '</li>';
                            });
                            errorMessage += '</ul></div>';
                            $('#alert-container').html(errorMessage);
                        }
                    });
                });
            });
        </script>
    </section>
@endsection
