<div class="go-up">
    <i class="fa fa-chevron-up"></i>
</div>
@if (getSetting('enable_cookie'))
    <div class="cookies" id="cookieConsent">
        <h5>{{ translate('Do you accept cookies?', 'general') }}</h5>
        <p class="cookies-text my-3">
            {{ translate(
                'We use cookies to enhance your browsing experience. By using this site, you consent to our cookie policy.',
                'general',
            ) }}
        </p>
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary w-50 me-3" id="acceptCookie">{{ translate('I Accept', 'general') }}</button>
            <a href="{{ getSetting('cookie_policy') }}" class="btn btn-danger w-50">{{ translate('More', 'general') }}</a>
        </div>
    </div>
@endif

<footer class="footer">
    <div class="footer-upper">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 align-items-center g-4">
                <div class="col d-flex justify-content-center justify-content-sm-start">
                    <a href="{{ route('index') }}" class="logo tm-brand">
                        <span class="tm-brand-mark"><i class="fa-solid fa-envelope-open-text"></i></span>
                        <span class="tm-brand-text">TEMPMAIL</span>
                    </a>
                </div>
                <div class="col d-flex justify-content-center justify-content-sm-end">
                    <div class="footer-links">
                        @foreach ($menus ?? [] as $menu)
                            <a @if ($menu->is_external) target="_blank" @endif
                                href="{{ $menu->url }}">{!! $menu->icon !!}
                                {{ $menu->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-lower">
        <div class="container">
            <div class="tm-copy-stack">
                <p class="mb-1 tm-copy-meta">
                    &copy;
                    <span class="tm-copy-sep">|</span>
                    Version {{ env('SITE_VERSION', '2.5') }}
                    <span class="tm-copy-sep">|</span>
                    <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) ?: url('/') }}</a>
                </p>
                <p class="mb-0 tm-copy-credits">
                    Made by Arup
                    <span class="tm-copy-sep">|</span>
                    Part of <a href="https://mycyberworld.online" target="_blank" rel="noopener">mycyberworld.online</a>
                    <span class="tm-copy-sep">|</span>
                    Portfolio: <a href="https://arupdark.online" target="_blank" rel="noopener">arupdark.online</a>
                </p>
            </div>
        </div>
    </div>
</footer>
