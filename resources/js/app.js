import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Lightweight, accessible 3-layer parallax & scroll-reveal controller
Alpine.data('dgParallax', () => ({
    scrolled: false,
    scrollY: 0,
    reducedMotion: false,
    isMobile: false,

    init() {
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.isMobile = window.innerWidth < 768;

        const onScroll = () => {
            this.scrollY = window.scrollY;
            this.scrolled = this.scrollY > 24;
        };

        const onResize = () => {
            this.isMobile = window.innerWidth < 768;
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onResize, { passive: true });
        onScroll();

        // IntersectionObserver for subtle reveal animations
        if (!this.reducedMotion && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.12 }
            );

            document.querySelectorAll('.dg-reveal').forEach((el) => observer.observe(el));
        } else {
            document.querySelectorAll('.dg-reveal').forEach((el) => el.classList.add('is-visible'));
        }
    },

    layerStyle(speed = 0.15) {
        if (this.reducedMotion || this.isMobile) {
            return '';
        }
        const offset = Math.min(this.scrollY, 900) * speed;
        return `transform: translate3d(0, ${offset.toFixed(1)}px, 0); will-change: transform;`;
    },
}));

// Interactive Watermark Sandbox on Landing Page
Alpine.data('dgWatermarkDemo', () => ({
    purpose: 'SPJ Seminar Nasional 2026',
    email: 'panitia@instansi.go.id',
    docType: 'ktp',
    timestamp: '',

    init() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        this.timestamp = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())} WIB`;
    },

    get watermarkText() {
        const p = (this.purpose || 'KEPERLUAN RESMI').trim().toUpperCase();
        const e = (this.email || 'penerima@instansi.go.id').trim().toLowerCase();
        return `KHUSUS ${p} · DIUNDUH OLEH ${e} · ${this.timestamp}`;
    },

    get simulatedHash() {
        const raw = `${this.docType}|${this.purpose}|${this.email}|${this.timestamp}`;
        let h1 = 0xdeadbeef ^ raw.length;
        let h2 = 0x41c6ce57 ^ raw.length;
        for (let i = 0; i < raw.length; i++) {
            const ch = raw.charCodeAt(i);
            h1 = Math.imul(h1 ^ ch, 2654435761);
            h2 = Math.imul(h2 ^ ch, 1597334677);
        }
        h1 = Math.imul(h1 ^ (h1 >>> 16), 2246822507) ^ Math.imul(h2 ^ (h2 >>> 13), 3266489909);
        h2 = Math.imul(h2 ^ (h2 >>> 16), 2246822507) ^ Math.imul(h1 ^ (h1 >>> 13), 3266489909);
        const hex1 = (h1 >>> 0).toString(16).padStart(8, '0');
        const hex2 = (h2 >>> 0).toString(16).padStart(8, '0');
        return `${hex1}${hex2}9f3a7c12e4b08d61a5c2f0e9b714d8a3`;
    },
}));

// Mouse-driven 3D tilt for hero visual (disabled on touch & reduced motion)
Alpine.data('dgTilt', (max = 8) => ({
    rx: 0,
    ry: 0,
    enabled: false,

    init() {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finePointer = window.matchMedia('(pointer: fine)').matches;
        this.enabled = !reduced && finePointer;
    },

    move(event) {
        if (!this.enabled) return;
        const rect = this.$el.getBoundingClientRect();
        const px = (event.clientX - rect.left) / rect.width - 0.5;
        const py = (event.clientY - rect.top) / rect.height - 0.5;
        this.ry = +(px * max).toFixed(2);
        this.rx = +(-py * max).toFixed(2);
    },

    reset() {
        this.rx = 0;
        this.ry = 0;
    },

    get tiltStyle() {
        return `transform: perspective(1200px) rotateX(${this.rx}deg) rotateY(${this.ry}deg);`;
    },
}));

// Sticky scroll storytelling: tracks which step is in view
Alpine.data('dgSteps', () => ({
    active: 0,

    init() {
        const steps = this.$el.querySelectorAll('[data-step]');
        if (!('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.active = Number(entry.target.dataset.step);
                    }
                });
            },
            { rootMargin: '-45% 0px -45% 0px' }
        );

        steps.forEach((el) => observer.observe(el));
    },
}));

// Clipboard helper
Alpine.data('dgClipboard', (text) => ({
    copied: false,
    async copy() {
        try {
            await navigator.clipboard.writeText(text);
            this.copied = true;
            setTimeout(() => (this.copied = false), 2000);
        } catch {
            this.copied = false;
        }
    },
}));

Alpine.start();
