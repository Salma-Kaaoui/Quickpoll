import './bootstrap';

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: document.documentElement.classList.contains('dark'),

        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        },
    });
});

function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal-up');
    if (!elements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

function initHeroEntrance() {
    const hero = document.querySelector('.hero-section');
    if (!hero) return;

    requestAnimationFrame(() => {
        hero.classList.add('hero-ready');
    });
}

function animateCounter(el, target, duration = 1800) {
    const start = performance.now();

    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(target * eased).toLocaleString('fr-FR');

        if (progress < 1) {
            requestAnimationFrame(tick);
        }
    }

    requestAnimationFrame(tick);
}

function initStatCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.count, 10) || 0;
                    animateCounter(entry.target, target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.5 }
    );

    counters.forEach((el) => observer.observe(el));
}

function initPollBars() {
    const bars = document.querySelectorAll('.poll-bar-fill');
    if (!bars.length) return;

    bars.forEach((bar) => {
        const width = bar.dataset.width || '0';
        bar.style.width = '0%';

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        requestAnimationFrame(() => {
                            bar.style.transition = 'width 1.2s cubic-bezier(0.22, 1, 0.36, 1)';
                            bar.style.width = `${width}%`;
                        });
                        observer.unobserve(bar);
                    }
                });
            },
            { threshold: 0.3 }
        );

        observer.observe(bar);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initHeroEntrance();
    initScrollReveal();
    initStatCounters();
    initPollBars();
});
