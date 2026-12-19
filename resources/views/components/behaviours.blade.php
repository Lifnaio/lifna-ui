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
            var focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

            /* ── Live announcements: one polite region, so background updates never pile up as noise. ── */
            var live;
            var lastAnnounce = 0;
            window.lifnaAnnounce = function(message) {
                if (!live) {
                    live = doc.createElement('div');
                    live.setAttribute('aria-live', 'polite');
                    live.setAttribute('role', 'status');
                    live.className = 'sr-only';
                    doc.body.appendChild(live);
                }
                var wait = Math.max(0, lastAnnounce + 1500 - Date.now());
                lastAnnounce = Date.now() + wait;
                setTimeout(function() {
                    live.textContent = '';
                    setTimeout(function() { live.textContent = message; }, 50);
                }, wait);
            };

            /* ── Dialogs and drawers: native <dialog> gives the focus trap, Escape and an inert page. ── */
            var openers = new WeakMap();
            window.lifnaOpenDialog = function(id, opener) {
                var d = doc.getElementById(id);
                if (!d || d.open) return;
                openers.set(d, opener || doc.activeElement);
                d.showModal();
                var first = d.querySelector('[autofocus]') || d.querySelector('[data-lifna-initial-focus]') || d.querySelector(focusable);
                if (first) first.focus();
            };
            window.openConfirmModal = window.lifnaOpenDialog;
            doc.addEventListener('close', function(e) {
                var d = e.target;
                if (!(d instanceof HTMLDialogElement)) return;
                var opener = openers.get(d);
                if (opener && doc.contains(opener)) opener.focus();
            }, true);

            /* ── Menus: a button with aria-haspopup="menu" and a role="menu" list (WAI-ARIA menu button pattern). ── */
            var menuItems = function(menu) {
                return Array.prototype.slice.call(menu.querySelectorAll('[role="menuitem"], [role="menuitemradio"]'))
                    .filter(function(i) { return i.getAttribute('aria-disabled') !== 'true'; });
            };
            var menuFor = function(button) { return doc.getElementById(button.getAttribute('aria-controls')); };
            var closeMenu = function(button, restore) {
                var menu = menuFor(button);
                if (!menu || menu.hidden) return;
                menu.hidden = true;
                button.setAttribute('aria-expanded', 'false');
                if (restore) button.focus();
            };
            var closeAllMenus = function(except) {
                doc.querySelectorAll('[data-lifna-menu-button][aria-expanded="true"]').forEach(function(b) {
                    if (b !== except) closeMenu(b, false);
                });
            };
            var openMenu = function(button, focusLast) {
                closeAllMenus(button);
                var menu = menuFor(button);
                if (!menu) return;
                menu.hidden = false;
                button.setAttribute('aria-expanded', 'true');
                var items = menuItems(menu);
                var current = menu.querySelector('[aria-checked="true"], [aria-current]');
                var target = current && items.indexOf(current) > -1 ? current : (focusLast ? items[items.length - 1] : items[0]);
                if (target) target.focus();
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
                if (count) count.textContent = visible.length + (visible.length === 1 ? ' result' : ' results');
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

            /* ── Drawers: below 64em a sidebar or top nav slides over the page; everything else goes inert until it closes. ── */
            var drawers = new WeakMap();
            var openDrawers = [];
            var syncDrawer = function(d, open) {
                doc.querySelectorAll('[data-lifna-drawer-open="' + d.id + '"]').forEach(function(b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
            };
            window.lifnaOpenDrawer = function(id, opener) {
                var d = doc.getElementById(id);
                if (!d || d.hasAttribute('data-open') || wide.matches) return;
                var inerted = [];
                for (var node = d; node.parentElement && node !== doc.body; node = node.parentElement) {
                    Array.prototype.forEach.call(node.parentElement.children, function(sib) {
                        if (sib === node || sib.inert || /^(SCRIPT|STYLE|TEMPLATE|DIALOG)$/.test(sib.tagName)) return;
                        sib.inert = true;
                        inerted.push(sib);
                    });
                }
                var backdrop = doc.createElement('div');
                backdrop.className = 'lifna-drawer-backdrop';
                backdrop.setAttribute('aria-hidden', 'true');
                backdrop.addEventListener('click', function() { window.lifnaCloseDrawer(id, true); });
                d.parentElement.insertBefore(backdrop, d);
                drawers.set(d, { opener: opener || doc.activeElement, inerted: inerted, backdrop: backdrop, overflow: doc.documentElement.style.overflow });
                openDrawers.push(d);
                doc.documentElement.style.overflow = 'hidden';
                d.setAttribute('data-open', '');
                syncDrawer(d, true);
                var target = d.querySelector('[data-lifna-initial-focus]') || d.querySelector('nav [aria-current="page"]') || d.querySelector('nav ' + focusable.split(', ').join(', nav ')) || d.querySelector(focusable);
                if (target) target.focus();
            };
            window.lifnaCloseDrawer = function(id, restore) {
                var d = typeof id === 'string' ? doc.getElementById(id) : id;
                var state = d && drawers.get(d);
                if (!state) return;
                d.removeAttribute('data-open');
                state.inerted.forEach(function(n) { n.inert = false; });
                state.backdrop.remove();
                doc.documentElement.style.overflow = state.overflow;
                drawers.delete(d);
                openDrawers.splice(openDrawers.indexOf(d), 1);
                syncDrawer(d, false);
                if (restore && state.opener && doc.contains(state.opener)) state.opener.focus();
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

            /* ── Toasts: auto-dismiss pauses while hovered or focused, so nobody loses a message mid-read. ── */
            var startToast = function(t) {
                if (t.dataset.started) return;
                t.dataset.started = '1';
                var ms = parseInt(t.dataset.autoDismiss || '0', 10);
                if (!(ms > 0)) return;
                var left = ms, started, timer;
                var run = function() { started = Date.now(); timer = setTimeout(function() { t.remove(); }, left); };
                var pause = function() { clearTimeout(timer); left -= Date.now() - started; };
                t.addEventListener('mouseenter', pause);
                t.addEventListener('focusin', pause);
                t.addEventListener('mouseleave', run);
                t.addEventListener('focusout', function(e) { if (!t.contains(e.relatedTarget)) run(); });
                run();
            };

            doc.addEventListener('click', function(e) {
                var el = e.target.closest ? e.target : e.target.parentElement;
                if (!el) return;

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

                if (el instanceof HTMLDialogElement && el.open) {
                    // A click on the backdrop lands on the dialog element itself.
                    var r = el.getBoundingClientRect();
                    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) el.close();
                    return;
                }

                var mb = el.closest('[data-lifna-menu-button]');
                if (mb) { mb.getAttribute('aria-expanded') === 'true' ? closeMenu(mb, false) : openMenu(mb, false); return; }
                if (el.closest('[role="menuitem"], [role="menuitemradio"]')) {
                    var openMenuEl = el.closest('[role="menu"]');
                    var owner = openMenuEl && doc.querySelector('[aria-controls="' + openMenuEl.id + '"]');
                    if (owner) setTimeout(function() { closeMenu(owner, true); }, 0);
                } else if (!el.closest('[role="menu"]')) {
                    closeAllMenus(null);
                }

                var dismiss = el.closest('[data-toast-dismiss]');
                if (dismiss) { var toast = dismiss.closest('[data-toast]'); if (toast) toast.remove(); return; }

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

            doc.addEventListener('keydown', function(e) {
                var el = e.target;

                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                    var palette = doc.querySelector('dialog[data-lifna-command]');
                    if (palette) { e.preventDefault(); closeAllDrawers(false); palette.open ? palette.close() : window.lifnaOpenDialog(palette.id); return; }
                }

                if (e.key === 'Escape') {
                    var tt = el.closest && el.closest('[data-lifna-tooltip]');
                    doc.querySelectorAll('[data-lifna-tooltip]:hover').forEach(function(t) { t.setAttribute('data-dismissed', ''); });
                    if (tt) tt.setAttribute('data-dismissed', '');
                    var openBtn = doc.querySelector('[data-lifna-menu-button][aria-expanded="true"]');
                    if (openBtn) { e.preventDefault(); closeMenu(openBtn, true); return; }
                    hideTip();
                    if (openDrawers.length && !doc.querySelector('dialog[open]:modal')) { e.preventDefault(); window.lifnaCloseDrawer(openDrawers[openDrawers.length - 1], true); return; }
                }

                // Native modal dialogs let Tab leave for the browser toolbar; wrap instead, as the APG dialog pattern expects.
                if (e.key === 'Tab') {
                    var modal = doc.querySelector('dialog[open]:modal') || openDrawers[openDrawers.length - 1];
                    if (modal) {
                        var stops = Array.prototype.filter.call(modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'), function(n) { return n.offsetParent !== null || n === doc.activeElement; });
                        if (stops.length) {
                            var first = stops[0], last = stops[stops.length - 1];
                            if (e.shiftKey && (el === first || !modal.contains(el))) { e.preventDefault(); last.focus(); return; }
                            if (!e.shiftKey && (el === last || !modal.contains(el))) { e.preventDefault(); first.focus(); return; }
                        }
                    }
                }

                if (el.matches && el.matches('[data-lifna-menu-button]') && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
                    e.preventDefault();
                    openMenu(el, e.key === 'ArrowUp');
                    return;
                }

                var menu = el.closest && el.closest('[role="menu"]');
                if (menu) {
                    var items = menuItems(menu), i = items.indexOf(el), btn = doc.querySelector('[aria-controls="' + menu.id + '"]');
                    if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length].focus(); }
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
                    else if (e.key === 'Enter' && active) { e.preventDefault(); d.close(); active.click(); }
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
                // Leaving an open menu with the mouse or Tab closes it.
                var menu = e.target.closest && e.target.closest('[role="menu"]');
                if (menu && !menu.contains(e.relatedTarget)) {
                    var btn = doc.querySelector('[aria-controls="' + menu.id + '"]');
                    if (btn && e.relatedTarget !== btn) closeMenu(btn, false);
                }
            });

            var init = function() {
                doc.querySelectorAll('[data-lifna-sidebar][data-collapsible]').forEach(syncSidebar);
                initTooltips();
                initTabs();
                doc.querySelectorAll('[data-toast]').forEach(startToast);
            };
            if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', init);
            else init();
            new MutationObserver(function() {
                initTooltips();
                doc.querySelectorAll('[data-toast]:not([data-started])').forEach(startToast);
            }).observe(doc.documentElement, { childList: true, subtree: true });
        })();
    </script>
@endonce
