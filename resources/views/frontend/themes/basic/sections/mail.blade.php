<div class="header-wrapper">
    <div class="container">
        <div class="mail-wrapper">
            @if ($ad = ad('header_right'))
                <div class="ad ad-250x250">
                    {!! $ad !!}
                </div>
            @endif

            <div class="mail-selection mb-0">
                <h1 class="tm-address-title">Your Temporary Email Address</h1>
                <div class="mail-select" data-clipboard-target="#mainEmail">
                    <div class="mail-input">
                        <input id="mainEmail" type="text" value="{{ $current_mailbox ?? translate('landing') }}" readonly
                            aria-label="{{ translate('landing') }}" />
                        <input id="email_token" hidden value="{{ $current_mailbox_token ?? '' }}" />
                        <button type="button" class="mail-input-copy btn btn-secondary btn-copy"
                            data-clipboard-target="#mainEmail" aria-label="Copy email address">
                            <i class="fa-solid fa-copy" id="copyIcon"></i>
                            <svg class="tm-copy-svg" id="copySvg" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="8" y="8" width="12" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="2"></rect>
                                <path d="M4 16V6a2 2 0 0 1 2-2h10" fill="none" stroke="currentColor" stroke-width="2"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @if ($ad = ad('header_right'))
                <div class="ad ad-250x250">
                    {!! $ad !!}
                </div>
            @endif
        </div>
        @if ($ad = ad('header_bottom'))
            <div class="ad ad-h mx-auto mb-4 mt-3">
                {!! $ad !!}
            </div>
        @endif

        <p class="header-text lead mt-4">
            Forget about spam, advertising mailings, hacking and attacking robots. Keep your real mailbox clean and secure. Temp Mail provides temporary, secure, anonymous, free, disposable email address.
        </p>
        <div class="tm-actions-bar">
            <button type="button" class="mail-action btn btn-light btn-md btn-copy"
                data-clipboard-target="#mainEmail" aria-label="{{ translate('Copy') }}">
                <i class="far fa-clone"></i> <span class="mail-action-text">Copy</span>
            </button>
            <button type="button" id="refresh" class="mail-action btn btn-light btn-md"
                aria-label="{{ translate('Refresh') }}">
                <i class="fas fa-redo-alt"></i> <span class="mail-action-text">{{ translate('Refresh') }}</span>
            </button>
            <button type="button" class="mail-action btn btn-light btn-md" data-bs-toggle="modal"
                data-bs-target="#changeEmail" id="change_email_btn" aria-label="{{ translate('Change') }}">
                <i class="fa-solid fa-pen-to-square"></i> <span
                    class="mail-action-text">{{ translate('Change') }}</span>
            </button>
            <button type="button" class="mail-action btn btn-light btn-md kill request-button"
                id='delete' aria-label="{{ translate('Delete') }}">
                <i class="fa fa-times"></i> <span class="mail-action-text">{{ translate('Delete') }}</span>
            </button>
            <button type="button" class="mail-action btn btn-light btn-md" id="show_qr_code"
                aria-label="{{ translate('QR Code') }}">
                <i class="fa-solid fa-qrcode"></i> <span class="mail-action-text">{{ translate('QR Code') }}</span>
            </button>
            <button type="button" class="mail-action btn btn-light btn-md" id="show_history"
                aria-label="{{ translate('History') }}">
                <i class="fa-solid fa-clock-rotate-left"></i> <span class="mail-action-text">{{ translate('History') }}</span>
            </button>
        </div>
    </div>
</div>

@if (isPluginEnabled('recaptcha_invisible'))
    <div id='recaptcha' class="g-recaptcha" data-tabindex="100" data-sitekey="{{ env('ROCAPTCHA_SITEKEY_INVISIBLE') }}"
        data-callback="myCallback" data-size="invisible">
    </div>
    <input type="hidden" id="captcha-response" name="captcha-response" />

    @push('scripts')
        <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback" async defer></script>

        <script>
            window.check_recaptcha = false;
            var onloadCallback = function() {
                grecaptcha.execute();
            };
        </script>
    @endpush
@else
    @push('scripts')
        <script>
            window.check_recaptcha = true;
        </script>
    @endpush
@endif
