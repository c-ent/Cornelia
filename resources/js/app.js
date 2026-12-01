import './bootstrap';

/**
 * Scroll-driven entry reveal using IntersectionObserver (GPU-safe transform + opacity).
 * Re-initializes cleanly on Livewire SPA navigation.
 */
function initScrollReveals() {
    const targets = document.querySelectorAll('[data-reveal]');
    if (!targets.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
    );

    targets.forEach((el) => {
        if (!el.classList.contains('is-revealed')) {
            observer.observe(el);
        }
    });
}

function registerLivewireRevealHooks() {
    if (!window.Livewire || window.__cnRevealHooksRegistered) return;
    window.__cnRevealHooksRegistered = true;

    window.Livewire.hook('morph.updating', ({ el, toEl }) => {
        if (
            el?.nodeType === Node.ELEMENT_NODE &&
            toEl?.nodeType === Node.ELEMENT_NODE &&
            el.hasAttribute('data-reveal') &&
            el.classList.contains('is-revealed')
        ) {
            toEl.classList.add('is-revealed');
        }
    });

    window.Livewire.hook('commit', ({ component, succeed }) => {
        succeed(() => {
            queueMicrotask(() => {
                if (component?.el) {
                    component.el
                        .querySelectorAll('[data-reveal]:not(.is-revealed)')
                        .forEach((el) => el.classList.add('is-revealed'));
                }
            });
        });
    });
}

document.addEventListener('DOMContentLoaded', initScrollReveals);
document.addEventListener('livewire:navigated', () => {
    requestAnimationFrame(initScrollReveals);
});
document.addEventListener('livewire:init', registerLivewireRevealHooks);
if (window.Livewire) {
    registerLivewireRevealHooks();
}

/**
 * Lightweight client-side table column sorting for static dashboard tables.
 */
document.addEventListener('click', (event) => {
    const th = event.target.closest('th[data-sort-col]');
    if (!th) return;

    const table = th.closest('table');
    const tbody = table?.querySelector('tbody');
    if (!tbody) return;

    const headers = Array.from(th.parentElement.children);
    const colIndex = headers.indexOf(th);
    if (colIndex === -1) return;

    const currentDir = th.getAttribute('aria-sort') === 'ascending' ? 'asc' : 'desc';
    const nextDir = currentDir === 'asc' ? 'desc' : 'asc';

    headers.forEach((h) => h.removeAttribute('aria-sort'));
    th.setAttribute('aria-sort', nextDir === 'asc' ? 'ascending' : 'descending');

    const rows = Array.from(tbody.querySelectorAll('tr'));
    rows.sort((a, b) => {
        const aText = (a.children[colIndex]?.textContent ?? '').trim().replace(/^#/, '');
        const bText = (b.children[colIndex]?.textContent ?? '').trim().replace(/^#/, '');
        const aNum = Number(aText);
        const bNum = Number(bText);

        let cmp = 0;
        if (aText !== '' && bText !== '' && !Number.isNaN(aNum) && !Number.isNaN(bNum)) {
            cmp = aNum - bNum;
        } else {
            cmp = aText.localeCompare(bText, undefined, { numeric: true, sensitivity: 'base' });
        }
        return nextDir === 'asc' ? cmp : -cmp;
    });

    rows.forEach((row) => tbody.appendChild(row));
});
