@extends('sites.layouts.master')

@section('list user favorites', 'My list user favorites')
@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection
@section('content')
<style>
    body {
        background-image: none;
        background-color: #f8f9fa;
    }

    .footer {
        display: none;
    }
</style>
@if($favorites->isEmpty())
<section class="list-user-favorites" >
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 px-0">
                <div class="list-user-favorites-card">
                    <div class="card border-0">
                        <div class="card-header bg-white"> </div>
                           <div class="card-body text-center">
                               <div class="list-user-favorites-details d-flex align-items-center justify-content-center flex-column">
                                    <svg width="72" height="72" viewBox="0 0 73 72" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" class="list-user-favorites-icon">
                                        <circle cx="36.2891" cy="35.9297" r="35.9297" fill="#0987A3" />
                                        <path
                                            d="M36.2884 50.7994L34.3551 49.0661C32.1106 47.0439 30.2551 45.2994 28.7884 43.8328C27.3217 42.3661 26.1551 41.0492 25.2884 39.8821C24.4217 38.715 23.8164 37.643 23.4724 36.6661C23.1284 35.6892 22.956 34.6892 22.9551 33.6661C22.9551 31.5772 23.6551 29.8328 25.0551 28.4328C26.4551 27.0328 28.1995 26.3328 30.2884 26.3328C31.444 26.3328 32.544 26.5772 33.5884 27.0661C34.6329 27.555 35.5329 28.2439 36.2884 29.1328C37.044 28.2439 37.944 27.555 38.9884 27.0661C40.0329 26.5772 41.1329 26.3328 42.2884 26.3328C44.3773 26.3328 46.1217 27.0328 47.5217 28.4328C48.9217 29.8328 49.6217 31.5772 49.6217 33.6661C49.6217 34.6883 49.4497 35.6883 49.1057 36.6661C48.7617 37.6439 48.156 38.7159 47.2884 39.8821C46.4209 41.0483 45.2542 42.3652 43.7884 43.8328C42.3226 45.3003 40.4671 47.0448 38.2217 49.0661L36.2884 50.7994Z"
                                            fill="white" />
                                    </svg>
                                    <h3 class="list-user-favorites-title"> @lang("Create your favorite list")</h3>
                                    <p class="list-user-favorites-text"> @lang("While searching, click the icon of your heart") <span class="d-md-block">
                                        </span> @lang("to save places and your favorite experiences in one wish list.")
                                     </p>
                               </div>

                           </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row bg-white py-3">
           <div class="copyright-bottom text-center">
                <p> @lang("©2024 BOB. All rights reserved")</p>
           </div>
        </div>

    </div>
</section>
@else
<div class="white-background" >
    <div class="container">
        <div class="beach-items-section">
            @foreach ($favorites as $item)
                <div class="all-card-reservation">
                    <div class="card-reservation">
                        <div class="post-image-favorite">
                            <a href="{{ route('sites.beach.single', $item->beach->id) }}">
                                <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $item->beach->cover_image]) }}"
                                    class="card-img-top" alt="{{ $item->beach->name }}">
                            </a>
                            <div class="favorite-post-icon">
                                <a href="javascript:void(0);" 
                                    class="toggle-favorite" 
                                    data-beach-id="{{ $item->beach->id }}" 
                                    data-is-favorite="true">
                                    <i class="fa-solid fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="cart-header">
                            <h5 class="card-title">{{ $item->beach->name }}</h5>
                            <div class="d-flex">
                                <p class="location-beach">
                                    <img src="/assets/images/post-icon-location.png" class="img-fluid" alt="icon" />
                                    {{ $item->beach->location }}
                                </p>
                            </div>
                            <div class="date-reservation">
                                <p>@lang('Date:')</p>
                                <span>{{ now()->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="again-button">
                        <a href="{{ route('sites.beach.single', $item->beach->id) }}" class="btn">@lang('Book')</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
