/* 12082026 "Xếp trang": article column + scaled frontend preview with drop zones laid over its blocks. */
(function () {
    'use strict';

    var root = document.getElementById('arrangement');
    if (!root || !root.querySelector('[data-role="page"]')) {
        return;
    }
    var config = JSON.parse(root.dataset.config);
    /* 12082026 The preview is rendered at desktop width, then scaled down to the free space. */
    var DESKTOP = 1280;
    var el = {};
    ['layout-name', 'change-layout', 'page', 'term', 'search', 'articles', 'more', 'notice', 'canvas', 'preview',
        'overlay', 'status', 'undo', 'save', 'dialog'].forEach(function (role) {
        el[role] = root.querySelector('[data-role="' + role + '"]');
    });

    var state = {layout: null, pageId: 0, taxonomy: 0, blocks: [], saved: '[]', rects: {}, height: 900,
        previewUrl: null, offset: 0, query: 0, timer: 0};
    var dragged = null;

    function node(tag, className, text) {
        var n = document.createElement(tag);
        if (className) {
            n.className = className;
        }
        if (text !== undefined) {
            n.textContent = text;
        }
        return n;
    }

    function getJson(url, params) {
        var target = new URL(url, window.location.href);
        Object.keys(params).forEach(function (k) {
            target.searchParams.set(k, params[k]);
        });
        return fetch(target, {headers: {'X-Requested-With': 'XMLHttpRequest'}}).then(function (r) {
            if (!r.ok) {
                throw new Error('HTTP ' + r.status);
            }
            return r.json();
        });
    }

    function notice(text) {
        el.notice.hidden = !text;
        el.notice.textContent = text || '';
    }

    /* ---------- state ---------- */

    function payload() {
        var data = {};
        state.blocks.filter(function (b) {
            return b.unlocked;
        }).forEach(function (b) {
            data[b.id] = {};
            Object.keys(b.slots).forEach(function (p) {
                if (b.items[p].length) {
                    data[b.id][p] = b.items[p].map(function (c) {
                        return c.id;
                    });
                }
            });
        });
        return JSON.stringify(data);
    }

    function isDirty() {
        return state.pageId > 0 && payload() !== state.snapshotPayload;
    }

    function remember() {
        state.saved = JSON.stringify(state.blocks);
        state.snapshotPayload = payload();
    }

    function changed(message) {
        renderOverlay();
        markUsed();
        el.save.disabled = el.undo.disabled = !isDirty();
        el.status.textContent = message || (isDirty() ? 'Có thay đổi chưa lưu' : '');
    }

    /* ---------- article column ---------- */

    function cardBody(card) {
        var body = document.createDocumentFragment();
        var img = node('img');
        img.src = card.thumb;
        img.alt = '';
        img.draggable = false;
        var text = node('span', 'arr-text');
        text.appendChild(node('b', '', card.title));
        var meta = [card.term, card.date];
        if (card.scheduled) {
            meta.push('hẹn giờ');
        }
        if (card.unpublished) {
            meta.push('đã gỡ');
        }
        text.appendChild(node('small', '', meta.filter(Boolean).join(' · ')));
        body.appendChild(img);
        body.appendChild(text);
        return body;
    }

    function makeDraggable(element, data) {
        element.draggable = true;
        element.addEventListener('dragstart', function (event) {
            dragged = data;
            event.dataTransfer.effectAllowed = 'copyMove';
            event.dataTransfer.setData('text/plain', String(data.card.id));
        });
        element.addEventListener('dragend', function () {
            dragged = null;
        });
    }

    function loadArticles(append) {
        var ticket = ++state.query;
        if (!append) {
            state.offset = 0;
        }
        getJson(config.articlesUrl, {taxonomy: state.taxonomy, term: el.term.value || 0, q: el.search.value, offset: state.offset})
            .then(function (result) {
                if (ticket !== state.query) {
                    return;
                }
                if (!append) {
                    el.articles.textContent = '';
                }
                result.items.forEach(function (card) {
                    var li = node('li', 'arr-card');
                    li.dataset.id = card.id;
                    li.appendChild(cardBody(card));
                    li.appendChild(node('em', 'arr-used'));
                    makeDraggable(li, {card: card, from: null});
                    el.articles.appendChild(li);
                });
                state.offset += result.items.length;
                el.more.hidden = !result.more;
                markUsed();
            }).catch(function (e) {
                notice('Không tải được danh sách bài: ' + e.message);
            });
    }

    /* 12082026 A tick tells the editor which positions already hold the article. */
    function markUsed() {
        var used = {};
        state.blocks.filter(function (b) {
            return b.unlocked;
        }).forEach(function (b) {
            Object.keys(b.items).forEach(function (p) {
                b.items[p].forEach(function (c) {
                    (used[c.id] = used[c.id] || []).push(p);
                });
            });
        });
        el.articles.querySelectorAll('.arr-card').forEach(function (li) {
            var positions = used[li.dataset.id];
            li.querySelector('.arr-used').textContent = positions ? '✓ NB' + positions.join(',') : '';
        });
    }

    /* ---------- drop zones ---------- */

    function drop(block, position, index) {
        if (!dragged) {
            return;
        }
        var card = dragged.card;
        var from = dragged.from && dragged.from.block === block ? dragged.from : null;
        var target = block.items[position];
        var capacity = block.slots[position];
        var exists = Object.keys(block.items).some(function (p) {
            return block.items[p].some(function (c) {
                return c.id === card.id;
            });
        });
        if (card.unpublished) {
            return changed('Bài đã gỡ, không xếp được.');
        }
        if (!from && exists) {
            return changed('Bài này đã có trong block.');
        }
        var replaced = index !== null ? target[index] : undefined;
        if (from) {
            var source = block.items[from.position];
            if (String(from.position) === String(position)) {
                source.splice(from.index, 1);
                source.splice(index === null ? source.length : index, 0, card);
            } else if (target.length >= capacity) {
                if (!replaced) {
                    return changed('Vị trí đã đầy, hãy thả lên bài muốn đổi chỗ.');
                }
                source[from.index] = replaced;
                target[index] = card;
            } else {
                source.splice(from.index, 1);
                target.splice(index === null ? target.length : index, 0, card);
            }
        } else if (target.length >= capacity) {
            if (!replaced) {
                return changed('Vị trí đã đầy, hãy thả lên bài muốn thay.');
            }
            target[index] = card;
        } else {
            target.splice(index === null ? target.length : index, 0, card);
        }
        dragged = null;
        changed();
    }

    function dropTarget(element, block, position, index) {
        element.addEventListener('dragover', function (event) {
            event.preventDefault();
            event.stopPropagation();
            element.classList.add('is-over');
        });
        element.addEventListener('dragleave', function () {
            element.classList.remove('is-over');
        });
        element.addEventListener('drop', function (event) {
            event.preventDefault();
            event.stopPropagation();
            drop(block, position, index);
        });
    }

    function slot(block, position) {
        var box = node('div', 'arr-slot');
        var items = block.items[position];
        box.appendChild(node('h6', '', 'NB' + position + ' (' + items.length + '/' + block.slots[position] + ')'));
        items.forEach(function (card, index) {
            var row = node('div', 'arr-card' + (card.unpublished ? ' is-gone' : ''));
            row.appendChild(cardBody(card));
            var remove = node('button', 'arr-remove', '✕');
            remove.type = 'button';
            remove.title = 'Bỏ khỏi vị trí';
            remove.addEventListener('click', function () {
                items.splice(index, 1);
                changed();
            });
            row.appendChild(remove);
            makeDraggable(row, {card: card, from: {block: block, position: position, index: index}});
            dropTarget(row, block, position, index);
            box.appendChild(row);
        });
        for (var i = items.length; i < block.slots[position]; i++) {
            box.appendChild(node('div', 'arr-empty', '+ kéo bài vào đây'));
        }
        dropTarget(box, block, position, null);
        return box;
    }

    function toggle(block) {
        if (block.unlocked && !window.confirm('Khóa lại "' + block.name + '"?\nBlock quay về tự động, các bài đã xếp bị xóa khi bấm "Lưu & xuất bản".')) {
            return;
        }
        block.unlocked = !block.unlocked;
        if (!block.unlocked) {
            Object.keys(block.slots).forEach(function (p) {
                block.items[p] = [];
            });
        }
        changed();
    }

    function renderOverlay() {
        var scale = el.canvas.clientWidth / DESKTOP;
        var scroll = {};
        el.overlay.querySelectorAll('.arr-block').forEach(function (b) {
            scroll[b.dataset.id] = b.scrollTop;
        });
        el.preview.style.height = state.height + 'px';
        el.preview.style.transform = 'scale(' + scale + ')';
        el.canvas.style.height = (state.height * scale) + 'px';
        el.overlay.textContent = '';
        state.blocks.forEach(function (block) {
            var rect = state.rects[block.id];
            if (!rect) {
                return;
            }
            var box = node('div', 'arr-block' + (block.unlocked ? ' is-open' : ''));
            box.dataset.id = block.id;
            box.style.left = (rect.x * scale) + 'px';
            box.style.top = (rect.y * scale) + 'px';
            box.style.width = (rect.w * scale) + 'px';
            box.style.height = Math.max(rect.h * scale, 90) + 'px';
            var head = node('header');
            head.appendChild(node('span', '', block.name));
            var button = node('button', 'btn btn-sm ' + (block.unlocked ? 'btn-warning' : 'btn-dark'), block.unlocked ? '🔓 Khóa lại' : '🔒 Mở để xếp');
            button.type = 'button';
            button.addEventListener('click', function () {
                toggle(block);
            });
            head.appendChild(button);
            box.appendChild(head);
            if (block.unlocked) {
                var slots = node('div', 'arr-slots');
                Object.keys(block.slots).forEach(function (p) {
                    slots.appendChild(slot(block, p));
                });
                box.appendChild(slots);
            }
            el.overlay.appendChild(box);
            box.scrollTop = scroll[block.id] || 0;
        });
    }

    window.addEventListener('message', function (event) {
        if (event.source !== el.preview.contentWindow || !state.previewUrl || event.origin !== new URL(state.previewUrl).origin
            || !event.data || event.data.type !== 'arrange:layout') {
            return;
        }
        window.clearTimeout(state.timer);
        notice('');
        var rects = {};
        event.data.blocks.forEach(function (b) {
            rects[b.id] = b;
        });
        var next = JSON.stringify([rects, event.data.height]);
        if (next !== state.layoutKey) {
            state.layoutKey = next;
            state.rects = rects;
            state.height = event.data.height;
            renderOverlay();
        }
    });

    /* ---------- page, layout, save ---------- */

    function showPreview() {
        state.layoutKey = '';
        state.rects = {};
        window.clearTimeout(state.timer);
        if (!state.previewUrl) {
            el.preview.removeAttribute('src');
            notice('Không tìm thấy domain của page này (xem Page builder → Apps).');
            return;
        }
        el.preview.src = state.previewUrl;
        state.timer = window.setTimeout(function () {
            notice('Trang xem trước không phản hồi. Kiểm tra trang ngoài frontend có mở được không.');
        }, 10000);
    }

    function loadPage(id) {
        el.status.textContent = 'Đang tải...';
        getJson(config.pageUrl, {id: id}).then(function (data) {
            state.pageId = id;
            state.previewUrl = data.previewUrl;
            state.taxonomy = data.taxonomy;
            state.blocks = data.blocks;
            remember();
            el.term.textContent = '';
            el.term.appendChild(new Option('Tất cả chuyên mục', '0'));
            data.terms.forEach(function (t) {
                el.term.appendChild(new Option(t.name, t.id));
            });
            el.search.value = '';
            notice('');
            changed();
            loadArticles(false);
            showPreview();
        }).catch(function (e) {
            el.status.textContent = '';
            notice('Không tải được page: ' + e.message);
        });
    }

    function discardAllowed() {
        return !isDirty() || window.confirm('Bỏ các thay đổi chưa lưu?');
    }

    function chooseLayout(id) {
        var layout = config.layouts[id];
        state.layout = id;
        el['layout-name'].textContent = layout.name;
        el.page.textContent = '';
        layout.pages.forEach(function (p) {
            el.page.appendChild(new Option(p.name + ' (' + p.slug + ')', p.id));
        });
        var home = layout.pages.filter(function (p) {
            return /-home$/.test(p.slug);
        })[0];
        if (home) {
            el.page.value = home.id;
        }
        loadPage(+el.page.value);
    }

    function save() {
        el.save.disabled = true;
        el.status.textContent = 'Đang lưu...';
        var body = new URLSearchParams({page: state.pageId, blocks: payload()});
        body.set(window.yii.getCsrfParam(), window.yii.getCsrfToken());
        fetch(config.saveUrl, {method: 'POST', body: body, headers: {'X-Requested-With': 'XMLHttpRequest'}})
            .then(function (r) {
                return r.json().then(function (data) {
                    if (!r.ok) {
                        throw new Error(data.error || data.message || 'HTTP ' + r.status);
                    }
                });
            }).then(function () {
                remember();
                changed('Đã lưu. Trang ngoài cập nhật sau vài giây.');
                /* 12082026 The worker writes Redis asynchronously. */
                window.setTimeout(showPreview, 2500);
            }).catch(function (e) {
                changed('Lưu không được: ' + e.message);
            });
    }

    el.dialog.addEventListener('click', function (event) {
        var button = event.target.closest('[data-layout]');
        if (button && discardAllowed()) {
            el.dialog.close();
            chooseLayout(button.dataset.layout);
        }
    });
    el.dialog.addEventListener('cancel', function (event) {
        if (!state.layout) {
            event.preventDefault();
        }
    });
    el['change-layout'].addEventListener('click', function () {
        el.dialog.showModal();
    });
    el.page.addEventListener('change', function () {
        if (discardAllowed()) {
            loadPage(+el.page.value);
        } else {
            el.page.value = state.pageId;
        }
    });
    el.term.addEventListener('change', function () {
        loadArticles(false);
    });
    var typing = 0;
    el.search.addEventListener('input', function () {
        window.clearTimeout(typing);
        typing = window.setTimeout(function () {
            loadArticles(false);
        }, 300);
    });
    el.more.addEventListener('click', function () {
        loadArticles(true);
    });
    el.undo.addEventListener('click', function () {
        state.blocks = JSON.parse(state.saved);
        changed();
    });
    el.save.addEventListener('click', save);
    window.addEventListener('resize', renderOverlay);
    window.addEventListener('beforeunload', function (event) {
        if (isDirty()) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    el.dialog.showModal();
})();
