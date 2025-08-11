@extends('business.layouts.master')

@section('content')
    <h1>Modifiko Plazhin</h1>
    <div class="container-beach">
        <div class="distribution-zones">
            @foreach($distributionZones as $zone)
                <div class="zone">
                    @if($zone->beach_template_id)
                        <h4>Template Zone</h4>
                    @elseif($zone->manual_beach_id)
                        @php
                            $manualBeach = $manualBeaches->firstWhere('id', $zone->manual_beach_id);
                        @endphp
                        
                        @if($manualBeach)
                            <div class="manual-beach">
                                <div class="umbrella-distribution">
                                    <h5>Umbrella Distribution:</h5>
                                    <div class="umbrella-rows">
                                        @for ($row = 1; $row <= $manualBeach->umbrellas_per_row; $row++)
                                            <div class="umbrella-row">
                                                @for ($umbrella = 1; $umbrella <= $manualBeach->columns; $umbrella++)
                                                    <div class="umbrella">
                                                        Umbrella {{ $umbrella }} (Row {{ $row }})
                                                    </div>
                                                @endfor
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @else
                            <p>No manual beach available for this zone.</p>
                        @endif
                    @else
                        <p>No zone available</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('scripts')
@endsection
