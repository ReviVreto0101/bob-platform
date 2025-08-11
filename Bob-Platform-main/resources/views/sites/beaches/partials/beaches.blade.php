<!-- resources/views/partials/beaches.blade.php -->
@foreach($results as $beach)
<div class="result-card">
    <div class="row">
        <div class="col-md-4 position-relative">
            <img src="{{ asset('storage/' . $beach->beach->cover_image) }}" class="img-fluid" alt="Beach">
            <span class="price-badge">2,500 ALL / Çadër</span>
        </div>
        <div class="col-md-8 post-seach-description">
            <div class="post-text"> 
                <h5>{{ $beach->name }}</h5>
                <p class="location-beach"><img src="/assets/images/post-icon-location.png" class="img-fluid" alt="icon"/> {{ $beach->location }}</p>
                <p class="beach-description">{{ $beach->description }}</p>
            </div>
            <div class="post-buttons">
                <p><img src="/assets/images/info-post-icon.png" class="img-fluid" alt="info"> Pak vende kanë mbetur!</p>
                <button class="btn book-btn">Rezervo tani</button>
            </div>
        </div>
    </div>
</div>
@endforeach
