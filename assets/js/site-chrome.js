/* Barre mobile : garder les éléments focalisés au-dessus de la navigation fixe. */
(function () {
    const nav = document.querySelector('.wp-site-blocks .eco-entete .eco-navigation');
    if (!nav) return;

    const root = document.documentElement;
    const isFixed = () => getComputedStyle(nav).position === 'fixed';
    function syncBarHeight() {
        if (isFixed()) {
            const height = Math.ceil(nav.getBoundingClientRect().height);
            root.style.setProperty('--eco-mobile-nav-height', height + 'px');
        } else {
            root.style.removeProperty('--eco-mobile-nav-height');
        }
    }

    // Le navigateur fait d'abord son déplacement natif du focus, puis on
    // corrige uniquement si un élément est effectivement masqué par la barre.
    document.addEventListener('focusin', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement) || nav.contains(target)) return;
        requestAnimationFrame(() => {
            if (document.activeElement !== target || !isFixed()) return;
            const rect = target.getBoundingClientRect();
            const top = nav.getBoundingClientRect().top;
            const gap = 8;
            if (rect.height === 0 || rect.top >= window.innerHeight || rect.bottom <= top - gap) return;
            const delta = Math.min(rect.bottom - top + gap, Math.max(rect.top - gap, 0));
            if (delta > 0) window.scrollBy({top: delta, behavior: 'instant'});
        });
    });

    syncBarHeight();
    if ('ResizeObserver' in window) new ResizeObserver(syncBarHeight).observe(nav);
    window.addEventListener('resize', syncBarHeight, {passive: true});
})();
