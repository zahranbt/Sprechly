// Halaman Chat AI (resources/views/ai/index.blade.php).
// Percakapan baru dibuat saat pesan pertama dikirim, memakai cara latihan dan bahasa yang dipilih.

import { transcribe, transcribeError } from './voice';

const escapeHtml = (text) => {
    const box = document.createElement('div');
    box.textContent = text;
    return box.innerHTML;
};

export default ({ sessions, languages, modes, oldModes, code, draft }) => {
    let transcription;

    return {
        sessions,
        languages,
        modes,
        code,
        draft,
        mode: Object.keys(modes)[0],
        sessionId: null,
        messages: [], // { role: 'user' | 'assistant' | 'error', content }
        sending: false,
        listening: false,
        notice: '',
        historyOpen: false,
        deleting: null,
        copied: null,

        init() {
            // Tinggi kolom ikut berubah saat petunjuk di dalamnya berganti
            this.$watch('placeholder', () => this.$nextTick(() => this.resize()));
            this.$nextTick(() => this.resize());
        },

        get language() {
            return this.languages[this.code];
        },

        get placeholder() {
            if (this.listening) return 'Silakan bicara…';
            if (this.sessionId) return 'Tulis balasanmu';
            return this.modes[this.mode].placeholder.replace(':language', this.language.name);
        },

        modeName(mode) {
            return this.modes[mode]?.name ?? oldModes[mode] ?? mode;
        },

        // Tebal (**kata**) dan daftar dari jawaban AI ditampilkan rapi. Teksnya diamankan lebih dulu.
        format(text) {
            return escapeHtml(text)
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/^\s*[*-]\s+/gm, '• ');
        },

        newChat() {
            this.sessionId = null;
            this.messages = [];
            this.notice = '';
            this.historyOpen = false;
        },

        async open(session) {
            this.historyOpen = false;
            if (session.id === this.sessionId) return;
            try {
                const { data } = await axios.get(`/ai/sessions/${session.id}`);
                this.sessionId = session.id;
                this.mode = session.mode;
                if (this.languages[session.code]) this.code = session.code;
                this.messages = data.messages.map(({ role, content }) => ({ role, content }));
                this.notice = '';
                this.scrollDown();
            } catch {
                this.notice = 'Percakapan ini belum bisa dibuka. Muat ulang halaman, lalu coba lagi.';
            }
        },

        async send() {
            const text = this.draft.trim();
            if (!text || this.sending) return;

            this.sending = true;
            this.notice = '';
            this.draft = '';
            this.messages.push({ role: 'user', content: text });
            this.$nextTick(() => this.resize());
            this.scrollDown();

            try {
                if (!this.sessionId) await this.createSession();
                const { data } = await axios.post(`/ai/sessions/${this.sessionId}/message`, { message: text });
                this.messages.push({ role: 'assistant', content: data.message.content });
                this.moveToTop(data.session_title);
            } catch (error) {
                const reason = error.response?.status === 429
                    ? 'Pesanmu terlalu cepat. Tunggu satu menit, lalu kirim lagi.'
                    : error.response?.data?.error ?? 'Pesan belum terkirim. Cek internetmu, lalu kirim lagi.';
                this.messages.push({ role: 'error', content: reason });
                this.draft ||= text;
                this.$nextTick(() => this.resize());
            } finally {
                this.sending = false;
                this.scrollDown();
            }
        },

        async createSession() {
            const { data } = await axios.post('/ai/sessions', { mode: this.mode, language_id: this.language.id });
            this.sessionId = data.session.id;
            this.sessions.unshift({ id: data.session.id, title: data.session.title, mode: this.mode, code: this.code, time: 'baru saja' });
        },

        moveToTop(title) {
            const session = this.sessions.find(({ id }) => id === this.sessionId);
            if (!session) return;
            session.title = title ?? session.title;
            session.time = 'baru saja';
            this.sessions = [session, ...this.sessions.filter((item) => item !== session)];
        },

        async remove() {
            const { id } = this.deleting;
            try {
                await axios.delete(`/ai/sessions/${id}`);
                this.sessions = this.sessions.filter((session) => session.id !== id);
                if (id === this.sessionId) this.newChat();
            } catch {
                this.notice = 'Percakapan belum terhapus. Coba lagi sebentar lagi.';
            }
            this.$dispatch('close-modal', 'delete-chat');
        },

        // Tombol mic: ucapan masuk ke kolom pesan, lalu bisa diperiksa sebelum dikirim
        async toggleMic() {
            if (this.listening) return transcription.stop();

            const before = this.draft ? `${this.draft.trim()} ` : '';
            this.notice = '';
            this.listening = true;
            transcription = transcribe(this.language.speech, (text) => {
                this.draft = before + text;
                this.$nextTick(() => this.resize());
            });
            const { text, error } = await transcription.ended;
            this.listening = false;
            if (!text) this.notice = transcribeError(error);
        },

        async copy(index) {
            await navigator.clipboard.writeText(this.messages[index].content);
            this.copied = index;
            setTimeout(() => (this.copied = null), 1500);
        },

        resize() {
            const input = this.$refs.input;
            input.style.height = 'auto';
            input.style.height = `${Math.min(input.scrollHeight, 140)}px`;
        },

        scrollDown() {
            this.$nextTick(() => this.$refs.messages.scrollTo({ top: this.$refs.messages.scrollHeight }));
        },
    };
};
