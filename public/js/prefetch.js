(function () {
    'use strict';

    var seen = {};

    function prefetch(link) {
        try {
            if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
            var url = new URL(link.href, location.href);
            if (url.origin !== location.origin) return;
            if (url.pathname.indexOf('/admin') === 0 || url.pathname === '/language') return;
            if (url.searchParams.has('lang')) return;
            if (url.pathname === location.pathname && url.search === location.search) return;
            if (seen[url.href]) return;
            seen[url.href] = true;

            var el = document.createElement('link');
            el.rel = 'prefetch';
            el.href = url.href;
            document.head.appendChild(el);
        } catch (e) {
            /* ignore malformed or unsupported URLs */
        }
    }

    function handler(e) {
        var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (link) prefetch(link);
    }

    document.addEventListener('mouseover', handler, { passive: true });
    document.addEventListener('touchstart', handler, { passive: true });
})();
