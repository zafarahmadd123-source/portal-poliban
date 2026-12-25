import './bootstrap';
import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

window.Alpine = Alpine;

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initScrollReveals() {
    if (prefersReducedMotion) {
        return;
    }

    document.querySelectorAll('[data-scroll-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-scroll-item]');

        if (items.length === 0) {
            return;
        }

        gsap.from(items, {
            y: 18,
            opacity: 0,
            duration: 0.45,
            ease: 'power2.out',
            stagger: 0.06,
            scrollTrigger: {
                trigger: group,
                start: 'top 85%',
                once: true,
            },
        });
    });
}

Alpine.data('heroSlider', (slides = []) => ({
    slides,
    active: 0,
    timer: null,

    init() {
        if (this.slides.length > 1) {
            this.start();
        }
    },

    start() {
        this.stop();
        this.timer = setInterval(() => this.next(), 6000);
    },

    stop() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },

    go(index) {
        if (this.slides.length === 0) {
            return;
        }

        this.active = (index + this.slides.length) % this.slides.length;
    },

    next() {
        this.go(this.active + 1);
    },

    prev() {
        this.go(this.active - 1);
    },
}));

initScrollReveals();
Alpine.start();
