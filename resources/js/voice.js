// Alat suara yang dipakai halaman depan, materi, dan Chat AI:
// merekam, mengucapkan teks, dan mengubah ucapan jadi teks.

const MIC_ERRORS = {
    NotAllowedError: 'Izin mic ditolak. Klik ikon di sebelah kiri alamat web, izinkan mikrofon, lalu tekan mic lagi.',
    NotFoundError: 'Mic tidak ditemukan. Sambungkan mic, atau buka Sprechly dari HP.',
    NotReadableError: 'Mic sedang dipakai aplikasi lain. Tutup dulu aplikasi itu, lalu coba lagi.',
    InsecureError: 'Mic hanya bisa dipakai di alamat yang aman (https).',
};

export function micError(error) {
    return MIC_ERRORS[error?.name] ?? 'Mic belum bisa dipakai. Muat ulang halaman, lalu coba lagi.';
}

/** Mulai merekam. Rekaman hanya ada di browser, tidak dikirim ke server Sprechly. */
export async function startRecording() {
    if (!navigator.mediaDevices?.getUserMedia) throw { name: 'InsecureError' };

    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    const context = new AudioContext();
    context.resume();
    const analyser = context.createAnalyser();
    analyser.fftSize = 1024;
    context.createMediaStreamSource(stream).connect(analyser);

    const samples = new Float32Array(analyser.fftSize);
    const chunks = [];
    const recorder = new MediaRecorder(stream);
    recorder.ondataavailable = (event) => chunks.push(event.data);
    recorder.start();

    return {
        // Keras-lembutnya suara saat ini, dari 0 sampai 1
        level() {
            analyser.getFloatTimeDomainData(samples);
            const power = samples.reduce((total, sample) => total + sample * sample, 0) / samples.length;
            return Math.min(1, Math.sqrt(power) * 6);
        },
        stop() {
            return new Promise((resolve) => {
                recorder.onstop = () => {
                    stream.getTracks().forEach((track) => track.stop());
                    context.close();
                    resolve(URL.createObjectURL(new Blob(chunks, { type: recorder.mimeType })));
                };
                recorder.stop();
            });
        },
    };
}

/**
 * Ubah ucapan jadi teks memakai fitur bawaan browser. Jalan di Chrome, Edge, dan Safari.
 * Brave dan Firefox tidak menyediakannya, jadi hasilnya { text: '', error: 'unsupported' }.
 */
export function transcribe(lang, onText = () => {}) {
    const Recognition = window.SpeechRecognition ?? window.webkitSpeechRecognition;
    if (!Recognition) {
        const ended = Promise.resolve({ text: '', error: 'unsupported' });
        return { ended, stop: () => ended };
    }

    const recognition = new Recognition();
    recognition.lang = lang;
    recognition.interimResults = true;
    recognition.continuous = !/Android/i.test(navigator.userAgent);

    let text = '';
    let error = null;
    const ended = new Promise((resolve) => {
        recognition.onresult = (event) => {
            text = [...event.results].map((result) => result[0].transcript.trim()).join(' ');
            onText(text);
        };
        recognition.onerror = (event) => (error = event.error);
        recognition.onend = () => resolve({ text, error });
    });
    recognition.start();

    return {
        ended,
        stop() {
            recognition.stop();
            const timeout = new Promise((resolve) => setTimeout(() => resolve({ text, error }), 2500));
            return Promise.race([ended, timeout]);
        },
    };
}

/** Pesan untuk ucapan yang gagal jadi teks. */
export function transcribeError(error) {
    if (error === 'not-allowed') return micError({ name: 'NotAllowedError' });
    if (error === 'audio-capture') return micError({ name: 'NotFoundError' });
    if (error === 'no-speech' || !error) return 'Suaramu belum terdengar. Dekatkan mic, lalu coba lagi.';
    return 'Browser ini belum bisa mengubah suara jadi teks. Untuk memakai mic, buka Sprechly di Chrome atau Edge.';
}

/** Suara bawaan perangkat untuk sebuah bahasa, atau null kalau tidak terpasang. */
export function voiceFor(lang) {
    const code = (voice) => voice.lang.replace('_', '-');
    const voices = (window.speechSynthesis?.getVoices() ?? [])
        .filter((voice) => code(voice).startsWith(lang.slice(0, 2)) && code(voice) !== 'zh-HK');

    return voices.find((voice) => code(voice) === lang && voice.name.includes('Natural'))
        ?? voices.find((voice) => code(voice) === lang)
        ?? voices[0]
        ?? null;
}

/** Ucapkan teks dengan suara perangkat. */
export function say(text, lang, onEnd = () => {}) {
    window.speechSynthesis?.cancel();
    const voice = voiceFor(lang);
    if (!voice) return onEnd();

    const speech = new SpeechSynthesisUtterance(text);
    speech.voice = voice;
    speech.lang = voice.lang;
    speech.rate = 0.9;
    speech.onend = speech.onerror = onEnd;
    window.speechSynthesis.speak(speech);
}
