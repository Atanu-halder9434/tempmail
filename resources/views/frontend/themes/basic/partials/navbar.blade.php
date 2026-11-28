<div class="tm-privacy-banner">
    <div class="container">
        <p class="tm-privacy-banner-text mb-0">Use Temp Mail to maintain your privacy and keep yourself anonymous</p>
    </div>
</div>
<!-- Start Nav -->
<nav class="nav">
    <div class="container">
        <div class="nav-inner">
            <a href="{{ route('index') }}" class="logo tm-brand" aria-label="{{ getSetting('site_name') }}">
                <img src="{{ asset('assets/themes/basic/img/logo-mark.svg') }}" alt="" class="tm-brand-mark" aria-hidden="true">
                <span class="tm-brand-word">{{ str_replace(' ', '', getSetting('site_name') ?: 'Temp Mail') }}</span>
            </a>
            <!-- End Logo -->
            <!-- Start Nav Actions SM -->
            <div class="nav-actions-sm">
                @if (getAllLanguages()->count() > 1)

                    <!-- Start Language -->
                    <div class="language me-4" dropdown>
                        <!-- Start Language Button -->
                        <div class="language-button">
                            <i class="fa-solid fa-language"></i>
                        </div>

                        <!-- End Language Button -->
                        <div class="language-menu" data-simplebar>
                            @foreach (getAllLanguages() as $language)
                                <a class="@if (getCurrentLang() == $language->code) active @endif" rel="alternate"
                                    hreflang="{{ $language->code }}"
                                    href="{{ LaravelLocalization::getLocalizedURL($language->code, null, [], true) }}">
                                    <div class="language-img">
                                        <img alt="{{ $language->code }}"
                                            src="{{ asset('assets/img/flags/' . $language->code . '.png') }}">
                                    </div>
                                    <span class="language">{{ $language->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <!-- End Language -->
                @endif
                <!-- Start Nav Menu Button -->
                <div class="nav-menu-button">
                    <i class="fa fa-bars fa-lg"></i>
                </div>
                <!-- End Nav Menu Button -->
            </div>
            <!-- End Nav Actions SM -->
            <!-- Start Nav Menu -->
            <div class="nav-menu">
                <div class="overlay"></div>
                <div class="nav-menu-scroller">
                    <div class="nav-menu-body">
                        <div class="row row-cols-auto justify-content-between flex-nowrap mb-5 d-xl-none">

                            <div class="col col ms-auto">
                                <div class="nav-menu-close">
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                        </div>

                        <div class="nav-actions">
                            @if (getAllLanguages()->count() > 1)
                                <!-- Start Language -->
                                <div class="language d-none d-xl-flex me-2" dropdown>
                                    <!-- Start Language Button -->
                                    <div class="language-button">
                                        <i class="fa-solid fa-language"></i>
                                    </div>
                                    <!-- End Language Button -->
                                    <div class="language-menu" data-simplebar>
                                        @foreach (getAllLanguages() as $language)
                                            <a class="@if (getCurrentLang() == $language->code) active @endif" rel="alternate"
                                                hreflang="{{ $language->code }}"
                                                href="{{ LaravelLocalization::getLocalizedURL($language->code, null, [], true) }}">
                                                <div class="language-img">
                                                    <img alt="{{ $language->code }}"
                                                        src="{{ asset('assets/img/flags/' . $language->code . '.png') }}">
                                                </div>
                                                <span class="language">{{ $language->name }}</span>
                                            </a>
                                        @endforeach
                                    </div>

                                </div>
                                <!-- End Language -->
                            @endif

                            <div class="nav-links">
                                @foreach ($menus ?? [] as $menu)
                                    @if (SubMenus($menu->id)->count() == 0)
                                        <a @if ($menu->is_external) target="_blank" @endif
                                            href="{{ $menu->url }}" class="nav-link">{!! $menu->icon !!}
                                            {{ $menu->name }}</a>
                                    @else
                                        <div class="nav-drop" dropdown>
                                            <div class="nav-drop-btn nav-link">
                                                {{ $menu->name }}
                                                <i class="fas fa-chevron-down fa-sm ms-2 me-2 me-xl-0"></i>
                                            </div>
                                            <div class="nav-drop-menu mt-2">
                                                @foreach (SubMenus($menu->id) as $submenu)
                                                    <a @if ($submenu->is_external) target="_blank" @endif
                                                        href="{{ $submenu->url }}"
                                                        class="nav-link ">{!! $submenu->icon !!}
                                                        {{ $submenu->name }}</a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                            </div>

                            @auth
                                <a class="btn btn-secondary btn-md" href="{{ route('dashboard') }}">
                                    {{ translate('Dashboard', 'general') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Nav Menu -->
            <button type="button" class="tm-theme-toggle" id="tmThemeToggle" aria-label="Toggle dark or light mode" title="Dark / light mode">
                <svg class="tm-ic-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19"></path>
                </svg>
                <svg class="tm-ic-moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 14.5A8.5 8.5 0 019.5 4a8.5 8.5 0 1010.5 10.5z"></path>
                </svg>
            </button>
        </div>
        <!-- End Nav Inner -->
    </div>
</nav>
<!-- End Nav -->

<script>
(function () {
    var KEY = 'tm-theme';
    var root = document.documentElement;
    try { var saved = localStorage.getItem(KEY); if (saved) root.setAttribute('data-theme', saved); } catch (e) {}
    function current() {
        var t = root.getAttribute('data-theme');
        if (t) return t;
        return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    }
    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest ? ev.target.closest('#tmThemeToggle') : null;
        if (!btn) return;
        ev.preventDefault();
        var next = current() === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem(KEY, next); } catch (e) {}
    });
})();
</script>
