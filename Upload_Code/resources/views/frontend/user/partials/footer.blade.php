<footer class="dashboard-footer">
    <div class="row justify-content-between">
        <div class="col-auto">
            <p class="mb-0">
                &copy; <span data-year></span>
                <span class="tm-copy-sep">|</span>
                Version {{ env('SITE_VERSION', '2.5') }}
                <span class="tm-copy-sep">|</span>
                <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) ?: url('/') }}</a>
            </p>
        </div>
        <div class="col-auto">
            <p class="mb-0">
                Made by Arup
                <span class="tm-copy-sep">|</span>
                Part of <a href="https://mycyberworld.online" target="_blank" rel="noopener">mycyberworld.online</a>
                <span class="tm-copy-sep">|</span>
                Portfolio: <a href="https://arupdark.online" target="_blank" rel="noopener">arupdark.online</a>
            </p>
        </div>
    </div>
</footer>
