export function initPortfolio() {

    const toggle = document.getElementById(
        'portfolio-menu-toggle'
    );

    const navigation = document.getElementById(
        'portfolio-navigation'
    );

    const header = document.getElementById(
        'portfolio-header'
    );

    if (header) {

        const updateHeaderScroll = () => {
            header.classList.toggle('shadow-lg', window.scrollY > 24);
            header.classList.toggle('shadow-black/15', window.scrollY > 24);
        };

        updateHeaderScroll();

        window.addEventListener('scroll', updateHeaderScroll, { passive: true });

    }

    initScrollReveal();

    if (!toggle || !navigation || !header) {
        return;
    }

    const desktop = window.matchMedia(
        '(min-width: 64rem)'
    );

    function closeMenu() {

        if (desktop.matches) {

            navigation.classList.remove('hidden');
            navigation.classList.add('flex');

        } else {

            navigation.classList.add('hidden');
            navigation.classList.remove('flex');

        }

        toggle.setAttribute(
            'aria-expanded',
            'false'
        );

    }

    function openMenu() {

        navigation.classList.remove('hidden');
        navigation.classList.add('flex');

        toggle.setAttribute(
            'aria-expanded',
            'true'
        );

    }

    // Enable mobile menu after JavaScript loads.
    toggle.classList.remove('hidden');

    closeMenu();

    toggle.addEventListener('click', () => {

        const expanded =
            toggle.getAttribute(
                'aria-expanded'
            ) === 'true';

        if (expanded) {
            closeMenu();
        } else {
            openMenu();
        }

    });

    navigation.querySelectorAll('a')
        .forEach((link) => {

            link.addEventListener('click', () => {

                if (!desktop.matches) {
                    closeMenu();
                }

            });

        });

    document.addEventListener('click', (event) => {

        if (
            !desktop.matches &&
            !header.contains(event.target)
        ) {
            closeMenu();
        }

    });

    document.addEventListener('keydown', (event) => {

        if (
            event.key === 'Escape' &&
            toggle.getAttribute(
                'aria-expanded'
            ) === 'true'
        ) {

            closeMenu();

            toggle.focus();

        }

    });

    desktop.addEventListener('change', closeMenu);

    initActiveNavLinks(navigation);

}

function initScrollReveal() {

    const items = document.querySelectorAll('[data-reveal]');

    if (!items.length) {
        return;
    }

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    document.documentElement.classList.add('reveal-ready');

    const observer = new IntersectionObserver(
        (entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px',
        }
    );

    items.forEach((el) => observer.observe(el));

}

function initActiveNavLinks(navigation) {

    if (!('IntersectionObserver' in window)) {
        return;
    }

    const links = Array.from(navigation.querySelectorAll('a[href*="#"]'));
    const sections = links
        .map((link) => {
            const hash = link.getAttribute('href')?.split('#')[1];
            return hash ? document.getElementById(hash) : null;
        })
        .filter(Boolean);

    if (!sections.length) {
        return;
    }

    const setActive = (id) => {
        links.forEach((link) => {
            const hash = link.getAttribute('href')?.split('#')[1];
            link.classList.toggle('is-active', hash === id);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                }
            });
        },
        {
            rootMargin: '-35% 0px -55% 0px',
        }
    );

    sections.forEach((section) => observer.observe(section));

}
