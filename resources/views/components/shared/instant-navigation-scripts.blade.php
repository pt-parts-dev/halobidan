<script>
    (function () {
        var transitionProfile = 'slide';

        function setTransitionProfile(profile) {
            transitionProfile = profile === 'fade' ? 'fade' : 'slide';
        }

        function ensurePageTransitionStyle() {
            if (document.getElementById('hb-soft-nav-transition-style')) return;
            var style = document.createElement('style');
            style.id = 'hb-soft-nav-transition-style';
            style.textContent = [
                '.hb-soft-nav-stage{position:relative;overflow-x:hidden;}',
                '.hb-soft-nav-anim-out,.hb-soft-nav-anim-in{will-change:transform,opacity;backface-visibility:hidden;}',
                '.hb-soft-nav-anim-out{animation:hbSoftNavOut .22s cubic-bezier(.33,1,.68,1) both;}',
                '.hb-soft-nav-anim-in{animation:hbSoftNavIn .3s cubic-bezier(.22,1,.36,1) both;}',
                '.hb-soft-nav-profile-fade.hb-soft-nav-anim-out{animation:hbSoftNavOutFade .26s cubic-bezier(.33,1,.68,1) both;}',
                '.hb-soft-nav-profile-fade.hb-soft-nav-anim-in{animation:hbSoftNavInFade .34s cubic-bezier(.22,1,.36,1) both;}',
                '@keyframes hbSoftNavOut{from{transform:none;opacity:1;}to{transform:none;opacity:.96;}}',
                '@keyframes hbSoftNavIn{from{transform:none;opacity:.94;}to{transform:none;opacity:1;}}',
                '@keyframes hbSoftNavOutFade{from{transform:none;opacity:1;}to{transform:none;opacity:.94;}}',
                '@keyframes hbSoftNavInFade{from{transform:none;opacity:.9;}to{transform:none;opacity:1;}}',
                '@media (prefers-reduced-motion: reduce){.hb-soft-nav-anim-out,.hb-soft-nav-anim-in{animation:none !important;}}',
            ].join('');
            document.head.appendChild(style);
        }

        function getTransitionTargets() {
            var hasDualTargets = !!(topbarSelector && mainSelector);
            if (hasDualTargets) {
                return [
                    document.querySelector(topbarSelector),
                    document.querySelector(mainSelector),
                ].filter(Boolean);
            }
            return [document.querySelector(contentSelector)].filter(Boolean);
        }

        function stageTransitionTarget(el) {
            if (!el) return;
            el.classList.add('hb-soft-nav-stage');
        }

        function animateOutCurrentPage() {
            var targets = getTransitionTargets();
            if (!targets.length) return Promise.resolve();
            ensurePageTransitionStyle();
            var primary = targets[targets.length - 1];
            targets.forEach(function (el) {
                stageTransitionTarget(el);
                el.classList.remove('hb-soft-nav-anim-in');
                el.classList.toggle('hb-soft-nav-profile-fade', transitionProfile === 'fade');
                el.classList.add('hb-soft-nav-anim-out');
            });
            return new Promise(function (resolve) {
                var done = false;
                var finish = function () {
                    if (done) return;
                    done = true;
                    resolve();
                };
                if (primary) {
                    primary.addEventListener('animationend', finish, { once: true });
                }
                window.setTimeout(finish, 260);
            });
        }

        function animateInIncomingPage() {
            var targets = getTransitionTargets();
            if (!targets.length) return;
            ensurePageTransitionStyle();
            targets.forEach(function (el) {
                stageTransitionTarget(el);
                el.classList.remove('hb-soft-nav-anim-out');
                el.classList.toggle('hb-soft-nav-profile-fade', transitionProfile === 'fade');
                el.classList.add('hb-soft-nav-anim-in');
                var clear = function () {
                    el.classList.remove('hb-soft-nav-anim-in');
                    el.classList.remove('hb-soft-nav-profile-fade');
                };
                el.addEventListener('animationend', clear, { once: true });
                window.setTimeout(clear, 360);
            });
        }

        var loader = document.querySelector('[data-hb-nav-loader]');
        if (loader) {
            loader.classList.remove('is-visible');
            loader.setAttribute('hidden', 'hidden');
            loader.style.display = 'none';
        }

        var prefetched = new Set();
        var prefetchBudget = 32;

        function normalizeUrl(href) {
            try {
                return new URL(href, window.location.origin);
            } catch (_error) {
                return null;
            }
        }

        function isPrefetchable(link) {
            if (!link) return false;
            if (link.target === '_blank' || link.hasAttribute('download')) return false;
            if (link.dataset.noPrefetch !== undefined) return false;

            var href = link.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return false;
            if (href.includes('/logout') || href.includes('/exit')) return false;

            var url = normalizeUrl(href);
            if (!url) return false;
            if (url.origin !== window.location.origin) return false;
            if (url.pathname === window.location.pathname && url.search === window.location.search) return false;
            return true;
        }

        function prefetchLink(link) {
            if (!isPrefetchable(link)) return;
            if (prefetchBudget <= 0) return;

            var url = normalizeUrl(link.href);
            if (!url) return;
            var key = url.pathname + url.search;
            if (prefetched.has(key)) return;
            prefetched.add(key);
            prefetchBudget -= 1;

            var prefetchTag = document.createElement('link');
            prefetchTag.rel = 'prefetch';
            prefetchTag.as = 'document';
            prefetchTag.href = url.href;
            document.head.appendChild(prefetchTag);
        }

        function setupLink(link) {
            if (!isPrefetchable(link) || link.dataset.prefetchReady === '1') return;
            link.dataset.prefetchReady = '1';
            link.addEventListener('pointerenter', function () { prefetchLink(link); }, { passive: true });
            link.addEventListener('focus', function () { prefetchLink(link); }, { passive: true });
            link.addEventListener('touchstart', function () { prefetchLink(link); }, { passive: true });
        }

        function setupAllLinks(root) {
            (root || document).querySelectorAll('a[href]').forEach(setupLink);
        }

        setupAllLinks(document);

        if ('MutationObserver' in window) {
            var observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (!(node instanceof HTMLElement)) return;
                        if (node.matches && node.matches('a[href]')) {
                            setupLink(node);
                        } else {
                            setupAllLinks(node);
                        }
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    prefetchLink(entry.target);
                    io.unobserve(entry.target);
                });
            }, { rootMargin: '180px 0px' });

            document.querySelectorAll('a[href]').forEach(function (link) {
                if (isPrefetchable(link)) io.observe(link);
            });
        }

        var softNavEnabled = document.body.dataset.softNavEnabled === '1';
        if (!softNavEnabled) return;
        var backgroundRevalidateEnabled = document.body.dataset.softNavBackgroundRevalidate !== '0';
        var isStandalonePwa = window.matchMedia && window.matchMedia('(display-mode: standalone)').matches;
        var navStackStorageKey = 'hb-soft-nav-stack:v1';

        var contentSelector = document.body.dataset.softNavContentSelector || '[data-soft-nav-content]';
        var topbarSelector = document.body.dataset.softNavTopbarSelector || '';
        var mainSelector = document.body.dataset.softNavMainSelector || '';
        var syncSelector = document.body.dataset.softNavSyncSelector || '[data-soft-nav-sync]';
        var shellUrl = document.body.dataset.softNavShellUrl || '';
        var isNavigating = false;
        var pageCacheKeyPrefix = 'hb-soft-nav-cache:v2:';
        var pageCacheTtlMs = 30 * 60 * 1000;
        var homeButton = document.querySelector('[data-soft-nav-home="1"][data-soft-nav-target]');
        var homeTargetUrl = homeButton ? normalizeUrl(homeButton.getAttribute('data-soft-nav-target') || '') : null;
        var homeSnapshotHtml = null;
        var homeSnapshotStorageKey = homeTargetUrl ? 'hb-soft-nav-home-snapshot:' + urlWithoutHash(homeTargetUrl.href) : '';

        function readNavStack() {
            try {
                var raw = window.sessionStorage.getItem(navStackStorageKey);
                var parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (_error) {
                return [];
            }
        }

        function writeNavStack(stack) {
            try {
                window.sessionStorage.setItem(navStackStorageKey, JSON.stringify(stack.slice(-50)));
            } catch (_error) {}
        }

        function pushNavStack(url) {
            var stack = readNavStack();
            if (!stack.length || stack[stack.length - 1] !== url) {
                stack.push(url);
                writeNavStack(stack);
            }
        }

        function popNavStackToPrevious() {
            var stack = readNavStack();
            if (stack.length <= 1) return null;
            stack.pop();
            var previous = stack[stack.length - 1] || null;
            writeNavStack(stack);
            return previous;
        }

        if (homeSnapshotStorageKey) {
            try {
                var savedHomeSnapshot = window.sessionStorage.getItem(homeSnapshotStorageKey);
                if (savedHomeSnapshot) {
                    homeSnapshotHtml = savedHomeSnapshot;
                }
            } catch (_error) {}
        }

        if (homeTargetUrl && samePath(window.location.href, homeTargetUrl.href)) {
            try {
                var initialHomeHtml = document.documentElement.outerHTML;
                homeSnapshotHtml = initialHomeHtml;
                if (homeSnapshotStorageKey) {
                    window.sessionStorage.setItem(homeSnapshotStorageKey, initialHomeHtml);
                }
            } catch (_error) {}
        }

        pushNavStack(window.history.state && window.history.state.target ? window.history.state.target : window.location.href);

        function shouldHandleSoftNav(link, event) {
            if (!link) return false;
            if (event.defaultPrevented) return false;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
            if (link.target === '_blank' || link.hasAttribute('download')) return false;
            if (link.dataset.noSoftNav !== undefined) return false;

            var href = link.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return false;
            if (href.includes('/logout') || href.includes('/exit')) return false;

            var url = normalizeUrl(href);
            if (!url) return false;
            if (url.origin !== window.location.origin) return false;
            return true;
        }

        function runScriptsIn(el) {
            if (!el) return;
            el.querySelectorAll('script').forEach(function (oldScript) {
                var script = document.createElement('script');
                Array.from(oldScript.attributes).forEach(function (attr) {
                    script.setAttribute(attr.name, attr.value);
                });
                script.text = oldScript.text || '';
                oldScript.replaceWith(script);
            });
        }

        function urlWithoutHash(href) {
            return href.split('#')[0];
        }

        function samePath(a, b) {
            var left = normalizeUrl(a);
            var right = normalizeUrl(b);
            if (!left || !right) return false;
            return left.origin === right.origin && left.pathname === right.pathname && left.search === right.search;
        }

        function hashText(text) {
            var hash = 5381;
            for (var i = 0; i < text.length; i += 1) {
                hash = ((hash << 5) + hash) ^ text.charCodeAt(i);
            }
            return (hash >>> 0).toString(16);
        }

        function cacheKeyForUrl(url) {
            return pageCacheKeyPrefix + urlWithoutHash(url);
        }

        function readPageCache(url) {
            try {
                var raw = window.localStorage.getItem(cacheKeyForUrl(url));
                if (!raw) return null;
                var parsed = JSON.parse(raw);
                if (!parsed || typeof parsed.html !== 'string') return null;
                if (!parsed.updatedAt || (Date.now() - Number(parsed.updatedAt)) > pageCacheTtlMs) {
                    window.localStorage.removeItem(cacheKeyForUrl(url));
                    return null;
                }
                return parsed;
            } catch (_error) {
                return null;
            }
        }

        function writePageCache(url, html) {
            try {
                var payload = {
                    html: html,
                    hash: hashText(html),
                    updatedAt: Date.now(),
                };
                window.localStorage.setItem(cacheKeyForUrl(url), JSON.stringify(payload));
                return payload;
            } catch (_error) {
                return null;
            }
        }

        function hasBlockingOverlayOpen() {
            return !!document.querySelector([
                '[data-anc-modal].is-open',
                '[data-screening-modal].is-open',
                '[data-screening-path-modal].is-open',
                '[data-accept-schedule-modal].is-open',
                '[data-reject-modal].is-open',
                '[data-pregnancy-modal].is-open',
                '[data-patient-detail-modal].is-open',
                '.cb-detail-open',
            ].join(','));
        }

        function applyPreset(preset) {
            if (!preset) return;
            if (preset === 'cari-bidan') {
                var topbarTarget = document.querySelector(topbarSelector);
                var mainTarget = document.querySelector(mainSelector);
                var topbarTemplate = document.getElementById('patient-soft-topbar-cari-bidan');
                var mainTemplate = document.getElementById('patient-soft-main-skeleton-cari-bidan');

                if (topbarTarget && topbarTemplate) {
                    topbarTarget.innerHTML = topbarTemplate.innerHTML;
                    runScriptsIn(topbarTarget);
                }
                if (mainTarget && mainTemplate) {
                    mainTarget.innerHTML = mainTemplate.innerHTML;
                    runScriptsIn(mainTarget);
                }
                return;
            }
            if (preset === 'jadwal') {
                var topbarTargetJadwal = document.querySelector(topbarSelector);
                var mainTargetJadwal = document.querySelector(mainSelector);
                var topbarTemplateJadwal = document.getElementById('patient-soft-topbar-jadwal');
                var mainTemplateJadwal = document.getElementById('patient-soft-main-skeleton-jadwal');

                if (topbarTargetJadwal && topbarTemplateJadwal) {
                    topbarTargetJadwal.innerHTML = topbarTemplateJadwal.innerHTML;
                    runScriptsIn(topbarTargetJadwal);
                }
                if (mainTargetJadwal && mainTemplateJadwal) {
                    mainTargetJadwal.innerHTML = mainTemplateJadwal.innerHTML;
                    runScriptsIn(mainTargetJadwal);
                }
                return;
            }

            if (preset === 'bidan-pelayanan') {
                setTransitionProfile('fade');
                return;
            }

            setTransitionProfile('slide');
        }

        function activateBottomMenuItem(targetEl) {
            if (!targetEl) return;
            var patientNav = targetEl.closest('.patient-mobile-nav');
            if (patientNav) {
                patientNav.querySelectorAll('a.is-active, button.is-active').forEach(function (el) {
                    el.classList.remove('is-active');
                    el.removeAttribute('aria-current');
                });
                targetEl.classList.add('is-active');
                targetEl.setAttribute('aria-current', 'page');
                return;
            }

            var bidanNav = targetEl.closest('.unified-mobile-bottom-nav');
            if (bidanNav) {
                bidanNav.querySelectorAll('.unified-mobile-bottom-link.is-active').forEach(function (el) {
                    el.classList.remove('is-active');
                    el.removeAttribute('aria-current');
                });
                if (targetEl.classList.contains('unified-mobile-bottom-link')) {
                    targetEl.classList.add('is-active');
                    targetEl.setAttribute('aria-current', 'page');
                }
            }
        }

        function applyDocumentHtml(html, url, pushState) {
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var hasDualTargets = !!(topbarSelector && mainSelector);

            if (hasDualTargets) {
                var incomingTopbar = doc.querySelector(topbarSelector);
                var incomingMain = doc.querySelector(mainSelector);
                var currentTopbar = document.querySelector(topbarSelector);
                var currentMain = document.querySelector(mainSelector);
                if (!incomingTopbar || !incomingMain || !currentTopbar || !currentMain) return false;
                currentTopbar.replaceWith(incomingTopbar);
                currentMain.replaceWith(incomingMain);
                runScriptsIn(incomingTopbar);
                runScriptsIn(incomingMain);
            } else {
                var incomingContent = doc.querySelector(contentSelector);
                var currentContent = document.querySelector(contentSelector);
                if (!incomingContent || !currentContent) return false;
                currentContent.replaceWith(incomingContent);
                runScriptsIn(incomingContent);
            }

            document.title = doc.title || document.title;

            document.querySelectorAll(syncSelector).forEach(function (currentSync) {
                var key = currentSync.getAttribute('data-soft-nav-sync');
                if (!key) return;
                // Keep bottom navigation node stable to avoid visual jump on every soft navigation.
                if (key === 'bottom-nav') return;
                var incomingSync = doc.querySelector(syncSelector + '[data-soft-nav-sync="' + key + '"]');
                if (!incomingSync) return;
                currentSync.innerHTML = incomingSync.innerHTML;
                runScriptsIn(currentSync);
            });

            setupAllLinks(document);

            var state = { softNav: true, target: url };
            if (pushState) {
                if (shellUrl) {
                    window.history.pushState(state, '', shellUrl);
                } else {
                    window.history.pushState(state, '', url);
                }
                pushNavStack(url);
            }

            document.dispatchEvent(new CustomEvent('hb:soft-nav:loaded', { detail: { url: url } }));
            window.scrollTo({ top: 0, behavior: 'auto' });
            animateInIncomingPage();

            if (homeTargetUrl && samePath(url, homeTargetUrl.href)) {
                homeSnapshotHtml = html;
                if (homeSnapshotStorageKey) {
                    try {
                        window.sessionStorage.setItem(homeSnapshotStorageKey, html);
                    } catch (_error) {}
                }
            }
            return true;
        }

        async function softNavigate(url, pushState) {
            if (isNavigating) return;
            isNavigating = true;

            try {
                var cached = readPageCache(url);
                var responsePromise = null;
                if (!cached) {
                    responsePromise = fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-Soft-Navigation': '1',
                            'Accept': 'text/html',
                        },
                        credentials: 'same-origin',
                    });
                }

                await animateOutCurrentPage();
                if (cached) {
                    applyDocumentHtml(cached.html, url, pushState);
                    isNavigating = false;

                    // Revalidate in background so navigation stays instant.
                    if (!backgroundRevalidateEnabled) {
                        return;
                    }
                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-Soft-Navigation': '1',
                            'Accept': 'text/html',
                        },
                        credentials: 'same-origin',
                    })
                        .then(function (response) {
                            if (!response.ok) return null;
                            return response.text();
                        })
                        .then(function (html) {
                            if (!html) return;
                            var liveHash = hashText(html);
                            if (liveHash === cached.hash) return;

                            writePageCache(url, html);
                            var currentTarget = window.history.state && window.history.state.target
                                ? window.history.state.target
                                : window.location.href;
                            if (samePath(currentTarget, url)) {
                                if (hasBlockingOverlayOpen()) {
                                    return;
                                }
                                applyDocumentHtml(html, url, false);
                            }
                        })
                        .catch(function () {});
                    return;
                }

                var response = responsePromise ? await responsePromise : await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Soft-Navigation': '1',
                        'Accept': 'text/html',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    window.location.href = url;
                    return;
                }

                var html = await response.text();
                if (homeTargetUrl && samePath(url, homeTargetUrl.href)) {
                    homeSnapshotHtml = html;
                    if (homeSnapshotStorageKey) {
                        try {
                            window.sessionStorage.setItem(homeSnapshotStorageKey, html);
                        } catch (_error) {}
                    }
                }
                var liveHash = hashText(html);
                var cachedHash = cached && cached.hash ? cached.hash : null;

                if (!cached || cachedHash !== liveHash) {
                    var applied = applyDocumentHtml(html, url, pushState);
                    if (!applied) {
                        window.location.href = url;
                        return;
                    }
                }
                writePageCache(url, html);
            } catch (_error) {
                window.location.href = url;
            } finally {
                isNavigating = false;
            }
        }

        window.hbSoftNavigate = function (url, preset) {
            var nextUrl = normalizeUrl(url);
            if (!nextUrl) return;
            if (preset) {
                applyPreset(preset);
            } else {
                setTransitionProfile('slide');
            }
            softNavigate(nextUrl.href, true);
        };

        document.addEventListener('click', function (event) {
            var softButton = event.target.closest('[data-soft-nav-target]');
            if (softButton) {
                var buttonTarget = softButton.getAttribute('data-soft-nav-target') || '';
                var softPreset = softButton.getAttribute('data-soft-nav-preset') || '';
                var isHomeButton = softButton.getAttribute('data-soft-nav-home') === '1';
                var disableSoftNavForButton = softButton.getAttribute('data-no-soft-nav') !== null;
                if (!buttonTarget) return;
                var buttonUrl = normalizeUrl(buttonTarget);
                if (!buttonUrl) return;
                if (buttonUrl.origin !== window.location.origin) return;

                if (disableSoftNavForButton) {
                    event.preventDefault();
                    activateBottomMenuItem(softButton);
                    window.location.href = buttonUrl.href;
                    return;
                }

                var currentButtonTarget = window.history.state && window.history.state.target
                    ? window.history.state.target
                    : window.location.href;
                if (samePath(currentButtonTarget, buttonUrl.href)) {
                    activateBottomMenuItem(softButton);
                    return;
                }

                event.preventDefault();
                activateBottomMenuItem(softButton);
                if (isHomeButton && homeSnapshotHtml && samePath(buttonUrl.href, homeTargetUrl ? homeTargetUrl.href : buttonUrl.href)) {
                    applyDocumentHtml(homeSnapshotHtml, buttonUrl.href, true);
                    return;
                }
                if (typeof window.hbSoftNavigate === 'function') {
                    window.hbSoftNavigate(buttonUrl.href, softPreset);
                } else {
                    if (softPreset) applyPreset(softPreset);
                    softNavigate(buttonUrl.href, true);
                }
                return;
            }

            var link = event.target.closest('a[href]');
            if (!shouldHandleSoftNav(link, event)) return;

            var url = normalizeUrl(link.href);
            if (!url) return;

            var currentTarget = window.history.state && window.history.state.target
                ? window.history.state.target
                : window.location.href;
            if (samePath(currentTarget, url.href)) {
                activateBottomMenuItem(link);
                return;
            }

            event.preventDefault();
            activateBottomMenuItem(link);
            softNavigate(url.href, true);
        }, true);

        window.addEventListener('popstate', function (event) {
            var target = event.state && event.state.target ? event.state.target : null;
            if (!target && isStandalonePwa) {
                target = popNavStackToPrevious();
                if (!target) return;
            }
            if (!target) {
                target = window.location.href;
            }
            softNavigate(target, false);
        });

        if (shellUrl) {
            var currentHrefNoHash = urlWithoutHash(window.location.href);
            var shellHrefNoHash = urlWithoutHash(shellUrl);
            if (currentHrefNoHash !== shellHrefNoHash) {
                window.history.replaceState({ softNav: true, target: window.location.href }, '', shellUrl);
            } else if (!window.history.state || !window.history.state.target) {
                window.history.replaceState({ softNav: true, target: window.location.href }, '', shellUrl);
            }
        }

        var globalVersionCheckEndpoint = @json(route('patient.global.versions.check'));
        window.hbGlobalVersionCheck = async function (versions) {
            try {
                var response = await fetch(globalVersionCheckEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ versions: versions || {} }),
                });
                if (!response.ok) return null;
                return await response.json();
            } catch (_error) {
                return null;
            }
        };

        window.hbInvalidateClientCache = function (options) {
            var opts = options || {};
            var localKeys = Array.isArray(opts.localKeys) ? opts.localKeys : [];
            var localPrefixes = Array.isArray(opts.localPrefixes) ? opts.localPrefixes : [];
            var sessionPrefixes = Array.isArray(opts.sessionPrefixes) ? opts.sessionPrefixes : [];

            try {
                localKeys.forEach(function (key) {
                    if (!key) return;
                    window.localStorage.removeItem(String(key));
                });

                if (localPrefixes.length > 0) {
                    Object.keys(window.localStorage).forEach(function (key) {
                        localPrefixes.forEach(function (prefix) {
                            if (String(key).startsWith(String(prefix))) {
                                window.localStorage.removeItem(key);
                            }
                        });
                    });
                }
            } catch (_error) {}

            try {
                if (sessionPrefixes.length > 0) {
                    Object.keys(window.sessionStorage).forEach(function (key) {
                        sessionPrefixes.forEach(function (prefix) {
                            if (String(key).startsWith(String(prefix))) {
                                window.sessionStorage.removeItem(key);
                            }
                        });
                    });
                }
            } catch (_error) {}

            if (navigator.serviceWorker && navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage({
                    type: 'hb-cache-invalidate',
                    targets: Array.isArray(opts.swTargets) ? opts.swTargets : ['data'],
                });
            }
        };
    })();
</script>
