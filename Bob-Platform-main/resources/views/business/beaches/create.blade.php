@extends('business.layouts.master')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@section('content')
    <style>
        .main-content {
            background: none;
        }

        #map {
            height: 500px;
            width: 480px
                /* Set the map height */
        }
    </style>

    <div id="form-container">
        <!-- Step 1 -->

        <section class="section-create-beach" id="step1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="beach-wrapper">
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div class="create-beach-profile">
                                        <h3 class="create-beach-heading heading mb-3">@lang('Create Beach')</h3>
                                        <p class="create-beach-text">@lang('Choose type of the beach that is in your business')</p>
                                    </div>
                                </div>

                                <div class="col-md-6 col-12">
                                    <div class="create-beach-form">
                                        <div class="form-step">
                                            <form id="beach-step1">
                                                @csrf
                                                <input type="hidden" name="step" value="1">
                                                <div class="create-beach-name form-group">
                                                    <label for="name" class="d-block"> @lang('Name')</label>
                                                    <input type="text" id="name" name="name"
                                                        class="form-control">
                                                </div>
                                                <div class="create-beach-typies d-flex ">
                                                    @foreach ($types as $value => $label)
                                                        <div class="create-beach-type form-check">
                                                            <label for="{{ $value }}">
                                                                <img src="{{ $imageMap[$value] ?? asset('assets/images/default.png') }}"
                                                                    alt="{{ $label }}" class="radio-image mw-100">
                                                                <div class="d-flex align-items-center">
                                                                    <input class="form-check-input mx-2" type="radio"
                                                                        name="type" id="{{ $value }}"
                                                                        value="{{ $value }}">
                                                                    {{ $label }}
                                                                </div>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div
                                                    class="create-beach-button d-flex align-items-center justify-content-md-end">
                                                    <button class="btn text-white button-continue"
                                                        type="submit">@lang('Continue')</button>

                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- Step 2 -->

        <section class="section-beach-profil" id="step2" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="beach-wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="beach-profile-info">
                                        <h3 class="beach-profile-heading heading mb-3">@lang('Create Beach Profile')</h3>
                                        <p>@lang('Choose type of the beach that is in your business') </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="beach-profile-form">
                                        <div class="form-step">
                                            <p></p>
                                            <form id="beach-step2" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="step" value="2">
                                                <div class="form-group mb-4">
                                                    <label for="location" class="d-block">@lang('Location')</label>
                                                    <input type="text" id="location" name="location"
                                                        class="form-control mw-100">
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>
                                                <label for="location" class="d-block">@lang('Select Beach Address')</label>
                                                <div id="map" class="mt-2"></div>

                                                <input type="text" id="latitude" name="latitude" readonly hidden>
                                                <input type="text" id="longitude" name="longitude" readonly hidden>

                                                <div class="form-group mt-2">
                                                    <label for="location" class="d-block">@lang('Map Link')</label>
                                                    <input type="text" id="map_link" name="map_link"
                                                        class="form-control mw-100">
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>
                                                <div class="form-group mt-2">
                                                    <label for="description" class="d-block">@lang('Description')</label>
                                                    <textarea type="text" id="description" name="description" class="form-control"></textarea>
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>
                                                <div class="cover-image mt-2">
                                                    <label for="image" class="custom-file-upload d-block mb-2">
                                                        @lang('Cover Image')</label>
                                                    <input type="file" id="image" name="image"
                                                        accept="image/*">
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>

                                                <div
                                                    class="create-beach-button d-flex align-items-center justify-content-between ">
                                                    <button type="button"
                                                        class="d-flex align-items-center btn  back-button">
                                                        <img src="/assets/images/arrow_back.png" alt="Back"
                                                            class="me-2">@lang('Return back')
                                                    </button>
                                                    <button
                                                        class="btn d-flex align-items-center justify-content-center text-white button-continue"
                                                        type="submit">@lang('Continue')</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- Step 3 -->
        <section class="section-details-beach" id="step3" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="beach-wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="details-info">
                                        <h3 class="heading mb-3">@lang ("Create Beach Details")</h3>

                                        <p> @lang ("Choose type of the beach that is in your business")</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-step">
                                        <div class="details-beach-form">
                                            <form id="beach-step3">
                                                @csrf
                                                <input type="hidden" name="step" value="3">

                                                <div class="form-group mb-4">
                                                    <label for="businessName"> @lang ("Adresa")</label>
                                                    <input type="text" class="form-control" id="address"
                                                        name="address" value="">
                                                </div>
                                                <div class="form-group mb-4">
                                                    <label for="image"> @lang ("Image")</label>
                                                    <input type="file" id="file-input" name="files[]"
                                                        style="display: none;" multiple>
                                                    <div class="images" onclick="$('#file-input').click();">
                                                        <label class="upload-placeholder">
                                                            <span>+</span>
                                                        </label>
                                                    </div>

                                                </div>
                                                <div class="form-group mb-4">
                                                    <label for="services"> @lang ("What offer this destination") </label>
                                                    <select name="services[]" id="services"
                                                        class="form-control services-option border" multiple="multiple">
                                                        @foreach ($servicesGroups as $group)
                                                            <optgroup label="{{ $group->name }}">
                                                                @foreach ($group->services as $service)
                                                                    <option value="{{ $service->id }}">
                                                                        {{ $service->name }}
                                                                    </option>
                                                                @endforeach
                                                            </optgroup>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div
                                                    class="create-beach-button  d-flex align-items-center justify-content-between">
                                                    <button type="button"
                                                        class="d-flex align-items-center btn back-button">
                                                        <img src="/assets/images/arrow_back.png" alt="Back"
                                                            class="me-2"> @lang ("Return Back")
                                                    </button>
                                                    <button
                                                        class="btn d-flex align-items-center justify-content-center text-white button-continue"
                                                        type="submit">@lang ("Continue")</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Step 4 -->
        <section class="section-structure-umbrella" id="step4" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="beach-wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="structure-info">
                                        <h3 class="heading mb-3"> @lang ("Structure of umbrella")</h3>
                                        <p>@lang ("Put the number of umbrells, model and price.")</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="structure-umbrella-form">
                                        <div class="form-step">

                                            <form id="beach-step4">
                                                @csrf
                                                <input type="hidden" name="step" value="4">

                                                <div class="form-group mb-4 position-relative">
                                                    <img src="/assets/images/umbrella_icon.png" class="umbrella-icon">
                                                    <input type="number" id="umbrella_number" name="umbrella_number"
                                                        class="form-control" placeholder="Nr i cadrave">
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>

                                                <div class="form-group mb-4 position-relative">

                                                    <img src="/assets/images/modeli_cadrave.png" class="umbrella-icon">

                                                    <select id="umbrella_type" name="umbrella_type"
                                                        class="form-control select-model">
                                                        <option value=""> @lang ("Umbrella model")</option>
                                                        @foreach ($umbrellaTypes as $type)
                                                            <option value="{{ $type->id }}">{{ $type->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>

                                                <div class="form-group mb-4 position-relative">
                                                    <span class="price-umbrella">Lek</span>
                                                    <label for="pricePerUmbrella" class="d-none"> @lang ("Price per
                                                        umbrella")</label>
                                                    <input type="number" class="form-control pl-1" id="pricePerUmbrella"
                                                        name="umbrella_price" value=""
                                                        placeholder="Price per umbrella">
                                                </div>

                                                <div
                                                    class="create-beach-button d-flex align-items-center justify-content-between">
                                                    <button type="button"
                                                        class="d-flex align-items-center btn back-button">
                                                        <img src="/assets/images/arrow_back.png" alt="Back"
                                                            class="me-2">
                                                        @lang ("Return back")</button>
                                                    <button
                                                        class="btn d-flex align-items-center justify-content-center text-white button-continue"
                                                        type="submit"> @lang ("Continue")</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Step 5 -->
        <section class="section-structure-beach" id="step5" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="beach-wrapper beach-wrapperstp5">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="structure-beach-details">
                                        <h1 class="heading mb-3"> @lang('Structure of the beach')</h1>
                                        <p>@lang('Put the structure of the beach, dividing the groups of umbrellas')</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="structure-beach-template">
                                        <div class="form-step">
                                            <form id="beach-step5">
                                                @csrf
                                                <input type="hidden" name="step" value="5">
                                                <p> @lang ("Choose by template")</p>
                                                <div class="template-options d-flex mb-5 ">
                                                    @foreach ($templates as $template)
                                                        <div class="template-option form-check px-0">
                                                            <label for="template{{ $template->id }}"
                                                                style="cursor: pointer;">
                                                                <img src="{{ $template->image }}" alt="2 Zona"
                                                                    class="template-img">
                                                                <div class="template-radio d-flex align-items-center">
                                                                    <input type="radio" class="form-check-input mx-2"
                                                                        id="template{{ $template->id }}" name="template"
                                                                        zones="{{ $template->zones }}"
                                                                        value="{{ $template->id }}">

                                                                    {{ $template->name }}
                                                                </div>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div id="template-zones-container"></div>
                                                <p> @lang ("Create Manual")</p>
                                                <div class="form-group mb-4">
                                                    <label for="num_zones" class="d-block">@lang('Number of the Zone')</label>
                                                    <select id="num_zones" name="num_zones"
                                                        class="form-control select-option">
                                                        <option value=""> @lang ("Choose Number")</option>
                                                        @for ($i = 1; $i <= 4; $i++)
                                                            <option value="{{ $i }}">{{ $i }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                    <span class="error-message" style="color: red;"></span>
                                                </div>

                                                <div id="zones-container"></div>

                                                <div class="create-beach-button button-group d-flex align-items-center ">
                                                    <button type="button"
                                                        class="d-flex align-items-center btn  back-button">
                                                        <img src="/assets/images/arrow_back.png" alt="Back"
                                                            class="me-2">
                                                        @lang ("Return back")</button>
                                                    <button
                                                        class="btn d-flex align-items-center justify-content-center text-white button-continue"
                                                        type="submit">@lang ("Continue")</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#services').select2({
            placeholder: "Zgjidh sherbimin",
            tags: true,
            width: '100%'
        });

        const filePreview = $('#file-preview');
        let filesArray = [];

        $('#file-input').on('change', function(event) {
            const newFiles = Array.from(event.target.files);

            // Add new files to the existing filesArray without duplicating
            newFiles.forEach(newFile => {
                if (!filesArray.some(file => file.name === newFile.name && file.size === newFile
                        .size)) {
                    filesArray.push(newFile);
                }
            });

            updatePreview();
        });

        function updatePreview() {
            filePreview.empty();

            filesArray.forEach((file, index) => {
                const fileReader = new FileReader();
                fileReader.onload = function(e) {
                    const previewDiv = $('<div>').addClass('preview-div');

                    const img = $('<img>').attr('src', e.target.result).attr('alt', file.name);

                    const removeBtn = $('<button>').addClass('remove-btn').text('X').on('click',
                        function() {
                            filesArray.splice(index, 1);
                            updatePreview(); // Update preview after removing the file
                        });

                    previewDiv.append(img).append(removeBtn);
                    filePreview.append(previewDiv);
                };
                fileReader.readAsDataURL(file);
            });
        }
        $('.form-step form').on('submit', function(e) {
            e.preventDefault();

            var form = $(this);
            var step = form.find('input[name="step"]').val();
            var formData = new FormData(form[0]);
            // Ensure no duplicates are added to formData
            filesArray.forEach(file => {
                if (!Array.from(formData.getAll('files[]')).some(existingFile => existingFile
                        .name === file.name)) {
                    formData.append('files[]', file);
                }
            });

            console.log('Files Array:', filesArray);

            // Log FormData contents to console
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(`${key}: ${value.name}`);
                } else {
                    console.log(`${key}: ${value}`);
                }
            }

            $.ajax({
                url: "{{ route('business.beaches.handleStep') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.nextStep) {
                        form.closest('section').hide();
                        console.log('forma', form.parent())
                        $('#step' + response.nextStep).show();
                    } else if (response.message) {
                        const redirectUrl = `/business/beaches/edit/${response.id}`;
                        window.location.href = redirectUrl;
                    }
                },
                error: function(response) {
                    $('.form-step').find('.error-message').remove();

                    var errors = response.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        var field = form.find('[name="' + key + '"]').closest(
                            'div');
                        field.append(
                            '<div class="error-message" style="color: red;">' +
                            value[0] + '</div>');
                    });
                }
            });
        });

        $('.back-button').on('click', function() {

            var form = $(this).closest('form');
            var step = form.find('input[name="step"]').val();
            var previousStep = step - 1;
            form.closest('section').hide();

            $('#step' + previousStep).show();
        });


        $('input[name="template"]').on('change', function() {
            $('#num_zones').prop('disabled', true).val('');
            $('#zones-container').empty();
        });

        $('#num_zones').on('change', function() {
            $('input[name="template"]').prop('disabled', true).prop('checked', false);
            var numZones = $(this).val();
            var container = $('#zones-container');
            container.empty();

            for (var i = 1; i <= numZones; i++) {
                container.append(
                    '<div class="zone">' +

                    '<div class="form-group mb-4" >' +
                    '<label for="columns' + i + '">ZONA 1</label>' +
                    '<input type="number" placeholder="Kolonat"  class="form-control" id="columns' +
                    i + '" name="columns[' + i + ']">' +
                    '</div>' +
                    '<div class="form-group mb-4">' +
                    '<label for="umbrellas_per_row' + i + '">ZONA 1</label>' +
                    '<input type="number" placeholder="Çadra për rresht" class="form-control" id="umbrellas_per_row' +
                    i + '" name="umbrellas_per_row[' + i + ']">' +
                    '</div>' +
                    '</div>'
                );
            }
        });

        $('input[name="template"]').on('change', function() {
            var selectedTemplate = $(this).val();

            $('#template-zones-container').empty();
            var zones = $(this).attr('zones');
            // Dynamically add inputs based on the selected template ID
            for (var i = 1; i <= zones; i++) {
                $('#template-zones-container').append(
                    '<div class="zone">' +

                    '<div class="form-group mb-4" >' +
                    '<label for="columns' + i + '">ZONA ' + i + '</label>' +
                    '<input type="number" placeholder="Kolonat"  class="form-control" id="columns' +
                    i + '" name="columns[' + i + ']">' +
                    '</div>' +
                    '<div class="form-group mb-4">' +
                    '<label for="umbrellas_per_row' + i + '">ZONA ' + i + '</label>' +
                    '<input type="number" placeholder="Çadra për rresht" class="form-control" id="umbrellas_per_row' +
                    i + '" name="umbrellas_per_row[' + i + ']">' +
                    '</div>' +
                    '</div>'
                );
            }
        });
    });



    $(document).ready(function() {

        if ($('#map').length > 0) {
            const map = L.map('map').setView([41.3275, 19.8189], 13);


            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);


            let marker = L.marker([41.3275, 19.8189], {
                draggable: true
            }).addTo(map);


            marker.on('dragend', function(event) {
                const position = marker.getLatLng();
                $('#latitude').val(position.lat.toFixed(6));
                $('#longitude').val(position.lng.toFixed(6));
            });
        } else {
            console.error("Map container with id 'map' not found.");
        }
    });
</script>
