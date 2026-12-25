import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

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

Alpine.start();
