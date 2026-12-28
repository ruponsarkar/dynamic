@php
    $brandPhoneDigits = preg_replace('/\D/', '', (string) config('brand.phone'));
@endphp
<footer class="dam-footer">
    <div class="container">
        <div class="dam-footer-grid">
            <div>
                @include('partials.brand')
                <p class="dam-footer-tagline">{{ config('brand.tagline') }}</p>
                <div class="dam-social">
                    @if(config('brand.facebook'))<a href="{{ config('brand.facebook') }}" aria-label="{{ config('brand.name') }} on Facebook" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook" aria-hidden="true"></i></a>@endif
                    @if(config('brand.instagram'))<a href="{{ config('brand.instagram') }}" aria-label="{{ config('brand.name') }} on Instagram" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram" aria-hidden="true"></i></a>@endif
                    @if($brandPhoneDigits)<a href="https://wa.me/{{ $brandPhoneDigits }}" aria-label="Contact {{ config('brand.name') }} on WhatsApp" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>@endif
                </div>
            </div>
            <div>
                <h2>Explore</h2>
                <a href="{{ url('journals') }}">Our journals</a>
                <a href="{{ route('article.search') }}">Search articles</a>
                <a href="{{ url('about-us') }}">About us</a>
                <a href="{{ url('join-reviewer') }}">Join as a reviewer</a>
                <a href="{{ url('join-editor') }}">Join as an editor</a>
            </div>
            <div>
                <h2>For authors</h2>
                <a href="{{ url('instructons-for-authors') }}">Author guidelines</a>
                <a href="{{ url('submit-article') }}">Submit a manuscript</a>
                <a href="{{ url('processing-fee') }}">Publication charges</a>
                <a href="{{ url('payments') }}">Payments</a>
                <a href="{{ url('copyrights') }}">Copyright</a>
            </div>
            <div>
                <h2>Contact</h2>
                @if(config('brand.address'))<p><span>{{ config('brand.address') }}</span></p>@endif
                @if($brandPhoneDigits)<a href="tel:+{{ $brandPhoneDigits }}">{{ config('brand.phone') }}</a>@endif
                @if(config('brand.email'))<a href="mailto:{{ config('brand.email') }}">{{ config('brand.email') }}</a>@endif
                <a href="{{ url('contact-us') }}">Contact the editorial team</a>
            </div>
        </div>
        <div class="dam-footer-bottom">
            <span>© {{ date('Y') }} {{ config('brand.full_name') }}</span>
            <a href="https://creativecommons.org/licenses/by/4.0/legalcode">Creative Commons license</a>
            <a href="{{ url('privacy-policy') }}">Privacy policy</a>
            <span>Developed by <a href="https://pageuptechnologies.com">PageUp Technologies</a></span>
        </div>
    </div>
</footer>
