import './bootstrap';

import Alpine from 'alpinejs';
import chat from './chat';
import micDemo from './mic-demo';
import { say, voiceFor } from './voice';

window.Alpine = Alpine;

Alpine.data('chat', chat);
Alpine.data('micDemo', micDemo);

// Tombol "Dengarkan" di halaman materi
Alpine.data('speaker', (text, lang) => ({
    hasVoice: false,
    init() {
        const check = () => (this.hasVoice = Boolean(lang && voiceFor(lang)));
        window.speechSynthesis?.addEventListener('voiceschanged', check);
        check();
    },
    speak: () => say(text, lang),
}));

Alpine.start();
