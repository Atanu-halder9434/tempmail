/* One-click address change.
   The stock theme opens a "Change Email" modal (alias + domain + Update).
   This file turns the Change button into a single action: generate a random
   alias on the same domain and call the same endpoint the modal used.
   Nothing in app.js is modified - this only removes the modal trigger. */
(function () {
    'use strict';

    function randomAlias(len) {
        var chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        var out = '';
        for (var i = 0; i < (len || 10); i++) {
            out += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return out;
    }

    function toast(msg, isError) {
        var el = document.createElement('div');
        el.textContent = msg;
        el.style.cssText = [
            'position:fixed', 'left:50%', 'bottom:26px', 'transform:translateX(-50%)',
            'z-index:9999', 'padding:10px 18px', 'border-radius:999px',
            'font:600 13px/1.4 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif',
            'color:#fff', 'box-shadow:0 14px 34px -18px rgba(0,0,0,.85)',
            'background:' + (isError ? '#f0506e' : 'linear-gradient(135deg,#5b4bff,#9a6bff)'),
            'opacity:0', 'transition:opacity .18s ease'
        ].join(';');
        document.body.appendChild(el);
        requestAnimationFrame(function () { el.style.opacity = '1'; });
        setTimeout(function () {
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 220);
        }, 2200);
    }

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    function changeNow() {
        var input = document.getElementById('mainEmail');
        var btn = document.getElementById('change_email_btn');
        if (!input || !btn) return;

        var current = String(input.value || '').trim();
        var at = current.lastIndexOf('@');
        if (at < 1) {
            toast('No active address to change', true);
            return;
        }

        var domain = current.slice(at + 1);
        var name = randomAlias(10);
        var token = csrf();
        var base = (typeof BASE_PATH !== 'undefined' ? BASE_PATH : '/');

        btn.disabled = true;
        btn.classList.add('is-loading');

        fetch(base + 'change', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({ _token: token, name: name, domain: domain })
        })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (data) {
                    if (!res.ok) {
                        var msg = (data && data.message) || (data && data.errors && 'That alias is not allowed') || 'Could not change the address';
                        throw new Error(msg);
                    }
                    return data;
                });
            })
            .then(function (data) {
                var fresh = '';
                if (typeof data === 'string') fresh = data;
                else if (data && typeof data === 'object') fresh = data.email || data.mailbox || data.address || '';
                if (!fresh) fresh = name + '@' + domain;

                input.value = fresh;
                var hidden = document.getElementById('email_token');
                if (hidden) hidden.value = fresh;

                var refresh = document.getElementById('refresh');
                if (refresh) refresh.click();

                toast('New address: ' + fresh);
            })
            .catch(function (err) {
                toast(err && err.message ? err.message : 'Could not change the address', true);
            })
            .then(function () {
                btn.disabled = false;
                btn.classList.remove('is-loading');
            });
    }

    function init() {
        var btn = document.getElementById('change_email_btn');
        if (!btn) return;

        // the modal must never open from this button
        btn.removeAttribute('data-bs-toggle');
        btn.removeAttribute('data-bs-target');
        btn.removeAttribute('data-toggle');
        btn.removeAttribute('data-target');
        btn.setAttribute('title', 'Get a new random address');

        btn.addEventListener('click', function (ev) {
            ev.preventDefault();
            ev.stopImmediatePropagation();
            changeNow();
        }, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
