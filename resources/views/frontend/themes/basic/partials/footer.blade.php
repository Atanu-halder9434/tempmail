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
                <div class="col">
                    <div class="tm-brand-block">
                        <a href="{{ route('index') }}" class="logo tm-brand tm-brand-hl" aria-label="{{ getSetting('site_name') }}">
                            <img src="{{ asset('assets/themes/basic/img/logo-mark.svg') }}" alt="" class="tm-brand-mark" aria-hidden="true">
                            <span class="tm-brand-word">{{ str_replace(' ', '', getSetting('site_name') ?: 'Temp Mail') }}</span>
                        </a>
                        <div class="tm-copy-stack">
                            <p class="mb-0 tm-copy-line">&copy; <span data-year>2026</span></p>
                            <p class="mb-0 tm-copy-line">| Version {{ env('SITE_VERSION', '2.5') }} |</p>
                            <p class="mb-0 tm-copy-line"><a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) ?: url('/') }}</a></p>
                            <p class="mb-0 tm-copy-line">Made by Arup with <svg class="tm-heart" viewBox="0 0 24 24" width="11" height="11" role="img" aria-label="love"><path d="M12 20.5S4.8 16.2 3.1 12A5 5 0 0112 6.2 5 5 0 0120.9 12c-1.7 4.2-8.9 8.5-8.9 8.5z" fill="#f0506e"/></svg></p>
                            <p class="mb-0 tm-copy-line">| Part of <a href="https://mycyberworld.online" target="_blank" rel="noopener">mycyberworld.online</a> | Portfolio: <a href="https://arupdark.online" target="_blank" rel="noopener">arupdark.online</a>|</p>
                        </div>
                    </div>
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
</footer>
