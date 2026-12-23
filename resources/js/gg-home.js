/* gogreecetours.com home: sliders (package rows, gallery, reviews) and the sticky quote bar. Small, no dependencies. */
function ggSlider(root) {
    const track = root.querySelector('[data-gg-track]');
    const slides = [...track.children].filter((s) => !s.classList.contains('gg-m-only'));
    const gap = parseFloat(root.dataset.gap || '30');
    const perDesktop = parseInt(root.dataset.per || '1', 10);
    const fixed = parseFloat(root.dataset.slideW || '0');          // fixed slide width in px (gallery)
    const prev = root.querySelector('[data-gg-prev]');
    const next = root.querySelector('[data-gg-next]');
    const dotsEl = root.querySelector('[data-gg-dots]');
    const vp = root.querySelector('[data-gg-vp]');
    let i = 0, per = perDesktop, step = 1;

    const layout = () => {
        per = window.innerWidth < 1100 ? (window.innerWidth < 700 ? 1 : Math.min(2, perDesktop)) : perDesktop;
        const w = vp.clientWidth;
        if (!fixed) slides.forEach((s) => { s.style.width = ((w - gap * (per - 1)) / per) + 'px'; });
        const max = Math.max(0, slides.length - (fixed ? Math.floor(w / fixed) : per));
        i = Math.min(i, max);
        go(i, false);
        if (dotsEl) {
            const pages = Math.ceil(slides.length / per);
            dotsEl.innerHTML = '';
            if (pages > 1) for (let p = 0; p < pages; p++) {
                const b = document.createElement('button');
                b.type = 'button'; b.setAttribute('aria-label', 'Go to slide ' + (p + 1));
                b.addEventListener('click', () => go(Math.min(p * per, max)));
                dotsEl.appendChild(b);
            }
            mark();
        }
    };
    const maxIdx = () => Math.max(0, slides.length - (fixed ? Math.floor(vp.clientWidth / fixed) : per));
    const mark = () => {
        if (!dotsEl) return;
        const page = Math.round(i / per);
        [...dotsEl.children].forEach((d, n) => d.classList.toggle('is-on', n === Math.min(page, dotsEl.children.length - 1)));
    };
    const go = (n, animate = true) => {
        i = Math.max(0, Math.min(n, maxIdx()));
        const x = slides[i] ? slides[i].offsetLeft : 0;
        track.style.transition = animate ? '' : 'none';
        track.style.transform = `translateX(${-x}px)`;
        if (prev) prev.disabled = i === 0;
        if (next) next.disabled = i >= maxIdx();
        mark();
    };
    prev && prev.addEventListener('click', () => go(i - step));
    next && next.addEventListener('click', () => go(i + step));
    // swipe
    let sx = null;
    vp.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    vp.addEventListener('touchend', (e) => { if (sx === null) return; const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1)); sx = null; });
    window.addEventListener('resize', layout);
    layout();
}

/* Swipe rows made with CSS scroll-snap (home "Why choose" cards): adds the dots under the row and keeps them in step. */
function ggSnapDots(row) {
    const items = [...row.children];
    if (items.length < 2) return;
    const dots = document.createElement('div');
    dots.className = 'gg-snap-dots';
    items.forEach((it, n) => {
        const b = document.createElement('button');
        b.type = 'button'; b.setAttribute('aria-label', 'Go to card ' + (n + 1));
        b.addEventListener('click', () => row.scrollTo({ left: it.offsetLeft - items[0].offsetLeft, behavior: 'smooth' }));
        dots.appendChild(b);
    });
    row.after(dots);
    const mark = () => {
        const x = row.scrollLeft + 1;
        let on = 0;
        items.forEach((it, n) => { if (it.offsetLeft - items[0].offsetLeft <= x + 8) on = n; });
        if (row.scrollLeft + row.clientWidth >= row.scrollWidth - 2) on = items.length - 1;
        [...dots.children].forEach((d, n) => d.classList.toggle('is-on', n === on));
    };
    row.addEventListener('scroll', mark, { passive: true });
    window.addEventListener('resize', mark);
    mark();
}

/* Phones: the package list of each tour type is paged (numbered links under the cards), like gogreecetours.com. */
function ggPages(track) {
    const size = parseInt(track.dataset.ggPages || '3', 10);
    const slides = [...track.children];
    const total = Math.ceil(slides.length / size);
    const mq = window.matchMedia('(max-width: 767px)');
    let nav = null, page = 0, numbers = [], prev = null, next = null;
    const show = (p, scroll) => {
        page = Math.max(0, Math.min(p, total - 1));
        slides.forEach((s, n) => { s.style.display = (n >= page * size && n < (page + 1) * size) ? 'block' : 'none'; });
        numbers.forEach((b, n) => { b.classList.toggle('is-on', n === page); b.setAttribute('aria-current', n === page ? 'page' : 'false'); });
        prev.disabled = page === 0; next.disabled = page === total - 1;
        if (scroll) { // bring the top of the list (its banner) back under the header
            const top = track.closest('.gg-pk-row').getBoundingClientRect().top + window.scrollY - 84;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    };
    const arrow = (dir) => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="' + (dir < 0 ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7') + '"/></svg>';
    const apply = () => {
        if (nav) { nav.remove(); nav = null; numbers = []; }
        if (!mq.matches || total < 2) { slides.forEach((s) => { s.style.display = ''; }); return; }
        nav = document.createElement('nav');
        nav.className = 'gg-pages'; nav.setAttribute('aria-label', 'Packages pages');
        prev = document.createElement('button'); prev.type = 'button'; prev.className = 'gg-pages-arrow'; prev.setAttribute('aria-label', 'Previous page'); prev.innerHTML = arrow(-1);
        prev.addEventListener('click', () => show(page - 1, true));
        next = document.createElement('button'); next.type = 'button'; next.className = 'gg-pages-arrow'; next.setAttribute('aria-label', 'Next page'); next.innerHTML = arrow(1);
        next.addEventListener('click', () => show(page + 1, true));
        nav.appendChild(prev);
        for (let p = 0; p < total; p++) {
            const b = document.createElement('button');
            b.type = 'button'; b.textContent = String(p + 1); b.setAttribute('aria-label', 'Page ' + (p + 1));
            b.addEventListener('click', () => show(p, true));
            numbers.push(b); nav.appendChild(b);
        }
        nav.appendChild(next);
        track.closest('.gg-car').after(nav);
        show(page, false);
    };
    mq.addEventListener('change', apply);
    apply();
}

function initGgHome() {
    document.querySelectorAll('[data-gg-pages]').forEach(ggPages);
    // Sliders and swipe rows measure their slides (a forced layout of all their cards). Doing that for every one of them at load was
    // most of the page's main-thread time, so each is set up when it comes near the screen (those far below the first screen wait).
    const whenNear = (selector, setup) => {
        const els = document.querySelectorAll(selector);
        if (!('IntersectionObserver' in window)) { els.forEach(setup); return; }
        const io = new IntersectionObserver((entries) => entries.forEach((e) => {
            if (e.isIntersecting) { io.unobserve(e.target); setup(e.target); }
        }), { rootMargin: '700px 0px' });
        els.forEach((el) => io.observe(el));
    };
    whenNear('[data-gg-snap]', ggSnapDots);
    whenNear('[data-gg-slider]', ggSlider);

    const bar = document.querySelector('[data-gg-sticky]');
    if (bar) {
        const on = () => bar.classList.toggle('is-on', window.scrollY > window.innerHeight * 0.9);
        window.addEventListener('scroll', on, { passive: true });
        on();
    }
}
document.addEventListener('DOMContentLoaded', initGgHome);
