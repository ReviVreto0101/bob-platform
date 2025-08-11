@extends('sites.layouts.master')

<!-- @section('title', 'Beach Bars') -->


@section('content')
<style>
    body {
        background-image: none;
        background-color: #f8f9fa;
    }

    footer {
        display: none;
    }
</style>
<section class="successfully-rezervation">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="successfully-rezervation-card mx-auto">
                    <div class="card border-0">
                        <div class="card-header bg-white">
                            <div class="card-header-icon">
                                <svg width="54" height="54" viewBox="0 0 54 54" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M27.1309 53.8264C30.6501 53.8264 34.1349 53.1332 37.3863 51.7865C40.6377 50.4397 43.592 48.4657 46.0805 45.9772C48.569 43.4887 50.543 40.5344 51.8898 37.2831C53.2365 34.0317 53.9297 30.5469 53.9297 27.0276C53.9297 23.5083 53.2365 20.0235 51.8898 16.7721C50.543 13.5207 48.569 10.5665 46.0805 8.07795C43.592 5.58945 40.6377 3.61547 37.3863 2.2687C34.1349 0.921932 30.6501 0.22876 27.1309 0.22876C20.0234 0.22876 13.207 3.0522 8.18123 8.07795C3.15547 13.1037 0.332031 19.9201 0.332031 27.0276C0.332031 34.1351 3.15547 40.9515 8.18123 45.9772C13.207 51.003 20.0234 53.8264 27.1309 53.8264ZM26.44 37.8662L41.3283 20.0003L36.7546 16.1889L23.9507 31.5506L17.3255 24.9224L13.1151 29.1328L22.048 38.0657L24.3527 40.3704L26.44 37.8662Z"
                                        fill="#00CE08" />
                                </svg>

                            </div>
                            <div class="card-header-title">
                                <h3>Rezervimi u krye me sukses</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            @foreach($umbrellaDetails as $umbrellaDetail)
                                <div class="rezervation-beach">
                                    <p class="rezervation-name">{{ $umbrellaDetail['beach_name'] }}</p>
                                    <p class="rezervation-date">10 Maj 2024</p>

                                </div>

                                <div class="rezervation-umbrella">
                                    <p class="umbrella-name rezervation-name">Çadra SM {{ $umbrellaDetail['umbrella_id'] }}</p>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="bed-umbrella">Shtreter Plazhi</span>
                                        <span class="number-umbrella">{{ $umbrellaDetail['beds'] }}</span>
                                    </div>

                                </div>
                                <div class="rezervation-payment d-flex align-items-center justify-content-between">
                                    <p class="payment-name rezervation-name">Mënyra e pageses</p>
                                    <p>Cash në mbërritje</p>
                                </div>

                                <div class="rezervation-beds d-flex align-items-center justify-content-between">
                                    <p>Shtreter Plazhi</p>
                                    <p>{{ $umbrellaDetail['price'] }} ALL</p>
                                </div>
                            @endforeach
                            <div class="rezervation-cost  d-flex align-items-center justify-content-between">
                                <p class="cost-total fw-bold">Totali</p>
                                <p class="fw-bold">{{ number_format($totalPrice, 0, '', ',') }}  ALL</p>
                            </div>

                        </div>
                      

                        <div class="card-footer bg-white border-0 p-0">
                            <div class="rezevation-button">

                                <button class="text-white position-relative" onclick="window.location.href='{{ route('home') }}'">
                                    <span>
                                        <svg width="24" height="24" viewBox="0 0 25 25" fill="none"
                                            class="position-absolute" xmlns="http://www.w3.org/2000/svg">
                                            <g id="lets-icons:back">
                                                <path id="Vector"
                                                    d="M7.52753 11.491L6.90976 12.1087L6.29199 11.491L6.90976 10.8732L7.52753 11.491ZM22.3819 18.4813C22.3819 18.713 22.2898 18.9353 22.126 19.0991C21.9621 19.263 21.7399 19.3551 21.5081 19.3551C21.2764 19.3551 21.0541 19.263 20.8903 19.0991C20.7264 18.9353 20.6343 18.713 20.6343 18.4813H22.3819ZM11.2787 16.4777L6.90976 12.1087L8.14529 10.8732L12.5142 15.2421L11.2787 16.4777ZM6.90976 10.8732L11.2787 6.50427L12.5142 7.73981L8.14529 12.1087L6.90976 10.8732ZM7.52753 10.6172H16.2654V12.3648H7.52753V10.6172ZM22.3819 16.7337V18.4813H20.6343V16.7337H22.3819ZM16.2654 10.6172C17.8876 10.6172 19.4433 11.2616 20.5904 12.4087C21.7375 13.5557 22.3819 15.1115 22.3819 16.7337H20.6343C20.6343 15.575 20.174 14.4637 19.3547 13.6444C18.5354 12.8251 17.4241 12.3648 16.2654 12.3648V10.6172Z"
                                                    fill="white" />
                                            </g>
                                        </svg></span>
                                    Faqja kryesore
                                </button>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <div class="footer-bottom">
            <div class="row bg-white py-4 px-5 ">

                <div class="col-md-6 col-12 d-flex align-items-center">
                    <p class="text-muted mb-0">©2024 BOB. Te gjitha te drejtat e rezervuara</p>
                </div>
                <div class="col-md-6  col-12 text-md-end d-flex justify-content-md-end align-items-center">
                    <ul class="d-flex align-items-center mb-0">
                        <li class="list-unstyled px-4"> <a href="#"> Privacy & Policy</a>
                        </li>
                        <li class="list-unstyled px-4 "> <a href="#">Terms & Condition</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection