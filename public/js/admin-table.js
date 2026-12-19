(function () {
    'use strict';

    window.adminLiveTable = function (options) {
        var opts = Object.assign({
            search: null,
            triggers: [],
            staticParams: [],
            queryParams: [],
            limit: null,
            pairs: [],
            exportBtn: null,
            exportUrl: null,
            debounce: 250
        }, options || {});

        var timer = null;
        var controller = null;

        function buildUrl() {
            var url = window.location.pathname + '?';

            opts.staticParams.forEach(function (pair) {
                if (pair[1] !== null && pair[1] !== undefined && pair[1] !== '') {
                    url += encodeURIComponent(pair[0]) + '=' + encodeURIComponent(pair[1]) + '&';
                }
            });

            opts.queryParams.forEach(function (pair) {
                var el = document.getElementById(pair[1]);
                var val = el ? el.value.trim() : '';

                if (val) {
                    url += encodeURIComponent(pair[0]) + '=' + encodeURIComponent(val) + '&';
                }
            });

            if (opts.limit) {
                var limitEl = document.getElementById(opts.limit);
                url += 'limit=' + encodeURIComponent(limitEl ? limitEl.value : '10') + '&';
            }

            return url + 'page=1';
        }

        function syncExport(url) {
            if (!opts.exportBtn || !opts.exportUrl) return;

            var btn = document.getElementById(opts.exportBtn);
            if (btn) btn.href = opts.exportUrl + url.slice(url.indexOf('?'));
        }

        function apply() {
            var url = buildUrl();
            syncExport(url);

            if (controller) controller.abort();
            controller = typeof AbortController !== 'undefined' ? new AbortController() : null;

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller ? controller.signal : undefined
            })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');

                    opts.pairs.forEach(function (pair) {
                        var next = doc.querySelector(pair[0]);
                        var cur = document.querySelector(pair[1]);

                        if (next && cur) cur.innerHTML = next.innerHTML;
                    });

                    window.history.replaceState({}, '', url);
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;

                    window.location.href = url;
                });
        }

        var searchEl = opts.search ? document.getElementById(opts.search) : null;

        if (searchEl) {
            var composing = false;

            var schedule = function () {
                clearTimeout(timer);
                timer = setTimeout(apply, opts.debounce);
            };

            searchEl.addEventListener('compositionstart', function () { composing = true; });
            searchEl.addEventListener('compositionend', function () { composing = false; schedule(); });
            searchEl.addEventListener('input', function () {
                if (composing) return;
                schedule();
            });
        }

        opts.triggers.forEach(function (id) {
            var el = document.getElementById(id);

            if (el) {
                el.addEventListener('change', function () {
                    clearTimeout(timer);
                    apply();
                });
            }
        });

        window.addEventListener('popstate', function () { window.location.reload(); });
    };
})();
