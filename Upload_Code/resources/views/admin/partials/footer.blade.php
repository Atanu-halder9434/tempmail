<footer class="dashboard-footer">
    <div class="row justify-content-between">
        <div class="col-auto">
            <p class="mb-0">{{ env('APP_NAME') }} &copy; <span data-year></span>
                | Version {{ env('SITE_VERSION', '2.5') }}
                | <a href="{{ url('/') }}">{{ parse_url(url('/'), PHP_URL_HOST) ?: url('/') }}</a></p>
        </div>
        <div class="col-auto">
            <p class="mb-0">Made by Arup | Part of <a target="_blank" rel="noopener" href="https://mycyberworld.online">mycyberworld.online</a> | Portfolio: <a target="_blank" rel="noopener" href="https://arupdark.online">arupdark.online</a></p>
        </div>
    </div>
</footer>
