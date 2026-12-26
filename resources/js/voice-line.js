// Garis suara di halaman depan. Setiap batang adalah keras-lembutnya suara beberapa saat lalu,
// jadi suara terlihat menjalar dari tombol mic ke tepi layar.

const GAP = 10; // jarak antar batang (piksel)
const BAR = 4; // lebar batang
const MAX_HEIGHT = 150; // tinggi batang saat suara paling keras
const START = 74; // jarak batang pertama dari tengah tombol mic

export default class VoiceLine {
    constructor(canvas) {
        this.canvas = canvas;
        this.pen = canvas.getContext('2d');
        this.color = getComputedStyle(canvas).color;
        this.levels = [];
        this.level = 0;
        this.source = null; // fungsi yang mengembalikan angka 0 sampai 1
        this.calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        new ResizeObserver(() => this.resize()).observe(canvas);
        new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            if (this.visible) this.loop();
        }).observe(canvas);
    }

    resize() {
        const ratio = window.devicePixelRatio || 1;
        this.width = this.canvas.clientWidth;
        this.height = this.canvas.clientHeight;
        this.canvas.width = this.width * ratio;
        this.canvas.height = this.height * ratio;
        this.pen.scale(ratio, ratio);
        this.draw();
    }

    loop() {
        if (this.frame) return;
        const step = (time) => {
            this.frame = null;
            if (!this.visible) return;
            const target = this.source ? this.source(time) : this.ripple(time);
            this.level += (target - this.level) * (target > this.level ? 0.6 : 0.18);
            this.levels.unshift(this.level);
            this.levels.length = Math.min(this.levels.length, 400);
            this.draw();
            this.frame = requestAnimationFrame(step);
        };
        this.frame = requestAnimationFrame(step);
    }

    // Saat sepi, satu riak kecil lewat setiap 4 detik supaya tombol mic terlihat hidup
    ripple(time) {
        return !this.calm && time % 4000 < 260 ? 0.16 : 0;
    }

    draw() {
        if (!this.width) return;
        const { pen, width, height } = this;
        const count = Math.ceil((width / 2 - START) / GAP);
        pen.clearRect(0, 0, width, height);
        pen.fillStyle = this.color;

        for (let i = 0; i <= count; i++) {
            const far = i / count;
            const size = BAR + (this.levels[i] ?? 0) * MAX_HEIGHT * (1 - far * 0.45);
            pen.globalAlpha = 1 - far * 0.65;
            for (const x of [width / 2 - START - i * GAP, width / 2 + START + i * GAP]) {
                pen.beginPath();
                pen.roundRect(x - BAR / 2, (height - size) / 2, BAR, size, BAR / 2);
                pen.fill();
            }
        }
    }
}
