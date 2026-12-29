/**
 * SIPRAK Custom Select Enhancer
 * Upgrades native <select> elements into styled, accessible dropdowns
 * while keeping the underlying <select> synced for form submit, validation,
 * Alpine.js x-model, and @change handlers.
 *
 * Add `data-native-select` to opt out a specific <select>.
 */

const CHECK_ICON = `<svg class="siprak-select-check" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
const CHEVRON_ICON = `<svg class="siprak-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>`;
const SEARCH_ICON = `<svg class="siprak-select-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`;

const instances = new Set();
let activeInstance = null;
let uid = 0;

function shouldEnhance(select) {
    if (!(select instanceof HTMLSelectElement)) return false;
    if (select.dataset.customSelectReady === 'true') return false;
    if (select.hasAttribute('data-native-select')) return false;
    if (select.multiple || select.size > 1) return false;
    if (select.classList.contains('sr-only')) return false;
    return true;
}

function getLabelText(select) {
    if (select.id) {
        const label = document.querySelector(`label[for="${CSS.escape(select.id)}"]`);
        if (label) return label.textContent.replace(/\*/g, '').trim();
    }
    return select.getAttribute('aria-label') || '';
}

function enhanceSelect(select) {
    if (!shouldEnhance(select)) return;
    select.dataset.customSelectReady = 'true';

    const id = ++uid;
    const listboxId = `siprak-select-list-${id}`;

    const wrapper = document.createElement('div');
    wrapper.className = 'siprak-select';

    // Preserve width classes on wrapper when present
    if (select.classList.contains('w-full')) {
        wrapper.classList.add('w-full');
    } else if (select.classList.contains('flex-1')) {
        wrapper.classList.add('flex-1');
    }

    // Build trigger button preserving visual sizing feel of the original select
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'siprak-select-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', listboxId);

    const isCompact = select.classList.contains('text-xs') || select.classList.contains('py-2.5');
    if (isCompact) trigger.classList.add('siprak-select-trigger--compact');
    if (select.classList.contains('py-3') || select.classList.contains('h-12')) {
        trigger.classList.add('siprak-select-trigger--lg');
    }

    const labelText = getLabelText(select);
    if (labelText) {
        trigger.setAttribute('aria-label', labelText);
    }

    const valueSpan = document.createElement('span');
    valueSpan.className = 'siprak-select-value';

    trigger.appendChild(valueSpan);
    trigger.insertAdjacentHTML('beforeend', CHEVRON_ICON);

    // Build floating panel attached to body while open (never clipped by modal overflow-hidden)
    const panel = document.createElement('div');
    panel.className = 'siprak-select-panel';
    panel.setAttribute('data-siprak-select-panel', '');

    const searchWrap = document.createElement('div');
    searchWrap.className = 'siprak-select-search-wrap';
    searchWrap.insertAdjacentHTML('beforeend', SEARCH_ICON);

    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'siprak-select-search';
    searchInput.placeholder = 'Cari opsi...';
    searchInput.setAttribute('aria-label', 'Cari opsi dropdown');
    searchWrap.appendChild(searchInput);

    const listEl = document.createElement('div');
    listEl.id = listboxId;
    listEl.className = 'siprak-select-list';
    listEl.setAttribute('role', 'listbox');

    panel.appendChild(searchWrap);
    panel.appendChild(listEl);

    // Insert wrapper right where <select> was
    select.parentNode.insertBefore(wrapper, select);
    wrapper.appendChild(select);
    wrapper.appendChild(trigger);

    // Visually hide native select while keeping form submission & validation intact
    select.classList.add('siprak-select-native');
    select.setAttribute('tabindex', '-1');
    select.setAttribute('aria-hidden', 'true');

    let isOpen = false;
    let highlightedIndex = -1;
    let optionButtons = [];

    function syncTrigger() {
        const selectedOption = select.options[select.selectedIndex];
        const text = selectedOption ? selectedOption.textContent.trim() : '';
        const isPlaceholder = !selectedOption || selectedOption.value === '';

        valueSpan.textContent = text || 'Pilih opsi';
        valueSpan.classList.toggle('is-placeholder', isPlaceholder);

        trigger.disabled = select.disabled;
        trigger.setAttribute('aria-disabled', select.disabled ? 'true' : 'false');
        wrapper.classList.toggle('is-disabled', select.disabled);
        wrapper.classList.toggle('is-open', isOpen);
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    function renderOptions(filter = '') {
        listEl.innerHTML = '';
        optionButtons = [];
        highlightedIndex = -1;

        const query = filter.trim().toLowerCase();
        const totalOptions = select.options.length;
        const alwaysSearchable = select.hasAttribute('data-searchable');
        searchWrap.hidden = !alwaysSearchable && totalOptions < 8;

        let visibleCount = 0;

        function appendOption(opt) {
            const label = opt.textContent.trim();
            if (query && !label.toLowerCase().includes(query)) return;

            const isSelected = opt.value === select.value && opt.selected;
            const isFallbackSelected = !isSelected && opt.index === select.selectedIndex;
            const active = isSelected || isFallbackSelected;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'siprak-select-option';
            if (active) btn.classList.add('is-selected');
            if (opt.value === '') btn.classList.add('is-placeholder-option');
            btn.disabled = opt.disabled;
            btn.setAttribute('role', 'option');
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            btn.dataset.value = opt.value;
            btn.dataset.index = String(opt.index);

            const textEl = document.createElement('span');
            textEl.className = 'siprak-select-option-label';
            textEl.textContent = label;
            btn.appendChild(textEl);

            if (active) {
                btn.insertAdjacentHTML('beforeend', CHECK_ICON);
            }

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (opt.disabled) return;
                selectOption(opt.index);
            });

            btn.addEventListener('mouseenter', () => {
                setHighlight(optionButtons.indexOf(btn));
            });

            listEl.appendChild(btn);
            optionButtons.push(btn);
            visibleCount++;
        }

        for (const child of select.children) {
            if (child.tagName === 'OPTGROUP') {
                const groupOpts = Array.from(child.children).filter(
                    (o) => !query || o.textContent.trim().toLowerCase().includes(query)
                );
                if (groupOpts.length === 0) continue;

                const groupLabel = document.createElement('div');
                groupLabel.className = 'siprak-select-group';
                groupLabel.textContent = child.label || '';
                listEl.appendChild(groupLabel);

                for (const opt of groupOpts) appendOption(opt);
            } else if (child.tagName === 'OPTION') {
                appendOption(child);
            }
        }

        if (visibleCount === 0) {
            const empty = document.createElement('div');
            empty.className = 'siprak-select-empty';
            empty.textContent = 'Tidak ada hasil';
            listEl.appendChild(empty);
        }

        const selectedIdx = optionButtons.findIndex((b) => b.classList.contains('is-selected'));
        if (selectedIdx >= 0) {
            highlightedIndex = selectedIdx;
            optionButtons[selectedIdx].classList.add('is-highlighted');
        }
    }

    function setHighlight(index) {
        if (optionButtons.length === 0) return;
        if (highlightedIndex >= 0 && optionButtons[highlightedIndex]) {
            optionButtons[highlightedIndex].classList.remove('is-highlighted');
        }
        highlightedIndex = Math.max(0, Math.min(index, optionButtons.length - 1));
        const btn = optionButtons[highlightedIndex];
        btn.classList.add('is-highlighted');
        btn.scrollIntoView({ block: 'nearest' });
    }

    function positionPanel() {
        const rect = trigger.getBoundingClientRect();
        const viewportH = window.innerHeight;
        const viewportW = window.innerWidth;
        const spaceBelow = viewportH - rect.bottom - 12;
        const spaceAbove = rect.top - 12;
        const openUp = spaceBelow < 240 && spaceAbove > spaceBelow;

        const minWidth = Math.max(rect.width, 180);
        const maxWidth = Math.min(Math.max(rect.width, 320), viewportW - 24);
        let left = rect.left;
        if (left + minWidth > viewportW - 12) {
            left = Math.max(12, viewportW - minWidth - 12);
        }

        panel.style.left = `${left}px`;
        panel.style.minWidth = `${minWidth}px`;
        panel.style.maxWidth = `${maxWidth}px`;
        panel.classList.toggle('is-above', openUp);

        if (openUp) {
            panel.style.top = 'auto';
            panel.style.bottom = `${viewportH - rect.top + 6}px`;
            listEl.style.maxHeight = `${Math.max(120, Math.min(260, spaceAbove - 56))}px`;
        } else {
            panel.style.bottom = 'auto';
            panel.style.top = `${rect.bottom + 6}px`;
            listEl.style.maxHeight = `${Math.max(120, Math.min(260, spaceBelow - 56))}px`;
        }
    }

    function open() {
        if (select.disabled || isOpen) return;
        if (activeInstance && activeInstance !== instance) {
            activeInstance.close();
        }
        isOpen = true;
        activeInstance = instance;

        searchInput.value = '';
        renderOptions('');
        document.body.appendChild(panel);
        positionPanel();
        syncTrigger();

        requestAnimationFrame(() => {
            panel.classList.add('is-open');
            const selectedBtn = optionButtons.find((b) => b.classList.contains('is-selected'));
            if (selectedBtn) selectedBtn.scrollIntoView({ block: 'nearest' });
            if (!searchWrap.hidden) {
                searchInput.focus({ preventScroll: true });
            }
        });
    }

    function close(restoreFocus = false) {
        if (!isOpen) return;
        isOpen = false;
        if (activeInstance === instance) activeInstance = null;
        panel.classList.remove('is-open');
        if (panel.parentNode) panel.parentNode.removeChild(panel);
        syncTrigger();
        if (restoreFocus) trigger.focus({ preventScroll: true });
    }

    function selectOption(optionIndex) {
        const prevValue = select.value;
        select.selectedIndex = optionIndex;
        syncTrigger();
        close(true);

        if (select.value !== prevValue) {
            select.dispatchEvent(new Event('input', { bubbles: true }));
            select.dispatchEvent(new Event('change', { bubbles: true }));
        } else {
            // Still notify listeners expecting change on explicit pick
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        if (isOpen) {
            close();
        } else {
            open();
        }
    });

    trigger.addEventListener('keydown', (e) => {
        if (select.disabled) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            e.stopPropagation();
            if (!isOpen) open();
        } else if (e.key === 'Escape' && isOpen) {
            e.preventDefault();
            e.stopPropagation();
            close(true);
        }
    });

    panel.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            e.preventDefault();
            e.stopPropagation();
            close(true);
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            e.stopPropagation();
            setHighlight(highlightedIndex + 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            e.stopPropagation();
            setHighlight(highlightedIndex - 1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            e.stopPropagation();
            const btn = optionButtons[highlightedIndex];
            if (btn && !btn.disabled) {
                selectOption(Number(btn.dataset.index));
            }
        } else if (e.key === 'Tab') {
            close();
        }
    });

    searchInput.addEventListener('input', () => {
        renderOptions(searchInput.value);
    });

    // Click on associated <label for="..."> opens/focuses the custom trigger
    if (select.id) {
        const label = document.querySelector(`label[for="${CSS.escape(select.id)}"]`);
        if (label) {
            label.addEventListener('click', (e) => {
                if (select.disabled) return;
                e.preventDefault();
                trigger.focus();
            });
        }
    }

    select.addEventListener('change', syncTrigger);
    select.addEventListener('input', syncTrigger);
    select.addEventListener('invalid', () => {
        trigger.focus();
    });

    const optionObserver = new MutationObserver(() => {
        syncTrigger();
        if (isOpen) renderOptions(searchInput.value);
    });
    optionObserver.observe(select, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['disabled', 'selected'],
    });

    const instance = {
        select,
        wrapper,
        trigger,
        panel,
        sync: syncTrigger,
        open,
        close,
        isOpen: () => isOpen,
        position: positionPanel,
    };

    instances.add(instance);
    syncTrigger();
}

function scanSelects(root = document) {
    root.querySelectorAll('select').forEach(enhanceSelect);
}

function syncAllSelects() {
    instances.forEach((inst) => {
        if (!document.body.contains(inst.select)) {
            if (inst.isOpen()) inst.close();
            instances.delete(inst);
            return;
        }
        inst.sync();
    });
}

export function initCustomSelects() {
    scanSelects(document);

    // Close on click outside
    document.addEventListener('click', (e) => {
        if (activeInstance && !activeInstance.wrapper.contains(e.target) && !activeInstance.panel.contains(e.target)) {
            activeInstance.close();
        }
        // Sync values after Alpine click handlers (e.g. opening Edit modals with x-model)
        requestAnimationFrame(() => syncAllSelects());
    });

    // Global Escape closes active dropdown before modal @keydown.escape.window handlers run
    document.addEventListener(
        'keydown',
        (e) => {
            if (e.key === 'Escape' && activeInstance) {
                e.preventDefault();
                e.stopPropagation();
                activeInstance.close(true);
            }
        },
        true
    );

    // Reposition open panel on scroll/resize
    window.addEventListener(
        'scroll',
        (e) => {
            if (!activeInstance) return;
            if (activeInstance.panel.contains(e.target)) return;
            activeInstance.position();
        },
        true
    );

    window.addEventListener('resize', () => {
        if (activeInstance) activeInstance.position();
    });

    // Catch dynamically added <select> elements
    const bodyObserver = new MutationObserver((mutations) => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (node.nodeType !== 1) continue;
                if (node.tagName === 'SELECT') enhanceSelect(node);
                else if (node.querySelectorAll) scanSelects(node);
            }
        }
    });
    bodyObserver.observe(document.body, { childList: true, subtree: true });

    // Re-sync after Alpine initializes (in case CDN Alpine loads right after Vite bundle)
    document.addEventListener('alpine:initialized', () => {
        requestAnimationFrame(() => syncAllSelects());
    });
}
