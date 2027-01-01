// Highlights the toolbar tab of the section being read.
// Progressive enhancement: without it, the tabs remain plain anchor links.
(() => {
    const toolbar = document.querySelector('.toolbar');
    const tabs = [...document.querySelectorAll('.toolbar-tab')];
    const targets = tabs.map((tab) => document.querySelector(tab.hash));
    let pending = false;

    // The active section is the last one whose top has reached the toolbar.
    // Sections may be nested (skills inside the sidebar), so document order is used.
    const update = () => {
        pending = false;
        const offset = toolbar.offsetHeight + 20;
        let active = 0;
        targets.forEach((target, index) => {
            if (target && target.getBoundingClientRect().top <= offset) {
                active = index;
            }
        });
        tabs.forEach((tab, index) => {
            tab.classList.toggle('is-active', index === active);
            if (index === active) {
                tab.setAttribute('aria-current', 'location');
            } else {
                tab.removeAttribute('aria-current');
            }
        });
    };

    addEventListener('scroll', () => {
        if (!pending) {
            pending = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });

    update();
})();
