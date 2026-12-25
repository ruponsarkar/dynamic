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
                <a href="{{ url('journals') }}"><i class="bi bi-journals" aria-hidden="true"></i> Our journals</a>
                <a href="{{ route('article.search') }}"><i class="bi bi-search" aria-hidden="true"></i> Search articles</a>
                <a href="{{ url('about-us') }}"><i class="bi bi-info-circle" aria-hidden="true"></i> About us</a>
                <a href="{{ url('join-reviewer') }}"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Join as a reviewer</a>
                <a href="{{ url('join-editor') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> Join as an editor</a>
            </div>
            <div>
                <h2>For authors</h2>
                <a href="{{ url('instructons-for-authors') }}"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Author guidelines</a>
                <a href="{{ url('submit-article') }}"><i class="bi bi-send" aria-hidden="true"></i> Submit a manuscript</a>
                <a href="{{ url('processing-fee') }}"><i class="bi bi-cash-coin" aria-hidden="true"></i> Publication charges</a>
                <a href="{{ url('payments') }}"><i class="bi bi-credit-card" aria-hidden="true"></i> Payments</a>
                <a href="{{ url('copyrights') }}"><i class="bi bi-c-circle" aria-hidden="true"></i> Copyright</a>
            </div>
            <div>
                <h2>Contact</h2>
                @if(config('brand.address'))<p><i class="bi bi-geo-alt" aria-hidden="true"></i> <span>{{ config('brand.address') }}</span></p>@endif
                @if($brandPhoneDigits)<a href="tel:+{{ $brandPhoneDigits }}"><i class="bi bi-telephone" aria-hidden="true"></i> {{ config('brand.phone') }}</a>@endif
                @if(config('brand.email'))<a href="mailto:{{ config('brand.email') }}"><i class="bi bi-envelope" aria-hidden="true"></i> {{ config('brand.email') }}</a>@endif
                <a href="{{ url('contact-us') }}"><i class="bi bi-chat-dots" aria-hidden="true"></i> Contact the editorial team</a>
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
