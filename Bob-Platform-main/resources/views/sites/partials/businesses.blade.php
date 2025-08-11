<!-- resources/views/partials/businesses.blade.php -->
@foreach($businesses as $business)
<div class="col-md-4 mb-3">
    <a href="{{ route('sites.beach.single') }}">
        <div class="card">
            <div class="cart-header">
                <h5 class="card-title">{{ $business->beach->name}}</h5>
            </div>
            <div class="post-image-favorite">
                <img src="{{ asset('storage/' . $business->beach->cover_image) }}" class="card-img-top" alt="...">
                <div class="location-post d-flex">
                    <img src="/assets/images/post-location.png" alt="location">
                    <p>{{ $business->location}}</p>
                </div>
                <div class="favorite-post-icon">
                    <a href="#">
                        <i class="fa-regular fa-heart"></i>
                    </a>
                </div>
            </div>
            <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                <p class="card-text">Rezervo tani</p>
                <a href="#" class="btn btn-primary">2,500 ALL/Çadër</a>
            </div>
        </div>
    </a>
</div>
@endforeach
