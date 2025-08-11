<footer class="footer">
    <div class="container">
        <div class="row mb-5">
            <div class="footer-logo"><img src="/assets/images/logo-black.svg" /></div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <p>@lang("Our vision is to provide convenience and help your sales business grow.")</p>
            </div>
            <div class="col-md-4 footer-links">
                <a href="{{ route('sites.about') }}">@lang("About us")</a>
                <a href="{{ route('sites.business') }}">@lang("List your business")</a>
            </div>
            <div class="col-md-4 social-icons">
                <a href="#"><img src="/assets/images/facebook.png" alt="facebook" /></a>
                <a href="#"><img src="/assets/images/instagram.png" alt="instagram" /></a>
                <a href="#"><img src="/assets/images/linkedin.png" alt="linkedin" /></a>
                <a href="#"><img src="/assets/images/x.png" alt="x" /></a>
            </div>
        </div>
        <hr>
        <div class="row mt-4 footer-bottom">
            <div class="col-md-6">
                <a href="#">@lang("Terms & Conditions")</a>
            </div>
            <div class="col-md-6 rights-reserved">
                <p class="text-muted mb-0">&copy;@lang("2024 BOB. All rights reserved.")</p>
            </div>
        </div>
    </div>
</footer>
</body>
<script src="{{ asset('/assets/global/js/app.js') }}"></script>
<script src="{{ asset('/assets/js/main-site.js') }}"></script>
</html>
