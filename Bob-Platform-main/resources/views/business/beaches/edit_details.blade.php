@extends('business.layouts.master')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@section('content')
    <div class="container">
        <!-- Search Bar -->
        <h4>@lang('Beach Details')</h4>


        <style>
            #map {
                height: 500px;
                width: 480px
                    /* Set the map height */
            }
        </style>


        <div class="card-body col-md-12 mt-4">
            <form method="POST" action="{{ route('business.beaches.updateDetails', $beach->id) }}"
                enctype="multipart/form-data">
                @csrf

                <div class="row mt-4 col-12">
                    <div class="col-md-6">
                        <div class="form-group name mb-4">
                            <label for="name" class="d-block">@lang('Name'):</label>
                            <input class="form-control" type="text" name="name" required value="{{ $beach->name }}">
                        </div>
                        <div class="form-group location mb-4">
                            <label for="location" class="d-block">Vendodhja:</label>
                            <input type="text" id="location" name="location" class="form-control mw-100"
                                value="{{ $beach->location }}">
                            <span class="error-message" style="color: red;"></span>
                        </div>
                        <label for="location" class="d-block">@lang('Select Beach Address')</label>
                        <div id="map" class="mt-2"></div>

                        <input type="text" id="latitude" name="latitude" readonly hidden>
                        <input type="text" id="longitude" name="longitude" readonly hidden>

                        <div class="form-group description mt-2">

                            <label for="description" class="d-block">@lang('Map Link')</label>
                            <input type="text" id="map_link" name="map_link" class="form-control mw-100" value="{{ $beach->map_link }}">
                            <span class="error-message" style="color: red;"></span>
                        </div>

                        <div class="form-group description mt-2">
                            <label for="description" class="d-block">@lang('Description')</label>
                            <textarea type="text" id="description" name="description" class="form-control"> {{ $beach->description }} </textarea>
                            <span class="error-message" style="color: red;"></span>
                        </div>
                        <div class="cover-image mb-4">
                            <label for="image" class="custom-file-upload d-block mb-2">@lang('Cover Image'):</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                onchange="previewImage(event, 'cover-preview')">
                            <div class="mt-2">
                                <img id="cover-preview"
                                    src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                    alt="Cover Image" style="max-width: 100px;">
                            </div>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="businessName">@lang('Address')</label>
                            <input type="text" class="form-control" id="address" name="address"
                                value="{{ $beach->address }}">
                        </div>
                        <div class="form-group mb-4">
                            <label for="image">@lang('Images'):</label>
                            <input type="file" id="file-input" name="files[]" multiple accept="image/*"
                                style="display: none;" onchange="previewFiles(event)">
                            <div class="images" onclick="$('#file-input').click();">
                                <label class="upload-placeholder">
                                    <span>+</span>
                                </label>
                            </div>
                            <div class="current-images mt-3">
                                <h6>@lang('Current Images'):</h6>
                                @foreach ($beach->beachImages as $image)
                                    <div class="image-wrapper" style="display: inline-block; position: relative;">
                                        <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $image->image]) }}"
                                            alt="Gallery Image" style="max-width: 100px; margin-right: 10px;">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger confirmationBtn remove-image-btn"
                                            data-action="{{ route('business.beaches.deleteImage', ['beach' => $beach->id, 'image' => $image->id]) }}">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <div class="new-images mt-3">
                                <h6>@lang('New Images'):</h6>
                                <div id="new-images-preview"></div>
                            </div>
                            <div class="form-group mb-4">
                                <label for="services">@lang('What does this destination offer:')</label>
                                <select name="services[]" id="services" class="form-control services-option"
                                    multiple="multiple">
                                    @foreach ($servicesGroups as $group)
                                        <optgroup label="{{ $group->name }}">
                                            @foreach ($group->services as $service)
                                                <option value="{{ $service->id }}"
                                                    {{ in_array($service->id, $selectedServices) ? 'selected' : '' }}>
                                                    {{ $service->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-4 position-relative">
                                <label for="umbrella_type" class="">@lang('Type')<img
                                        src="/assets/images/modeli_cadrave.png" class="form-icon center"></label>

                                <select id="umbrella_type" name="umbrella_type" class="form-control select-model">
                                    <option value="">@lang('Model of umbrellas')</option>
                                    @foreach ($umbrellaTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ $type->id == $beach->umbrella_type_id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="error-message" style="color: red;"></span>
                            </div>

                            <div class="form-group mb-4">
                                <label for="pricePerUmbrella">@lang('Price per umbrella')</label>
                                <input type="number" class="form-control" id="pricePerUmbrella" name="umbrella_price"
                                    value="{{ $beach->umbrella_price }}" placeholder="@lang('Price per umbrella')">
                            </div>

                        </div>
                    </div>
                    <button type="submit" class="btn">@lang('Save')</button>

            </form>
        </div>


    </div>
    <x-confirmation-modal></x-confirmation-modal>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#services').select2({
                placeholder: "Zgjidh sherbimin",
                tags: true,
                width: '100%'
            });
        });

        const existingLat = "{{ $beach->latitude ?? 41.3275 }}"; // 41.3275 si parazgjedhje
        const existingLng = "{{ $beach->longitude ?? 19.8189 }}"; // 19.8189 si parazgjedhje


        const map = L.map('map').setView([existingLat, existingLng], 13);



        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);


        let marker = L.marker([existingLat, existingLng], {
            draggable: true
        }).addTo(map);


        marker.on('dragend', function(event) {
            const position = marker.getLatLng();
            document.getElementById('latitude').value = position.lat.toFixed(6);
            document.getElementById('longitude').value = position.lng.toFixed(6);
        });

        function previewImage(event, previewId) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        $('#new-images').on('change', function(event) {
            previewFiles(event);
        });



        function previewFiles(event) {
            const files = event.target.files;
            const previewContainer = document.getElementById('new-images-preview');
            previewContainer.innerHTML = ''; // Clear previous previews

            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.style.display = 'inline-block';
                    wrapper.style.position = 'relative';
                    wrapper.style.marginRight = '10px';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '100px';

                    const removeButton = document.createElement('button');
                    removeButton.textContent = 'X';
                    removeButton.classList.add('btn', 'btn-sm', 'btn-outline-danger');

                    removeButton.addEventListener('click', function() {
                        wrapper.remove(); // Remove the preview
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeButton);
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
@endsection
