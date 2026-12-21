(() => {
    'use strict';
    const requestType = 'ppid:wordpress-news:request';
    const responseType = 'ppid:wordpress-news:response';
    const endpointUrl = new URL('../../api/public/wordpress-news', document.currentScript?.src || window.location.href);
    const allowedFrames = new Set();
    const isEmbedFrame = (frame) => {
        try {
            const url = new URL(frame.src, window.location.href);
            return url.origin === window.location.origin && /^\/embed-html\/[1-9][0-9]*$/.test(url.pathname);
        } catch (_) { return false; }
    };
    const refreshFrames = () => document.querySelectorAll('iframe.embed-html-frame').forEach((frame) => {
        if (isEmbedFrame(frame)) allowedFrames.add(frame.contentWindow);
    });
    refreshFrames();
    document.addEventListener('load', (event) => {
        if (event.target instanceof HTMLIFrameElement && event.target.classList.contains('embed-html-frame')) refreshFrames();
    }, true);
    window.addEventListener('message', async (event) => {
        if (!allowedFrames.has(event.source) || !event.data || event.data.type !== requestType) return;
        const requestId = typeof event.data.requestId === 'string' ? event.data.requestId.slice(0, 80) : '';
        const params = event.data.params && typeof event.data.params === 'object' ? event.data.params : {};
        const page = Math.max(1, Math.min(100, Number.parseInt(params.page, 10) || 1));
        const perPage = Math.max(1, Math.min(24, Number.parseInt(params.per_page, 10) || 9));
        const search = typeof params.search === 'string' ? params.search.slice(0, 100) : '';
        const url = new URL(endpointUrl.toString());
        url.search = new URLSearchParams({ page: String(page), per_page: String(perPage), search }).toString();
        let payload;
        try {
            const response = await fetch(url.toString(), { credentials: 'same-origin', headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'HTTP ' + response.status);
        } catch (error) {
            payload = { success: false, message: error instanceof Error ? error.message : 'Gagal mengambil berita.', data: [] };
        }
        if (event.source && typeof event.source.postMessage === 'function') {
            event.source.postMessage({ type: responseType, requestId, payload }, '*');
        }
    });
})();
