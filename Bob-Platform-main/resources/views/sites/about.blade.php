@extends('sites.layouts.master')

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection
@section('content')
    <div class="white-background">
        <section class="about-banner">
            <div class="container banner-beach">
                <div class="image-banner-about">
                    <div class="window-banner">
                        <img src="/assets/images/about-banner.png" />
                    </div>
                </div>
            </div>
        </section>
        <div class="container who-we-are-section-container">
            <div class="row align-items-center">
                <h2 class="section-title text-center about-title">@lang("Vacation like BOB")</h2>
                <div class="col-md-6">
                    <div class="who-we-are-section">
                        <h3 class="why-we-are-text">@lang("Who we are")</h3>
                        <p class="about-subtitle">@lang("Lorem ipsum dolor sit amet, consectetur adipiscing elit...")</p>
                        <p>@lang("Lorem ipsum is placeholder text commonly used in the graphic, print, and publishing industries for
                            'previewing layouts and visual mockups. Lorem ipsum is placeholder text commonly used in the graphic
                            'print, and publishing industries for previewing layouts and visual mockups.")</p>
                        <p>@lang("Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus suscipit erat eu tristique
                            'vestibulum. Vivamus tincidunt ipsum eu elementum vulputate, velit magna ultricies nisl in cursus ut
                            'odio aliquet elit. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus
                            'mus.")</p>
                        <p>@lang("Insectetur adipiscing elit. Vivamus suscipit erat eu tristique vestibulum. Vivamus tincidunt ipsum eu
                            'elementum vulputate, velit magna ultricies nisl in cursus ut odio aliquet elit. Morbi pulvinar,
                            'nulla non posuere ullamcorper, velit justo facilisis est, sed tempus nulla nisl nec velit.")</p>
                    </div>
                </div>
                <div class="col-md-6 class-phone-mockup">
                    <img src="/assets/images/phone.png" alt="Phone Mockup" class="img-fluid phone-mockup">
                </div>
            </div>
        </div>
        <div class="container our-vision">
            <div class="row align-items-center">
                <div class="col-md-6 p-4">
                    <h2 class="section-title">@lang("Our mission")</h2>
                    <p class="vision-subtitle">@lang("Lorem ipsum dolor sit amet, consectetur adipiscing elit...")</p>
                    <p>@lang("Lorem ipsum is placeholder text commonly used in the graphic, print, and publishing industries for
                        'previewing layouts and visual mockups. Lorem ipsum is placeholder text commonly used in the graphic,
                        'print, and publishing industries for previewing layouts and visual mockups.")</p>
                    <p>@lang("Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod erat eu nisi tincidunt, nec
                        'feugiat sapien pharetra. Vivamus euismod erat eu nisi tincidunt, nec feugiat sapien pharetra.")</p>
                </div>
                <div class="col-md-6 text-right p-0 image-vision">
                    <img src="/assets/images/ksamil-about.png" alt="Beach" class="img-fluid rounded-end">
                </div>
            </div>
        </div>
        <div class="container what-we-offer">
            <h2 class="section-title">@lang("What does BOB.al offer?")</h2>
            <div class="row">
                <div class="col-md-12">
                    <div class="feature">
                        <h4 class="feature-title">@lang("Incredible choice")</h4>
                        <p>@lang("Whether you want to stay in a chic city apartment, a luxury beach resort or a cosy B&B in the 
                            'countryside, BOB.al provides you with amazing diversity and breadth of choice – all in one place.")
                        </p>
                    </div>
                    <div class="feature">
                        <h4 class="feature-title">@lang("Low rates")</h4>
                        <p>@lang("BOB.al guarantees to offer you the best available rates. And with our promise to price match, you can
                            'rest assured that you're always getting a great deal.")</p>
                    </div>
                    <div class="feature">
                        <h4 class="feature-title">@lang("Instant confirmation")</h4>
                        <p>@lang("At BOB.al, every reservation is instantly confirmed. Once you've found your perfect stay, a few
                            'clicks are all it takes.")</p>
                    </div>
                    <div class="feature">
                        <h4 class="feature-title">@lang("No reservation fees")</h4>
                        <p>@lang("We don't charge you any booking fees or add any administrative charges. And in many cases, your
                            'booking can be cancelled free of charge.")</p>
                    </div>
                    <div class="feature">
                        <h4 class="feature-title">@lang("Secure booking")</h4>
                        <p>@lang("We facilitate hundreds of thousands of transactions every day through our secure platform, and work
                            'to the highest standards to guarantee your privacy. For further details, please check our Privacy
                            'Statement.")</p>
                    </div>
                    <div class="feature">
                        <h4 class="feature-title">@lang("24/7 support")</h4>
                        <p>@lang("Whether you've just booked or are already enjoying your trip, our customer experience team are on
                            'hand around the clock to answer your questions and advocate on your behalf in more than 40 
                            'languages. Make sure to check out our FAQ for travellers.")</p>
                    </div>
                </div>
            </div>
        </div>
        <section>
            <div class="container">
                <div class="promo-section text-white text-center d-flex align-items-center justify-content-center">
                    <div class="row">
                        <div
                            class="col-md-6 d-flex flex-column align-items-start justify-content-center banner-section-bottom">
                            <h2 class="">@lang("No. 1 software for managing beach umbrellas in Albania")</h2>
                            <a href="http://127.0.0.1:8000/about-us" class="btn btn-learn-more btn-dark mt-3">@lang("Learn more")</a>
                            </div>
                        <div class="col-md-6">
                            <img src="/assets/images/laptop.svg" alt="Laptop Image">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
