// 12072026 Media library UI. Vanilla JS; every piece of user data goes through textContent/attributes (no innerHTML).
(() => {
    'use strict';

    const cfg = JSON.parse(document.getElementById('rs-config').textContent);
    const $ = (sel, root = document) => root.querySelector(sel);

    const el = (tag, attrs = {}, ...kids) => {
        const node = document.createElement(tag);
        for (const [k, v] of Object.entries(attrs)) {
            if (v === false || v == null) continue;
            if (k === 'class') node.className = v;
            else if (k === 'text') node.textContent = v;
            else if (k.startsWith('on')) node.addEventListener(k.slice(2), v);
            else node.setAttribute(k, v === true ? '' : v);
        }
        kids.flat().forEach(c => c != null && node.append(c));
        return node;
    };

    const state = { items: new Map(), page: 0, pages: 1, loading: false, selected: new Map(), active: null, version: 0 };
    const grid = $('#rs-grid'), detail = $('#rs-detail'), filters = $('#rs-filters'), queue = $('#rs-queue');

    const fmtSize = b => b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
    const ICONS = { video: '🎬', audio: '🎵', document: '📄', image: '🖼️' };

    // ---- API -------------------------------------------------------------------------------------------------
    async function api(url, data) {
        const body = new FormData();
        for (const [k, v] of Object.entries(data || {})) body.append(k, v);
        body.append(cfg.csrf.param, cfg.csrf.token);
        const res = await fetch(url, { method: 'POST', body, headers: { 'X-CSRF-Token': cfg.csrf.token, 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json().catch(() => ({ ok: false, error: 'Phản hồi không hợp lệ (HTTP ' + res.status + ').' }));
        if (!json.ok) throw new Error(json.error || 'Lỗi không xác định.');
        return json;
    }

    // 12072026 Section: listing
    function query(page) {
        const p = new URLSearchParams(new FormData(filters));
        p.set('page', page);
        return p.toString();
    }

    async function load(reset) {
        if (state.loading || (!reset && state.page >= state.pages)) return;
        state.loading = true;
        const version = reset ? ++state.version : state.version;
        if (reset) { state.page = 0; state.pages = 1; grid.replaceChildren(); state.items.clear(); }
        try {
            const res = await fetch(cfg.urls.list + '?' + query(state.page + 1), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            if (version !== state.version) return; // a newer search replaced this one
            state.page = data.page; state.pages = data.pages;
            data.items.forEach(it => addCard(it, false));
            $('#rs-summary').textContent = data.total + ' tài nguyên';
            $('#rs-empty').hidden = state.items.size > 0;
        } finally {
            state.loading = false;
        }
        // 12072026 A short first page can leave the sentinel in view; keep loading until the viewport is filled.
        if (state.page < state.pages && $('#rs-sentinel').getBoundingClientRect().top < innerHeight) load(false);
    }

    // 12072026 Section: cards
    function cardNode(it) {
        const thumb = it.type === 'image'
            ? el('img', { src: it.resize['440'] || it.url, alt: it.alt, loading: 'lazy' })
            : el('span', { class: 'rs-ico', text: ICONS[it.type] || ICONS.document });
        const node = el('div', { class: 'rs-card', 'data-id': it.id, title: it.title }, el('div', { class: 'rs-thumb' }, thumb), el('div', { class: 'rs-cap', text: it.title || it.name }));
        if (cfg.embed) {
            const box = el('input', { type: 'checkbox', class: 'rs-pick', 'aria-label': 'Chọn' });
            box.addEventListener('click', e => { e.stopPropagation(); toggleSelect(it.id, box.checked); });
            node.append(box);
        }
        node.addEventListener('click', () => setActive(it.id));
        return node;
    }

    function addCard(it, prepend) {
        state.items.set(it.id, it);
        const node = cardNode(it);
        prepend ? grid.prepend(node) : grid.append(node);
        $('#rs-empty').hidden = true;
        return node;
    }

    const cardOf = id => grid.querySelector('.rs-card[data-id="' + id + '"]');

    function toggleSelect(id, on) {
        on ? state.selected.set(id, state.items.get(id)) : state.selected.delete(id);
        const node = cardOf(id);
        if (node) { node.classList.toggle('selected', on); const box = $('.rs-pick', node); if (box) box.checked = on; }
        refreshBar();
    }

    function refreshBar() {
        if (!cfg.embed) return;
        const n = state.selected.size;
        $('#rs-count').textContent = n ? 'Đã chọn ' + n + ' mục' : 'Chưa chọn mục nào';
        $('#rs-insert').disabled = n === 0;
    }

    // 12072026 Section: detail panel
    function setActive(id) {
        grid.querySelectorAll('.rs-card.active').forEach(n => n.classList.remove('active'));
        state.active = id;
        const node = cardOf(id);
        node && node.classList.add('active');
        renderDetail();
    }

    function field(label, control) { return [el('label', { text: label }), control]; }

    function previewOf(it) {
        if (it.type === 'image') return el('img', { src: it.resize['626'] || it.url, alt: it.alt });
        if (it.type === 'video') return el('video', { src: it.url, controls: true, preload: 'metadata' });
        if (it.type === 'audio') return el('audio', { src: it.url, controls: true });
        return el('div', { class: 'rs-ico', style: 'font-size:3rem', text: ICONS.document });
    }

    function renderDetail() {
        const it = state.items.get(state.active);
        if (!it) { detail.hidden = true; return; }
        const title = el('input', { class: 'form-control form-control-sm', value: it.title });
        const alt = el('input', { class: 'form-control form-control-sm', value: it.alt, placeholder: 'Mô tả ngắn cho SEO / người khiếm thị' });
        const desc = el('textarea', { class: 'form-control form-control-sm', rows: 3 });
        desc.value = it.description;
        const url = el('input', { class: 'form-control form-control-sm', value: it.url, readonly: true });
        url.addEventListener('focus', () => url.select());
        const msg = el('div', { class: 'rs-meta mt-1' });
        const dims = it.width ? ' · ' + it.width + '×' + it.height : '';
        const meta = el('div', { class: 'rs-meta' }, it.name, el('br'), fmtSize(it.size) + dims + ' · ' + it.created_at + ' · ' + it.created_by);

        const actions = el('div', { class: 'rs-actions' });
        actions.append(el('button', { type: 'button', class: 'btn btn-sm btn-outline-secondary', text: 'Sao chép URL', onclick: async () => { await navigator.clipboard?.writeText(it.url); msg.textContent = 'Đã sao chép URL.'; } }));
        if (it.type === 'image') actions.append(el('button', { type: 'button', class: 'btn btn-sm btn-outline-primary', text: 'Cắt ảnh…', onclick: () => openCrop(it) }));
        if (it.canEdit) {
            actions.append(el('button', { type: 'button', class: 'btn btn-sm btn-primary', text: 'Lưu thông tin', onclick: async () => {
                try {
                    const r = await api(cfg.urls.update + '?id=' + it.id, { title: title.value, alt: alt.value, description: desc.value });
                    replaceItem(r.item); msg.textContent = 'Đã lưu.';
                } catch (e) { msg.textContent = e.message; }
            } }));
            actions.append(el('button', { type: 'button', class: 'btn btn-sm btn-outline-danger ms-auto', text: 'Xóa', onclick: () => remove(it) }));
        }
        detail.replaceChildren(
            el('div', { class: 'd-flex justify-content-between align-items-center mb-2' }, el('strong', { text: '#' + it.id }), el('button', { type: 'button', class: 'btn-close', 'aria-label': 'Đóng', onclick: () => { state.active = null; renderDetail(); grid.querySelectorAll('.rs-card.active').forEach(n => n.classList.remove('active')); } })),
            el('div', { class: 'rs-preview' }, previewOf(it)),
            meta,
            ...field('Tiêu đề', title), ...(it.type === 'image' ? field('Alt text', alt) : []), ...field('Mô tả', desc), ...field('URL', url),
            actions, msg
        );
        detail.hidden = false;
    }

    function replaceItem(it) {
        state.items.set(it.id, it);
        const old = cardOf(it.id);
        const node = cardNode(it);
        const selected = state.selected.has(it.id);
        if (selected) state.selected.set(it.id, it);
        old ? old.replaceWith(node) : grid.prepend(node);
        node.classList.toggle('active', state.active === it.id);
        if (selected) { node.classList.add('selected'); const b = $('.rs-pick', node); if (b) b.checked = true; }
    }

    async function remove(it) {
        if (!confirm('Xóa vĩnh viễn "' + (it.title || it.name) + '"? Bài viết đang dùng file này sẽ bị hỏng ảnh/liên kết.')) return;
        try {
            await api(cfg.urls.delete + '?id=' + it.id);
        } catch (e) { alert(e.message); return; }
        state.items.delete(it.id); state.selected.delete(it.id);
        cardOf(it.id)?.remove();
        state.active = null; renderDetail(); refreshBar();
        $('#rs-empty').hidden = state.items.size > 0;
    }

    // 12072026 Section: upload
    const extOf = name => (name.split('.').pop() || '').toLowerCase();
    const CATEGORY = { jpg: 'image', jpeg: 'image', png: 'image', gif: 'image', webp: 'image', mp4: 'video', webm: 'video', mp3: 'audio', wav: 'audio', aac: 'audio', m4a: 'audio' };

    function precheck(file) {
        const ext = extOf(file.name);
        if (!cfg.extensions.includes(ext)) return 'Định dạng .' + ext + ' không được phép.';
        const limit = cfg.limits[CATEGORY[ext] || 'document'];
        if (file.size > limit) return 'Tối đa ' + fmtSize(limit) + ' cho loại này (file ' + fmtSize(file.size) + ').';
        return null;
    }

    const pending = [];
    let running = 0;

    function enqueue(files) {
        for (const file of files) {
            const bar = el('div', { class: 'progress-bar', style: 'width:0' });
            const row = el('div', { class: 'rs-q' }, el('div', { class: 'name', text: file.name }), el('div', { class: 'progress' }, bar));
            queue.append(row);
            const problem = precheck(file);
            if (problem) { fail(row, problem); continue; }
            pending.push({ file, row, bar });
        }
        pump();
    }

    function fail(row, message) {
        row.classList.add('err');
        $('.progress', row).replaceWith(el('div', { text: message, title: message, class: 'name' }));
    }

    function pump() {
        while (running < 3 && pending.length) { running++; send(pending.shift()).finally(() => { running--; pump(); }); }
    }

    function send({ file, row, bar }) {
        return new Promise(resolve => {
            const xhr = new XMLHttpRequest();
            const body = new FormData();
            body.append('file', file, file.name);
            body.append(cfg.csrf.param, cfg.csrf.token);
            xhr.open('POST', cfg.urls.upload);
            xhr.setRequestHeader('X-CSRF-Token', cfg.csrf.token);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.upload.onprogress = e => { if (e.lengthComputable) bar.style.width = Math.round(e.loaded / e.total * 100) + '%'; };
            xhr.onload = () => {
                let json = null;
                try { json = JSON.parse(xhr.responseText); } catch { /* handled below */ }
                if (json && json.ok) { done(row, json); }
                else if (xhr.status === 413) fail(row, 'File vượt giới hạn của máy chủ.');
                else fail(row, json?.error || 'Tải lên thất bại (HTTP ' + xhr.status + ').');
                resolve();
            };
            xhr.onerror = () => { fail(row, 'Mất kết nối khi tải lên.'); resolve(); };
            xhr.send(body);
        });
    }

    function done(row, json) {
        const it = json.item;
        row.remove();
        const existing = state.items.has(it.id);
        existing ? cardOf(it.id)?.scrollIntoView({ block: 'nearest' }) : addCard(it, true);
        if (json.duplicate) {
            queue.append(el('div', { class: 'rs-q' }, el('div', { class: 'name text-warning', text: 'Đã có sẵn trong thư viện: ' + (it.title || it.name) })));
            setTimeout(() => queue.lastChild?.remove(), 5000);
        }
        cfg.embed && toggleSelect(it.id, true);
        setActive(it.id);
    }

    // 12072026 Section: crop
    let cropper = null, cropItem = null;
    const cropBox = $('#rs-crop');

    function openCrop(it) {
        cropItem = it;
        const img = $('#rs-crop-img');
        cropBox.hidden = false;
        cropper?.destroy();
        img.onload = () => {
            // 12072026 checkCrossOrigin/checkOrientation off: the storage domain sends no CORS headers, so those XHR probes would fail.
            cropper = new Cropper(img, { viewMode: 1, autoCropArea: 0.9, background: false, checkCrossOrigin: false, checkOrientation: false, crop: updateInfo });
        };
        img.src = it.url;
    }

    function closeCrop() { cropper?.destroy(); cropper = null; cropBox.hidden = true; }

    function updateInfo() {
        if (!cropper) return;
        const d = cropper.getData(true);
        $('#rs-crop-info').textContent = d.width + ' × ' + d.height + ' px';
    }

    cropBox.addEventListener('click', e => {
        const t = e.target;
        if (t.dataset.act === 'close' || t === cropBox) closeCrop();
        if (t.dataset.ratio !== undefined && cropper) {
            cropBox.querySelectorAll('[data-ratio]').forEach(b => b.classList.toggle('active', b === t));
            cropper.setAspectRatio(parseFloat(t.dataset.ratio));
        }
        if (t.dataset.rotate && cropper) cropper.rotate(parseInt(t.dataset.rotate, 10));
    });

    $('#rs-crop-save').addEventListener('click', async e => {
        if (!cropper) return;
        const btn = e.currentTarget;
        btn.disabled = true; btn.textContent = 'Đang lưu…';
        // 12072026 Cropper reports the box in rotated-image pixels; the server applies the same rotation before cutting.
        const d = cropper.getData(true);
        try {
            const r = await api(cfg.urls.crop + '?id=' + cropItem.id, { x: d.x, y: d.y, width: d.width, height: d.height, rotate: d.rotate || 0 });
            addCard(r.item, true);
            cfg.embed && toggleSelect(r.item.id, true);
            setActive(r.item.id);
            closeCrop();
        } catch (err) { alert(err.message); }
        btn.disabled = false; btn.textContent = 'Lưu thành ảnh mới';
    });

    // 12072026 Section: wiring
    const drop = $('#rs-drop'), input = $('#rs-file');
    $('#rs-hint').textContent = 'Ảnh tối đa ' + fmtSize(cfg.limits.image) + ' · video ' + fmtSize(cfg.limits.video) + ' · âm thanh ' + fmtSize(cfg.limits.audio) + ' · tài liệu ' + fmtSize(cfg.limits.document) + ' — ' + cfg.extensions.join(', ');
    $('#rs-pick').addEventListener('click', () => input.click());
    input.addEventListener('change', () => { enqueue([...input.files]); input.value = ''; });
    ['dragenter', 'dragover'].forEach(n => document.addEventListener(n, e => { if (e.dataTransfer?.types.includes('Files')) { e.preventDefault(); drop.classList.add('over'); } }));
    ['dragleave', 'drop'].forEach(n => document.addEventListener(n, e => { if (n === 'drop' || e.target === document || !e.relatedTarget) drop.classList.remove('over'); }));
    document.addEventListener('drop', e => { if (e.dataTransfer?.files.length) { e.preventDefault(); enqueue([...e.dataTransfer.files]); } });
    document.addEventListener('paste', e => {
        const files = [...(e.clipboardData?.files || [])].map(f => f.name === 'image.png' ? new File([f], 'dan-anh-' + Date.now() + '.png', { type: f.type }) : f);
        if (files.length) { e.preventDefault(); enqueue(files); }
    });

    let timer = null;
    filters.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(true), 300); });
    filters.addEventListener('submit', e => { e.preventDefault(); load(true); });
    if (cfg.type && filters.elements.type) filters.elements.type.value = ['image', 'video', 'audio', 'document', 'all'].includes(cfg.type) ? cfg.type : 'all';

    new IntersectionObserver(entries => { if (entries[0].isIntersecting) load(false); }, { rootMargin: '300px' }).observe($('#rs-sentinel'));

    if (cfg.embed) {
        $('#rs-insert').addEventListener('click', () => {
            // 12072026 The article form owns the editor; the library only reports what was picked and how.
            parent.postMessage({
                source: 'rs-library', type: 'insert', items: [...state.selected.values()],
                options: { size: $('#rs-size').value, align: $('#rs-align').value, webp: $('#rs-webp').checked },
            }, location.origin);
            state.selected.clear(); grid.querySelectorAll('.rs-card.selected').forEach(n => { n.classList.remove('selected'); const b = $('.rs-pick', n); if (b) b.checked = false; });
            refreshBar();
        });
    }

    load(true);
})();
