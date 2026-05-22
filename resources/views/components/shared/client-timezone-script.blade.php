<script>
    (function () {
        function getClientTimezone() {
            try {
                return Intl.DateTimeFormat().resolvedOptions().timeZone || '';
            } catch (_error) {
                return '';
            }
        }

        var tz = getClientTimezone();
        if (!tz) return;

        try {
            document.cookie = 'hb_tz=' + encodeURIComponent(tz) + '; path=/; max-age=31536000; samesite=lax';
        } catch (_error) {}

        if (!window.__hbTimezoneFetchPatched) {
            window.__hbTimezoneFetchPatched = true;
            var originalFetch = window.fetch ? window.fetch.bind(window) : null;
            if (originalFetch) {
                window.fetch = function (input, init) {
                    var requestInit = init || {};
                    var headers = new Headers(requestInit.headers || {});
                    if (!headers.has('X-Client-Timezone')) {
                        headers.set('X-Client-Timezone', tz);
                    }
                    requestInit.headers = headers;
                    return originalFetch(input, requestInit);
                };
            }
        }

        if (!window.__hbTimezoneXhrPatched) {
            window.__hbTimezoneXhrPatched = true;
            var originalOpen = XMLHttpRequest.prototype.open;
            XMLHttpRequest.prototype.open = function () {
                this.addEventListener('readystatechange', function () {
                    if (this.readyState === 1) {
                        try {
                            this.setRequestHeader('X-Client-Timezone', tz);
                        } catch (_error) {}
                    }
                });
                return originalOpen.apply(this, arguments);
            };
        }
    })();
</script>

