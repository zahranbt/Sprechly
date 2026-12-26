<?php

// Isi Sprechly yang paling sering diganti: kontak, level, cara latihan, bahasa, dan karakter.
// Tulisan di antara tanda kutip boleh diubah. Nama di sebelah kiri tanda => jangan diubah.

return [

    'instagram' => 'https://www.instagram.com/sprechly.id',
    'email' => 'sprechly.id@gmail.com',
    'linkedin' => 'https://www.linkedin.com/in/sprechly-id-88554b430/',

    // Akun admin untuk web online. Diisi di pengaturan hosting, jangan ditulis di sini.
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'levels' => [
        'Beginner' => 'Pemula',
        'Intermediate' => 'Menengah',
        'Advanced' => 'Mahir',
    ],

    // Kunci di kiri adalah nama mode yang tersimpan di database.
    'modes' => [
        'AI Conversation' => [
            'name' => 'Ngobrol santai',
            'text' => 'Cerita soal harimu, tutor membalas dan membetulkan pelan-pelan.',
            'icon' => 'chat',
            'placeholder' => 'Ceritakan harimu dalam bahasa :language, campur bahasa Indonesia juga boleh',
        ],
        'AI Roleplay' => [
            'name' => 'Latihan wawancara',
            'text' => 'Tutor jadi pewawancara kerja atau beasiswa, kamu yang menjawab.',
            'icon' => 'mic',
            'placeholder' => 'Mau wawancara apa? Contoh: magang di hotel, bahasa :language',
        ],
        'AI Writing Correction' => [
            'name' => 'Koreksi tulisan',
            'text' => 'Tempel tulisanmu, tutor membetulkan tata bahasa dan pilihan katanya.',
            'icon' => 'pencil',
            'placeholder' => 'Tempel tulisan berbahasa :language yang mau dikoreksi',
        ],
    ],

    // Nama mode lama yang masih mungkin ada di riwayat chat.
    'old_modes' => [
        'Grammar Correction' => 'Koreksi tata bahasa',
    ],

    // questions: [pertanyaan, cara baca, arti]. Cara baca boleh null.
    'languages' => [
        'en' => [
            'name' => 'Inggris',
            'native' => 'English',
            'character' => 'Oliver',
            'speech' => 'en-US',
            'color' => 'navy',
            'greeting' => 'Hello!',
            'focus' => 'Obrolan harian, kuliah, dan dunia kerja',
            'mood' => ['How are you today?', null, 'Bagaimana kabarmu hari ini?'],
            'questions' => [
                ['Tell me about yourself.', null, 'Ceritakan tentang dirimu.'],
                ['Why do you want this job?', null, 'Kenapa kamu mau pekerjaan ini?'],
                ['What are your strengths?', null, 'Apa kelebihanmu?'],
            ],
        ],
        'zh' => [
            'name' => 'Mandarin',
            'native' => '中文',
            'character' => 'Mei',
            'speech' => 'zh-CN',
            'color' => 'gold',
            'greeting' => '你好！',
            'focus' => 'Pinyin, nada, dan kosakata harian',
            'mood' => ['你今天怎么样？', 'Nǐ jīntiān zěnmeyàng?', 'Bagaimana kabarmu hari ini?'],
            'questions' => [
                ['请介绍一下你自己。', 'Qǐng jièshào yíxià nǐ zìjǐ.', 'Silakan perkenalkan dirimu.'],
                ['你为什么想做这份工作？', 'Nǐ wèishénme xiǎng zuò zhè fèn gōngzuò?', 'Kenapa kamu mau pekerjaan ini?'],
                ['你的优点是什么？', 'Nǐ de yōudiǎn shì shénme?', 'Apa kelebihanmu?'],
            ],
        ],
        'ko' => [
            'name' => 'Korea',
            'native' => '한국어',
            'character' => 'Jiho',
            'speech' => 'ko-KR',
            'color' => 'tint',
            'greeting' => '안녕하세요!',
            'focus' => 'Hangeul, tata bahasa, dan sopan santun',
            'mood' => ['오늘 기분이 어때요?', 'Oneul gibuni eottaeyo?', 'Bagaimana perasaanmu hari ini?'],
            'questions' => [
                ['자기소개를 해 주세요.', 'Jagisogaereul hae juseyo.', 'Silakan perkenalkan dirimu.'],
                ['지원 동기가 무엇인가요?', 'Jiwon donggiga mueosingayo?', 'Apa alasanmu melamar?'],
                ['본인의 장점은 무엇인가요?', 'Boninui jangjeomeun mueosingayo?', 'Apa kelebihanmu?'],
            ],
        ],
        'de' => [
            'name' => 'Jerman',
            'native' => 'Deutsch',
            'character' => 'Lena',
            'speech' => 'de-DE',
            'color' => 'navy',
            'greeting' => 'Hallo!',
            'focus' => 'Artikel, susunan kalimat, dan dunia kerja',
            'mood' => ['Wie geht es dir heute?', null, 'Bagaimana kabarmu hari ini?'],
            'questions' => [
                ['Erzählen Sie etwas über sich.', null, 'Ceritakan sedikit tentang dirimu.'],
                ['Warum möchten Sie hier arbeiten?', null, 'Kenapa kamu mau bekerja di sini?'],
                ['Was sind Ihre Stärken?', null, 'Apa kelebihanmu?'],
            ],
        ],
        'ja' => [
            'name' => 'Jepang',
            'native' => '日本語',
            'character' => 'Haru',
            'speech' => 'ja-JP',
            'color' => 'gold',
            'greeting' => 'こんにちは！',
            'focus' => 'Kana, bahasa sopan, dan percakapan',
            'mood' => ['今日の調子はどうですか。', 'Kyō no chōshi wa dō desu ka.', 'Bagaimana keadaanmu hari ini?'],
            'questions' => [
                ['自己紹介をお願いします。', 'Jikoshōkai o onegai shimasu.', 'Silakan perkenalkan dirimu.'],
                ['志望動機を教えてください。', 'Shibō dōki o oshiete kudasai.', 'Apa alasanmu melamar?'],
                ['あなたの長所は何ですか。', 'Anata no chōsho wa nan desu ka.', 'Apa kelebihanmu?'],
            ],
        ],
    ],

];
