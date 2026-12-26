<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('is_admin', true)->first() ?? User::first();
        $adminId = $admin?->id;

        $quizzes = [
            // ==========================================
            // ENGLISH (en) - 10 Quizzes
            // ==========================================
            'en' => [
                [
                    'title' => 'English Beginner: Everyday Greetings',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your understanding of basic English greetings and polite expressions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'What is the appropriate formal greeting to use at 9:00 AM?',
                            'choices' => ['Good morning', 'Good afternoon', 'Good evening', 'Good night'],
                            'correct_answer' => ['Good morning'],
                            'explanation' => 'Good morning is used from early morning until noon (12:00 PM).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'When meeting someone for the first time, you say: "Nice to ______ you."',
                            'choices' => null,
                            'correct_answer' => ['meet'],
                            'explanation' => 'The complete phrase is "Nice to meet you".',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"Good night" is commonly used as a greeting when arriving at an evening party.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => '"Good night" is a farewell used before going to bed, whereas "Good evening" is used upon arrival in the evening.',
                        ],
                    ],
                ],
                [
                    'title' => 'English Beginner: Simple Present & Daily Routines',
                    'category' => 'Grammar Quiz',
                    'level' => 'Beginner',
                    'description' => 'Practice verb conjugations and subject-verb agreement for daily routines.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Choose the correct sentence:',
                            'choices' => [
                                'She drinks coffee every morning.',
                                'She drink coffee every morning.',
                                'She is drink coffee every morning.',
                                'She drinking coffee every morning.',
                            ],
                            'correct_answer' => ['She drinks coffee every morning.'],
                            'explanation' => 'Third-person singular subjects (he, she, it) take verb + s/es in Simple Present.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'They ______ (not / work) on Sundays.',
                            'choices' => null,
                            'correct_answer' => ['do not work', 'don\'t work'],
                            'explanation' => 'For the subject "They", use "do not work" or "don\'t work".',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '______ your brother live in London?',
                            'choices' => ['Does', 'Do', 'Is', 'Are'],
                            'correct_answer' => ['Does'],
                            'explanation' => '"Your brother" is third-person singular (he), requiring auxiliary "Does".',
                        ],
                    ],
                ],
                [
                    'title' => 'English Beginner: Restaurant & Food Ordering',
                    'category' => 'Mixed',
                    'level' => 'Beginner',
                    'description' => 'Test your skills in ordering food, asking questions, and requesting the bill.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'What is the most polite way to ask for a glass of water in a restaurant?',
                            'choices' => [
                                'Could I please have a glass of water?',
                                'I want water now.',
                                'Bring me water.',
                                'Give water to me.',
                            ],
                            'correct_answer' => ['Could I please have a glass of water?'],
                            'explanation' => '"Could I please have..." is polite and standard in English hospitality.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'At the end of a meal, you ask the waiter: "Could we have the ______, please?"',
                            'choices' => null,
                            'correct_answer' => ['bill', 'check'],
                            'explanation' => '"Bill" (British) or "check" (American) is used to request the payment slip.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Saying "I want this" is considered the standard formal way to order at fine dining restaurants.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => '"I would like..." or "Could I have..." is preferred over "I want".',
                        ],
                    ],
                ],
                [
                    'title' => 'English Beginner: Numbers, Time & Calendar',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Check your knowledge of telling time, days of the week, and ordinal numbers.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Which day comes immediately after Wednesday?',
                            'choices' => ['Thursday', 'Tuesday', 'Friday', 'Saturday'],
                            'correct_answer' => ['Thursday'],
                            'explanation' => 'Thursday is the fourth day of the standard work week.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Half past seven in numbers is ______:30.',
                            'choices' => null,
                            'correct_answer' => ['7', '07'],
                            'explanation' => 'Half past seven corresponds to 7:30.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'The ordinal number for 3 is:',
                            'choices' => ['Third', 'Three', 'Threeth', 'Tripled'],
                            'correct_answer' => ['Third'],
                            'explanation' => '1st = First, 2nd = Second, 3rd = Third.',
                        ],
                    ],
                ],
                [
                    'title' => 'English Intermediate: Past Continuous & Simple Past',
                    'category' => 'Grammar Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Master interrupted actions and past time clauses with when and while.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'While my brother ______ video games, the electricity went out.',
                            'choices' => ['was playing', 'played', 'is playing', 'has played'],
                            'correct_answer' => ['was playing'],
                            'explanation' => 'Past Continuous (was playing) represents the background ongoing action.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'I was cooking dinner when the phone ______ (ring).',
                            'choices' => null,
                            'correct_answer' => ['rang'],
                            'explanation' => 'The simple past of "ring" is "rang".',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"While" is generally followed by continuous aspect tenses describing extended duration.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => '"While" connects with continuous duration, e.g., "While I was working...".',
                        ],
                    ],
                ],
                [
                    'title' => 'English Intermediate: Phrasal Verbs Challenge',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Test your grasp of idiomatic multi-word verbs used in daily English.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Which phrasal verb means "to postpone or delay an event"?',
                            'choices' => ['Put off', 'Call off', 'Give up', 'Take off'],
                            'correct_answer' => ['Put off'],
                            'explanation' => '"Put off" means to postpone. "Call off" means to cancel entirely.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'I am really looking ______ to my upcoming trip to Bali next month.',
                            'choices' => null,
                            'correct_answer' => ['forward'],
                            'explanation' => '"Look forward to" means to anticipate something eagerly.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'If you unexpectedly meet an old friend in a grocery store, you ______ them.',
                            'choices' => ['ran into', 'ran out of', 'looked up', 'turned down'],
                            'correct_answer' => ['ran into'],
                            'explanation' => '"Run into someone" means to meet them unexpectedly.',
                        ],
                    ],
                ],
                [
                    'title' => 'English Intermediate: Reading & Contextual Idioms',
                    'category' => 'Mixed',
                    'level' => 'Intermediate',
                    'description' => 'Analyze contextual passages and decipher common English expressions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'What does the idiom "bite the bullet" mean?',
                            'choices' => [
                                'Face a difficult situation with courage',
                                'Eat food very quickly',
                                'Start a fight with someone',
                                'Buy expensive military equipment',
                            ],
                            'correct_answer' => ['Face a difficult situation with courage'],
                            'explanation' => '"Bite the bullet" means accepting an unavoidable unpleasant situation.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'The idiom "once in a blue moon" means something happens extremely frequently.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => '"Once in a blue moon" means very rarely.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'To "break the ______" means to make people feel more relaxed at the start of a meeting.',
                            'choices' => null,
                            'correct_answer' => ['ice'],
                            'explanation' => 'The idiom is "break the ice".',
                        ],
                    ],
                ],
                [
                    'title' => 'English Advanced: Complex & Mixed Conditionals',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Test mastery of unreal past conditions and present consequences.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'If I ______ harder in college, I would have a better job right now.',
                            'choices' => ['had studied', 'studied', 'have studied', 'would study'],
                            'correct_answer' => ['had studied'],
                            'explanation' => 'Mixed conditional (Past action affecting present status): If + Past Perfect, would + Verb 1.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Had you informed us earlier, we ______ have modified the schedule.',
                            'choices' => null,
                            'correct_answer' => ['would', 'could'],
                            'explanation' => 'Inverted third conditional: "Had you informed us... we would have modified...".',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Choose the grammatically sound subjunctive sentence:',
                            'choices' => [
                                'The manager insisted that he be present at the review.',
                                'The manager insisted that he is present at the review.',
                                'The manager insisted that he was being present at the review.',
                                'The manager insisted that he will present at the review.',
                            ],
                            'correct_answer' => ['The manager insisted that he be present at the review.'],
                            'explanation' => 'Mandative subjunctive requires base form verb (be) regardless of person.',
                        ],
                    ],
                ],
                [
                    'title' => 'English Advanced: Diplomatic Business Register',
                    'category' => 'Mixed',
                    'level' => 'Advanced',
                    'description' => 'Evaluate high-level diplomatic, hedging, and negotiation phrasing.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Which statement is the most diplomatic refusal in a formal negotiation?',
                            'choices' => [
                                'We appreciate the proposal; however, budget constraints preclude us from proceeding at this price point.',
                                'Your price is way too high and we refuse to pay.',
                                'No way, we will never accept these conditions.',
                                'This deal is bad for us.',
                            ],
                            'correct_answer' => ['We appreciate the proposal; however, budget constraints preclude us from proceeding at this price point.'],
                            'explanation' => 'Diplomatic register softens disagreement while maintaining professional clarity.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'In academic discourse, "hedging" refers to making cautious, non-absolute claims supported by evidence.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Hedging uses modal qualifiers (e.g. suggests, may indicate) to avoid dogmatic assertions.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'With all ______ respect, I believe our initial calculations were more precise.',
                            'choices' => null,
                            'correct_answer' => ['due'],
                            'explanation' => 'The standard polite formula is "With all due respect".',
                        ],
                    ],
                ],
                [
                    'title' => 'English Advanced: Inversion & Cleft Sentences',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Demonstrate mastery of rhetorical inversion and cleft emphatic structures.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Rarely ______ such an extraordinary display of talent in a junior developer.',
                            'choices' => ['have I witnessed', 'I have witnessed', 'I witnessed', 'did I witnessed'],
                            'correct_answer' => ['have I witnessed'],
                            'explanation' => 'Negative/restrictive adverbs (Rarely, Seldom, Never) trigger subject-auxiliary inversion.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'No sooner had she arrived at the airport ______ the flight was announced.',
                            'choices' => null,
                            'correct_answer' => ['than'],
                            'explanation' => '"No sooner... than..." is the correlative conjunction pairing for inverted past sequences.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Which is a correct it-cleft sentence emphasizing the founder?',
                            'choices' => [
                                'It was Elena who spearheaded the entire green initiative.',
                                'Elena it was who spearheaded the entire green initiative.',
                                'That Elena spearheaded the initiative was it.',
                                'It spearheaded Elena who the initiative.',
                            ],
                            'correct_answer' => ['It was Elena who spearheaded the entire green initiative.'],
                            'explanation' => 'It-cleft structure: It + form of be + emphasized element + who/that clause.',
                        ],
                    ],
                ],
            ],

            // ==========================================
            // MANDARIN (zh) - 10 Quizzes
            // ==========================================
            'zh' => [
                [
                    'title' => 'Mandarin Beginner: Numbers & Days of the Week',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your understanding of Chinese digits (1-10) and weekly days.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Which character represents the number 8 in Mandarin?',
                            'choices' => ['八 (bā)', '四 (sì)', '六 (liù)', '十 (shí)'],
                            'correct_answer' => ['八 (bā)'],
                            'explanation' => '八 (bā) is eight, 四 is four, 六 is six, 十 is ten.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Hari Rabu dalam bahasa Mandarin adalah 星期______ (xīngqī...).',
                            'choices' => null,
                            'correct_answer' => ['三', 'san', 'sān'],
                            'explanation' => '星期三 (xīngqīsān) adalah hari Rabu.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Hari Minggu dalam bahasa Mandarin disebut 星期七 (xīngqīqī).',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => 'Hari Minggu disebut 星期日 (xīngqīrì) atau 星期天 (xīngqītiān), bukan 星期七.',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Beginner: Basic Sentences with 是 & 有',
                    'category' => 'Grammar Quiz',
                    'level' => 'Beginner',
                    'description' => 'Master the correct negation and usage of 是 (to be) and 有 (to have).',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bagaimana bentuk negatif yang benar untuk "我有中文书" (Saya punya buku Mandarin)?',
                            'choices' => ['我没有中文书', '我不有中文书', '我不是中文书', '我无有中文书'],
                            'correct_answer' => ['我没有中文书'],
                            'explanation' => 'Kata 有 (yǒu) SELALU dinegasikan dengan 没有 (méiyǒu), tidak pernah 不有.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => '他______印尼人 (Tā bú shì yìnní rén - Dia bukan orang Indonesia).',
                            'choices' => null,
                            'correct_answer' => ['不是', 'bu shi', 'bú shì'],
                            'explanation' => 'Bentuk negatif dari 是 adalah 不是 (bú shì).',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah kalimat tanya yang benar untuk "Apakah kamu seorang guru?"',
                            'choices' => ['你是老师吗？', '你有老师吗？', '你是不是有老师？', '你老师在吗？'],
                            'correct_answer' => ['你是老师吗？'],
                            'explanation' => 'Subjek + 是 + Profesi + 吗 adalah pola pertanyaan ya/tidak standar.',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Beginner: Tones & Daily Greetings',
                    'category' => 'Mixed',
                    'level' => 'Beginner',
                    'description' => 'Review pronunciation tones and basic courteous greetings.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti dari sapaan "早上好" (zǎoshang hǎo)?',
                            'choices' => ['Selamat pagi', 'Selamat malam', 'Sampai jumpa', 'Terima kasih'],
                            'correct_answer' => ['Selamat pagi'],
                            'explanation' => '早上好 (zǎoshang hǎo) berarti selamat pagi.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Mandarin memiliki 4 nada utama dan 1 nada netral.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Mandarin memiliki nada 1 (datar), 2 (naik), 3 (turun-naik), 4 (turun), dan nada netral (ringan).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Balasan yang tepat untuk "谢谢" (xièxie) adalah "不______" (bú kèqi).',
                            'choices' => null,
                            'correct_answer' => ['客气', 'keqi', 'kèqi'],
                            'explanation' => '不客气 (bú kèqi) berarti "sama-sama / jangan sungkan".',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Beginner: Food & Drinks Vocabulary',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your food, beverage, and dining vocabulary in Chinese.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti kata "茶" (chá) dan "水" (shuǐ)?',
                            'choices' => ['Teh dan Air', 'Kopi dan Teh', 'Air dan Nasi', 'Jus dan Susu'],
                            'correct_answer' => ['Teh dan Air'],
                            'explanation' => '茶 adalah teh, dan 水 adalah air.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Saya ingin makan nasi goreng: 我想吃炒______ (Wǒ xiǎng chī chǎo...).',
                            'choices' => null,
                            'correct_answer' => ['饭', 'fan', 'fàn'],
                            'explanation' => '炒饭 (chǎofàn) adalah nasi goreng.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata kerja untuk "minum" dalam bahasa Mandarin adalah:',
                            'choices' => ['喝 (hē)', '吃 (chī)', '买 (mǎi)', '看 (kàn)'],
                            'correct_answer' => ['喝 (hē)'],
                            'explanation' => '喝 (hē) = minum, 吃 (chī) = makan.',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Intermediate: Measure Words (量词)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Identify the right measure word for books, paper, animals, and objects.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Pilihlah kata penggolong (量词) yang tepat untuk "dua buah buku" (两___书):',
                            'choices' => ['本 (běn)', '个 (gè)', '张 (zhāng)', '条 (tiáo)'],
                            'correct_answer' => ['本 (běn)'],
                            'explanation' => '本 (běn) adalah measure word khusus untuk buku atau jilidan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk selembar kertas atau sebuah meja datar, gunakan kata penggolong 一______纸 (yī ... zhǐ).',
                            'choices' => null,
                            'correct_answer' => ['张', 'zhang', 'zhāng'],
                            'explanation' => '张 (zhāng) digunakan untuk benda datar dan tipis seperti kertas, tiket, meja.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata penggolong "条" (tiáo) paling tepat digunakan untuk benda yang berbentuk:',
                            'choices' => [
                                'Panjang dan fleksibel (celana, ikan, jalan, sungai)',
                                'Buku dan majalah',
                                'Kendaraan bermotor',
                                'Bangunan tinggi',
                            ],
                            'correct_answer' => ['Panjang dan fleksibel (celana, ikan, jalan, sungai)'],
                            'explanation' => '条 (tiáo) digunakan untuk objek panjang seperti 一条鱼 (seekor ikan), 一条裤子 (sehelai celana).',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Intermediate: Shopping & Bargaining',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Test your practical phrases for market shopping and discounts in China.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Jika toko memasang tanda "打八折" (dǎ bā zhé), berapa diskon yang Anda dapatkan?',
                            'choices' => ['Diskon 20% (bayar 80%)', 'Diskon 80% (bayar 20%)', 'Diskon 8%', 'Beli 8 gratis 1'],
                            'correct_answer' => ['Diskon 20% (bayar 80%)'],
                            'explanation' => 'Dalam sistem Tiongkok, 打八折 berarti Anda membayar 80% dari harga asli, sehingga diskonnya adalah 20%.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => '"太贵了，便宜一点吧！" Kata "便宜" (piányi) memiliki arti ______.',
                            'choices' => null,
                            'correct_answer' => ['murah', 'lebih murah'],
                            'explanation' => '便宜 (piányi) berarti murah.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"买单" (mǎidān) digunakan untuk meminta tagihan pembayaran di restoran.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => '买单 (mǎidān) atau 结账 (jiézhàng) adalah ungkapan standar meminta tagihan.',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Intermediate: Completed Action with 了 (le)',
                    'category' => 'Mixed',
                    'level' => 'Intermediate',
                    'description' => 'Check your grasp of action completion and change of state particles.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah kalimat yang menyatakan "Saya sudah makan siang"?',
                            'choices' => [
                                '我吃午饭了。',
                                '我在吃午饭。',
                                '我要吃午饭。',
                                '我不吃午饭。',
                            ],
                            'correct_answer' => ['我吃午饭了。'],
                            'explanation' => 'Partikel 了 di akhir kalimat menandakan aksi telah selesai dilakukan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk menyangkal aksi lampau (misal: belum makan), gunakan: 我______吃 (Wǒ ... chī).',
                            'choices' => null,
                            'correct_answer' => ['没', '没有', 'mei', 'meiyou', 'méiyǒu'],
                            'explanation' => 'Gunakan 没 atau 没有 sebelum kata kerja untuk menyatakan belum melakukan tindakan.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Partikel 了 selalu berarti bentuk lampau dan tidak bisa digunakan untuk perubahan kondisi saat ini.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => '了 juga berfungsi sebagai modal particle yang menandakan perubahan status (change of state), misal 下雨了 (sudah mulai turun hujan).',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Advanced: 把 (bǎ) & 被 (bèi) Sentences',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Analyze disposal sentences (把) and passive voice structures (被).',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Susun kalimat 把 yang benar untuk "Dia meminum habis kopi itu":',
                            'choices' => [
                                '他把咖啡喝完了。',
                                '他咖啡把喝完了。',
                                '他喝把咖啡完了。',
                                '把咖啡他喝完了。',
                            ],
                            'correct_answer' => ['他把咖啡喝完了。'],
                            'explanation' => 'Struktur: Subjek (他) + 把 + Objek (咖啡) + Verb (喝) + Result Complement (完了).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Apel itu telah dimakan oleh adik: 苹果______弟弟吃了 (Píngguǒ ... dìdi chī le).',
                            'choices' => null,
                            'correct_answer' => ['被', 'bei', 'bèi'],
                            'explanation' => 'Partikel 被 (bèi) menandai kalimat pasif.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kapan struktur 把 (bǎ) TIDAK BOLEH digunakan?',
                            'choices' => [
                                'Ketika kata kerja tidak memberikan dampak/perubahan kondisi pada objek (misal: 喜欢, 知道, 看见)',
                                'Ketika objek dipindahkan ke tempat lain',
                                'Ketika objek mengalami perubahan bentuk fisik',
                                'Ketika kalimat merupakan instruksi tindakan nyata',
                            ],
                            'correct_answer' => ['Ketika kata kerja tidak memberikan dampak/perubahan kondisi pada objek (misal: 喜欢, 知道, 看见)'],
                            'explanation' => 'Kata kerja statis/kognitif tanpa dampak nyata pada objek tidak dapat menggunakan 把.',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Advanced: Business & Workplace Etiquette',
                    'category' => 'Mixed',
                    'level' => 'Advanced',
                    'description' => 'Test formal business Chinese vocabulary and negotiation expressions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata sopan formal untuk menyebut "Perusahaan Anda" dalam komunikasi bisnis adalah:',
                            'choices' => ['贵公司 (guì gōngsī)', '你公司 (nǐ gōngsī)', '这公司 (zhè gōngsī)', '公公司 (gōng gōngsī)'],
                            'correct_answer' => ['贵公司 (guì gōngsī)'],
                            'explanation' => '贵公司 (guì gōngsī) adalah sebutan hormat standar untuk perusahaan mitra.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk menyatakan "mencapai kesepakatan bersama", gunakan frasa 达成______ (dáchéng gòngshí).',
                            'choices' => null,
                            'correct_answer' => ['共识', 'gongshi', 'gòngshí'],
                            'explanation' => '达成共识 (dáchéng gòngshí) berarti mencapai konsensus / kesepakatan.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"合作愉快" (hézuò yúkuài) biasa diucapkan saat menandatangani kerja sama yang sukses.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => '合作愉快 berarti "senang dapat bekerja sama dengan baik".',
                        ],
                    ],
                ],
                [
                    'title' => 'Mandarin Advanced: Four-Character Idioms (成语)',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Advanced',
                    'description' => 'Deepen your mastery of traditional Chinese idioms and literary proverbs.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti dari peribahasa 成语 "一石二鸟" (yī shí èr niǎo)?',
                            'choices' => [
                                'Satu tindakan menyelesaikan dua hal sekaligus (sekali dayung dua pulau terlampaui)',
                                'Menyerah di tengah jalan karena kesulitan',
                                'Membuang-buang waktu tanpa hasil',
                                'Melihat burung di atas batu',
                            ],
                            'correct_answer' => ['Satu tindakan menyelesaikan dua hal sekaligus (sekali dayung dua pulau terlampaui)'],
                            'explanation' => '一石二鸟 secara harfiah "satu batu dua burung", maknanya mencapai dua tujuan sekaligus.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Peribahasa "Di mana bumi dipijak, di situ langit dijunjung" dalam Mandarin adalah 入乡随______ (rù xiāng suí...).',
                            'choices' => null,
                            'correct_answer' => ['俗', 'su', 'sú'],
                            'explanation' => '入乡随俗 (rù xiāng suí sú) berarti beradaptasi dengan adat istiadat setempat.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Chengyu yang bermakna "pantang menyerah dan terus berusaha tanpa henti" adalah:',
                            'choices' => ['坚持不懈 (jiānchí bú xiè)', '半途而废 (bàn tú ér fèi)', '画蛇添足 (huà shé tiān zú)', '掩耳盗铃 (yǎn ěr dào líng)'],
                            'correct_answer' => ['坚持不懈 (jiānchí bú xiè)'],
                            'explanation' => '坚持不懈 berarti gigih tekun tanpa kenal lelah.',
                        ],
                    ],
                ],
            ],

            // ==========================================
            // KOREAN (ko) - 10 Quizzes
            // ==========================================
            'ko' => [
                [
                    'title' => 'Korean Beginner: Hangul Basics & Syllables',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your understanding of Korean Hangul vowels, consonants, and word construction.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Huruf Hangul manakah yang melambangkan vokal [a]?',
                            'choices' => ['ㅏ', 'ㅓ', 'ㅗ', 'ㅜ'],
                            'correct_answer' => ['ㅏ'],
                            'explanation' => 'ㅏ adalah vokal [a], ㅓ adalah [eo], ㅗ adalah [o], ㅜ adalah [u].',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Konsonan akhir pada suku kata Hangul disebut ______ (tulis dalam romaji atau hangul).',
                            'choices' => null,
                            'correct_answer' => ['batchim', '받침'],
                            'explanation' => 'Konsonan penutup bawah suku kata disebut 받침 (batchim).',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Karakter "ㅇ" di awal suku kata (misal: 아) tidak memiliki bunyi konsonan dan hanya menjadi penampung vokal.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Jika di awal suku kata, ㅇ adalah silent consonant; jika di akhir suku kata (batchim), ㅇ berbunyi [ng].',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Beginner: Topic (-은/는) vs Subject (-이/가)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test particle placement rules after vowels and consonants.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Isilah partikel topik yang tepat: "저 (saya) + [partikel] = ______"',
                            'choices' => ['저는', '저은', '저이', '저을'],
                            'correct_answer' => ['저는'],
                            'explanation' => 'Karena "저" berakhiran huruf vokal, gunakan partikel topik "는" -> 저는.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Isilah partikel subjek untuk kata berakhiran konsonan: 책 (buku) + [partikel] = 책______.',
                            'choices' => null,
                            'correct_answer' => ['이', 'i'],
                            'explanation' => 'Kata yang berakhiran batchim (konsonan) menggunakan partikel subjek "이".',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah pasangan kata dan partikel yang keliru?',
                            'choices' => [
                                '사람는 (orang)',
                                '선생님은 (guru)',
                                '날씨가 (cuaca)',
                                '이름이 (nama)',
                            ],
                            'correct_answer' => ['사람는 (orang)'],
                            'explanation' => '사람 berakhiran batchim "ㅁ", sehingga harus menggunakan "은" (사람은), bukan "는".',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Beginner: Polite Greetings & Daily Expressions',
                    'category' => 'Mixed',
                    'level' => 'Beginner',
                    'description' => 'Evaluate your knowledge of everyday polite Korean interactions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa ungkapan sopan yang tepat untuk mengucapkan terima kasih?',
                            'choices' => ['감사합니다', '미안합니다', '안녕', '실례합니다'],
                            'correct_answer' => ['감사합니다'],
                            'explanation' => '감사합니다 (gamsahamnida) adalah ucapan terima kasih formal sopan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Ketika berpisah dengan orang yang akan tinggal di tempat, ucapkan: "안녕히 ______세요" (tinggallah dengan damai).',
                            'choices' => null,
                            'correct_answer' => ['계', 'gye'],
                            'explanation' => '안녕히 계세요 (annyeonghi gyeseyo) diucapkan kepada orang yang tetap tinggal.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '죄송합니다 (joesonghamnida) digunakan untuk meminta maaf secara sopan.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => '죄송합니다 adalah bentuk permintaan maaf formal dan sopan.',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Beginner: Numbers (Native vs Sino-Korean)',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Distinguish Native Korean numbers from Sino-Korean numbers.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Sistem angka manakah yang digunakan untuk menyebutkan menit (분) dan uang (원)?',
                            'choices' => [
                                'Sino-Korean (일, 이, 삼, 사...)',
                                'Native Korean (하나, 둘, 셋, 넷...)',
                                'Campuran acak',
                                'Angka Romawi',
                            ],
                            'correct_answer' => ['Sino-Korean (일, 이, 삼, 사...)'],
                            'explanation' => 'Menit, uang, tanggal, dan nomor telepon menggunakan sistem Sino-Korean.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Sebutkan angka 3 dalam sistem Native Korean: ______ (tulis dalam romaji atau hangul).',
                            'choices' => null,
                            'correct_answer' => ['셋', 'set'],
                            'explanation' => '하나 (1), 둘 (2), 셋 (3).',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bagaimana cara menyebutkan jam 4 (4:00)?',
                            'choices' => ['네 시', '사 시', '셋 시', '삼 시'],
                            'correct_answer' => ['네 시'],
                            'explanation' => 'Jam menggunakan Native Korean. Angka 넷 berubah menjadi bentuk pemendekan "네" di depan counter "시" (네 시).',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Intermediate: Reasons (-아/어서 vs -(으)니까)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Master the nuanced rules for expressing cause and effect in Korean.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah kalimat perintah/ajakan yang tata bahasanya BENAR?',
                            'choices' => [
                                '날씨가 추우니까 따뜻하게 입으세요.',
                                '날씨가 추워서 따뜻하게 입으세요.',
                                '비가 와서 우산을 쓰세요.',
                                '시간이 없어서 빨리 갑시다.',
                            ],
                            'correct_answer' => ['날씨가 추우니까 따뜻하게 입으세요.'],
                            'explanation' => 'Akhiran -아/어서 TIDAK BISA diikuti kalimat perintah (-세요) atau ajakan (-ㅂ시다). Wajib gunakan -(으)니까.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Senang bertemu denganmu: 만나서 반갑______ (akhiri dengan bentuk haeyoche).',
                            'choices' => null,
                            'correct_answer' => ['습니다', '습니다.', '습니다!', '습니다'],
                            'explanation' => '만나서 반갑습니다 atau 만나서 반가워요.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Bentuk lampau (-았/었-) boleh digabungkan langsung di dalam klausa -아/어서 (contoh: 밥을 먹었어서 배불러요).',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['False'],
                            'explanation' => '-아/어서 tidak boleh ditempeli penanda lampau -았/었-. Kalimat yang benar: 밥을 먹어서 배불러요.',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Intermediate: Restaurant & Dining Out',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Test ordering phrases, counters for food, and restaurant etiquette.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata satuan (counter) untuk memesan "satu porsi" makanan adalah:',
                            'choices' => ['인분 (inbun)', '개 (gae)', '병 (byeong)', '잔 (jan)'],
                            'correct_answer' => ['인분 (inbun)'],
                            'explanation' => '1인분 (il-inbun) berarti 1 porsi makanan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk meminta tolong memberikan air putih: "물 좀 ______" (berikanlah tolong).',
                            'choices' => null,
                            'correct_answer' => ['주세요', 'juseyo'],
                            'explanation' => 'Ungkapan standar meminta sesuatu adalah [Kata Benda] + 주세요.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti kata "포장해 주세요" (pojanghae juseyo)?',
                            'choices' => [
                                'Tolong bungkus untuk dibawa pulang (take away)',
                                'Tolong panaskan makanan ini',
                                'Tolong beri saya sendok baru',
                                'Tolong batalkan pesanan saya',
                            ],
                            'correct_answer' => ['Tolong bungkus untuk dibawa pulang (take away)'],
                            'explanation' => '포장 (pojang) berarti pembungkusan / takeaway.',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Intermediate: Future & Intentions (-(으)ㄹ 거예요)',
                    'category' => 'Mixed',
                    'level' => 'Intermediate',
                    'description' => 'Test expressions of future plans, promises, and intentions in Korean.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Ubah kata kerja "가다" (pergi) menjadi bentuk masa depan (akan pergi):',
                            'choices' => ['갈 거예요', '갔어요', '가고 있어요', '가세요'],
                            'correct_answer' => ['갈 거예요'],
                            'explanation' => '가다 + -ㄹ 거예요 = 갈 거예요 (akan pergi).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Akhiran -(으)려고 하다 digunakan untuk menyatakan ______ (rencana/niat).',
                            'choices' => null,
                            'correct_answer' => ['niat', 'rencana', 'keinginan'],
                            'explanation' => '-(으)려고 하다 menyatakan niat atau rencana yang hendak dilakukan.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"내일 친구를 만날 거예요" berarti "Besok saya akan bertemu teman".',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => '내일 (besok) + 친구를 (teman) + 만날 거예요 (akan bertemu).',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Advanced: Honorific Infixes & Respect (-시-)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Master high-level honorific infixes and dedicated honorific vocabulary.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bentuk honorifik terhormat dari kata kerja "먹다" (makan) untuk orang yang dihormati adalah:',
                            'choices' => ['드시다 / 잡수시다', '먹으시다', '주시다', '계시다'],
                            'correct_answer' => ['드시다 / 잡수시다'],
                            'explanation' => '드시다 atau 잡수시다 adalah bentuk honorifik khusus pengganti 먹다.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Bentuk terhormat dari kata "나이" (usia) untuk orang tua adalah ______ (seongham/yeonse).',
                            'choices' => null,
                            'correct_answer' => ['연세', 'yeonse'],
                            'explanation' => '연세 (yeonse) adalah sebutan terhormat untuk usia kakek/nenek/orang tua.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Partikel subjek penghormatan pengganti "-이/가" untuk orang yang sangat dihormati adalah:',
                            'choices' => ['께서 (kkeseo)', '에게 (ege)', '한테 (hante)', '보다 (boda)'],
                            'correct_answer' => ['께서 (kkeseo)'],
                            'explanation' => '께서 adalah partikel subjek penghormatan (contoh: 할아버지께서).',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Advanced: Business Korean & Formal Reports',
                    'category' => 'Mixed',
                    'level' => 'Advanced',
                    'description' => 'Test formal corporate writing style (Hasipsio-che and Plain form).',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Dalam laporan resmi atau artikel tertulis, gaya bahasa apakah yang baku digunakan?',
                            'choices' => [
                                'Bentuk dasar tertulis / Haerache (-ㄴ/는다, -다)',
                                'Bentuk santai Banmal (-아/어)',
                                'Bentuk slang internet',
                                'Bentuk pertanyaan santai (-냐)',
                            ],
                            'correct_answer' => ['Bentuk dasar tertulis / Haerache (-ㄴ/는다, -다)'],
                            'explanation' => 'Gaya tulisan laporan, surat kabar, dan karya ilmiah Korea menggunakan bentuk netral -ㄴ/는다.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Frasa "검토해 주시기 바랍니다" berarti "Mohon berkenan untuk meninjau/memeriksa hal ini".',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Ini adalah frasa standar email bisnis di Korea.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Kata benda terhormat untuk menyebut "nama" klien/atasan adalah ______ (seongham).',
                            'choices' => null,
                            'correct_answer' => ['성함', 'seongham'],
                            'explanation' => '성함 (seongham) adalah bentuk honorifik dari 이름 (nama).',
                        ],
                    ],
                ],
                [
                    'title' => 'Korean Advanced: Proverbs & Cultural Wisdom (속담)',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Advanced',
                    'description' => 'Analyze traditional Korean proverbs and idiomatic wisdom.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti dari peribahasa "시작이 반이다" (Sijagi ban-ida)?',
                            'choices' => [
                                'Memulai adalah separuh perjalanan (langkah awal sangat menentukan keberhasilan)',
                                'Jangan pernah memulai hal yang sulit',
                                'Uang adalah segalanya',
                                'Makanan enak membuat hati senang',
                            ],
                            'correct_answer' => ['Memulai adalah separuh perjalanan (langkah awal sangat menentukan keberhasilan)'],
                            'explanation' => '시작 (awal) + 반 (setengah) -> mengambil langkah awal berarti telah menyelesaikan separuh kesulitan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Lengkapi peribahasa: "가는 말이 고와야 ______ 말이 곱다" (Jika perkataan yang diucapkan baik, perkataan yang datang membalas pun akan baik).',
                            'choices' => null,
                            'correct_answer' => ['오는', 'oneun'],
                            'explanation' => '가는 말 (kata yang pergi) vs 오는 말 (kata yang datang kembali).',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Peribahasa "발 없는 말이 천 리 간다" mengajarkan kita tentang:',
                            'choices' => [
                                'Hati-hati dalam berbicara karena perkataan atau gosip menyebar dengan sangat cepat',
                                'Kuda yang cepat bisa berlari jauh',
                                'Belajar berjalan sejak dini',
                                'Pentingnya menjaga kesehatan kaki',
                            ],
                            'correct_answer' => ['Hati-hati dalam berbicara karena perkataan atau gosip menyebar dengan sangat cepat'],
                            'explanation' => 'Perkataan (말) tanpa kaki bisa berjalan seribu mil, mengingatkan pentingnya menjaga ucapan.',
                        ],
                    ],
                ],
            ],

            // ==========================================
            // GERMAN (de) - 10 Quizzes
            // ==========================================
            'de' => [
                [
                    'title' => 'German Beginner: Basics, Numbers & Days',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your German numbers, days of the week, and basic phrases.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bagaimana cara mengucapkan angka 24 dalam bahasa Jerman?',
                            'choices' => ['vierundzwanzig', 'zwanzigvier', 'vierzehn', 'zweivierzig'],
                            'correct_answer' => ['vierundzwanzig'],
                            'explanation' => 'Satuan disebut sebelum puluhan: vier (4) + und (dan) + zwanzig (20) = vierundzwanzig.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Hari Sabtu dalam bahasa Jerman adalah ______ (Samstag/Sonntag).',
                            'choices' => null,
                            'correct_answer' => ['Samstag', 'Sonnabend'],
                            'explanation' => 'Samstag adalah hari Sabtu, sedangkan Sonntag adalah hari Minggu.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Semua kata benda dalam bahasa Jerman harus selalu diawali dengan huruf kapital.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Ini adalah aturan ortografi mutlak dalam bahasa Jerman.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Beginner: Genders & Nominative Articles',
                    'category' => 'Grammar Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your mastery of German definite articles (der, die, das).',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Pilihlah artikel definit yang benar untuk kata benda: ___ Tisch (meja), ___ Frau (wanita), ___ Kind (anak):',
                            'choices' => [
                                'der Tisch, die Frau, das Kind',
                                'das Tisch, der Frau, die Kind',
                                'die Tisch, das Frau, der Kind',
                                'der Tisch, das Frau, die Kind',
                            ],
                            'correct_answer' => ['der Tisch, die Frau, das Kind'],
                            'explanation' => 'Tisch = maskulin (der), Frau = feminin (die), Kind = netral (das).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Artikel jamak (plural) nominatif untuk semua kata benda di Jerman adalah ______ (der/die/das).',
                            'choices' => null,
                            'correct_answer' => ['die'],
                            'explanation' => 'Bentuk plural nominatif selalu menggunakan artikel "die".',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Artikel indefinit untuk kata benda netral tunggal (misal: sebuah buku / Buch) adalah:',
                            'choices' => ['ein', 'eine', 'einen', 'einem'],
                            'correct_answer' => ['ein'],
                            'explanation' => 'Maskulin & netral nominatif menggunakan "ein", sedangkan feminin menggunakan "eine".',
                        ],
                    ],
                ],
                [
                    'title' => 'German Beginner: Introductions & W-Fragen',
                    'category' => 'Mixed',
                    'level' => 'Beginner',
                    'description' => 'Practice question words (Wie, Wo, Woher, Was) and personal introductions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"______ kommen Sie?" - "Ich komme aus Indonesien."',
                            'choices' => ['Woher', 'Wo', 'Wohin', 'Wie'],
                            'correct_answer' => ['Woher'],
                            'explanation' => 'Woher menanyakan asal ("dari mana").',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Wie heißen ______? (Siapa nama Anda? - kata ganti formal).',
                            'choices' => null,
                            'correct_answer' => ['Sie'],
                            'explanation' => 'Sie (dengan S kapital) adalah kata ganti hormat untuk "Anda".',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Dalam kalimat tanya dengan kata tanya (W-Frage), kata kerja selalu berada pada posisi ke-2.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Posisi 1: W-Wort, Posisi 2: Konjugiertes Verb, Posisi 3: Subjekt.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Beginner: Family & Household Objects',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test vocabulary relating to family relationships and household furniture.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti kata "die Geschwister"?',
                            'choices' => ['Saudara kandung (kakak/adik)', 'Orang tua', 'Kakek-nenek', 'Tetangga'],
                            'correct_answer' => ['Saudara kandung (kakak/adik)'],
                            'explanation' => 'die Geschwister merujuk pada saudara kandung secara kolektif.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Ayah dan ibu secara kolektif disebut die ______ (orang tua).',
                            'choices' => null,
                            'correct_answer' => ['Eltern'],
                            'explanation' => 'die Eltern adalah orang tua.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Benda dapur "der Kühlschrank" berarti:',
                            'choices' => ['Kulkas / lemari es', 'Kompor', 'Mesin cuci', 'Piring'],
                            'correct_answer' => ['Kulkas / lemari es'],
                            'explanation' => 'Kühl (dingin) + Schrank (lemari) = kulkas.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Intermediate: Two-Way Prepositions (Wechselpräpositionen)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Master Accusative (movement) vs Dative (location) with 9 prepositions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"Ich gehe in ______ Park (der Park)" - Perpindahan gerak (Akkusativ):',
                            'choices' => ['den', 'dem', 'der', 'das'],
                            'correct_answer' => ['den'],
                            'explanation' => 'Pertanyaan "Wohin?" memicu Akkusativ maskulin: der -> den.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => '"Das Buch liegt auf ______ Tisch (der Tisch)" - Lokasi diam (Dativ): auf ______ Tisch.',
                            'choices' => null,
                            'correct_answer' => ['dem'],
                            'explanation' => 'Pertanyaan "Wo?" memicu Dativ maskulin: der -> dem.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Kata kerja "stellen" (meletakkan berdiri) selalu membutuhkan kasus Akkusativ karena merupakan aksi gerak.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'stellen, legen, setzen berpasangan dengan Akkusativ; stehen, liegen, sitzen berpasangan dengan Dativ.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Intermediate: Transportation & Navigating Cities',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Evaluate terms for public transit, platforms, and asking directions.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Jika Anda harus berpindah/ganti kereta di suatu stasiun, kata kerja yang digunakan adalah:',
                            'choices' => ['umsteigen', 'einsteigen', 'aussteigen', 'abfahren'],
                            'correct_answer' => ['umsteigen'],
                            'explanation' => 'umsteigen = transit/ganti kereta, einsteigen = naik kereta, aussteigen = turun kereta.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Kereta mengalami keterlambatan 10 menit: Der Zug hat 10 Minuten ______ (Verspätung/Pünktlichkeit).',
                            'choices' => null,
                            'correct_answer' => ['Verspätung', 'verspätung'],
                            'explanation' => 'die Verspätung adalah keterlambatan.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Tempat tunggu kereta di stasiun (peron) disebut:',
                            'choices' => ['der Bahnsteig / das Gleis', 'die Haltestelle', 'der Flughafen', 'die Ampel'],
                            'correct_answer' => ['der Bahnsteig / das Gleis'],
                            'explanation' => 'der Bahnsteig atau das Gleis adalah peron rel kereta.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Intermediate: Modal Verbs (Modalverben)',
                    'category' => 'Mixed',
                    'level' => 'Intermediate',
                    'description' => 'Check your conjugations and sentence bracket rules for German modal verbs.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah posisi kata kerja yang benar dalam kalimat bermodal verb?',
                            'choices' => [
                                'Er kann sehr gut Deutsch sprechen.',
                                'Er kann sprechen sehr gut Deutsch.',
                                'Er sprechen kann sehr gut Deutsch.',
                                'Er sehr gut Deutsch sprechen kann.',
                            ],
                            'correct_answer' => ['Er kann sehr gut Deutsch sprechen.'],
                            'explanation' => 'Satzklammer (kurung kalimat): Modal verb di posisi 2, Infinitiv di akhir kalimat.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Di sini dilarang merokok: Hier ______ man nicht rauchen (dürfen - konjugasikan untuk man).',
                            'choices' => null,
                            'correct_answer' => ['darf'],
                            'explanation' => 'Konjugasi untuk "man" (orang ke-3 tunggal) adalah "darf".',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"müssen" berarti keharusan (must), sedangkan "nicht müssen" berarti tidak wajib/tidak perlu (don\'t have to).',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'nicht müssen = tidak harus/tidak wajib (berbeda dengan nicht dürfen = dilarang).',
                        ],
                    ],
                ],
                [
                    'title' => 'German Advanced: Konjunktiv II & Passive Voice',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Test hypothetical mood forms (wäre, hätte, würde) and passive structures.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"Wenn ich mehr Zeit ______, ______ ich dich besuchen."',
                            'choices' => [
                                'hätte / würde',
                                'habe / werde',
                                'wäre / hätte',
                                'hatte / wurde',
                            ],
                            'correct_answer' => ['hätte / würde'],
                            'explanation' => 'Pengandaian tidak nyata: hätte (punya) dan würde besuchen (akan mengunjungi).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Ubah ke kalimat pasif sekarang: Das Auto ______ von dem Mechaniker repariert (werden).',
                            'choices' => null,
                            'correct_answer' => ['wird'],
                            'explanation' => 'Vorgangspassiv Präsens dibentuk dari: wird + Partizip II (repariert).',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Frasa permohonan paling sopan untuk memesan kopi adalah:',
                            'choices' => [
                                'Ich hätte gern einen Kaffee, bitte.',
                                'Ich will einen Kaffee sofort.',
                                'Gib mir Kaffee.',
                                'Ich habe einen Kaffee jetzt.',
                            ],
                            'correct_answer' => ['Ich hätte gern einen Kaffee, bitte.'],
                            'explanation' => '"Ich hätte gern..." adalah formula standar kesopanan Konjunktiv II.',
                        ],
                    ],
                ],
                [
                    'title' => 'German Advanced: Professional Business German',
                    'category' => 'Mixed',
                    'level' => 'Advanced',
                    'description' => 'Test formal corporate correspondence and formal letter salutations.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Salam pembuka surat formal resmi jika nama penerima belum diketahui adalah:',
                            'choices' => [
                                'Sehr geehrte Damen und Herren,',
                                'Hallo zusammen,',
                                'Liebe Freunde,',
                                'Guten Tag Leute,',
                            ],
                            'correct_answer' => ['Sehr geehrte Damen und Herren,'],
                            'explanation' => 'Sehr geehrte Damen und Herren adalah formula pembuka formal standar.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Salam penutup standar surat resmi bahasa Jerman adalah: "Mit ______ Grüßen".',
                            'choices' => null,
                            'correct_answer' => ['freundlichen'],
                            'explanation' => '"Mit freundlichen Grüßen" adalah penutup formal terpopuler.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Dalam email bisnis di Jerman, setelah salam pembuka dan tanda koma, baris berikutnya diawali dengan huruf kecil (kecuali kata benda).',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Contoh: "Sehr geehrte Frau Müller,\n ich bedanke mich für Ihre Nachricht...".',
                        ],
                    ],
                ],
                [
                    'title' => 'German Advanced: Relative Clauses with Prepositions',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Analyze complex relative clauses with prepositions and noun genders.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"Das ist der Kollege, mit ______ ich das Projekt leite (der Kollege -> Dativ):"',
                            'choices' => ['dem', 'den', 'der', 'des'],
                            'correct_answer' => ['dem'],
                            'explanation' => 'Preposisi "mit" selalu menuntut Dativ. Maskulin Dativ = dem.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Dalam anak kalimat (Nebensatz/Relativsatz), kata kerja yang terkonjugasi SELALU diletakkan di posisi paling ______ kalimat.',
                            'choices' => null,
                            'correct_answer' => ['akhir', 'belakang', 'ende'],
                            'explanation' => 'Verb-Letzt-Stellung adalah hukum sintaksis anak kalimat bahasa Jerman.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"Die Stadt, in ______ ich seit fünf Jahren lebe, ist wunderschön (die Stadt -> Dativ):"',
                            'choices' => ['der', 'die', 'den', 'dem'],
                            'correct_answer' => ['der'],
                            'explanation' => 'in + die Stadt (lokasi diam Dativ) -> in der.',
                        ],
                    ],
                ],
            ],

            // ==========================================
            // JAPANESE (ja) - 10 Quizzes
            // ==========================================
            'ja' => [
                [
                    'title' => 'Japanese Beginner: Basic Hiragana & Greetings',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your knowledge of the hiragana syllabary and everyday greetings.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah huruf Hiragana untuk bunyi "ka" dan "sa"?',
                            'choices' => ['か dan さ', 'き dan し', 'た dan な', 'ま dan ら'],
                            'correct_answer' => ['か dan さ'],
                            'explanation' => 'か adalah "ka", dan さ adalah "sa".',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Sapaan selamat pagi formal dalam bahasa Jepang adalah: おはよう______ (ohayou ...).',
                            'choices' => null,
                            'correct_answer' => ['ございます', 'gozaimasu'],
                            'explanation' => 'おはようございます (ohayou gozaimasu) adalah bentuk sopan selamat pagi.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'こんばんは (konbanwa) digunakan untuk menyapa orang di waktu malam hari.',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'こんばんは digunakan saat menyapa pada petang/malam hari.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Beginner: Core Particles (は, を, に, で)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test the correct application of case marking particles in Japanese sentences.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => '"わたし___ 本___ 読みます" (Saya membaca buku). Isilah partikel yang tepat secara berurutan:',
                            'choices' => ['は / を', 'を / は', 'に / で', 'で / を'],
                            'correct_answer' => ['は / を'],
                            'explanation' => 'は menandai topik (watashi wa), を menandai objek langsung yang dibaca (hon o).',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => '"レストラン___ ごはんを食べます" (Makan nasi DI restoran - tempat aksi terjadi): partikel yang digunakan adalah ______ (de/ni).',
                            'choices' => null,
                            'correct_answer' => ['で', 'de'],
                            'explanation' => 'Partikel で (de) menandai tempat terjadinya suatu aktivitas aktif.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Partikel yang digunakan untuk menandai waktu spesifik (misal: jam 7) adalah:',
                            'choices' => ['に (ni)', 'で (de)', 'を (o)', 'と (to)'],
                            'correct_answer' => ['に (ni)'],
                            'explanation' => '7時に (shichi-ji ni) menggunakan partikel に.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Beginner: Self-Introductions (自己紹介)',
                    'category' => 'Mixed',
                    'level' => 'Beginner',
                    'description' => 'Practice the essential phrases used during first meetings in Japan.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata pembuka standar saat pertama kali bertemu seseorang dalam jikoshoukai adalah:',
                            'choices' => ['初めまして (Hajimemashite)', 'さようなら (Sayounara)', 'ごちそうさまでした (Gochisousama)', 'いただきます (Itadakimasu)'],
                            'correct_answer' => ['初めまして (Hajimemashite)'],
                            'explanation' => '初めまして (Hajimemashite) berarti "senang pertama kali bertemu dengan Anda".',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Frasa penutup perkenalan diri adalah: "どうぞよろしくお願い______" (onegaishimasu).',
                            'choices' => null,
                            'correct_answer' => ['します', 'shimasu'],
                            'explanation' => 'どうぞよろしくお願いします (Douzo yoroshiku onegaishimasu).',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"インドネシア人です" berarti "Saya adalah orang Indonesia".',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Nama negara + 人 (jin) menyatakan kewarganegaraan.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Beginner: Katakana & Loanwords (外来語)',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Beginner',
                    'description' => 'Test your reading of Katakana loanwords borrowed from foreign languages.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata katakana "コーヒー" (kōhī) berarti:',
                            'choices' => ['Kopi', 'Kue', 'Teh', 'Cola'],
                            'correct_answer' => ['Kopi'],
                            'explanation' => 'コーヒー berasal dari kata serapan "coffee".',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Garis panjang mendatar "ー" pada katakana (contoh: ケーキ) berfungsi untuk memperpanjang bunyi ______ (vokal/konsonan).',
                            'choices' => null,
                            'correct_answer' => ['vokal', 'suara', 'bunyi'],
                            'explanation' => 'Chōonpu (ー) adalah tanda vokal panjang dalam katakana.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Manakah penulisan kata "Hotel" dalam Katakana?',
                            'choices' => ['ホテル', 'トイレ', 'テレビ', 'カメラ'],
                            'correct_answer' => ['ホテル'],
                            'explanation' => 'ホテル = Hotel, トイレ = Toilet, テレビ = TV, カメラ = Kamera.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Intermediate: Verb Te-Form (て形) & Requests',
                    'category' => 'Grammar Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Test your verb group conjugations into Te-form for polite requests.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Ubah kata kerja "待つ" (matsu - menunggu) ke dalam bentuk Te-form (〜てください):',
                            'choices' => ['待ってください (matte kudasai)', '待ちてください (machite kudasai)', '待んでください (mande kudasai)', '待いてください (maite kudasai)'],
                            'correct_answer' => ['待ってください (matte kudasai)'],
                            'explanation' => 'Kata kerja Golongan 1 berakhiran つ berubah menjadi って (促音便) -> 待って.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Bentuk Te-form dari kata kerja "食べる" (taberu - makan) adalah ______ (tabete).',
                            'choices' => null,
                            'correct_answer' => ['食べて', 'たべて', 'tabete'],
                            'explanation' => 'Golongan 2 (Ichidan) cukup mengganti る dengan て -> 食べて.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Pola "〜てもいいですか" digunakan untuk meminta izin melakukan sesuatu ("Bolehkah saya...?").',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Contoh: 写真を撮ってもいいですか (Bolehkah saya mengambil foto?).',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Intermediate: Shopping & Convenience Stores',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Intermediate',
                    'description' => 'Test practical phrases and counters used in Japanese convenience stores.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Jika kasir bertanya "お弁当温めますか？" (Obentou atatamemasu ka?), kasir bermaksud menanyakan:',
                            'choices' => [
                                'Apakah nasi bento-nya mau dihangatkan?',
                                'Apakah Anda mau membeli bento tambahan?',
                                'Berapa banyak bento yang Anda inginkan?',
                                'Apakah bento ini enak?',
                            ],
                            'correct_answer' => ['Apakah nasi bento-nya mau dihangatkan?'],
                            'explanation' => '温める (atatameru) berarti menghangatkan dengan microwave.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk menanyakan harga: "これ、______ですか" (Berapa harganya?).',
                            'choices' => null,
                            'correct_answer' => ['いくら', 'ikura'],
                            'explanation' => 'いくら (ikura) digunakan untuk menanyakan harga uang.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Kata penghitung (counter) untuk sepasang sumpit adalah:',
                            'choices' => ['一膳 (ichizen)', '一本 (ippon)', '一枚 (ichimai)', '一個 (ikko)'],
                            'correct_answer' => ['一膳 (ichizen)'],
                            'explanation' => 'Sumpit dihitung dengan counter 膳 (zen).',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Intermediate: Desires & Invitations (〜たい, 〜ませんか)',
                    'category' => 'Mixed',
                    'level' => 'Intermediate',
                    'description' => 'Test how to express personal desires and invite friends politely.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bagaimana cara mengajak teman secara sopan: "Maukah minum kopi bersama?"',
                            'choices' => [
                                'いっしょにコーヒーを飲みませんか。',
                                'いっしょにコーヒーを飲みたいです。',
                                'コーヒーを飲んでください。',
                                'コーヒーを飲みましたか。',
                            ],
                            'correct_answer' => ['いっしょにコーヒーを飲みませんか。'],
                            'explanation' => 'Bentuk 〜ませんか adalah pola standar ajakan sopan dalam bahasa Jepang.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk menyatakan "Saya ingin pergi ke Jepang": 日本へ行き______ (ikitai desu).',
                            'choices' => null,
                            'correct_answer' => ['たいです', 'たい', 'taidesu', 'tai'],
                            'explanation' => 'Masu-stem + たいです menyatakan keinginan diri sendiri.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => 'Pola 〜ましょうか digunakan untuk menawarkan bantuan (misal: "Bagaimana kalau saya bantu bawakan tasnya?").',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Contoh: 荷物を持ちましょうか (Bolehkah saya bantu bawakan barangnya?).',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Advanced: Keigo (Sonkeigo vs Kenjougo)',
                    'category' => 'Grammar Quiz',
                    'level' => 'Advanced',
                    'description' => 'Distinguish honorific language (尊敬語) from humble language (謙譲語).',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Bentuk merendahkan diri (Kenjougo / 謙譲語) dari kata kerja "行く" (pergi) atau "来る" (datang) adalah:',
                            'choices' => ['参る (mairu)', 'いらっしゃる (irassharu)', 'おっしゃる (ossharu)', 'なさる (nasaru)'],
                            'correct_answer' => ['参る (mairu)'],
                            'explanation' => '参る (mairu) adalah bentuk kenjougo (merendahkan diri sendiri), sedangkan いらっしゃる adalah sonkeigo.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Bentuk Sonkeigo (menghormati atasan/klien) dari kata kerja "言う" (berkata) adalah ______ (ossharu).',
                            'choices' => null,
                            'correct_answer' => ['おっしゃる', 'ossharu'],
                            'explanation' => 'おっしゃる adalah bentuk penghormatan tinggi untuk "berkata".',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Ketika berbicara dengan klien luar mengenai bos Anda sendiri (misal: Direktur Tanaka), Anda menyebutnya sebagai:',
                            'choices' => [
                                'Tanaka (tanpa gelar kehormatan sama sekali di depan pihak luar)',
                                'Tanaka-shachou-sama',
                                'Tanaka-san',
                                'Tanaka-sensei',
                            ],
                            'correct_answer' => ['Tanaka (tanpa gelar kehormatan sama sekali di depan pihak luar)'],
                            'explanation' => 'Konsep Uchi vs Soto: orang dalam perusahaan sendiri tidak diberi imbuhan kehormatan saat berbicara dengan pihak luar.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Advanced: Business Telephone Etiquette',
                    'category' => 'Mixed',
                    'level' => 'Advanced',
                    'description' => 'Evaluate formal business telephone conversations and polite set-phrases.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Salam pembuka mutlak saat mengangkat telepon bisnis di kantor Jepang adalah:',
                            'choices' => [
                                'お世話になっております。(Osewa ni natte orimasu)',
                                'もしもし、誰ですか。(Moshi moshi, dare desu ka)',
                                'こんにちは、元気ですか。(Konnichiwa, genki desu ka)',
                                'はい、何ですか。(Hai, nan desu ka)',
                            ],
                            'correct_answer' => ['お世話になっております。(Osewa ni natte orimasu)'],
                            'explanation' => 'Dalam etiket bisnis profesional Jepang, jangan gunakan "moshi moshi", melainkan "osewa ni natte orimasu".',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Untuk mengabarkan bahwa rekan kerja sedang tidak berada di mejanya: "あいにく席を______おります" (hazushite orimasu).',
                            'choices' => null,
                            'correct_answer' => ['外して', 'はずして', 'hazushite'],
                            'explanation' => '席を外しております (seki o hazushite orimasu) berarti sedang meninggalkan tempat duduk.',
                        ],
                        [
                            'question_type' => 'True/False',
                            'question' => '"少々お待ちください" (Shoushou omachi kudasai) berarti "Mohon tunggu sebentar".',
                            'choices' => ['True', 'False'],
                            'correct_answer' => ['True'],
                            'explanation' => 'Ini adalah ungkapan sopan meminta pihak lain menunggu sejenak.',
                        ],
                    ],
                ],
                [
                    'title' => 'Japanese Advanced: Yojijukugo (四字熟語) & Idioms',
                    'category' => 'Vocabulary Quiz',
                    'level' => 'Advanced',
                    'description' => 'Test understanding of profound four-character Kanji idioms.',
                    'questions' => [
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Apa arti dari peribahasa 4 Kanji "一期一会" (Ichigo Ichie)?',
                            'choices' => [
                                'Setiap pertemuan adalah kesempatan unik sekali seumur hidup yang patut dihargai',
                                'Satu hari belajar satu kata kanji baru',
                                'Pertemuan bisnis yang diadakan setahun sekali',
                                'Membeli satu stroberi mendapat satu buah gratis',
                            ],
                            'correct_answer' => ['Setiap pertemuan adalah kesempatan unik sekali seumur hidup yang patut dihargai'],
                            'explanation' => '一期一会 berakar dari upacara minum teh (Chado) yang mengajarkan menghargai setiap momen pertemuan.',
                        ],
                        [
                            'question_type' => 'Fill in the Blank',
                            'question' => 'Yojijukugo untuk menyatakan "setiap orang memiliki karakter dan keunikan yang berbeda-beda": 十人十______ (Jūnin Toiro).',
                            'choices' => null,
                            'correct_answer' => ['色', 'iro', 'イロ'],
                            'explanation' => '十人十色 (sepuluh orang sepuluh warna) berarti setiap individu memiliki kepribadian berbeda.',
                        ],
                        [
                            'question_type' => 'Multiple Choice',
                            'question' => 'Peribahasa "日進月歩" (Nisshin Geppo) biasa digunakan untuk menggambarkan:',
                            'choices' => [
                                'Kemajuan teknologi yang berkembang pesat dan tanpa henti setiap hari',
                                'Bulan dan matahari yang berganti posisi',
                                'Orang yang berjalan kaki di malam hari',
                                'Kekalahan yang terjadi berulang-ulang',
                            ],
                            'correct_answer' => ['Kemajuan teknologi yang berkembang pesat dan tanpa henti setiap hari'],
                            'explanation' => '日進月歩 berarti kemajuan pesat yang terus meningkat dari hari ke hari.',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($quizzes as $langCode => $items) {
            $language = Language::where('code', $langCode)->first();
            if (!$language) {
                continue;
            }

            foreach ($items as $item) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'language_id' => $language->id,
                        'title' => $item['title'],
                    ],
                    [
                        'created_by' => $adminId,
                        'category' => $item['category'],
                        'level' => $item['level'],
                        'description' => $item['description'] ?? null,
                        'is_published' => true,
                    ]
                );

                // Re-seed questions idempotently
                $quiz->questions()->delete();
                foreach ($item['questions'] as $q) {
                    $quiz->questions()->create([
                        'question_type' => $q['question_type'],
                        'question' => $q['question'],
                        'choices' => $q['choices'] ?? null,
                        'correct_answer' => $q['correct_answer'],
                        'explanation' => $q['explanation'] ?? null,
                        'point' => 10,
                    ]);
                }
            }
        }
    }
}
