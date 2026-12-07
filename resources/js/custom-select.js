/**
 * Global Custom Select Enhancer
 * Automatically upgrades native <select> elements into modern, accessible
 * floating dropdown popovers while preserving form submission, Alpine x-model,
 * dynamic <option> updates, onchange handlers, and dark mode.
 */

const ENHANCED_FLAG = '__rstnCustomSelect';
const SEARCH_THRESHOLD = 8;

const LAYOUT_CLASS_REGEX = /^(?:(?:sm|md|lg|xl|2xl):)?(?:w-|min-w-|max-w-|flex(?:-\d|-(?:1|auto|initial|none))?$|grow|shrink|col-span-|col-start-|col-end-|row-span-|order-|self-|justify-self-|m[trblxy]?-|basis-)/;

const CHEVRON_SVG = `<svg class="rstn-select-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>`;
const CHECK_SVG = `<svg class="rstn-select-check" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;
const SEARCH_SVG = `<svg class="rstn-select-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`;

let activeInstance = null;

function shouldEnhance(select) {
    if (!select || select.tagName !== 'SELECT') return false;
    if (select[ENHANCED_FLAG]) return false;
    if (select.multiple) return false;
    if (select.size && Number(select.size) > 1) return false;
    if (select.hasAttribute('data-native-select')) return false;
    if (select.closest('[data-native-select]')) return false;
    if (select.classList.contains('flatpickr-monthDropdown-months')) return false;
    return true;
}

class CustomSelect {
    constructor(select) {
        this.select = select;
        this.isOpen = false;
        this.searchTerm = '';
        this.highlightedIndex = -1;
        this.popover = null;
        this.searchInput = null;
        this.listEl = null;
        this.optionButtons = [];

        this.build();
        this.bindEvents();
        this.hookNativeProperties();
        this.observeSelect();
        this.syncAll();
    }

    build() {
        const select = this.select;
        const wrap = document.createElement('div');
        wrap.className = 'rstn-select-wrap';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'rstn-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const ariaLabel = select.getAttribute('aria-label');
        if (ariaLabel) {
            trigger.setAttribute('aria-label', ariaLabel);
        }

        // Split layout classes (to wrapper) vs visual classes (to trigger)
        const classes = Array.from(select.classList);
        classes.forEach((cls) => {
            if (cls === 'hidden') return;
            if (LAYOUT_CLASS_REGEX.test(cls)) {
                wrap.classList.add(cls);
            } else {
                trigger.classList.add(cls);
            }
        });

        // Ensure sensible default trigger styling if select had minimal classes
        if (!classes.some((c) => c.startsWith('border'))) {
            trigger.classList.add('border', 'border-slate-200', 'dark:border-slate-700');
        }
        if (!classes.some((c) => c.startsWith('rounded'))) {
            trigger.classList.add('rounded-xl');
        }
        if (!classes.some((c) => c.startsWith('bg-'))) {
            trigger.classList.add('bg-white', 'dark:bg-slate-900');
        }
        if (!classes.some((c) => c.startsWith('px-') || c.startsWith('pl-'))) {
            trigger.classList.add('px-3');
        }
        if (!classes.some((c) => c.startsWith('h-') || c.startsWith('py-'))) {
            trigger.classList.add('h-10');
        }

        const labelSpan = document.createElement('span');
        labelSpan.className = 'rstn-select-label';
        trigger.appendChild(labelSpan);
        trigger.insertAdjacentHTML('beforeend', CHEVRON_SVG);

        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        wrap.appendChild(trigger);

        select.classList.add('rstn-select-native');
        select.setAttribute('tabindex', '-1');
        select.setAttribute('aria-hidden', 'true');

        this.wrap = wrap;
        this.trigger = trigger;
        this.labelSpan = labelSpan;
    }

    bindEvents() {
        this.trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (this.select.disabled) return;
            if (this.isOpen) {
                this.close();
            } else {
                this.open();
            }
        });

        this.trigger.addEventListener('keydown', (e) => {
            if (this.select.disabled) return;
            if (['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(e.key)) {
                e.preventDefault();
                if (!this.isOpen) {
                    this.open();
                } else if (e.key === 'ArrowDown') {
                    this.moveHighlight(1);
                } else if (e.key === 'ArrowUp') {
                    this.moveHighlight(-1);
                } else if (e.key === 'Enter' && this.highlightedIndex >= 0) {
                    this.selectOptionButton(this.optionButtons[this.highlightedIndex]);
                }
            } else if (e.key === 'Escape' && this.isOpen) {
                e.preventDefault();
                this.close();
            }
        });

        this.select.addEventListener('change', () => {
            this.syncLabel();
        });

        this.select.addEventListener('focus', () => {
            if (!this.select.disabled) {
                this.trigger.focus();
            }
        });

        this.onDocMouseDown = (e) => {
            if (!this.isOpen) return;
            if (this.wrap.contains(e.target)) return;
            if (this.popover && this.popover.contains(e.target)) return;
            this.close();
        };

        this.onDocKeyDown = (e) => {
            if (!this.isOpen) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                this.close(true);
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.moveHighlight(1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                this.moveHighlight(-1);
            } else if (e.key === 'Home') {
                e.preventDefault();
                this.setHighlight(0);
            } else if (e.key === 'End') {
                e.preventDefault();
                this.setHighlight(this.optionButtons.length - 1);
            } else if (e.key === 'Enter') {
                if (this.highlightedIndex >= 0 && this.optionButtons[this.highlightedIndex]) {
                    e.preventDefault();
                    this.selectOptionButton(this.optionButtons[this.highlightedIndex]);
                }
            } else if (e.key === 'Tab') {
                this.close();
            }
        };

        this.onWindowScroll = (e) => {
            if (!this.isOpen) return;
            if (this.popover && this.popover.contains(e.target)) return;
            this.positionPopover();
        };

        this.onWindowResize = () => {
            if (!this.isOpen) return;
            this.positionPopover();
        };
    }

    hookNativeProperties() {
        const select = this.select;
        const valueDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        const indexDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');
        const self = this;

        if (valueDesc && valueDesc.configurable) {
            Object.defineProperty(select, 'value', {
                configurable: true,
                get() {
                    return valueDesc.get.call(this);
                },
                set(val) {
                    valueDesc.set.call(this, val);
                    self.syncLabel();
                },
            });
        }

        if (indexDesc && indexDesc.configurable) {
            Object.defineProperty(select, 'selectedIndex', {
                configurable: true,
                get() {
                    return indexDesc.get.call(this);
                },
                set(val) {
                    indexDesc.set.call(this, val);
                    self.syncLabel();
                },
            });
        }
    }

    observeSelect() {
        this.observer = new MutationObserver(() => {
            this.syncAll();
            if (this.isOpen) {
                this.renderOptions();
                this.positionPopover();
            }
        });

        this.observer.observe(this.select, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ['disabled', 'hidden', 'style', 'class'],
        });
    }

    syncAll() {
        this.syncVisibility();
        this.syncDisabled();
        this.syncLabel();
    }

    syncVisibility() {
        const isHidden =
            this.select.hidden ||
            this.select.style.display === 'none' ||
            this.select.classList.contains('hidden');
        this.wrap.style.display = isHidden ? 'none' : '';
    }

    syncDisabled() {
        this.trigger.disabled = Boolean(this.select.disabled);
    }

    syncLabel() {
        const opt = this.select.options[this.select.selectedIndex] || this.select.options[0];
        this.labelSpan.textContent = opt ? opt.textContent.trim() : '';
    }

    open() {
        if (activeInstance && activeInstance !== this) {
            activeInstance.close();
        }

        this.isOpen = true;
        this.searchTerm = '';
        activeInstance = this;
        this.trigger.setAttribute('aria-expanded', 'true');

        this.createPopover();
        this.renderOptions();
        this.positionPopover();

        requestAnimationFrame(() => {
            if (!this.popover) return;
            this.popover.classList.add('is-open');
            const selectedBtn = this.listEl?.querySelector('.rstn-select-option.is-selected');
            if (selectedBtn) {
                selectedBtn.scrollIntoView({ block: 'nearest' });
            }
            if (this.searchInput) {
                this.searchInput.focus({ preventScroll: true });
            }
        });

        document.addEventListener('mousedown', this.onDocMouseDown, true);
        document.addEventListener('keydown', this.onDocKeyDown, true);
        window.addEventListener('scroll', this.onWindowScroll, true);
        window.addEventListener('resize', this.onWindowResize);
    }

    close(restoreFocus = false) {
        if (!this.isOpen) return;
        this.isOpen = false;
        if (activeInstance === this) {
            activeInstance = null;
        }
        this.trigger.setAttribute('aria-expanded', 'false');

        document.removeEventListener('mousedown', this.onDocMouseDown, true);
        document.removeEventListener('keydown', this.onDocKeyDown, true);
        window.removeEventListener('scroll', this.onWindowScroll, true);
        window.removeEventListener('resize', this.onWindowResize);

        if (this.popover) {
            const pop = this.popover;
            this.popover = null;
            this.searchInput = null;
            this.listEl = null;
            this.optionButtons = [];
            pop.classList.remove('is-open');
            setTimeout(() => pop.remove(), 140);
        }

        if (restoreFocus) {
            this.trigger.focus({ preventScroll: true });
        }
    }

    createPopover() {
        const popover = document.createElement('div');
        popover.className = 'rstn-select-popover';
        popover.setAttribute('role', 'listbox');

        const totalOptions = this.select.options.length;
        if (totalOptions >= SEARCH_THRESHOLD) {
            const searchWrap = document.createElement('div');
            searchWrap.className = 'rstn-select-search-wrap';
            searchWrap.insertAdjacentHTML('beforeend', SEARCH_SVG);

            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'rstn-select-search';
            input.placeholder = 'Cari pilihan...';
            input.autocomplete = 'off';
            input.addEventListener('input', (e) => {
                this.searchTerm = e.target.value.trim().toLowerCase();
                this.renderOptions();
                this.positionPopover();
            });

            searchWrap.appendChild(input);
            popover.appendChild(searchWrap);
            this.searchInput = input;
        }

        const listEl = document.createElement('div');
        listEl.className = 'rstn-select-list';
        popover.appendChild(listEl);

        document.body.appendChild(popover);
        this.popover = popover;
        this.listEl = listEl;
    }

    renderOptions() {
        if (!this.listEl) return;
        this.listEl.innerHTML = '';
        this.optionButtons = [];
        this.highlightedIndex = -1;

        const q = this.searchTerm;
        const currentVal = this.select.value;

        const appendOption = (opt) => {
            const label = opt.textContent.trim();
            if (q && !label.toLowerCase().includes(q)) return false;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'rstn-select-option';
            btn.setAttribute('role', 'option');
            btn.dataset.value = opt.value;
            btn.disabled = opt.disabled;

            const isSelected = opt.value === currentVal && opt.index === this.select.selectedIndex;
            if (isSelected) {
                btn.classList.add('is-selected');
                btn.setAttribute('aria-selected', 'true');
            }

            const textSpan = document.createElement('span');
            textSpan.className = 'rstn-select-option-text';
            textSpan.textContent = label;
            btn.appendChild(textSpan);

            if (isSelected) {
                btn.insertAdjacentHTML('beforeend', CHECK_SVG);
            }

            const btnIdx = this.optionButtons.length;
            btn.addEventListener('mouseenter', () => {
                if (!btn.disabled) this.setHighlight(btnIdx, false);
            });
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (!btn.disabled) {
                    this.selectOptionButton(btn, opt.index);
                }
            });

            this.listEl.appendChild(btn);
            this.optionButtons.push(btn);
            if (isSelected) {
                this.highlightedIndex = btnIdx;
            }
            return true;
        };

        let renderedCount = 0;
        Array.from(this.select.children).forEach((child) => {
            if (child.tagName === 'OPTGROUP') {
                const matchingOpts = Array.from(child.children).filter(
                    (o) => o.tagName === 'OPTION' && (!q || o.textContent.toLowerCase().includes(q))
                );
                if (matchingOpts.length > 0) {
                    const groupLabel = document.createElement('div');
                    groupLabel.className = 'rstn-select-group-label';
                    groupLabel.textContent = child.label;
                    this.listEl.appendChild(groupLabel);
                    matchingOpts.forEach((o) => {
                        if (appendOption(o)) renderedCount++;
                    });
                }
            } else if (child.tagName === 'OPTION') {
                if (appendOption(child)) renderedCount++;
            }
        });

        if (renderedCount === 0) {
            const empty = document.createElement('div');
            empty.className = 'rstn-select-empty';
            empty.textContent = 'Pilihan tidak ditemukan';
            this.listEl.appendChild(empty);
        }
    }

    setHighlight(index, scrollIntoView = true) {
        if (this.optionButtons.length === 0) return;
        const clamped = Math.max(0, Math.min(index, this.optionButtons.length - 1));
        this.optionButtons.forEach((b, i) => {
            b.classList.toggle('is-highlighted', i === clamped);
        });
        this.highlightedIndex = clamped;
        if (scrollIntoView && this.optionButtons[clamped]) {
            this.optionButtons[clamped].scrollIntoView({ block: 'nearest' });
        }
    }

    moveHighlight(delta) {
        if (this.optionButtons.length === 0) return;
        let next = this.highlightedIndex;
        for (let i = 0; i < this.optionButtons.length; i++) {
            next = (next + delta + this.optionButtons.length) % this.optionButtons.length;
            if (!this.optionButtons[next].disabled) {
                this.setHighlight(next, true);
                return;
            }
        }
    }

    selectOptionButton(btn, optionIndex = null) {
        if (!btn) return;
        const val = btn.dataset.value ?? '';
        const prevVal = this.select.value;

        if (optionIndex !== null && this.select.options[optionIndex]) {
            this.select.selectedIndex = optionIndex;
        } else {
            this.select.value = val;
        }

        this.syncLabel();
        this.close(true);

        if (prevVal !== this.select.value) {
            this.select.dispatchEvent(new Event('input', { bubbles: true }));
            this.select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    positionPopover() {
        if (!this.popover) return;
        const rect = this.trigger.getBoundingClientRect();
        if (rect.width === 0 && rect.height === 0) {
            this.close();
            return;
        }

        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const gap = 6;
        const width = Math.min(Math.max(rect.width, 200), vw - 16);

        this.popover.style.width = `${width}px`;

        // Measure popover height after width is applied
        const popHeight = Math.min(this.popover.scrollHeight || 280, 340);
        const spaceBelow = vh - rect.bottom - gap - 8;
        const spaceAbove = rect.top - gap - 8;

        const openTop = spaceBelow < Math.min(popHeight, 220) && spaceAbove > spaceBelow;
        let left = rect.left;
        if (left + width > vw - 8) {
            left = Math.max(8, vw - width - 8);
        }

        this.popover.dataset.placement = openTop ? 'top' : 'bottom';
        this.popover.style.left = `${left}px`;

        if (openTop) {
            const maxH = Math.max(120, Math.min(340, spaceAbove));
            this.popover.style.top = '';
            this.popover.style.bottom = `${vh - rect.top + gap}px`;
            if (this.listEl) {
                const searchH = this.searchInput ? 50 : 0;
                this.listEl.style.maxHeight = `${Math.max(100, maxH - searchH - 12)}px`;
            }
        } else {
            const maxH = Math.max(120, Math.min(340, spaceBelow));
            this.popover.style.bottom = '';
            this.popover.style.top = `${rect.bottom + gap}px`;
            if (this.listEl) {
                const searchH = this.searchInput ? 50 : 0;
                this.listEl.style.maxHeight = `${Math.max(100, maxH - searchH - 12)}px`;
            }
        }
    }
}

export function enhanceSelect(select) {
    if (!shouldEnhance(select)) return;
    select[ENHANCED_FLAG] = new CustomSelect(select);
}

export function initCustomSelects() {
    const scan = (root = document) => {
        if (!root || !root.querySelectorAll) return;
        root.querySelectorAll('select').forEach(enhanceSelect);
    };

    const start = () => {
        // Delay 1 frame so Alpine's initial x-for <option> rendering finishes first
        requestAnimationFrame(() => {
            scan(document);

            const bodyObserver = new MutationObserver((mutations) => {
                for (const m of mutations) {
                    for (const node of m.addedNodes) {
                        if (node.nodeType !== 1) continue;
                        if (node.tagName === 'SELECT') {
                            enhanceSelect(node);
                        } else if (node.querySelectorAll) {
                            node.querySelectorAll('select').forEach(enhanceSelect);
                        }
                    }
                }
            });

            bodyObserver.observe(document.body, { childList: true, subtree: true });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
}
