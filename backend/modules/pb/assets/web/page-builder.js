/*
 * Page builder for the backend "pb" module (WordPress classic widgets style).
 * Vanilla JS, no jQuery. Author: Banh Vinh <apacheservices68@gmail.com>
 *
 * Data flow: PHP puts a JSON config in #pb-config, this script renders the block library and the
 * layout regions, and writes the result as a JSON list into the hidden #pb-placements field.
 */
(() => {
  'use strict';

  const ACTIVE = 1;
  const DISABLED = 2;

  // 12062026 Tiny DOM helper: text is always appended as text nodes, never as HTML.
  const h = (tag, attrs = {}, ...kids) => {
    const el = document.createElement(tag);
    for (const [key, value] of Object.entries(attrs)) {
      if (value === false || value == null) continue;
      if (key === 'class') el.className = value;
      else if (key === 'dataset') Object.assign(el.dataset, value);
      else if (key.startsWith('on')) el.addEventListener(key.slice(2), value);
      else el.setAttribute(key, value === true ? '' : value);
    }
    for (const kid of kids.flat()) if (kid != null && kid !== false) el.append(kid);
    return el;
  };

  class PageBuilder {
    constructor(root, config, form) {
      this.root = root;
      this.cfg = config;
      this.t = config.i18n;
      this.form = form;
      this.layoutSelect = form.querySelector('#dynamicpage-layout');
      this.typeSelect = form.querySelector('#dynamicpage-display_type');
      this.parentSelect = form.querySelector('#pb-parent');
      this.hidden = form.querySelector('#pb-placements');
      this.library = new Map(config.library.map((b) => [b.id, b]));
      this.uid = 0;
      this.items = (config.placements || []).map((p) => this.makeItem(p));
      this.layoutId = this.layoutSelect.value;
      this.filter = { q: '', type: '' };
      this.dragging = null;
      this.dirty = false;
      this.submitting = false;
      this.buildSkeleton();
      this.fillDisplayTypes();
      this.renderAll();
      this.bind();
    }

    makeItem(p) {
      return { uid: ++this.uid, region: Number(p.region), block_id: Number(p.block_id), status: Number(p.status) === DISABLED ? DISABLED : ACTIVE };
    }

    regions() {
      return this.cfg.layouts[this.layoutId]?.regions || [];
    }

    // ---------- layout skeleton ----------
    buildSkeleton() {
      this.search = h('input', { type: 'search', class: 'form-control form-control-sm', placeholder: this.t.search, oninput: () => { this.filter.q = this.search.value.trim().toLowerCase(); this.renderLibrary(); } });
      this.typeFilter = h('select', { class: 'form-control form-control-sm', onchange: () => { this.filter.type = this.typeFilter.value; this.renderLibrary(); } });
      this.target = h('select', { class: 'form-control form-control-sm', 'aria-label': this.t.addTo });
      this.libraryList = h('ul', { class: 'pb-lib-list list-unstyled mb-0' });
      this.regionsBox = h('div', { class: 'pb-regions' });
      this.toolbar = h('div', { class: 'pb-toolbar mb-2' },
        h('button', { type: 'button', class: 'btn btn-sm btn-outline-secondary', onclick: () => this.copyFromParent() }, this.t.copyFromParent));
      this.dialog = h('dialog', { class: 'pb-dialog' },
        h('div', { class: 'pb-dialog-bar' }, h('button', { type: 'button', class: 'btn btn-sm btn-light', onclick: () => this.closeDialog() }, this.t.close)),
        this.frame = h('iframe', { class: 'pb-frame', title: 'block' }));
      this.root.replaceChildren(
        h('div', { class: 'pb' },
          h('aside', { class: 'pb-library card' },
            h('div', { class: 'card-header' }, h('strong', {}, this.t.library)),
            h('div', { class: 'card-body' },
              this.search, h('div', { class: 'mt-2' }, this.typeFilter),
              h('div', { class: 'mt-2 pb-target' }, h('label', { class: 'small mb-1' }, this.t.addTo), this.target),
              h('div', { class: 'pb-lib-scroll mt-2' }, this.libraryList),
              h('button', { type: 'button', class: 'btn btn-sm btn-success mt-2 btn-block', onclick: () => this.openDialog(this.url(this.cfg.urls.newBlock)) }, this.t.newBlock))),
          h('section', { class: 'pb-main' }, this.toolbar, this.regionsBox)),
        this.dialog);
    }

    // ---------- rendering ----------
    renderAll() {
      this.renderTargets();
      this.renderTypeFilter();
      this.renderLibrary();
      this.renderRegions();
    }

    renderTargets() {
      const keep = this.target.value;
      this.target.replaceChildren(...this.regions().map((r) => h('option', { value: r.id }, r.label)));
      if ([...this.target.options].some((o) => o.value === keep)) this.target.value = keep;
    }

    renderTypeFilter() {
      const types = new Map([...this.library.values()].map((b) => [b.type, b.typeLabel]));
      this.typeFilter.replaceChildren(h('option', { value: '' }, this.t.allTypes), ...[...types].map(([id, label]) => h('option', { value: id }, label)));
      this.typeFilter.value = this.filter.type;
    }

    renderLibrary() {
      const { q, type } = this.filter;
      const rows = [...this.library.values()].filter((b) => (!type || b.type === type) && (!q || `${b.name} ${b.typeLabel} ${b.id}`.toLowerCase().includes(q)));
      this.libraryList.replaceChildren(...(rows.length ? rows.map((b) => this.libraryItem(b)) : [h('li', { class: 'text-muted small' }, this.t.emptyLibrary)]));
    }

    libraryItem(b) {
      return h('li', { class: 'pb-lib-item', draggable: 'true', ondragstart: (e) => this.dragStart(e, { kind: 'library', id: b.id }), ondragend: () => this.dragEnd() },
        h('div', { class: 'pb-lib-text' }, h('div', { class: 'pb-name' }, b.name), h('small', { class: 'text-muted' }, `${b.typeLabel} · #${b.id} · ${b.usage} ${this.t.usedOn}`)),
        h('button', { type: 'button', class: 'btn btn-sm btn-outline-primary', onclick: () => this.addFromLibrary(b.id) }, this.t.add));
    }

    renderRegions() {
      const known = new Set(this.regions().map((r) => r.id));
      const cards = this.regions().map((r) => this.regionCard(r.id, r.label, true));
      const orphans = this.items.filter((i) => !known.has(i.region));
      if (orphans.length) cards.push(this.regionCard(null, this.t.unassigned, false, orphans));
      this.regionsBox.replaceChildren(...cards);
      this.sync();
    }

    regionCard(id, label, droppable, list = null) {
      const items = list || this.items.filter((i) => i.region === id);
      const zone = h('ul', { class: 'pb-zone list-unstyled mb-0', dataset: { region: id ?? '' } },
        ...(items.length ? items.map((i) => this.placedItem(i, items)) : [h('li', { class: 'pb-empty' }, this.t.emptyRegion)]));
      if (droppable) {
        zone.addEventListener('dragover', (e) => this.dragOver(e, zone));
        zone.addEventListener('dragleave', (e) => { if (!zone.contains(e.relatedTarget)) this.clearMarks(); });
        zone.addEventListener('drop', (e) => this.drop(e, zone, id));
      }
      return h('div', { class: 'card pb-region' + (droppable ? '' : ' pb-orphan') },
        h('div', { class: 'card-header d-flex justify-content-between' }, h('strong', {}, label), h('span', { class: 'badge text-bg-secondary' }, items.length)),
        h('div', { class: 'card-body p-2' }, zone));
    }

    placedItem(item, siblings) {
      const block = this.library.get(item.block_id);
      const pos = siblings.indexOf(item);
      return h('li', { class: 'pb-item' + (item.status === DISABLED ? ' is-off' : ''), draggable: 'true', dataset: { uid: item.uid },
        ondragstart: (e) => this.dragStart(e, { kind: 'placement', uid: item.uid }), ondragend: () => this.dragEnd() },
        h('span', { class: 'pb-handle', 'aria-hidden': 'true' }, '⋮⋮'),
        h('div', { class: 'pb-item-text' }, h('div', { class: 'pb-name' }, block ? block.name : `${this.t.missing} #${item.block_id}`), h('small', { class: 'text-muted' }, block ? block.typeLabel : '')),
        h('label', { class: 'pb-switch mb-0', title: item.status === ACTIVE ? this.t.enabled : this.t.disabled },
          h('input', { type: 'checkbox', checked: item.status === ACTIVE, onchange: (e) => { item.status = e.target.checked ? ACTIVE : DISABLED; this.touch(); this.renderRegions(); } }), ' ', this.t.enabled),
        this.iconButton('✎', this.t.edit, () => this.openDialog(this.url(this.cfg.urls.editBlock, item.block_id)), !block),
        this.iconButton('▲', this.t.up, () => this.move(item, -1), pos === 0),
        this.iconButton('▼', this.t.down, () => this.move(item, 1), pos === siblings.length - 1),
        this.iconButton('✕', this.t.remove, () => this.remove(item)));
    }

    iconButton(text, title, onclick, disabled = false) {
      return h('button', { type: 'button', class: 'btn btn-sm btn-light pb-icon', title, 'aria-label': title, disabled, onclick }, text);
    }

    // ---------- state changes ----------
    touch() { this.dirty = true; }

    addFromLibrary(id, region = Number(this.target.value), index = Infinity) {
      if (Number.isNaN(region)) return;
      this.insertAt(this.makeItem({ region, block_id: id, status: ACTIVE }), region, index);
    }

    remove(item) {
      this.items = this.items.filter((i) => i !== item);
      this.touch();
      this.renderRegions();
    }

    move(item, delta) {
      const siblings = this.items.filter((i) => i.region === item.region);
      const other = siblings[siblings.indexOf(item) + delta];
      if (!other) return;
      const a = this.items.indexOf(item);
      const b = this.items.indexOf(other);
      [this.items[a], this.items[b]] = [this.items[b], this.items[a]];
      this.touch();
      this.renderRegions();
    }

    // 12062026 Items are kept in one flat list; the order inside a region is the order of appearance.
    insertAt(item, region, index) {
      const rest = this.items.filter((i) => i !== item);
      const inRegion = rest.filter((i) => i.region === region);
      item.region = region;
      const anchor = inRegion[index];
      if (anchor) rest.splice(rest.indexOf(anchor), 0, item);
      else rest.splice(inRegion.length ? rest.indexOf(inRegion[inRegion.length - 1]) + 1 : rest.length, 0, item);
      this.items = rest;
      this.touch();
      this.renderRegions();
    }

    // ---------- drag and drop ----------
    dragStart(e, payload) {
      this.dragging = payload;
      e.dataTransfer.setData('text/plain', JSON.stringify(payload));
      e.dataTransfer.effectAllowed = 'copyMove';
      e.currentTarget.classList.add('is-dragging');
    }

    dragEnd() {
      this.dragging = null;
      this.clearMarks();
      this.root.querySelectorAll('.is-dragging').forEach((el) => el.classList.remove('is-dragging'));
    }

    dropIndex(zone, y) {
      const rows = [...zone.querySelectorAll(':scope > .pb-item:not(.is-dragging)')];
      return { rows, index: rows.filter((r) => { const box = r.getBoundingClientRect(); return y > box.top + box.height / 2; }).length };
    }

    dragOver(e, zone) {
      if (!this.dragging) return;
      e.preventDefault();
      e.dataTransfer.dropEffect = this.dragging.kind === 'library' ? 'copy' : 'move';
      this.clearMarks();
      zone.classList.add('is-over');
      const { rows, index } = this.dropIndex(zone, e.clientY);
      (rows[index] || zone).classList.add(rows[index] ? 'pb-drop-before' : 'pb-drop-end');
    }

    clearMarks() {
      this.root.querySelectorAll('.is-over,.pb-drop-before,.pb-drop-end').forEach((el) => el.classList.remove('is-over', 'pb-drop-before', 'pb-drop-end'));
    }

    drop(e, zone, region) {
      e.preventDefault();
      const payload = this.dragging;
      const { index } = this.dropIndex(zone, e.clientY);
      this.dragEnd();
      if (!payload) return;
      if (payload.kind === 'library') this.addFromLibrary(payload.id, region, index);
      else {
        const item = this.items.find((i) => i.uid === payload.uid);
        if (item) this.insertAt(item, region, index);
      }
    }

    // ---------- layout / parent ----------
    bind() {
      this.layoutSelect.addEventListener('change', () => this.changeLayout());
      this.form.addEventListener('submit', (e) => this.onSubmit(e));
      window.addEventListener('beforeunload', (e) => { if (this.dirty && !this.submitting) { e.preventDefault(); e.returnValue = ''; } });
      window.addEventListener('message', (e) => this.onMessage(e));
      this.form.addEventListener('input', () => this.touch());
    }

    // 12062026 Blocks follow their region by name (region_key) when the layout changes, not by number.
    changeLayout() {
      const from = this.regions();
      this.layoutId = this.layoutSelect.value;
      const to = this.regions();
      const keyOf = new Map(from.map((r) => [r.id, r.key]));
      const idOf = new Map(to.map((r) => [r.key, r.id]));
      for (const item of this.items) {
        const mapped = idOf.get(keyOf.get(item.region));
        if (mapped !== undefined) item.region = mapped;
      }
      this.fillDisplayTypes();
      this.touch();
      this.renderAll();
    }

    fillDisplayTypes() {
      if (!this.typeSelect) return;
      const types = this.cfg.layouts[this.layoutId]?.types || [];
      const wanted = this.typeSelect.dataset.selected || this.typeSelect.value || '';
      const values = wanted && !types.includes(wanted) ? [...types, wanted] : types;
      this.typeSelect.replaceChildren(h('option', { value: '' }, '—'), ...values.map((v) => h('option', { value: v }, v)));
      this.typeSelect.value = wanted;
      this.typeSelect.dataset.selected = '';
    }

    async copyFromParent() {
      const id = this.parentSelect ? this.parentSelect.value : '0';
      if (!id || id === '0') { alert(this.t.noParent); return; }
      if (this.items.length && !confirm(this.t.confirmCopy)) return;
      try {
        const res = await fetch(this.url(this.cfg.urls.placements, id), { credentials: 'same-origin', headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(res.status);
        const data = await res.json();
        if (data.layout && this.cfg.layouts[data.layout] && data.layout !== this.layoutSelect.value) {
          this.layoutSelect.value = data.layout;
          this.layoutId = data.layout;
          this.fillDisplayTypes();
        }
        this.items = data.placements.map((p) => this.makeItem(p));
        this.touch();
        this.renderAll();
      } catch (err) {
        alert(`${this.t.noParent} (${err.message})`);
      }
    }

    // ---------- quick edit dialog ----------
    url(base, id = null) {
      const u = new URL(base, window.location.href);
      if (id !== null) u.searchParams.set('id', id);
      return u.toString();
    }

    openDialog(src) {
      this.frame.src = src;
      this.dialog.showModal();
    }

    closeDialog() {
      this.dialog.close();
      this.frame.src = 'about:blank';
    }

    onMessage(e) {
      if (e.origin !== window.location.origin || e.data?.source !== 'pb-block') return;
      if (e.data.type === 'cancel') { this.closeDialog(); return; }
      if (e.data.type !== 'saved') return;
      const { id, name, type } = e.data.block;
      const known = [...this.library.values()].find((b) => b.type === type);
      const entry = this.library.get(id) || { id, usage: 0 };
      Object.assign(entry, { name, type, typeLabel: known ? known.typeLabel : type });
      this.library.set(id, entry);
      this.closeDialog();
      this.renderTypeFilter();
      this.renderLibrary();
      if (e.data.created) this.addFromLibrary(id); else this.renderRegions();
    }

    // ---------- submit ----------
    payload(dropOrphans) {
      const known = new Set(this.regions().map((r) => r.id));
      return this.items.filter((i) => !dropOrphans || known.has(i.region)).map(({ region, block_id, status }) => ({ region, block_id, status }));
    }

    sync() {
      this.hidden.value = JSON.stringify(this.payload(false));
    }

    onSubmit(e) {
      const orphans = this.payload(false).length !== this.payload(true).length;
      if (orphans && !confirm(this.t.confirmDrop)) { e.preventDefault(); return; }
      this.hidden.value = JSON.stringify(this.payload(true));
      this.submitting = true;
    }
  }

  // 12062026 Block type picker: client side filter of the type cards.
  const initTypeFilter = () => {
    const input = document.getElementById('pb-type-filter');
    if (!input) return;
    input.addEventListener('input', () => {
      const q = input.value.trim().toLowerCase();
      document.querySelectorAll('.pb-type-card').forEach((card) => { card.hidden = q !== '' && !card.dataset.search.includes(q); });
    });
  };

  // 12062026 Inside the quick-edit dialog "Cancel" asks the parent page to close it.
  const initEmbedCancel = () => {
    document.getElementById('pb-embed-cancel')?.addEventListener('click', () => {
      window.parent.postMessage({ source: 'pb-block', type: 'cancel' }, window.location.origin);
    });
  };

  const boot = () => {
    const root = document.getElementById('pb-root');
    const config = document.getElementById('pb-config');
    if (root && config) new PageBuilder(root, JSON.parse(config.textContent), root.closest('form'));
    initTypeFilter();
    initEmbedCancel();
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
