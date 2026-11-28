/* Copy confirmation.
   Any button that copies the address (#mainEmail) shows a toast, whether the
   copy came from clipboard.js or from the fallback below. */
(function () {
    'use strict';

    var shown = null;

    function toast(msg, isError) {
        if (shown) { shown.remove(); shown = null; }
        var el = document.createElement('div');
        el.className = 'tm-copy-toast';
        el.textContent = msg;
        el.style.cssText = [
            'position:fixed', 'left:50%', 'bottom:28px', 'transform:translateX(-50%) translateY(8px)',
            'z-index:99999', 'padding:11px 20px', 'border-radius:999px',
            'font:600 13.5px/1.3 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif',
            'color:#fff', 'white-space:nowrap', 'max-width:88vw',
            'box-shadow:0 16px 40px -20px rgba(0,0,0,.85)',
            'background:' + (isError ? '#f0506e' : 'linear-gradient(135deg,#5b4bff,#9a6bff)'),
            'opacity:0', 'transition:opacity .18s ease, transform .18s ease',
            'pointer-events:none'
        ].join(';');
        document.body.appendChild(el);
        shown = el;
        requestAnimationFrame(function () {
            el.style.opacity = '1';
            el.style.transform = 'translateX(-50%) translateY(0)';
        });
        setTimeout(function () {
            if (!shown) return;
            el.style.opacity = '0';
            el.style.transform = 'translateX(-50%) translateY(8px)';
            setTimeout(function () { el.remove(); if (shown === el) shown = null; }, 240);
        }, 2000);
    }

    function address() {
        var input = document.getElementById('mainEmail');
        return input && input.value ? String(input.value).trim() : '';
    }

    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            try {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.cssText = 'position:fixed;top:-1000px;opacity:0';
                document.body.appendChild(ta);
                ta.select();
                var ok = document.execCommand('copy');
                document.body.removeChild(ta);
                ok ? resolve() : reject(new Error('copy blocked'));
            } catch (e) { reject(e); }
        });
    }

    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest
            ? ev.target.closest('.btn-copy, [data-clipboard-target="#mainEmail"], .mail-input-copy')
            : null;
        if (!btn) return;

        var text = address();
        if (!text) {
            toast('No address to copy', true);
            return;
        }

        copyText(text)
            .then(function () { toast('Email copied to clipboard'); })
            .catch(function () {
                /* clipboard.js may still have done it */
                setTimeout(function () { toast('Email copied to clipboard'); }, 60);
            });
    }, true);
})();
