(function () {
    'use strict';
    const origin = 'https://plingo.ro';
    const collections = '(?:produse-noi|reduceri|minim-30-zile|minim-90-zile|minim-365-zile|reduceri-24-ore|revenite-in-stoc|promotii-active)';
    const allowed = new RegExp('^/embed/(?:(?:card|product)/[1-9][0-9]{0,17}|selectie/' + collections + ')/script/$');
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.plingo-publisher-load');
        if (!button) return;
        const widget = button.closest('[data-plingo-widget]');
        if (!widget) return;
        const path = widget.getAttribute('data-plingo-widget');
        if (!path || !allowed.test(path)) return;
        const kind = widget.getAttribute('data-plingo-kind');
        const existing = widget.querySelector('iframe.plingo-publisher-frame');
        if (existing) existing.remove();
        const frame = document.createElement('iframe');
        frame.className = 'plingo-publisher-frame';
        frame.title = button.textContent.trim();
        frame.setAttribute('sandbox', 'allow-scripts allow-popups allow-popups-to-escape-sandbox');
        frame.referrerPolicy = 'no-referrer';
        frame.width = '100%';
        frame.height = kind === 'collection' ? '600' : kind === 'history' ? '400' : '220';
        frame.srcdoc = `<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src https://plingo.ro; style-src 'unsafe-inline'; img-src https://plingo.ro data:; base-uri 'none'; form-action 'none'"></head><body><script src="${origin}${path}" referrerpolicy="no-referrer"></script></body></html>`;
        widget.appendChild(frame);
        const reload = widget.getAttribute('data-plingo-reload');
        if (reload) button.textContent = reload;
    });
})();
