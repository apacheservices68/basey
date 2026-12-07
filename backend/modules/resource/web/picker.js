// 12072026 Froala <-> resource library bridge: toolbar button, dialog, and HTML built from the picked items.
(() => {
    'use strict';

    const LIBRARY = '/rs/resource/index?embed=1';
    let editor = null;
    // 12072026 When set, the next pick fills a thumbnail field instead of the editor ({input, preview} elements).
    let thumbTarget = null;

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const kb = b => b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';

    // 12072026 Alignment goes on a wrapper with inline styles: Froala turns float on <img> into fr-* classes the frontend has no CSS for.
    // 12072026 The frontend also runs Bootstrap 4, so Bootstrap 5 helper classes would not work either.
    const WRAP = {
        center: 'text-align:center;',
        left: 'float:left;margin:0 1rem 1rem 0;max-width:50%;',
        right: 'float:right;margin:0 0 1rem 1rem;max-width:50%;',
        none: '',
    };

    function imageUrl(item, o) {
        const map = o.webp ? item.resizeWebp : item.resize;
        return (map && (map[o.size] || map.raw)) || item.url;
    }

    function htmlFor(item, o) {
        switch (item.type) {
            case 'image': {
                const img = '<img src="' + esc(imageUrl(item, o)) + '" alt="' + esc(item.alt || item.title) + '" data-resource-id="' + item.id + '" style="max-width:100%;height:auto;">';
                const wrap = WRAP[o.align] ?? WRAP.center;
                return wrap ? '<div style="' + wrap + '">' + img + '</div>' : img;
            }
            case 'video':
                return '<p><video controls preload="metadata" src="' + esc(item.url) + '" style="max-width:100%" data-resource-id="' + item.id + '"></video></p>';
            case 'audio':
                return '<p><audio controls src="' + esc(item.url) + '" data-resource-id="' + item.id + '"></audio></p>';
            default:
                return '<p><a href="' + esc(item.url) + '" target="_blank" rel="noopener" data-resource-id="' + item.id + '">' + esc(item.title || item.name) + '</a> <small>(' + esc(item.name.split('.').pop().toUpperCase()) + ', ' + kb(item.size) + ')</small></p>';
        }
    }

    function dialog() { return document.getElementById('rs-picker'); }

    function open(ed, type) {
        editor = ed;
        // 12072026 Opening the dialog steals focus; remember the caret so the insert lands where the author was typing.
        try { editor.selection.save(); } catch (e) { /* no selection yet: insert goes to the end */ }
        const frame = document.getElementById('rs-picker-frame');
        const url = LIBRARY + '&type=' + encodeURIComponent(type || 'all');
        if (frame.getAttribute('src') !== url) frame.setAttribute('src', url);
        dialog().hidden = false;
    }

    function close() { dialog().hidden = true; if (!thumbTarget) return; thumbTarget = null; }

    function pickThumbnail(items) {
        const image = items.find(it => it.type === 'image');
        if (image) {
            thumbTarget.input.value = image.url;
            thumbTarget.preview.src = image.url;
            thumbTarget.preview.hidden = false;
        }
        thumbTarget = null;
        close();
    }

    function insert(items, options) {
        if (thumbTarget) return pickThumbnail(items);
        if (!editor || !items.length) return;
        const html = items.map(it => htmlFor(it, options)).join('');
        try { editor.selection.restore(); } catch (e) { editor.events.focus(true); }
        editor.html.insert(html, true);
        editor.undo.saveStep();
        close();
    }

    window.addEventListener('message', e => {
        const d = e.data;
        if (e.origin !== location.origin || !d || d.source !== 'rs-library' || d.type !== 'insert') return;
        insert(d.items || [], d.options || {});
    });

    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-rs-thumb]');
        if (!btn) return;
        const box = btn.closest('.rs-thumb');
        thumbTarget = { input: box.querySelector('input[type=hidden]'), preview: box.querySelector('img') };
        const frame = document.getElementById('rs-picker-frame');
        const url = LIBRARY + '&type=image';
        if (frame.getAttribute('src') !== url) frame.setAttribute('src', url);
        dialog().hidden = false;
    });
    document.addEventListener('click', e => { if (e.target.closest('.rs-picker-close') || e.target === dialog()) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && dialog() && !dialog().hidden) close(); });

    if (window.FroalaEditor) {
        FroalaEditor.DefineIconTemplate('rs_fa', '<i class="fas fa-[NAME]"></i>');
        FroalaEditor.DefineIcon('resourceLibrary', { NAME: 'photo-video', template: 'rs_fa' });
        FroalaEditor.RegisterCommand('resourceLibrary', {
            title: 'Thư viện ảnh / video / tài liệu',
            focus: false, undo: false, refreshAfterCallback: false,
            callback() { open(this, 'all'); },
        });
    }
})();
