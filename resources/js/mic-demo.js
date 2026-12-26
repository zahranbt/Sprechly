// Latihan bicara di halaman depan (resources/views/welcome.blade.php).
// Pertanyaan dan artinya diambil dari config/sprechly.php.

import { micError, say, startRecording, transcribe, voiceFor } from './voice';
import VoiceLine from './voice-line';

const LIMIT = 30; // batas rekaman (detik)
const TOO_QUIET = 0.03; // di bawah ini dianggap belum bicara

export default (languages) => {
    // Disimpan di luar data Alpine karena objek browser tidak boleh dibungkus Alpine
    let line, recording, transcription, audio, history, limitTimer;

    return {
        languages,
        code: 'en',
        index: 0,
        state: 'idle', // idle, asking, recording, processing, done, error
        seconds: 0,
        transcript: '',
        error: '',
        talking: false,
        playing: false,
        hasVoice: false,

        init() {
            line = new VoiceLine(this.$refs.line);
            const checkVoice = () => (this.hasVoice = Boolean(voiceFor(this.language.speech)));
            window.speechSynthesis?.addEventListener('voiceschanged', checkVoice);
            this.$watch('code', checkVoice);
            checkVoice();
        },

        get language() {
            return this.languages[this.code];
        },

        get question() {
            const [text, reading, meaning] = this.language.questions[this.index];
            return { text, reading, meaning };
        },

        get status() {
            return {
                idle: 'Tekan mic, lalu jawab dengan suaramu.',
                asking: 'Izinkan mikrofon di browser dulu, ya.',
                recording: 'Silakan bicara. Tekan lagi kalau sudah selesai.',
                processing: 'Sebentar, suaramu sedang disiapkan.',
                done: this.transcript ? `Kamu bilang: “${this.transcript}”` : `Suaramu terekam ${this.seconds} detik.`,
                error: this.error,
            }[this.state];
        },

        pick(code) {
            this.code = code;
            this.index = 0;
            this.reset();
            this.greet();
        },

        nextQuestion() {
            this.index = (this.index + 1) % this.language.questions.length;
            this.reset();
            this.greet();
        },

        // Mulut karakter bergerak sebentar tanpa suara
        greet() {
            this.talking = true;
            setTimeout(() => (this.talking = false), 1100);
        },

        listen() {
            this.stopSound();
            this.talking = true;
            line.source = (time) => 0.2 + 0.4 * Math.abs(Math.sin(time / 90) * Math.sin(time / 231));
            say(this.question.text, this.language.speech, () => this.stopSound());
        },

        toggleMic() {
            if (this.state === 'recording') return this.finish();
            if (this.state !== 'asking' && this.state !== 'processing') return this.record();
        },

        async record() {
            this.reset();
            this.state = 'asking';
            try {
                recording = await startRecording();
            } catch (error) {
                this.error = micError(error);
                this.state = 'error';
                return;
            }

            this.state = 'recording';
            transcription = transcribe(this.language.speech, (text) => (this.transcript = text));
            history = [];
            const start = performance.now();
            limitTimer = setTimeout(() => this.finish(), LIMIT * 1000);
            line.source = () => {
                const level = recording.level();
                const time = (performance.now() - start) / 1000;
                history.push([time, level]);
                this.seconds = Math.floor(time);
                this.$refs.mic.style.setProperty('--progress', time / LIMIT);
                return level;
            };
        },

        async finish() {
            if (this.state !== 'recording') return;
            this.state = 'processing';
            clearTimeout(limitTimer);
            line.source = null;
            const [url, { text }] = await Promise.all([recording.stop(), transcription.stop()]);

            if (Math.max(0, ...history.map(([, level]) => level)) < TOO_QUIET) {
                this.error = 'Suaramu belum terdengar. Dekatkan mic, lalu coba lagi.';
                this.state = 'error';
                return;
            }

            audio = new Audio(url);
            this.transcript = text;
            this.seconds = Math.max(1, this.seconds);
            this.state = 'done';
            // Alpine baru menampilkan tombol hasilnya sesaat kemudian, jadi geser layarnya menunggu sebentar
            setTimeout(() => this.$refs.result.scrollIntoView({ block: 'nearest', behavior: 'smooth' }), 60);
        },

        playBack() {
            if (this.playing) return this.stopSound();
            this.stopSound();
            this.playing = true;
            line.source = () => history.find(([time]) => time >= audio.currentTime)?.[1] ?? 0;
            audio.currentTime = 0;
            audio.onended = () => this.stopSound();
            audio.play();
        },

        stopSound() {
            window.speechSynthesis?.cancel();
            audio?.pause();
            line.source = null;
            this.talking = false;
            this.playing = false;
        },

        reset() {
            this.stopSound();
            clearTimeout(limitTimer);
            if (this.state === 'recording') {
                recording.stop();
                transcription.stop();
            }
            this.state = 'idle';
            this.seconds = 0;
            this.transcript = '';
            this.error = '';
        },
    };
};
