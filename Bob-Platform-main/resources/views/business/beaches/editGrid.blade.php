@extends('business.layouts.master')

@section('content')

<style>
    .are-umbrella {
        overflow: hidden;
        max-width: 100%;
        margin: 0 214px;
    }
    .are-umbrella .zone-manual {
        margin: 0px 30px 0px;
    }
    .are-umbrella .slick-dots {
        position: unset;
        padding-bottom: 30px;
    }
    .are-umbrella .slick-dots li button:before{
        font-size: 14px;
    }
    .box-umbrella img {
        width: 45px;
        height: 45px;
    }



    .umbrella-row {
        display: flex;
        gap: 10px;
    }

    /*Styles buttons */
    .space {

        margin-bottom: 140px;
    }

    .bussines-btns-left {
        gap: 10px;
        margin-left: 22px;
    }

    .bussines-btns-left button,
    .bussines-btn-right button {
        width: 151px;
        height: 46px;
        max-width: 100%;
        border-radius: 4px;
        background: #FFF;
        box-shadow: 0px 3.272px 3.272px 0px rgba(0, 0, 0, 0.06);
        border: none;
        color: #1A202C;
        text-align: center;
        text-decoration: none;
        /* display: inline-block; */
        font-size: 12px;
        line-height: normal;
    }

    .bussines-btns-left .btn-beach {
        width: 46px;
        height: 46px;
    }

    .bussines-btn-right button {
        width: 122px;

    }

    .bussines-btns-left button:hover {
        background: #FFF;
    }

    .choose-umbrella {
        display: flex;
        align-items: center;
        flex-direction: column;
        justify-content: center;
    }

    .choose-umbrella > .umbrella-columns input[type=number] 
    
      {
      width: 201px;
      height: 55px;
    }

    .choose-umbrella > .umbrella-rows input[type=number]{
      width: 201px;
      height: 55px;
    }

</style>

<section class="business-beach">
    <div class="container-fluid">
        <div class="row d-flex justify-content-between align-items-center space">
            <!-- Static Initial Button View -->
            <!-- <div id="button-view" class="col-md-6 col-sm-12 d-flex justify-content-start flex-wrap mt-4">
                <div class="bussines-btns-left d-flex flex-wrap">
                    <button class="btn btn-info d-flex align-items-center justify-content-center">
                        <span>Çadra: {{ $umbrellaData['total_umbrellas'] }}</span>
                    </button>
                    <button class="btn btn-info d-flex align-items-center justify-content-center">
                        <span>Të lira: {{ $umbrellaData['available_count'] }} </span>
                    </button>
                    <button class="btn btn-info d-flex align-items-center justify-content-center">
                        <span>Të rezervuara: {{ $umbrellaData['reserved_count'] }}</span>
                    </button>
                    <button class="btn btn-info d-flex align-items-center justify-content-center">
                        <span>Të paguara: {{ $umbrellaData['reserved_count'] }}</span>
                    </button>
                </div>
            </div> -->

            <!-- Hidden Button View for Edit Mode -->
            <div id="edit-view" class="col-md-6 col-sm-12 justify-content-start flex-wrap mt-4">
                <div class="bussines-btns-left d-flex flex-wrap">
                    <!-- <button class="btn btn-beach d-flex align-items-center justify-content-center">
                        <img src="/assets/images/carbon_image.png" alt="">
                    </button> -->
                    <div class="dropdown">
                        <button class="btn btn-beach d-flex align-items-center justify-content-center" id="dropdownBtn"
                            type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="/assets/images/carbon_image.png" alt="Icon">
                        </button>

                        <div class="dropdown-menu p-2 choose-type-beachs">
                            @foreach($types as $value => $label)
                                <div class="choose-type-beach   @if($beach->type === $value) active @endif mb-3 position-relative" data-value="{{ $value }}">
                                    <img src="{{ $imageMap[$value] ?? asset('/assets/images/plazh_ranor.png') }}" alt="plazh ranor">
                                    <p class="position-absolute">{{ $label }}</p>
                                </div>
                            @endforeach
                        </div>

                    </div>
                    <div class="dropdown">
                        <button class="btn btn-area d-flex align-items-center justify-content-start" 
                                id="dropdownZoneButton" 
                                type="button" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <img src="/assets/images/radix-icons_dashboard.png" alt="" class="me-2">
                            <span>Zonat {{ $zones->count() }}</span>
                        </button>

                        <div class="dropdown-menu" aria-labelledby="dropdownZoneButton" id="zones-dropdown">
                            @foreach ($zones as $zone)
                                <div class="dropdown-item choose-umbrella">
                                    <div class="form-group mb-4 umbrella-columns">
                                        <label for="columns{{ $zone->id }}">Columns for Zone {{ $zone->name }}</label>
                                        <input type="number" id="columns{{ $zone->id }}" 
                                            value="{{ $zone->column_count }}" 
                                            name="zones[{{ $zone->id }}][columns]" 
                                            class="form-control">
                                    </div>
                                    <div class="form-group mb-4 umbrella-rows">
                                        <label for="rows{{ $zone->id }}">Rows for Zone {{ $zone->name }}</label>
                                        <input type="number" id="rows{{ $zone->id }}" 
                                            value="{{ $zone->row_count }}" 
                                            name="zones[{{ $zone->id }}][rows]" 
                                            class="form-control">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                    <div class="dropdown">
                        <button class="btn btn-model d-flex align-items-center justify-content-start" 
                            id="dropdownModelButton" 
                            type="button" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false">
                            <img src="/assets/images/model_umbrella.png" alt="" class="me-2">
                            <span id="selected-model">
                                {{ isset($selectedModel) ? $selectedModel->name : 'Modeli i Cadres' }}
                            </span>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownModelButton" id="model-dropdown">
                            @foreach($umbrellaTypes as $type)
                                <a class="dropdown-item model-option" 
                                    href="#" 
                                    data-id="{{ $type->id }}" 
                                    data-name="{{ $type->name }}">
                                    {{ $type->name }}
                                </a>
                            @endforeach
                        </div>
                        <input type="hidden" id="umbrella_type" name="umbrella_type" value="{{ isset($selectedModel) ? $selectedModel->id : '' }}">
                    </div>
                    <button class="btn btn-aksesore d-flex align-items-center justify-content-start">
                        <img src="/assets/images/model_umbrella.png" alt="" class="me-2">
                        <span>Aksesor</span> <!-- Keep Static Text -->
                    </button>
                </div>
            </div>

            <!-- Change/Save Button on Right Side -->
            <div class="col-md-3 col-sm-12 d-flex justify-content-md-end mt-4">
                <div class="bussines-btn-right">
                    <button id="toggle-button" class="btn btn-save" data-id="{{ $beach->id}}">
                        <img src="/assets/images/save-icon.png" alt="Edit Icon" class="me-2">
                        <span>Ruaj</span> <!-- Default: Change -->
                    </button>
                </div>
            </div>
            <div class="col-md-3 col-sm-12 d-flex justify-content-md-end mt-4">
                <a href="{{ route('business.beaches.editDetails', $beach->id) }}" class="btn btn-primary">Perditeso Detajet</a>
            </div>
        </div>

        <div class="are-umbrella">
            @foreach($zones as $zone)
                <div class="zone-manual">
                    <div class="grid grid-1">
                        @for ($row = 1; $row <= $zone->row_count; $row++)  
                        
                            <div class="umbrella-row">
                                @for ($col = 1; $col <= $zone->column_count; $col++)  <!-- Loop through each column -->
                                @php
                                    $umbrella = $zone->umbrellas->firstWhere('row', $row)->firstWhere('column', $col);
                                @endphp
                                <div class="box-umbrella">
                                  
                                    <p class="number-umbrella">{{ $umbrella->unique_number }}</p>               
                                             
                                    <img  class="img-umbrella" src="/assets/images/_green_umb.png" alt="Umbrella">
                                </div>
                                
                                @endfor
                            </div>

                        @endfor
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    // Custom JavaScript if needed
</script>

@endsection

@section('scripts')
<script>

    $(document).ready(function () {
        // Handle the toggle between Change and Save
        // $('#toggle-button').on('click', function () {
        //     if ($(this).hasClass('btn-change')) {
        //         // Switch to edit mode (Save button)
        //         $(this).removeClass('btn-change').addClass('btn-save');
        //         $(this).find('span').text('Ruaj'); // Change text to 'Save'
        //         $(this).find('img').attr('src', '/assets/images/save-icon.png'); // Change icon

        //         // Show the editable buttons view and hide the static view
        //         $('#button-view').addClass('d-none');
        //         $('#edit-view').removeClass('d-none');
        //     } else {
        //         // Switch back to change mode (Change button)
        //         $(this).removeClass('btn-save').addClass('btn-change');
        //         $(this).find('span').text('Ndrysho'); // Change text to 'Change'
        //         $(this).find('img').attr('src', '/assets/images/tabler_edit.png'); // Change icon

        //         // Show the static view and hide the editable buttons view
        //         $('#button-view').removeClass('d-none');
        //         $('#edit-view').addClass('d-none');

        //         // Handle saving changes here if needed
        //     }
        // });
        $('.are-umbrella').slick({
            infinite: false,
            slidesToShow: 2,
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            variableWidth: true, 
            responsive: [
                {
                    breakpoint: 1025,
                    settings: {
                        slidesToShow: 1, // Adjust the number of slides shown
                        slidesToScroll: 1, // Scroll one slide at a time
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1, // Show one slide for smaller screens
                        slidesToScroll: 1
                    }
                }
            ]
        });
        $('.btn-save').on('click', function () {
                // Gather form data
                let formData = {
                    beachId: $(this).data('id'),
                    umbrellaType: $('#umbrella_type').val(),
                    beachType: $('.choose-type-beach.active').data('value'),
                    zones: {},
                    _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                };

                // Loop through each zone and gather the columns and rows data
                $('#zones-dropdown .dropdown-item').each(function () {
                    // Find column and row inputs for the current zone
                    let columnInput = $(this).find('input[name^="zones"][name$="[columns]"]');
                    let rowInput = $(this).find('input[name^="zones"][name$="[rows]"]');

                    // Extract the zone ID from the input name (e.g., zones[1][columns] -> 1)
                    if (columnInput.length > 0 && rowInput.length > 0) {
                        let zoneId = columnInput.attr('name').match(/\d+/)?.[0]; // Extract the number in brackets

                        if (zoneId) {
                            formData.zones[zoneId] = {
                                columns: columnInput.val(), // Get column value
                                rows: rowInput.val() // Get row value
                            };
                        }
                    }
                });

                console.log('formdata', formData)
                let updateUrl = '{{ route("business.beaches.update") }}';

                // Send AJAX request to save the data
                $.ajax({
                    url: updateUrl,  // Change this to your actual save route
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            // Handle success (e.g., show a message, refresh data)
                            location.reload()
                        }
                    },
                    error: function (xhr, status, error) {
                        // Handle error
                        console.error('Error saving data:', error);
                    }
                });

                // Switch back to change mode (Change button)
                // $(this).removeClass('btn-save').addClass('btn-change');
                // $(this).find('span').text('Ndrysho'); // Change text to 'Change'
                // $(this).find('img').attr('src', '/assets/images/tabler_edit.png'); // Change icon

                // // Show the static view and hide the editable buttons view
                // $('#button-view').removeClass('d-none');
                // $('#edit-view').addClass('d-none');
        });


        // Event delegation for dropdown inputs (works with dynamically added elements)
        $(document).on('change', '#zones-dropdown .dropdown-item input', function () {
            let zoneId = $(this).attr('name').match(/\d+/)[0];
            console.log(`Zone ${zoneId} updated:`, $(this).val());
        });


    });

    const beachItems = document.querySelectorAll('.choose-type-beach');
    beachItems.forEach(item => {
        item.addEventListener('click', function () {

            beachItems.forEach(beach => beach.classList.remove('active'));


            this.classList.add('active');
        });
        console.log("test")
    });

    $('.model-option').on('click', function(e) {
        e.preventDefault(); // Prevent the link from navigating

        const selectedModel = $(this).text();
        const selectedId = $(this).data('id');

        // Update the dropdown button's text to show the selected model
        $('#selected-model').text(selectedModel);

        // Set the hidden input value to the selected model's ID
        $('#umbrella_type').val(selectedId);
    });

</script>
@endsection