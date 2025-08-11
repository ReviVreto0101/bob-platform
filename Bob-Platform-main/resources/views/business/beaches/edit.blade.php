@extends('business.layouts.master')

@section('content')

<style>
    .container {
        display: flex;
        gap: 50px;
    }  

    .box-umbrella img {
        width: 45px;
        height: 45px;
    }

    .box-umbrella:hover {
        -ms-transform: scale(1.5);
        -webkit-transform: scale(1.5);
        transform: scale(1.5);
    }
    

</style>


<section class="business-beach">
    <div class="container">
        @foreach($distributionZones as $zone)
        <div class="zone-manual">
            <!-- Set up grid for rows and columns -->
            @if($zone->beach_template_id)
                @php
                    $manualBeach = $manualBeaches->firstWhere('id', $zone->id);
                @endphp
                @if($zone->beach_template_id === 1)
                @elseif($zone->beach_template_id === 2)

                @for ($row = 1; $row <= $manualBeach->umbrellas_per_row; $row++)
                    <div class="umbrella-row">
                    @for ($umbrella = 1; $umbrella <= $manualBeach->columns; $umbrella++)
                        <div class="box-umbrella">
                            <img src="/assets/images/_green_umb.png" alt="Umbrella">
                        </div>
                    @endfor
                    </div>

                @endfor
            @elseif($zone->beach_template_id === 3)
            @for ($row = 1; $row <= $manualBeach->umbrellas_per_row; $row++)
                    <div class="umbrella-row">
                    @for ($umbrella = 1; $umbrella <= $manualBeach->columns; $umbrella++)
                        <div class="box-umbrella">
                            <img src="/assets/images/_green_umb.png" alt="Umbrella">
                        </div>
                    @endfor
                    </div>

                @endfor
                @else
                @endif
            @elseif($zone->manual_beach_id)
                @php
                    $manualBeach = $manualBeaches->firstWhere('id', $zone->manual_beach_id);
                @endphp
                @for ($row = 1; $row <= $manualBeach->umbrellas_per_row; $row++)
                    <div class="umbrella-row">
                    @for ($umbrella = 1; $umbrella <= $manualBeach->columns; $umbrella++)
                        <div class="box-umbrella">
                            <img src="/assets/images/_green_umb.png" alt="Umbrella">
                        </div>
                    @endfor
                    </div>

                @endfor
            @endif
        </div>
        @endforeach
    </div>
</section>

<script>

 
</script>

@endsection

@section('scripts')
@endsection