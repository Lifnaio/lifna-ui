{{--
    The shared keyboard and focus behaviour for interactive components, rendered once per page by whichever
    component needs it first. Plain delegated listeners, so markup added later (Livewire, Turbo) works too.
    Carries the app's CSP nonce when it has set one with Vite::useCspNonce().
--}}
@once
    <script @if (\Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" @endif>
        (function() {
            if (window.lifnaBehaviours) return;
            window.lifnaBehaviours = true;
            var doc = document;
            // Everything below acts only on markup this package rendered (data-lifna-* hooks), so an app's own
            // dialogs, menus and shortcuts, or a third-party widget's, are left alone.
            var MENU = '[role="menu"][data-lifna-menu]';
            var ITEM = '[role="menuitem"], [role="menuitemradio"], [role="menuitemcheckbox"]';
            var ourItem = function(el) {
                var item = el && el.closest && el.closest(ITEM);
                return item && item.closest(MENU) ? item : null;
            };
            var focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

            /* ── Live announcements: one polite region, so background updates never pile up as noise. ── */
            // Regions that already exist are announced reliably; a freshly inserted role="status" often isn't (VoiceOver).
            var regions = {};
            var lastAnnounce = 0;
            var region = function(assertive) {
                var key = assertive ? 'assertive' : 'polite';
                if (!regions[key] || !regions[key].isConnected) {
                    var r = doc.createElement('div');
                    r.setAttribute('aria-live', key);
                    r.setAttribute('role', assertive ? 'alert' : 'status');
                    r.setAttribute('data-lifna-live', key);
                    r.className = 'sr-only';
                    doc.body.appendChild(r);
                    regions[key] = r;
                }
                return regions[key];
            };
            /* ── Log viewer API: lifnaLog.set(id, text, state) and lifnaLog.append(id, text) for logs fetched or streamed later. ── */
            var logLevel = function(t) {
                if (/\b(error|errors|fatal|panic|exception|fail(ed|ure)?|critical|emergency|alert)\b/i.test(t) && !/\b(0 errors|no errors|without errors)\b/i.test(t)) return 'error';
                if (/\b(warn(ing)?|deprecated|notice)\b/i.test(t)) return 'warning';
                if (/^\s*(✓|✔|\[ok\]|\[success\])|\b(succeeded|completed successfully|done\.?$)/i.test(t)) return 'success';
                if (/^\s*(\$|>|#)\s|^Running .+\.\.\.$/.test(t)) return 'command';
                return 'info';
            };
            var logClass = { error: 'text-terminal-error', warning: 'text-terminal-warning', success: 'text-terminal-success', command: 'text-terminal-fg font-semibold', info: 'text-terminal-fg' };
            var logLine = function(list, n, text) {
                var level = logLevel(text);
                var li = doc.createElement('li');
                li.className = 'flex gap-3 px-4';
                li.dataset.logLine = n; li.dataset.level = level;
                var num = doc.createElement('span');
                num.className = 'w-10 shrink-0 select-none text-right text-terminal-muted/70';
                num.setAttribute('aria-hidden', 'true'); num.textContent = n;
                var body = doc.createElement('span');
                body.className = logClass[level] + ' min-w-0 whitespace-pre group-data-[wrap=true]/log:whitespace-pre-wrap group-data-[wrap=true]/log:break-words';
                body.dataset.logText = '';
                if (level === 'error' || level === 'warning') { var sr = doc.createElement('span'); sr.className = 'sr-only'; sr.textContent = (level === 'error' ? 'Error' : 'Warning') + ': '; body.appendChild(sr); }
                body.appendChild(doc.createTextNode(text === '' ? ' ' : text));
                li.appendChild(num); li.appendChild(body); list.appendChild(li);
            };
            window.lifnaLog = {
                append: function(id, text) {
                    var root = doc.getElementById(id); if (!root) return;
                    var list = root.querySelector('[data-log-lines]'); var bodyEl = root.querySelector('[data-log-body]'); if (!list || !bodyEl) return;
                    var empty = root.querySelector('[data-log-empty]'); if (empty) empty.remove();
                    var atBottom = bodyEl.scrollHeight - bodyEl.scrollTop - bodyEl.clientHeight < 24;
                    var n = list.children.length;
                    String(text).replace(/\r\n/g, '\n').replace(/\n$/, '').split('\n').forEach(function(t) { logLine(list, ++n, t); });
                    var count = root.querySelector('[data-log-count]'); if (count) count.textContent = '· ' + n + (n === 1 ? ' line' : ' lines');
                    if (atBottom) bodyEl.scrollTop = bodyEl.scrollHeight;
                },
                set: function(id, text, state) {
                    var root = doc.getElementById(id); if (!root) return;
                    var list = root.querySelector('[data-log-lines]'); if (list) list.textContent = '';
                    if (state) {
                        root.dataset.state = state;
                        var liveBody = root.querySelector('[data-log-body]');
                        if (liveBody) liveBody.setAttribute('aria-live', state === 'streaming' ? 'polite' : 'off');
                    }
                    if (text) window.lifnaLog.append(id, text);
                }
            };

            window.lifnaAnnounce = function(message, options) {
                var assertive = !!(options && options.assertive);
                var live = region(assertive);
                var wait = assertive ? 0 : Math.max(0, lastAnnounce + 1500 - Date.now());
                if (!assertive) lastAnnounce = Date.now() + wait;
                setTimeout(function() {
                    live.textContent = '';
                    setTimeout(function() { live.textContent = message; }, 50);
                }, wait);
            };

            // Where focus goes when the element that should get it back is gone: a named fallback, then <main>, then the page.
            var focusFallback = function(scope) {
                var target = (scope && scope.dataset && scope.dataset.lifnaReturn && doc.querySelector(scope.dataset.lifnaReturn)) || doc.getElementById('main') || doc.querySelector('main');
                if (target) {
                    if (!target.matches(focusable)) target.setAttribute('tabindex', '-1');
                    target.focus({ preventScroll: true });
                }
            };

            /* ── Dialogs and drawers: native <dialog> gives the focus trap, Escape and an inert page. ── */
            // Dialogs stack: a confirmation can open from a drawer, the palette from anywhere. The last one opened is on top.
            var openers = new WeakMap();
            // One stack for every package overlay that Escape closes: native dialogs (palette, confirmations, side
            // panels) and anything else that registers, such as inert-based navigation drawers. Last pushed is on top.
            var layers = [];
            var isOurDialog = function(d) { return d instanceof HTMLDialogElement && (d.hasAttribute('data-lifna-dialog') || openers.has(d)); };
            var liveLayers = function() {
                layers = layers.filter(function(l) { return l.el.isConnected && (!(l.el instanceof HTMLDialogElement) || l.el.open); });
                return layers;
            };
            window.lifnaOverlays = {
                // close(restoreFocus) is called when Escape reaches this layer; remove() when it closes any other way.
                push: function(el, close) { this.remove(el); layers.push({ el: el, close: close }); },
                remove: function(el) { layers = layers.filter(function(l) { return l.el !== el; }); },
                top: function() { var l = liveLayers(); return l.length ? l[l.length - 1].el : null; },
            };
            var topLayer = function() {
                var l = liveLayers();
                if (l.length) return l[l.length - 1];
                var d = doc.querySelector('dialog[open][data-lifna-dialog]:modal');
                return d ? { el: d, close: function() { d.close(); } } : null;
            };
            var topDialog = function() { var l = topLayer(); return l ? l.el : null; };
            var focusInto = function(d) {
                var first = d.querySelector('[autofocus]') || d.querySelector('[data-lifna-initial-focus]') || d.querySelector(focusable);
                if (!first) { d.setAttribute('tabindex', '-1'); first = d; }
                first.focus();
            };
            // Openers that show an expanded state (the search box) follow their dialog, however it was opened.
            var markOpeners = function(d, open) {
                doc.querySelectorAll('[data-lifna-open][aria-expanded]').forEach(function(b) {
                    if (b.dataset.lifnaOpen === d.id) b.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            };
            window.lifnaOpenDialog = function(id, opener) {
                var d = doc.getElementById(id);
                if (!d || d.open) return;
                closeAllMenus(null);
                openers.set(d, opener || doc.activeElement);
                d.showModal();
                markOpeners(d, true);
                window.lifnaOverlays.push(d, function() { d.close(); });
                focusInto(d);
            };
            // v0.1 name, kept for apps that call it; never replaces a function the app defined itself.
            if (typeof window.openConfirmModal !== 'function') window.openConfirmModal = window.lifnaOpenDialog;
            doc.addEventListener('close', function(e) {
                var d = e.target;
                if (!isOurDialog(d)) return;
                window.lifnaOverlays.remove(d);
                markOpeners(d, false);
                // Each time the palette opens it starts from an empty search.
                var q = d.hasAttribute('data-lifna-command') && d.querySelector('[role="combobox"]');
                if (q && q.value) { q.value = ''; filterCommand(d); }
                var opener = openers.get(d);
                var under = topDialog();
                // Give focus back to the opener if it still exists and isn't stuck behind another open dialog.
                if (opener && opener.isConnected && (!under || under.contains(opener)) && !opener.closest('[inert]')) opener.focus();
                else if (under) focusInto(under);
                else focusFallback(d);
            }, true);

            /* ── Menus: a button with aria-haspopup="menu" and a role="menu" list (WAI-ARIA menu button pattern). ── */
            var isDisabled = function(i) { return i.getAttribute('aria-disabled') === 'true' || i.disabled === true; };
            var menuItems = function(menu) {
                return Array.prototype.slice.call(menu.querySelectorAll(ITEM))
                    .filter(function(i) { return !isDisabled(i) && !i.hidden; });
            };
            var menuFor = function(button) { return doc.getElementById(button.getAttribute('aria-controls')); };
            var closeMenu = function(button, restore) {
                var menu = menuFor(button);
                if (!menu || menu.hidden) return;
                menu.hidden = true;
                unfloat(menu);
                button.setAttribute('aria-expanded', 'false');
                if (restore) { if (button.isConnected) button.focus(); else focusFallback(menu); }
            };
            var closeAllMenus = function(except) {
                doc.querySelectorAll('[data-lifna-menu-button][aria-expanded="true"]').forEach(function(b) {
                    if (b !== except) closeMenu(b, false);
                });
            };
            // Menus rendered open for documentation can sit in hidden views; only one people can see counts as open.
            var shownMenuButton = function() {
                return Array.prototype.find.call(doc.querySelectorAll('[data-lifna-menu-button][aria-expanded="true"]'), function(b) { return b.getClientRects().length > 0; }) || null;
            };
            // Open below and from the preferred edge; flip up, or across, when the viewport has no room there.
            var place = function(menu) {
                menu.removeAttribute('data-side');
                if (!menu.dataset.alignPreferred) menu.dataset.alignPreferred = menu.dataset.align || 'start';
                menu.dataset.align = menu.dataset.alignPreferred;
                var r = menu.getBoundingClientRect(), vw = doc.documentElement.clientWidth, vh = window.innerHeight;
                if (!r.width) return; // not rendered (inside a hidden section), so there's nothing to measure yet
                var anchor = menu.parentElement.getBoundingClientRect();
                if (r.bottom > vh - 8 && anchor.top - 8 > vh - anchor.bottom) menu.setAttribute('data-side', 'top');
                if (menu.dataset.align === 'start' && r.right > vw - 8) menu.dataset.align = 'end';
                else if (menu.dataset.align === 'end' && r.left < 8) menu.dataset.align = 'start';
            };
            // Menus and listboxes opened by people float in fixed position against their trigger, so a scrolling table,
            // a card with overflow hidden or a dialog never clips them, and they always stay inside the viewport.
            var floating = [];
            var float = function(pop, anchorEl) {
                unfloat(pop);
                if (!pop.dataset.alignPreferred) pop.dataset.alignPreferred = pop.dataset.align || 'start';
                var natural = pop.getBoundingClientRect();
                if (!natural.width) return;
                var vw = doc.documentElement.clientWidth, vh = window.innerHeight, gap = 4, edge = 8;
                var w = Math.min(natural.width, vw - edge * 2);
                var cssMax = parseFloat(getComputedStyle(pop).maxHeight) || Infinity;
                pop.style.position = 'fixed';
                pop.style.margin = '0';
                pop.style.right = 'auto';
                pop.style.bottom = 'auto';
                pop.style.width = w + 'px';
                pop._lifnaWidth = natural.width;
                pop._lifnaAnchor = anchorEl;
                pop._lifnaCssMax = cssMax;
                if (floating.indexOf(pop) === -1) floating.push(pop);
                reposition(pop);
            };
            // The part of the page people can actually see: the visual viewport shrinks for a phone's on-screen keyboard
            // and pinch zoom, while window.innerHeight doesn't.
            var visibleArea = function() {
                var v = window.visualViewport, w = doc.documentElement.clientWidth, h = window.innerHeight;
                if (!v || !v.width || !v.height) return { left: 0, top: 0, right: w, bottom: h };
                // The visual viewport always lies inside the layout one; some engines report offsets from the page instead,
                // so keep them within what is possible.
                var left = Math.max(0, Math.min(v.offsetLeft, w - v.width)), top = Math.max(0, Math.min(v.offsetTop, h - v.height));
                return { left: left, top: top, right: Math.min(w, left + v.width), bottom: Math.min(h, top + v.height) };
            };
            // The trigger's rectangle clipped by every scrolling or clipping ancestor and the viewport; null when none of it shows.
            var shownRect = function(el) {
                var r = el.getBoundingClientRect(), box = { left: r.left, top: r.top, right: r.right, bottom: r.bottom }, area = visibleArea();
                for (var p = el.parentElement; p && p !== doc.body && p !== doc.documentElement; p = p.parentElement) {
                    // Longhands: Firefox doesn't report the overflow shorthand in computed style.
                    var cs = getComputedStyle(p);
                    if ((cs.overflowX === 'visible' && cs.overflowY === 'visible') || cs.display === 'contents') continue;
                    var c = p.getBoundingClientRect();
                    box = { left: Math.max(box.left, c.left), top: Math.max(box.top, c.top), right: Math.min(box.right, c.right), bottom: Math.min(box.bottom, c.bottom) };
                }
                box = { left: Math.max(box.left, area.left), top: Math.max(box.top, area.top), right: Math.min(box.right, area.right), bottom: Math.min(box.bottom, area.bottom) };
                return box.right > box.left && box.bottom > box.top ? r : null;
            };
            var reposition = function(pop, scrolled) {
                var a = shownRect(pop._lifnaAnchor);
                // Scrolled out of sight: close rather than float over unrelated content, and keep the page where it is.
                if (!a && scrolled) { closePopup(pop); return; }
                a = a || pop._lifnaAnchor.getBoundingClientRect();
                var area = visibleArea(), gap = 4, edge = 8;
                var below = area.bottom - a.bottom - gap - edge, above = a.top - area.top - gap - edge, room = area.bottom - area.top - edge * 2;
                pop.style.maxHeight = '';
                var h = Math.min(pop.scrollHeight + 2, pop._lifnaCssMax);
                var up = h > below && above > below;
                // On a tiny screen use whatever room the chosen side has, but never more than the screen itself.
                pop.style.maxHeight = Math.max(0, Math.min(pop._lifnaCssMax, room, Math.max(Math.min(96, room), up ? above : below))) + 'px';
                h = pop.getBoundingClientRect().height;
                pop.style.width = Math.min(pop._lifnaWidth, area.right - area.left - edge * 2) + 'px';
                var w = pop.getBoundingClientRect().width;
                var end = pop.dataset.alignPreferred === 'end';
                var left = end ? a.right - w : a.left;
                left = Math.max(area.left + edge, Math.min(left, area.right - edge - w));
                var top = up ? a.top - gap - h : a.bottom + gap;
                top = Math.max(area.top + edge, Math.min(top, area.bottom - edge - h));
                if (up) pop.setAttribute('data-side', 'top'); else pop.removeAttribute('data-side');
                pop.style.left = left + 'px';
                pop.style.top = top + 'px';
                // A transformed ancestor (an animating dialog) makes fixed relative to it; correct by what actually landed.
                var r = pop.getBoundingClientRect();
                if (Math.abs(r.left - left) > 0.5) pop.style.left = (2 * left - r.left) + 'px';
                if (Math.abs(r.top - top) > 0.5) pop.style.top = (2 * top - r.top) + 'px';
            };
            var closePopup = function(pop) {
                var root = pop.closest('[data-lifna-combobox]');
                if (root) { cbClose(root, true); return; }
                var btn = doc.querySelector('[aria-controls="' + pop.id + '"]');
                var had = pop.contains(doc.activeElement);
                if (btn) closeMenu(btn, false);
                if (had && btn) btn.focus({ preventScroll: true });
            };
            var unfloat = function(pop) {
                ['position', 'margin', 'right', 'bottom', 'width', 'left', 'top', 'maxHeight'].forEach(function(p) { pop.style[p] = ''; });
                floating = floating.filter(function(f) { return f !== pop; });
            };
            var refloat = function(e) {
                floating = floating.filter(function(p) { return p.isConnected && !p.hidden && p._lifnaAnchor.isConnected; });
                var scrolled = !!e && e.type === 'scroll' && e.target !== window.visualViewport;
                floating.slice().forEach(function(p) {
                    // Scrolling inside the popup itself doesn't move its trigger.
                    if (scrolled && p.contains(e.target)) return;
                    reposition(p, scrolled);
                });
            };
            window.addEventListener('resize', refloat);
            if (window.visualViewport) {
                window.visualViewport.addEventListener('resize', refloat);
                window.visualViewport.addEventListener('scroll', refloat);
            }
            window.addEventListener('scroll', refloat, { capture: true, passive: true });
            var openMenu = function(button, focusLast) {
                closeAllMenus(button);
                var menu = menuFor(button);
                if (!menu) return;
                menu.hidden = false;
                button.setAttribute('aria-expanded', 'true');
                float(menu, button);
                var items = menuItems(menu);
                var current = menu.querySelector('[aria-checked="true"], [aria-current]');
                var target = current && items.indexOf(current) > -1 ? current : (focusLast ? items[items.length - 1] : items[0]);
                // With nothing to choose (empty, or every item disabled) the menu itself takes focus, so screen readers
                // still enter it and Escape and Tab still work.
                if (!target) { menu.setAttribute('tabindex', '-1'); target = menu; }
                target.focus();
            };

            /* ── Tooltips: shown on hover and focus, dismissed with Escape (WCAG 1.4.13). ── */
            var initTooltips = function(root) {
                (root || doc).querySelectorAll('[data-lifna-tooltip]:not([data-ready])').forEach(function(t) {
                    t.setAttribute('data-ready', '');
                    var tip = t.querySelector('[role="tooltip"]');
                    var trigger = t.querySelector(focusable);
                    if (tip && trigger) {
                        var ids = (trigger.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
                        if (ids.indexOf(tip.id) === -1) ids.push(tip.id);
                        trigger.setAttribute('aria-describedby', ids.join(' '));
                    }
                    t.addEventListener('mouseleave', function() { t.removeAttribute('data-dismissed'); });
                    t.addEventListener('focusout', function() { t.removeAttribute('data-dismissed'); });
                });
            };

            /* ── Tabs: keep the current tab scrolled into view in an overflowing row, without moving the page. ── */
            var initTabs = function(root) {
                (root || doc).querySelectorAll('[data-lifna-tabs-select]:not([data-select-built])').forEach(function(nav) {
                    var links = nav.querySelectorAll('a[href]');
                    if (links.length < 2) return;
                    nav.setAttribute('data-select-built', '');
                    var wrap = doc.createElement('div');
                    wrap.className = 'sm:hidden ' + (nav.className.match(/\bmb-\S+/) || [''])[0];
                    wrap.setAttribute('data-lifna-tabs-select-box', '');
                    var id = 'lifna-tabs-select-' + Math.random().toString(36).slice(2, 8);
                    var label = doc.createElement('label');
                    label.className = 'mb-1.5 block text-xs font-medium text-fg-muted';
                    label.setAttribute('for', id);
                    label.textContent = nav.getAttribute('aria-label') || 'Sections';
                    var select = doc.createElement('select');
                    select.id = id;
                    select.className = 'block h-10 w-full rounded-control border border-line-control bg-surface py-0 pl-2.5 pr-8 text-base text-fg shadow-surface focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25';
                    links.forEach(function(a) {
                        var option = doc.createElement('option');
                        option.value = a.href;
                        option.textContent = a.textContent.replace(/\s+/g, ' ').trim();
                        if (a.hasAttribute('aria-current')) option.selected = true;
                        select.appendChild(option);
                    });
                    select.addEventListener('change', function() { window.location.href = select.value; });
                    wrap.appendChild(label);
                    wrap.appendChild(select);
                    nav.parentNode.insertBefore(wrap, nav);
                    nav.classList.add('max-sm:hidden');
                });
                (root || doc).querySelectorAll('[data-lifna-tabs]').forEach(function(nav) {
                    var current = nav.querySelector('[aria-current]');
                    if (!current) return;
                    var left = current.offsetLeft - nav.offsetLeft;
                    if (left + current.offsetWidth > nav.clientWidth) nav.scrollLeft = left - 16;
                });
            };

            /* ── Charts: arrow keys step through points; the same tip the mouse shows appears for the focused point. ── */
            var setChartPoint = function(plot, index) {
                var cols = plot.querySelectorAll('[data-chart-col]');
                if (!cols.length) return;
                index = Math.max(0, Math.min(cols.length - 1, index));
                cols.forEach(function(c, i) { c.toggleAttribute('data-active', i === index); });
                plot.dataset.index = index;
                var tip = cols[index].querySelector('[data-chart-tip]');
                if (tip) plot.setAttribute('aria-label', plot.dataset.label + '. ' + tip.textContent.replace(/\s+/g, ' ').trim());
            };

            /* ── Command palette: a combobox over a listbox, filtered as you type. ── */
            var commandOptions = function(d) {
                return Array.prototype.slice.call(d.querySelectorAll('[role="option"]')).filter(function(o) { return !o.hidden; });
            };
            var setCommandActive = function(d, option) {
                var input = d.querySelector('[role="combobox"]');
                d.querySelectorAll('[role="option"]').forEach(function(o) { o.setAttribute('aria-selected', o === option ? 'true' : 'false'); });
                if (option) {
                    input.setAttribute('aria-activedescendant', option.id);
                    option.scrollIntoView({ block: 'nearest' });
                } else {
                    input.removeAttribute('aria-activedescendant');
                }
            };
            var filterCommand = function(d) {
                var q = d.querySelector('[role="combobox"]').value.trim().toLowerCase();
                d.querySelectorAll('[role="option"]').forEach(function(o) {
                    o.hidden = q !== '' && o.textContent.toLowerCase().indexOf(q) === -1;
                });
                d.querySelectorAll('[data-command-group]').forEach(function(g) {
                    g.hidden = !g.querySelector('[role="option"]:not([hidden])');
                });
                var visible = commandOptions(d);
                var empty = d.querySelector('[data-command-empty]');
                if (empty) empty.hidden = visible.length > 0;
                setCommandActive(d, visible[0]);
                var count = d.querySelector('[data-command-count]');
                if (count) count.textContent = (count.dataset[visible.length === 1 ? 'one' : 'many'] || ':count results').replace(':count', visible.length);
            };

            /* ── Sidebars: collapse to an icon rail from 64em, remembered per browser when the sidebar has data-persist. ── */
            var wide = window.matchMedia('(min-width: 64em)');
            var syncSidebar = function(s) {
                var collapsed = s.dataset.collapsed === 'true';
                doc.querySelectorAll('[data-lifna-collapse="' + s.id + '"]').forEach(function(b) {
                    b.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                    b.setAttribute('aria-label', collapsed ? (b.dataset.expandLabel || 'Expand sidebar') : (b.dataset.collapseLabel || 'Collapse sidebar'));
                });
            };
            window.lifnaSetSidebar = function(id, collapsed) {
                var s = doc.getElementById(id);
                if (!s) return;
                s.dataset.collapsed = collapsed ? 'true' : 'false';
                if (s.dataset.persist) { try { localStorage.setItem(s.dataset.persist, collapsed ? 'collapsed' : 'expanded'); } catch (e) {} }
                syncSidebar(s);
                hideTip();
                // Apps that keep the preference on the server listen for this and save it.
                s.dispatchEvent(new CustomEvent('lifna:sidebar', { bubbles: true, detail: { id: id, collapsed: !!collapsed } }));
            };

            // A morph resets data-collapsed to what the server rendered; put back this browser's remembered choice.
            var reconcileSidebars = function() {
                doc.querySelectorAll('[data-lifna-sidebar][data-collapsible]').forEach(function(sb) {
                    if (sb.dataset.persist) {
                        try { var v = localStorage.getItem(sb.dataset.persist); if (v === 'collapsed' || v === 'expanded') { var c = v === 'collapsed' ? 'true' : 'false'; if (sb.dataset.collapsed !== c) sb.dataset.collapsed = c; } } catch (e) {}
                    }
                    syncSidebar(sb);
                });
            };

            /* ── Drawers: below 64em a sidebar or top nav slides over the page; everything else goes inert until it closes. ── */
            var drawers = new WeakMap();
            var openDrawers = [];
            var syncDrawer = function(d, open) {
                doc.querySelectorAll('[data-lifna-drawer-open="' + d.id + '"]').forEach(function(b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
            };
            // Siblings up the ancestor chain go inert while a drawer is open. Recomputed on every DOM change, because
            // Livewire morphs can swap those siblings or strip the inert attribute the server never rendered.
            var inertAround = function(d) {
                var list = [];
                for (var node = d; node.parentElement && node !== doc.body; node = node.parentElement) {
                    Array.prototype.forEach.call(node.parentElement.children, function(sib) {
                        if (sib === node || sib.classList.contains('lifna-drawer-backdrop') || /^(SCRIPT|STYLE|TEMPLATE|DIALOG)$/.test(sib.tagName)) return;
                        list.push(sib);
                    });
                }
                return list;
            };
            var applyInert = function(state, d) {
                var want = d ? inertAround(d) : [];
                // Only write when it changes: the observer watches inert, so a redundant write would wake it again.
                state.inerted.forEach(function(n) { if (want.indexOf(n) === -1 && n.inert) n.inert = false; });
                state.inerted = want.filter(function(n) { if (n.inert && state.inerted.indexOf(n) === -1) return false; if (!n.inert) n.inert = true; return true; });
            };
            var placeBackdrop = function(state, d) {
                if (!state.backdrop.isConnected || state.backdrop.nextElementSibling !== d) d.parentElement.insertBefore(state.backdrop, d);
            };
            // Where focus goes when the drawer that held it is closed, replaced or removed.
            var drawerFallback = function(state) {
                if (state.opener && state.opener.isConnected && state.opener.getClientRects().length) return state.opener;
                var again = state.id && Array.prototype.find.call(doc.querySelectorAll('[data-lifna-drawer-open="' + state.id + '"]'), function(b) { return b.getClientRects().length; });
                return again || doc.querySelector('[data-lifna-shell] > div > main, main');
            };
            window.lifnaOpenDrawer = function(id, opener) {
                var d = doc.getElementById(id);
                if (!d || d.hasAttribute('data-open') || wide.matches) return;
                var backdrop = doc.createElement('div');
                backdrop.className = 'lifna-drawer-backdrop';
                backdrop.setAttribute('aria-hidden', 'true');
                backdrop.addEventListener('click', function() { window.lifnaCloseDrawer(d, true); });
                var state = { id: id, opener: opener || doc.activeElement, inerted: [], backdrop: backdrop, overflow: openDrawers.length ? drawers.get(openDrawers[0]).overflow : doc.documentElement.style.overflow };
                drawers.set(d, state);
                openDrawers.push(d);
                window.lifnaOverlays.push(d, function(restore) { releaseDrawer(d, restore); });
                applyInert(state, d);
                placeBackdrop(state, d);
                doc.documentElement.style.overflow = 'hidden';
                d.setAttribute('data-open', '');
                syncDrawer(d, true);
                var target = d.querySelector('[data-lifna-initial-focus]') || d.querySelector('nav [aria-current="page"]') || d.querySelector('nav ' + focusable.split(', ').join(', nav ')) || d.querySelector(focusable);
                if (target) target.focus();
            };
            // Undo everything an open drawer changed. Safe on a drawer that is no longer in the document.
            var releaseDrawer = function(d, restore) {
                var state = drawers.get(d);
                if (!state) return;
                var hadFocus = d.contains(doc.activeElement) || !doc.activeElement || doc.activeElement === doc.body;
                if (d.isConnected) d.removeAttribute('data-open');
                applyInert(state, null);
                state.backdrop.remove();
                drawers.delete(d);
                openDrawers.splice(openDrawers.indexOf(d), 1);
                window.lifnaOverlays.remove(d);
                if (!openDrawers.length) doc.documentElement.style.overflow = state.overflow;
                if (d.isConnected) syncDrawer(d, false);
                else doc.querySelectorAll('[data-lifna-drawer-open="' + state.id + '"]').forEach(function(b) { b.setAttribute('aria-expanded', 'false'); });
                // On a phone a closed drawer's contents are hidden, so focus left inside it (or lost with it) moves out.
                if (restore || (hadFocus && !wide.matches)) { var to = drawerFallback(state); if (to) to.focus({ preventScroll: !restore }); }
            };
            window.lifnaCloseDrawer = function(id, restore) {
                var d = typeof id === 'string' ? doc.getElementById(id) : id;
                if (d && drawers.has(d)) releaseDrawer(d, restore);
            };
            // Livewire (or any script) may remove or replace an open drawer, drop its data-open, or re-render its
            // neighbours. Bring the page back in line: a drawer that is gone or closed releases the page; one still
            // open keeps its backdrop and inert siblings.
            var reconcileDrawers = function() {
                openDrawers.slice().forEach(function(d) {
                    var state = drawers.get(d);
                    if (!d.isConnected || !d.hasAttribute('data-open') || wide.matches) { releaseDrawer(d, false); return; }
                    applyInert(state, d);
                    placeBackdrop(state, d);
                    if (doc.documentElement.style.overflow !== 'hidden') doc.documentElement.style.overflow = 'hidden';
                });
            };
            var closeAllDrawers = function(restore) { openDrawers.slice().forEach(function(d) { window.lifnaCloseDrawer(d, restore); }); };
            var onWide = function() { if (wide.matches) closeAllDrawers(false); };
            if (wide.addEventListener) wide.addEventListener('change', onWide); else wide.addListener(onWide);

            /* ── Rail tooltips: a collapsed sidebar shows each item's label beside it on hover or keyboard focus (WCAG 1.4.13). ── */
            var tip, tipTimer;
            var hideTip = function() { clearTimeout(tipTimer); if (tip) tip.hidden = true; };
            var hideTipSoon = function() { clearTimeout(tipTimer); tipTimer = setTimeout(hideTip, 150); };
            var railTarget = function(t) {
                if (!wide.matches || !t || !t.closest) return null;
                var s = t.closest('[data-lifna-sidebar][data-collapsed="true"]');
                var el = s && t.closest(focusable + ', summary');
                return el && s.contains(el) ? el : null;
            };
            var showTip = function(el) {
                var label = el.querySelector('[data-sidebar-label]');
                var text = (label ? label.textContent : el.getAttribute('aria-label') || '').replace(/\s+/g, ' ').trim();
                if (!text) return;
                if (!tip) {
                    tip = doc.createElement('div');
                    tip.className = 'lifna-rail-tip';
                    // The label is already the element's accessible name; the tip only repeats it visually.
                    tip.setAttribute('aria-hidden', 'true');
                    tip.addEventListener('mouseenter', function() { clearTimeout(tipTimer); });
                    tip.addEventListener('mouseleave', hideTipSoon);
                    doc.body.appendChild(tip);
                }
                clearTimeout(tipTimer);
                tip.textContent = text;
                var r = el.getBoundingClientRect();
                tip.style.left = (r.right + 8) + 'px';
                tip.style.top = (r.top + r.height / 2) + 'px';
                tip.hidden = false;
            };
            doc.addEventListener('mouseover', function(e) { var el = railTarget(e.target); if (el) showTip(el); });
            doc.addEventListener('mouseout', function(e) { var el = railTarget(e.target); if (el && !el.contains(e.relatedTarget)) hideTipSoon(); });
            doc.addEventListener('focusin', function(e) { var el = railTarget(e.target); if (el && el.matches(':focus-visible')) showTip(el); else hideTip(); });
            doc.addEventListener('scroll', hideTip, true);

            /* ── Toasts: one timer per toast, paused while hovered or focused and while the tab is hidden. ── */
            var toasts = new Set();
            var startToast = function(t) {
                if (t.dataset.started) return;
                t.dataset.started = '1';
                var text = (t.querySelector('[data-toast-message]') || t).textContent.replace(/\s+/g, ' ').trim();
                if (!t.hasAttribute('data-toast-quiet')) window.lifnaAnnounce(text, { assertive: t.dataset.tone === 'error' });
                var ms = parseInt(t.dataset.autoDismiss || '0', 10);
                if (!(ms > 0)) return;
                var state = { left: ms, timer: null, since: 0, hover: false, focus: false };
                var stop = function() {
                    if (state.timer === null) return;
                    clearTimeout(state.timer);
                    state.timer = null;
                    state.left -= Date.now() - state.since;
                };
                var sync = function() {
                    var hold = state.hover || state.focus || doc.hidden;
                    if (hold) { stop(); return; }
                    if (state.timer !== null) return;
                    state.since = Date.now();
                    state.timer = setTimeout(function() { state.timer = null; dismissToast(t); }, Math.max(state.left, 1000));
                };
                t._lifnaToast = sync;
                t.addEventListener('pointerenter', function() { state.hover = true; sync(); });
                t.addEventListener('pointerleave', function() { state.hover = false; sync(); });
                t.addEventListener('focusin', function() { state.focus = true; sync(); });
                t.addEventListener('focusout', function(e) { if (!t.contains(e.relatedTarget)) { state.focus = false; sync(); } });
                toasts.add(t);
                sync();
            };
            doc.addEventListener('visibilitychange', function() {
                toasts.forEach(function(t) { if (t.isConnected) t._lifnaToast(); else toasts.delete(t); });
            });
            var dismissToast = function(t) {
                toasts.delete(t);
                var had = t.contains(doc.activeElement);
                var next = had && (t.nextElementSibling || t.previousElementSibling);
                t.remove();
                if (!had) return;
                var nextButton = next && next.querySelector('[data-toast-dismiss]');
                if (nextButton) nextButton.focus(); else focusFallback(t);
            };

            doc.addEventListener('click', function(e) {
                var el = e.target.closest ? e.target : e.target.parentElement;
                if (!el) return;

                // Show or hide a password-input: swap the type, the visible word and aria-pressed, and keep the caret.
                var reveal = el.closest('[data-lifna-password-toggle]');
                if (reveal) {
                    var field = doc.getElementById(reveal.getAttribute('aria-controls'));
                    if (field) {
                        var shown = field.type === 'password';
                        field.type = shown ? 'text' : 'password';
                        reveal.setAttribute('aria-pressed', shown ? 'true' : 'false');
                        var word = reveal.querySelector('[data-lifna-password-word]');
                        if (word) word.textContent = shown ? 'Hide' : 'Show';
                    }
                    return;
                }

                var opener = el.closest('[data-lifna-open]');
                if (opener) { e.preventDefault(); window.lifnaOpenDialog(opener.dataset.lifnaOpen, opener); return; }

                var drawerOpen = el.closest('[data-lifna-drawer-open]');
                if (drawerOpen) {
                    var dd = doc.getElementById(drawerOpen.dataset.lifnaDrawerOpen);
                    if (dd && dd.hasAttribute('data-open')) window.lifnaCloseDrawer(dd, true); else window.lifnaOpenDrawer(drawerOpen.dataset.lifnaDrawerOpen, drawerOpen);
                    return;
                }
                var drawerClose = el.closest('[data-lifna-drawer-close]');
                if (drawerClose) { window.lifnaCloseDrawer(drawerClose.closest('[data-lifna-drawer]'), true); return; }
                // Following a link inside an open drawer closes it, for apps that navigate without a page load.
                var inDrawer = el.closest('[data-lifna-drawer][data-open]');
                if (inDrawer && el.closest('a[href]') && !el.closest('[role="menu"]')) setTimeout(function() { window.lifnaCloseDrawer(inDrawer, false); }, 0);

                var collapse = el.closest('[data-lifna-collapse]');
                if (collapse) {
                    var cs = doc.getElementById(collapse.dataset.lifnaCollapse);
                    if (cs) window.lifnaSetSidebar(cs.id, cs.dataset.collapsed !== 'true');
                    return;
                }

                var closer = el.closest('[data-lifna-close], [data-confirm-cancel]');
                if (closer) { var cd = closer.closest('dialog'); if (cd) { cd.close(); return; } }

                if (isOurDialog(el) && el.open) {
                    // A click on the backdrop lands on the dialog element itself.
                    var r = el.getBoundingClientRect();
                    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) el.close();
                    return;
                }

                // Choosing a palette item closes the palette (unless it asks to stay open), then runs it: a link
                // navigates as usual, a button dispatches lifna:command for the app to handle.
                var command = el.closest('[data-lifna-command] [role="option"]');
                if (command) {
                    var palette = command.closest('dialog');
                    if (!command.hasAttribute('data-keep-open') && palette.open) palette.close();
                    if (command.hasAttribute('data-command-action')) {
                        palette.dispatchEvent(new CustomEvent('lifna:command', { bubbles: true, detail: { action: command.dataset.commandAction, option: command } }));
                    }
                    return;
                }

                var mb = el.closest('[data-lifna-menu-button]');
                if (mb) { mb.getAttribute('aria-expanded') === 'true' ? closeMenu(mb, false) : openMenu(mb, false); return; }
                var toggle = ourItem(el);
                if (toggle && toggle.getAttribute('role') === 'menuitemcheckbox') {
                    // A checkbox item toggles in place and keeps the menu open, so several can be chosen in a row.
                    toggle.setAttribute('aria-checked', toggle.getAttribute('aria-checked') === 'true' ? 'false' : 'true');
                } else if (toggle) {
                    var openMenuEl = el.closest(MENU);
                    var owner = openMenuEl && doc.querySelector('[aria-controls="' + openMenuEl.id + '"]');
                    if (owner) setTimeout(function() { closeMenu(owner, true); }, 0);
                } else if (!el.closest(MENU)) {
                    closeAllMenus(null);
                }

                var dismiss = el.closest('[data-toast-dismiss]');
                if (dismiss) { var toast = dismiss.closest('[data-toast]'); if (toast) dismissToast(toast); return; }

                /* ── Log viewer: wrap, expand, copy and download act on the lines on the page, never a URL of their own. ── */
                var log = el.closest('[data-lifna-log]');
                if (log) {
                    var logText = function() {
                        return Array.prototype.map.call(log.querySelectorAll('[data-log-line]'), function(li) {
                            var time = li.querySelector('[data-log-time]');
                            var text = li.querySelector('[data-log-text]');
                            var clone = text ? text.cloneNode(true) : null;
                            if (clone) Array.prototype.forEach.call(clone.querySelectorAll('.sr-only'), function(n) { n.remove(); });
                            return (time ? time.textContent + ' ' : '') + (clone ? clone.textContent : '');
                        }).join('\n');
                    };
                    var wrapBtn = el.closest('[data-log-wrap]');
                    if (wrapBtn) {
                        var on = log.dataset.wrap !== 'true';
                        log.dataset.wrap = on ? 'true' : 'false';
                        wrapBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
                        return;
                    }
                    var expandBtn = el.closest('[data-log-expand]');
                    if (expandBtn) {
                        var open = log.dataset.expanded !== 'true';
                        log.dataset.expanded = open ? 'true' : 'false';
                        expandBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                        var expandLabel = expandBtn.querySelector('[data-log-expand-label]');
                        if (expandLabel) expandLabel.textContent = open ? 'Collapse' : 'Expand';
                        return;
                    }
                    var logCopy = el.closest('[data-log-copy]');
                    if (logCopy && navigator.clipboard) {
                        navigator.clipboard.writeText(logText()).then(function() {
                            var label = logCopy.querySelector('[data-copy-label]');
                            if (label) { var was = label.textContent; label.textContent = 'Copied'; setTimeout(function() { label.textContent = was; }, 1600); }
                            window.lifnaAnnounce('Log copied to clipboard');
                        }, function() {});
                        return;
                    }
                    var logDownload = el.closest('[data-log-download]');
                    if (logDownload) {
                        var url = URL.createObjectURL(new Blob([logText() + '\n'], { type: 'text/plain' }));
                        var a = doc.createElement('a');
                        a.href = url; a.download = logDownload.dataset.logDownload || 'output.log';
                        doc.body.appendChild(a); a.click(); a.remove();
                        setTimeout(function() { URL.revokeObjectURL(url); }, 0);
                        return;
                    }
                }

                var copy = el.closest('[data-lifna-copy]');
                if (copy) {
                    var source = doc.getElementById(copy.dataset.lifnaCopy);
                    if (source && navigator.clipboard) {
                        navigator.clipboard.writeText(source.innerText).then(function() {
                            var label = copy.querySelector('[data-copy-label]');
                            if (label) { var was = label.textContent; label.textContent = 'Copied'; setTimeout(function() { label.textContent = was; }, 1600); }
                            window.lifnaAnnounce('Copied to clipboard');
                        }, function() {});
                    }
                }
            });

            // A disabled menu item does nothing however it is activated: mouse, keyboard, el.click() or a synthetic event.
            // This runs in the capture phase on the document, before any handler on the item itself.
            ['click', 'auxclick', 'pointerup', 'mouseup'].forEach(function(type) {
                doc.addEventListener(type, function(e) {
                    var item = ourItem(e.target);
                    if (item && isDisabled(item)) { e.preventDefault(); e.stopImmediatePropagation(); }
                }, true);
            });
            // Pressing on a disabled item, a separator or the menu's padding mustn't pull focus out and close the menu.
            // Disabled buttons get no mousedown to cancel, so note the press and let the focusout check below undo it.
            var menuPress = null;
            doc.addEventListener('pointerdown', function(e) {
                var menu = e.target.closest && e.target.closest(MENU);
                var item = menu && e.target.closest(ITEM);
                menuPress = menu && (!item || isDisabled(item)) ? menu : null;
                if (menuPress) e.preventDefault();
            }, true);
            doc.addEventListener('mousedown', function(e) { if (menuPress) e.preventDefault(); }, true);
            ['pointerup', 'pointercancel'].forEach(function(type) {
                doc.addEventListener(type, function() { setTimeout(function() { menuPress = null; }, 0); }, true);
            });

            doc.addEventListener('keydown', function(e) {
                var el = e.target;
                var item = ourItem(el);
                if (item && isDisabled(item) && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); e.stopImmediatePropagation(); return; }
                // An app or widget that handled the key first keeps it.
                if (e.defaultPrevented) return;

                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                    var palette = doc.querySelector('dialog[data-lifna-command][data-lifna-shortcut]');
                    if (palette) { e.preventDefault(); closeAllDrawers(false); palette.open ? palette.close() : window.lifnaOpenDialog(palette.id); return; }
                }

                // Escape closes only the uppermost overlay: an open listbox, then a visible tooltip, then an open menu,
                // then the top dialog or drawer. Native dialogs would close on their own, so the key is consumed here.
                // Overlays we don't own (an app's own modal or a third-party widget, even one opened above ours) keep
                // their keys: we only act when focus is in our own layer, menu or tooltip, or nowhere at all.
                var nowhere = el === doc.body || el === doc.documentElement;
                var modalOf = el.closest && el.closest('dialog[open], [aria-modal="true"]');
                var foreign = !!modalOf && !isOurDialog(modalOf) && !layers.some(function(l) { return l.el === modalOf; });
                if (e.key === 'Escape') {
                    var cbRoot = el.closest && el.closest('[data-lifna-combobox]');
                    if (cbRoot && !cbParts(cbRoot).list.hidden) return; // the combobox handler below closes it
                    var tips = Array.prototype.filter.call(doc.querySelectorAll('[data-lifna-tooltip]:not([data-dismissed])'), function(t) {
                        var tip = t.querySelector('[role="tooltip"]');
                        return (t.contains(el) || (!foreign && t.matches(':hover'))) && (t.matches(':hover') || t.matches(':focus-within')) && tip && getComputedStyle(tip).display !== 'none' && tip.getClientRects().length;
                    });
                    if (tips.length) { e.preventDefault(); tips.forEach(function(t) { t.setAttribute('data-dismissed', ''); }); return; }
                    var openBtn = shownMenuButton();
                    if (openBtn && (nowhere || openBtn === el || menuFor(openBtn).contains(el))) { e.preventDefault(); closeMenu(openBtn, true); return; }
                    // A collapsed rail's label tooltip is a tooltip too.
                    if (tip && !tip.hidden && !foreign) { e.preventDefault(); hideTip(); return; }
                    var layer = topLayer();
                    if (layer && (nowhere || layer.el.contains(el))) { e.preventDefault(); layer.close(true); return; }
                }

                // Native modal dialogs let Tab leave for the browser toolbar; wrap instead, as the APG dialog pattern expects.
                if (e.key === 'Tab') {
                    var modal = topDialog();
                    if (modal && (nowhere || modal.contains(el))) {
                        var stops = Array.prototype.filter.call(modal.querySelectorAll(focusable), function(n) { return n.getAttribute('tabindex') !== '-1' && (n.offsetParent !== null || n === doc.activeElement); });
                        if (stops.length) {
                            var first = stops[0], last = stops[stops.length - 1];
                            if (e.shiftKey && (el === first || nowhere)) { e.preventDefault(); last.focus(); return; }
                            if (!e.shiftKey && (el === last || nowhere)) { e.preventDefault(); first.focus(); return; }
                        }
                    }
                }

                if (el.matches && el.matches('[data-lifna-menu-button]') && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
                    e.preventDefault();
                    openMenu(el, e.key === 'ArrowUp');
                    return;
                }

                var menu = el.closest && el.closest(MENU);
                if (menu) {
                    var items = menuItems(menu), i = items.indexOf(el), btn = doc.querySelector('[aria-controls="' + menu.id + '"]');
                    if (!items.length) {
                        if (e.key === 'Tab' && btn) closeMenu(btn, false);
                        else if (e.key !== 'Escape') e.preventDefault();
                    }
                    else if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length].focus(); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); items[(i - 1 + items.length) % items.length].focus(); }
                    else if (e.key === 'Home') { e.preventDefault(); items[0].focus(); }
                    else if (e.key === 'End') { e.preventDefault(); items[items.length - 1].focus(); }
                    else if (e.key === 'Tab' && btn) { closeMenu(btn, false); }
                    else if (e.key.length === 1 && /\S/.test(e.key)) {
                        var k = e.key.toLowerCase();
                        var next = items.slice(i + 1).concat(items.slice(0, i + 1)).find(function(it) { return it.textContent.trim().toLowerCase().indexOf(k) === 0; });
                        if (next) next.focus();
                    }
                    return;
                }

                if (el.matches && el.matches('[data-chart-plot]')) {
                    var idx = parseInt(el.dataset.index || '-1', 10), n = el.querySelectorAll('[data-chart-col]').length;
                    var map = { ArrowRight: idx + 1, ArrowLeft: idx < 0 ? n - 1 : idx - 1, Home: 0, End: n - 1 };
                    if (e.key in map) { e.preventDefault(); setChartPoint(el, map[e.key]); }
                    return;
                }

                if (el.matches && el.matches('[data-lifna-command] [role="combobox"]')) {
                    var d = el.closest('dialog'), opts = commandOptions(d);
                    var active = d.querySelector('[role="option"][aria-selected="true"]:not([hidden])'), ai = opts.indexOf(active);
                    if (e.key === 'ArrowDown') { e.preventDefault(); setCommandActive(d, opts[Math.min(opts.length - 1, ai + 1)]); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); setCommandActive(d, opts[Math.max(0, ai - 1)]); }
                    else if (e.key === 'Enter') { e.preventDefault(); if (active) active.click(); }
                }
            });

            doc.addEventListener('input', function(e) {
                if (e.target.matches && e.target.matches('[data-lifna-command] [role="combobox"]')) filterCommand(e.target.closest('dialog'));
            });

            doc.addEventListener('focusout', function(e) {
                if (e.target.matches && e.target.matches('[data-chart-plot]')) {
                    e.target.querySelectorAll('[data-chart-col]').forEach(function(c) { c.removeAttribute('data-active'); });
                    e.target.dataset.index = '-1';
                    e.target.setAttribute('aria-label', e.target.dataset.label);
                }
                // Leaving an open menu with the mouse or Tab closes it. Checked a tick later: when the focused item was
                // removed rather than left, focus recovery keeps the menu open instead.
                var menu = e.target.closest && e.target.closest(MENU);
                if (menu && !menu.contains(e.relatedTarget)) {
                    var left = e.target, btn = doc.querySelector('[aria-controls="' + menu.id + '"]');
                    setTimeout(function() {
                        if (!left.isConnected || !btn || menu.contains(doc.activeElement) || doc.activeElement === btn) return;
                        if (menuPress === menu) { left.focus(); return; }
                        closeMenu(btn, false);
                    }, 0);
                }
            });

            /* ── Combobox: an input that filters a listbox (WAI-ARIA combobox pattern). ── */
            var cbParts = function(root) {
                return { input: root.querySelector('[role="combobox"]'), list: root.querySelector('[role="listbox"]') };
            };
            var cbOptions = function(list, all) {
                return Array.prototype.filter.call(list.querySelectorAll('[role="option"]'), function(o) {
                    return all || (!o.hidden && o.getAttribute('aria-disabled') !== 'true');
                });
            };
            var cbSetActive = function(root, option) {
                var p = cbParts(root);
                cbOptions(p.list, true).forEach(function(o) { o.toggleAttribute('data-active', o === option); });
                if (option) { p.input.setAttribute('aria-activedescendant', option.id); option.scrollIntoView({ block: 'nearest' }); }
                else p.input.removeAttribute('aria-activedescendant');
            };
            var cbSelected = function(root) {
                return cbOptions(cbParts(root).list, true).filter(function(o) { return o.getAttribute('aria-selected') === 'true'; });
            };
            var cbSync = function(root) {
                // Mirror the selection into the field, the summary and hidden form inputs.
                var p = cbParts(root), chosen = cbOptions(p.list, true).filter(function(o) { return o.getAttribute('aria-selected') === 'true'; });
                var name = root.dataset.name, box = root.querySelector('[data-combobox-values]');
                if (box) {
                    box.textContent = '';
                    if (name) chosen.forEach(function(o) {
                        var h = doc.createElement('input');
                        h.type = 'hidden'; h.name = root.hasAttribute('data-multiple') ? name + '[]' : name; h.value = o.dataset.value;
                        box.appendChild(h);
                    });
                }
                if (root.hasAttribute('data-multiple')) {
                    var summary = root.querySelector('[data-combobox-summary]');
                    if (summary) summary.textContent = chosen.map(function(o) { return o.dataset.label; }).join(', ');
                    p.input.placeholder = chosen.length ? root.dataset.selectedLabel.replace(':count', chosen.length) : root.dataset.placeholder;
                    p.input.classList.toggle('placeholder:text-fg', chosen.length > 0);
                } else {
                    p.input.value = chosen.length ? chosen[0].dataset.label : '';
                }
                root.dispatchEvent(new CustomEvent('lifna:change', { bubbles: true, detail: { values: chosen.map(function(o) { return o.dataset.value; }) } }));
            };
            var cbFilter = function(root) {
                var p = cbParts(root), q = p.input.value.trim().toLowerCase(), any = false;
                cbOptions(p.list, true).forEach(function(o) {
                    var show = !q || o.textContent.toLowerCase().indexOf(q) > -1;
                    o.hidden = !show; if (show) any = true;
                });
                p.list.querySelectorAll('[data-combobox-group]').forEach(function(g) { g.hidden = !g.querySelector('[role="option"]:not([hidden])'); });
                var empty = p.list.querySelector('[data-combobox-empty]');
                if (empty) empty.hidden = any || p.list.getAttribute('aria-busy') === 'true';
                cbSetActive(root, cbOptions(p.list)[0] || null);
                if (!p.list.hidden && p.list._lifnaAnchor) reposition(p.list);
            };
            var cbOpen = function(root) {
                var p = cbParts(root);
                if (!p.list.hidden) return;
                closeAllMenus(null);
                p.list.hidden = false;
                p.input.setAttribute('aria-expanded', 'true');
                float(p.list, p.input);
                var current = cbOptions(p.list).filter(function(o) { return o.getAttribute('aria-selected') === 'true'; })[0];
                cbSetActive(root, current || cbOptions(p.list)[0] || null);
            };
            var cbClose = function(root, restore) {
                var p = cbParts(root);
                p.list.hidden = true;
                unfloat(p.list);
                p.input.setAttribute('aria-expanded', 'false');
                cbSetActive(root, null);
                // Leaving without choosing puts the field back to the current selection and shows every option again.
                if (restore) {
                    if (root.hasAttribute('data-multiple')) p.input.value = '';
                    else { var sel = cbOptions(p.list, true).filter(function(o) { return o.getAttribute('aria-selected') === 'true'; })[0]; p.input.value = sel ? sel.dataset.label : ''; }
                    cbOptions(p.list, true).forEach(function(o) { o.hidden = false; });
                    p.list.querySelectorAll('[data-combobox-group]').forEach(function(g) { g.hidden = false; });
                    // With every option back, "no matches" only stays when there really are no options.
                    var empty = p.list.querySelector('[data-combobox-empty]');
                    if (empty) empty.hidden = cbOptions(p.list, true).length > 0 || p.list.getAttribute('aria-busy') === 'true';
                }
            };
            var cbChoose = function(root, option) {
                if (!option || option.getAttribute('aria-disabled') === 'true') return;
                var p = cbParts(root);
                if (root.hasAttribute('data-multiple')) {
                    option.setAttribute('aria-selected', option.getAttribute('aria-selected') === 'true' ? 'false' : 'true');
                    cbSync(root);
                    cbSetActive(root, option);
                } else {
                    cbOptions(p.list, true).forEach(function(o) { o.setAttribute('aria-selected', o === option ? 'true' : 'false'); });
                    cbSync(root);
                    cbClose(root, true);
                }
            };
            doc.addEventListener('keydown', function(e) {
                var root = e.target.closest && e.target.closest('[data-lifna-combobox]');
                if (!root || e.target.getAttribute('role') !== 'combobox' || e.defaultPrevented) return;
                var p = cbParts(root), opts = cbOptions(p.list), active = p.list.querySelector('[data-active]'), i = opts.indexOf(active);
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (p.list.hidden) { cbOpen(root); return; }
                    if (e.altKey) return;
                    var n = e.key === 'ArrowDown' ? Math.min(opts.length - 1, i + 1) : Math.max(0, i - 1);
                    cbSetActive(root, opts[n] || null);
                } else if (e.key === 'Home' && !p.list.hidden && opts.length) { e.preventDefault(); cbSetActive(root, opts[0]); }
                else if (e.key === 'End' && !p.list.hidden && opts.length) { e.preventDefault(); cbSetActive(root, opts[opts.length - 1]); }
                else if (e.key === 'Enter' && !p.list.hidden) { e.preventDefault(); cbChoose(root, active); }
                else if (e.key === ' ' && root.hasAttribute('data-multiple') && !p.list.hidden && active && p.input.value === '') { e.preventDefault(); cbChoose(root, active); }
                else if (e.key === 'Escape') {
                    if (!p.list.hidden) { e.preventDefault(); cbClose(root, true); }
                    // Clearing the field clears the choice too, so the form never posts a value the field doesn't show.
                    else if (!root.hasAttribute('data-multiple') && (p.input.value || cbSelected(root).length)) {
                        e.preventDefault();
                        cbOptions(p.list, true).forEach(function(o) { o.setAttribute('aria-selected', 'false'); });
                        cbSync(root);
                    }
                } else if (e.key === 'Tab' && !p.list.hidden) { cbClose(root, true); }
            });
            doc.addEventListener('input', function(e) {
                var root = e.target.closest && e.target.closest('[data-lifna-combobox]');
                if (!root || e.target.getAttribute('role') !== 'combobox') return;
                cbOpen(root);
                cbFilter(root);
            });
            doc.addEventListener('click', function(e) {
                var root = e.target.closest && e.target.closest('[data-lifna-combobox]');
                doc.querySelectorAll('[data-lifna-combobox] [role="listbox"]:not([hidden])').forEach(function(l) {
                    var r = l.closest('[data-lifna-combobox]');
                    if (r !== root) cbClose(r, true);
                });
                if (!root) return;
                var option = e.target.closest('[role="option"]');
                if (option) { cbChoose(root, option); cbParts(root).input.focus(); return; }
                if (e.target.closest('[role="combobox"]')) { var p = cbParts(root); p.list.hidden ? cbOpen(root) : null; }
            });
            // A form reset puts the field back to its rendered value natively; put the selection and posted values back too.
            doc.addEventListener('reset', function(e) {
                var form = e.target;
                setTimeout(function() {
                    form.querySelectorAll('[data-lifna-combobox]').forEach(function(root) {
                        cbOptions(cbParts(root).list, true).forEach(function(o) { o.setAttribute('aria-selected', o.hasAttribute('data-initial') ? 'true' : 'false'); });
                        cbClose(root, true);
                        cbSync(root);
                    });
                }, 0);
            });
            // Pressing an option mustn't take focus from the field, or the popup would close before the click lands.
            doc.addEventListener('mousedown', function(e) {
                if (e.target.closest && e.target.closest('[data-lifna-combobox] [role="listbox"]')) e.preventDefault();
            });
            doc.addEventListener('focusout', function(e) {
                var root = e.target.closest && e.target.closest('[data-lifna-combobox]');
                if (root && !root.contains(e.relatedTarget) && !cbParts(root).list.hidden) cbClose(root, true);
            });

            var init = function() {
                doc.querySelectorAll('[data-lifna-sidebar][data-collapsible]').forEach(syncSidebar);
                // Create both live regions up front: VoiceOver ignores a region that appears and fills at the same time.
                region(false);
                region(true);
                doc.querySelectorAll('[data-lifna-menu]:not([hidden]), [data-lifna-combobox] [role="listbox"]:not([hidden])').forEach(place);
                initTooltips();
                initTabs();
                doc.querySelectorAll('[data-toast]').forEach(startToast);
            };
            if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', init);
            else init();
            /* ── Composer: a text box that grows, sends once, and sends from the keyboard. ── */
            var COMPOSER = 'form[data-lifna-composer]';
            // Browsers without CSS field-sizing get the same growing box from a measured height. The stylesheet's
            // max-height still caps it, after which the box scrolls.
            var sizesItself = !!(window.CSS && CSS.supports && CSS.supports('field-sizing', 'content'));
            var sizeComposer = function(input) {
                if (sizesItself || !input || !input.matches('[data-lifna-composer-input]')) return;
                input.setAttribute('data-sized', '');
                input.style.height = 'auto';
                // Nothing to measure while it is hidden (a closed drawer); it is sized again on the next input or resize.
                if (input.scrollHeight) input.style.height = input.scrollHeight + 'px';
            };
            var sizeComposers = function() { doc.querySelectorAll('[data-lifna-composer-input]').forEach(sizeComposer); };
            doc.addEventListener('input', function(e) { sizeComposer(e.target); });
            window.addEventListener('resize', sizeComposers);
            if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', sizeComposers); else sizeComposers();

            // Ctrl+Enter or Cmd+Enter sends, as Send would; Enter alone stays a new line, so a phone keyboard works as expected.
            doc.addEventListener('keydown', function(e) {
                if (e.key !== 'Enter' || !(e.ctrlKey || e.metaKey) || e.isComposing) return;
                var form = e.target.closest && e.target.matches('[data-lifna-composer-input]') && e.target.closest(COMPOSER);
                if (!form) return;
                e.preventDefault();
                var send = form.querySelector('[data-lifna-composer-send]');
                if (send && send.disabled) return;
                if (form.requestSubmit) form.requestSubmit(send || undefined); else form.submit();
            });

            // A message is sent once: while a reply is on its way only the stop control may submit, and a form that has
            // just been sent ignores a second press until the page answers or the app says it is ready again.
            doc.addEventListener('submit', function(e) {
                var form = e.target.closest && e.target.closest(COMPOSER);
                if (!form) return;
                var stopping = e.submitter && e.submitter.closest('[data-lifna-composer-stop]');
                if ((form.hasAttribute('data-busy') && !stopping) || form.hasAttribute('data-sending')) {
                    e.preventDefault();
                    return;
                }
                // Other listeners (an app sending with fetch) run first; if one cancelled the submit, the app owns the state.
                setTimeout(function() {
                    if (e.defaultPrevented) return;
                    form.setAttribute('data-sending', '');
                    // aria-disabled, not disabled: a disabled submit button would drop its own name and value from the request.
                    var send = form.querySelector('[data-lifna-composer-send]');
                    if (send) send.setAttribute('aria-disabled', 'true');
                }, 0);
            });
            var readyComposer = function(form) {
                form.removeAttribute('data-sending');
                var send = form.querySelector('[data-lifna-composer-send]');
                if (send) send.removeAttribute('aria-disabled');
            };
            var readyComposers = function() { doc.querySelectorAll(COMPOSER + '[data-sending]').forEach(readyComposer); };
            // Coming back with the browser's Back button restores the page as it was left, mid-send.
            window.addEventListener('pageshow', readyComposers);
            doc.addEventListener('lifna:composer-ready', function(e) {
                var form = e.target.closest && e.target.closest(COMPOSER);
                if (form) readyComposer(form); else readyComposers();
            });

            // If the focused element is removed (a menu re-rendered, a row deleted), focus would drop to <body> and the
            // keyboard user loses their place. Put it back somewhere sensible within the same menu or dialog.
            var lastFocus = null;
            doc.addEventListener('focusin', function(e) { lastFocus = e.target; });
            var recoverFocus = function() {
                if (!lastFocus || lastFocus.isConnected || (doc.activeElement && doc.activeElement !== doc.body)) return;
                var gone = lastFocus;
                lastFocus = null;
                var openMenuBtn = shownMenuButton();
                var dialog = topDialog();
                if (openMenuBtn) {
                    var items = menuItems(menuFor(openMenuBtn));
                    if (items.length) items[0].focus(); else openMenuBtn.focus();
                } else if (dialog) {
                    focusInto(dialog);
                } else if (gone.matches && gone.matches(ITEM) && gone.hasAttribute('data-lifna-item')) {
                    focusFallback(null);
                }
            };

            /* ── Tables: a stop for the keyboard only while there is something to scroll to. ── */
            var tableSizes = window.ResizeObserver && new ResizeObserver(function(entries) { entries.forEach(function(e) { fitTable(e.target.closest('[data-lifna-table]')); }); });
            var fitTable = function(box) {
                if (!box) return;
                if (box.scrollWidth > box.clientWidth) box.setAttribute('tabindex', '0'); else box.removeAttribute('tabindex');
            };
            var initTables = function() {
                if (!tableSizes) return;
                doc.querySelectorAll('[data-lifna-table]:not([data-fitted])').forEach(function(box) {
                    box.setAttribute('data-fitted', '');
                    tableSizes.observe(box);
                    if (box.firstElementChild) tableSizes.observe(box.firstElementChild);
                });
            };
            initTables();
            new MutationObserver(function(records) {
                if (openDrawers.length) reconcileDrawers();
                if (records.some(function(r) { return r.attributeName === 'data-collapsed' || r.type === 'childList' && Array.prototype.some.call(r.addedNodes, function(n) { return n.nodeType === 1 && (n.matches('[data-lifna-sidebar]') || n.querySelector('[data-lifna-sidebar]')); }); })) reconcileSidebars();
                if (records.every(function(r) { return r.type === 'attributes'; })) return;
                initTooltips();
                initTables();
                sizeComposers();
                doc.querySelectorAll('[data-toast]:not([data-started])').forEach(startToast);
                recoverFocus();
            }).observe(doc.documentElement, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-open', 'inert', 'data-collapsed'] });
        })();
    </script>
@endonce
