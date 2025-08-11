@extends('business.layouts.master')

@section('content')
    <style>
        .form-group .images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .form-group  input[type="file"] {
            display: none;
        }
        .form-group .images img {
            width: 150px; /* Uniform width */
            height: 150px; /* Uniform height */
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group .images .upload-placeholder {
            margin-top: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 150px;
            height: 150px;
            border: 2px dashed #ccc;
            border-radius: 5px;
            padding: 10px;
            color: #888;
        }

        .preview-div{
            position: relative;
            display: inline-block;
        }
        
        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px; /* Space between the uploaded images */
            margin-top: 10px;
        }
        .file-preview .preview-div {
            position: relative;
            display: inline-block;
            width: 150px; /* Ensure the preview div has consistent width */
            height: 150px; /* Ensure the preview div has consistent height */
        }

        .file-preview img {
            width: 100%; /* Fill the container width */
            height: 100%; /* Fill the container height */
            object-fit: cover;
        }
        .file-preview .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 50%;
            font-size: 16px;
            padding: 0 5px;
        }
    </style>
    <div class="container">
        <h1>@lang("My account")</h1>
        <p><b>@lang("Welcome")</b> {{ $user->full_name ?? '' }}, {{ $user->email ?? '' }}</p>
        @include('business.account.partials.navbar')
        <div class="row">
            <div class="col-md-8">
                <form action="{{ route('business.saveBeachBar', $business->id ?? null) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden"  name="business_id" value="{{ $business->id ?? ''}}" />
                    <div class="form-group">
                        <label for="businessName">@lang("Name of the business")</label>
                        <input type="text" class="form-control" id="businessName" name="businessName" value="{{ $business->name ?? '' }}">
                    </div>

                    <div class="form-group">
                        <input type="file" id="file-input" name="files[]" style="display: none;" multiple>
                        <div class="images" onclick="$('#file-input').click();">
                            <label class="upload-placeholder">
                                <span>+</span>
                            </label>
                        </div>
                        <div class="file-preview" id="file-preview">
                            <!-- Check if there are any images to display -->
                        @if(!empty($beachImages) && count($beachImages) > 0)
                            @foreach($beachImages as $image)
                                <div class="preview-div">
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="Beach Image" style="max-width: 200px; max-height: 200px;">
                                </div>
                                @endforeach        
                        @else
                            <p></p>
                        @endif

                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">@lang("Description")</label>
                        <textarea class="form-control" id="description" name="description">{{ $beach->description ?? '' }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="pricePerUmbrella">@lang("Price per umbrella")</label>
                        <input type="number" class="form-control" id="pricePerUmbrella" name="pricePerUmbrella" value="{{ $beach->umbrella_price ?? '' }}">
                    </div>

                    <div class="form-group">
                        <label for="services">@lang("What does this destination offer?")</label>
                        <select name="services[]" id="services" class="form-control" multiple="multiple">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" 
                                    {{ in_array($service->id, $selectedServiceIds->toArray()) ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="form-group">
                        <label for="businessLocation">@lang("Business location")</label>
                        <input type="text" class="form-control" id="businessLocation" name="businessLocation" value="{{ $business->location ?? '' }}">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">@lang("Save")</button>
                    </div>
                </form>

                </div>
            </div>
        </div>
        @endsection

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('jQuery loaded');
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
                    if (!filesArray.some(file => file.name === newFile.name && file.size === newFile.size)) {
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

                        const removeBtn = $('<button>').addClass('remove-btn').text('X').on('click', function() {
                            filesArray.splice(index, 1);
                            updatePreview(); // Update preview after removing the file
                        });

                        previewDiv.append(img).append(removeBtn);
                        filePreview.append(previewDiv);
                    };
                    fileReader.readAsDataURL(file);
                });
            }

            $('form').on('submit', function(event) {
                event.preventDefault();

                const formData = new FormData(this);

                // Ensure no duplicates are added to formData
                filesArray.forEach(file => {
                    if (!Array.from(formData.getAll('files[]')).some(existingFile => existingFile.name === file.name)) {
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

                // Submit the form data using AJAX
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        console.log('Success:', data);
                        toastr.success('Te dhenat u ruajten me sukses!');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        toastr.error('Ka nje error ne modifikimin e te dhenave.');
                    }
                });
            });
        });
    </script>