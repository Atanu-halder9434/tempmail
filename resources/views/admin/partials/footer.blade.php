<footer class="dashboard-footer">
    <div class="tm-copy-stack text-center">
        <p class="mb-0">&copy; <span data-year>2026</span></p>
        <p class="mb-0">| Version {{ env('SITE_VERSION', '2.5') }} |</p>
        <p class="mb-0"><a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) ?: url('/') }}</a></p>
        <p class="mb-0">Made by Arup with ❣️</p>
        <p class="mb-0">| Part of <a target="_blank" rel="noopener" href="https://mycyberworld.online">mycyberworld.online</a> | Portfolio: <a target="_blank" rel="noopener" href="https://arupdark.online">arupdark.online</a>|</p>
    </div>
</footer>
