@extends('sites.layouts.master')

@section('title', 'Llogaria Ime')
@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection
@section('content')
    <div class="white-background">
        <div class="container">
            <div class="beach-items-section">
                @foreach ($reservations as $item)
                    <div class="all-card-reservation">
                        <div class="card-reservation">
                            <div class="post-image-favorite">
                                <a href="{{ route('sites.beach.single', $item->reservationBeach->beach->id) }}">
                                    <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $item->reservationBeach->beach->cover_image]) }}"
                                        class="card-img-top" alt="...">
                                </a>
                                <div class="favorite-post-icon">
                                    <a href="#">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="cart-header">
                                <h5 class="card-title">{{ $item->reservationBeach->beach->name }}</h5>
                                <div class="d-flex">
                                    <p class="location-beach"><img src="/assets/images/post-icon-location.png"
                                            class="img-fluid" alt="icon" />
                                        {{ $item->reservationBeach->beach->location }}</p>
                                </div>
                                <div class="date-reservation">
                                    <p>@lang("Date:")</p>
                                    <span>11/11/2024</span>
                                </div>
                            </div>
                        </div>
                        <div class="again-button">
                            <a href="{{ route('sites.beach.single', $item->reservationBeach->beach->id) }}"
                                class="btn">@lang("Book again")</a>
                            {{--  <p class="card-text">1700 ALL/Çadër</p>  --}}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
