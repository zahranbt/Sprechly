<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\LearningMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;

class LearningMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('is_admin', true)->first() ?? User::first();
        $adminId = $admin?->id;

        $materials = [
            // ==========================================
            // ENGLISH (en) - 10 Materials
            // ==========================================
            'en' => [
                [
                    'slug' => 'en-daily-greetings-introductions',
                    'title' => 'Sapaan Harian & Perkenalan Diri',
                    'category' => 'Conversation',
                    'level' => 'Beginner',
                    'content' => "Dalam bahasa Inggris, sapaan dibagi menjadi formal dan informal. Untuk situasi formal atau profesional, gunakan 'Good morning', 'Good afternoon', atau 'Good evening'. Untuk situasi santai bersama teman, gunakan 'Hello', 'Hi', atau 'What's up?'. Saat memperkenalkan diri, gunakan pola: 'My name is [Nama]' atau 'I'm [Nama]', diikuti dengan asal atau profesi.",
                    'sample_sentence' => 'Hello! My name is Sarah, and I am a software engineer from Jakarta.',
                    'translation' => 'Halo! Nama saya Sarah, dan saya seorang insinyur perangkat lunak dari Jakarta.',
                ],
                [
                    'slug' => 'en-simple-present-routines',
                    'title' => 'Simple Present Tense & Rutinitas Harian',
                    'category' => 'Grammar',
                    'level' => 'Beginner',
                    'content' => "Simple Present Tense digunakan untuk menyatakan kebiasaan (habits), fakta umum (general facts), dan rutinitas harian. Pola kalimat positif: Subject + Verb 1 (+ s/es untuk He/She/It) + Object. Contoh: 'She works from home.' Pola negatif: Subject + do/does not + Verb 1. Pola tanya: Do/Does + Subject + Verb 1?",
                    'sample_sentence' => 'He drinks a cup of black coffee every morning before work.',
                    'translation' => 'Dia meminum secangkir kopi hitam setiap pagi sebelum bekerja.',
                ],
                [
                    'slug' => 'en-ordering-food-restaurant',
                    'title' => 'Memesan Makanan & Minuman di Restoran',
                    'category' => 'Vocabulary',
                    'level' => 'Beginner',
                    'content' => "Ketika memesan makanan di restoran, gunakan ungkapan sopan seperti 'I would like to have...' atau 'Could I get...'. Jangan menggunakan 'I want' karena terdengar kurang sopan. Untuk meminta tagihan di akhir makan, ucapkan 'Could we have the bill, please?' atau 'Check, please!'.",
                    'sample_sentence' => 'Could I please have the grilled salmon with a glass of iced tea?',
                    'translation' => 'Bisakah saya memesan salmon panggang dengan segelas es teh?',
                ],
                [
                    'slug' => 'en-silent-letters-pronunciation',
                    'title' => 'Menguasai Silent Letters dalam Bahasa Inggris',
                    'category' => 'Pronunciation',
                    'level' => 'Beginner',
                    'content' => "Bahasa Inggris memiliki banyak huruf yang tidak dibaca (silent letters). Misalnya: Silent 'k' pada 'knee', 'knife', 'know'; Silent 'w' pada 'write', 'wrong', 'wrist'; Silent 'b' pada 'climb', 'comb', 'doubt'; dan Silent 'l' pada 'walk', 'talk', 'half'. Mengetahui pola ini akan membuat aksen dan pengucapanmu jauh lebih alami.",
                    'sample_sentence' => 'I doubt he knows how to climb that steep hill.',
                    'translation' => 'Saya ragu dia tahu cara memanjat bukit terjal itu.',
                ],
                [
                    'slug' => 'en-past-continuous-vs-simple-past',
                    'title' => 'Past Continuous vs Simple Past',
                    'category' => 'Grammar',
                    'level' => 'Intermediate',
                    'content' => "Kombinasi Past Continuous (was/were + V-ing) dan Simple Past (V2) digunakan ketika suatu aksi yang sedang berlangsung di masa lalu diinterupsi oleh kejadian lain. Kata penghubung 'while' biasanya diikuti Past Continuous, sedangkan 'when' biasanya diikuti Simple Past.",
                    'sample_sentence' => 'While I was studying in the library, the fire alarm suddenly rang.',
                    'translation' => 'Ketika saya sedang belajar di perpustakaan, alarm kebakaran tiba-tiba berbunyi.',
                ],
                [
                    'slug' => 'en-essential-phrasal-verbs',
                    'title' => 'Phrasal Verbs Penting dalam Komunikasi Sehari-hari',
                    'category' => 'Vocabulary',
                    'level' => 'Intermediate',
                    'content' => "Phrasal verbs adalah gabungan kata kerja dan preposisi yang membentuk arti baru. Contoh penting: 'give up' (menyerah), 'look forward to' (menantikan dengan antusias), 'put off' (menunda), 'run into' (bertemu secara tak sengaja), dan 'figure out' (memecahkan/memahami masalah).",
                    'sample_sentence' => 'We had to put off the team meeting until next Monday morning.',
                    'translation' => 'Kami harus menunda rapat tim sampai hari Senin pagi depan.',
                ],
                [
                    'slug' => 'en-digital-wellbeing-reading',
                    'title' => 'Pentingnya Digital Well-being',
                    'category' => 'Reading',
                    'level' => 'Intermediate',
                    'content' => "In an increasingly connected world, digital well-being has become a vital priority for mental health. Constant notifications, infinite scrolling on social media, and blurred boundaries between remote work and leisure often lead to burnout. Taking intentional screen-free breaks and establishing digital curfews can restore cognitive focus and emotional balance.",
                    'sample_sentence' => 'Setting strict boundaries on screen time helps individuals maintain cognitive sharpness.',
                    'translation' => 'Menetapkan batasan tegas pada waktu layar membantu individu mempertahankan ketajaman kognitif.',
                ],
                [
                    'slug' => 'en-advanced-conditionals',
                    'title' => 'Menguasai Complex & Mixed Conditionals',
                    'category' => 'Grammar',
                    'level' => 'Advanced',
                    'content' => "Mixed conditionals menggabungkan masa lalu dan masa kini. Tipe umum: Jika kondisi masa lalu berbeda, akibatnya dirasakan sekarang (If + Past Perfect, would + Verb 1). Contoh: 'If I had taken that job offer, I would be living in London now.' Sebaliknya, kondisi permanen masa kini mempengaruhi kejadian masa lalu: 'If she were more confident, she would have applied.'",
                    'sample_sentence' => 'If they had invested earlier, the company would be thriving today.',
                    'translation' => 'Jika mereka berinvestasi lebih awal, perusahaan itu akan berkembang pesat saat ini.',
                ],
                [
                    'slug' => 'en-business-negotiation-etiquette',
                    'title' => 'Negosiasi Bisnis & Bahasa Diplomatik',
                    'category' => 'Conversation',
                    'level' => 'Advanced',
                    'content' => "Dalam negosiasi bisnis tingkat tinggi, hindari penolakan langsung (direct blunt refusal). Gunakan softening phrases seperti: 'I see your point, however...', 'We might need to explore alternative terms regarding...', 'With all due respect, our budget constraints preclude us from...', atau 'Could we consider a phased rollout instead?'.",
                    'sample_sentence' => 'While we appreciate your proposal, our current budgetary framework necessitates a compromise on pricing.',
                    'translation' => 'Meskipun kami mengapresiasi proposal Anda, kerangka anggaran kami saat ini mengharuskan adanya kompromi terkait harga.',
                ],
                [
                    'slug' => 'en-academic-writing-nuances',
                    'title' => 'Nuansa dalam Academic Writing & Hedging',
                    'category' => 'Reading',
                    'level' => 'Advanced',
                    'content' => "Hedging adalah teknik penulisan akademik untuk menyatakan klaim dengan tingkat kepastian yang proporsional tanpa terdengar terlalu mutlak. Alih-alih menulis 'This proves that X causes Y', gunakan 'The empirical findings strongly suggest that X correlates with Y'. Kata kerja modal (may, might, could) dan adverbia (predominantly, plausible) sangat krusial.",
                    'sample_sentence' => 'The empirical evidence indicates a plausible correlation between regular physical exercise and neuroplasticity.',
                    'translation' => 'Bukti empiris menunjukkan korelasi yang masuk akal antara olahraga teratur dan neuroplastisitas.',
                ],
            ],

            // ==========================================
            // MANDARIN (zh) - 10 Materials
            // ==========================================
            'zh' => [
                [
                    'slug' => 'zh-pinyin-and-four-tones',
                    'title' => 'Dasar Pinyin & 4 Nada Mandarin',
                    'category' => 'Pronunciation',
                    'level' => 'Beginner',
                    'content' => "Bahasa Mandarin adalah bahasa tonal. Perbedaan nada akan mengubah arti kata sepenuhnya. 4 nada utama: Nada 1 (datar tinggi: ā), Nada 2 (naik seperti bertanya: á), Nada 3 (turun lalu naik: ǎ), dan Nada 4 (turun tegas menghentak: à). Contoh klasik kata 'ma': 妈 (mā - ibu), 麻 (má - rami), 马 (mǎ - kuda), 骂 (mà - memarahi).",
                    'sample_sentence' => '妈妈骑马，马慢，妈妈骂马。 (Māma qí mǎ, mǎ màn, māma mà mǎ.)',
                    'translation' => 'Ibu menunggang kuda, kudanya lambat, ibu memarahi kuda.',
                ],
                [
                    'slug' => 'zh-numbers-days-time',
                    'title' => 'Angka, Hari, dan Waktu Mandarin (数字与日期)',
                    'category' => 'Vocabulary',
                    'level' => 'Beginner',
                    'content' => "Angka dasar 1-10: 一 (yī), 二 (èr), 三 (sān), 四 (sì), 五 (wǔ), 六 (liù), 七 (qī), 八 (bā), 九 (jiǔ), 十 (shí). Untuk hari dalam seminggu, cukup tambahkan angka setelah kata 星期 (xīngqī): 星期一 (Senin) hingga 星期六 (Sabtu). Khusus hari Minggu disebut 星期日 (xīngqīrì) atau 星期天 (xīngqītiān).",
                    'sample_sentence' => '今天是星期五，明天是星期六。 (Jīntiān shì xīngqīwǔ, míngtiān shì xīngqīliù.)',
                    'translation' => 'Hari ini adalah hari Jumat, besok adalah hari Sabtu.',
                ],
                [
                    'slug' => 'zh-asking-directions',
                    'title' => 'Menanyakan Arah Jalan dalam Bahasa Mandarin (问路)',
                    'category' => 'Conversation',
                    'level' => 'Beginner',
                    'content' => "Saat tersesat di China atau Taiwan, awali dengan '请问' (qǐngwèn - numpang tanya). Kosakata navigasi penting: 哪里 (nǎlǐ - di mana), 在 (zài - berada di), 左转 (zuǒ zhuǎn - belok kiri), 右转 (yòu zhuǎn - belok kanan), 一直走 (yīzhí zǒu - jalan lurus), dan 地铁站 (dìtiě zhàn - stasiun MRT).",
                    'sample_sentence' => '请问，最近的地铁站在哪里？ (Qǐngwèn, zuìjìn de dìtiě zhàn zài nǎlǐ?)',
                    'translation' => 'Numpang tanya, stasiun MRT terdekat ada di mana?',
                ],
                [
                    'slug' => 'zh-basic-sentence-structure',
                    'title' => 'Struktur Kalimat Dasar dengan 是 (shì) & 有 (yǒu)',
                    'category' => 'Grammar',
                    'level' => 'Beginner',
                    'content' => "Struktur dasar kalimat Mandarin adalah Subjek + Predikat + Objek. Kata 是 (shì) berfungsi menghubungkan dua kata benda (seperti 'to be'). Kata 有 (yǒu) berarti 'mempunyai' atau 'ada'. Untuk menegasikan 是 gunakan 不是 (bú shì), sedangkan untuk menegasikan 有 WAJIB gunakan 没有 (méiyǒu), bukan 不有.",
                    'sample_sentence' => '我不是老师，我有一本中文书。 (Wǒ bú shì lǎoshī, wǒ yǒu yī běn zhōngwén shū.)',
                    'translation' => 'Saya bukan guru, saya punya sebuah buku bahasa Mandarin.',
                ],
                [
                    'slug' => 'zh-chinese-measure-words',
                    'title' => 'Measure Words & Kata Penggolong Mandarin (量词)',
                    'category' => 'Grammar',
                    'level' => 'Intermediate',
                    'content' => "Dalam bahasa Mandarin, kata benda harus didahului kata penggolong (measure word). Pola: Angka + Measure Word + Noun. Contoh: 个 (gè - umum/orang: 一个人), 本 (běn - buku: 两本书), 张 (zhāng - benda datar/kertas/meja: 一张桌子), 条 (tiáo - benda panjang/celana/ikan: 一条鱼), 只 (zhī - hewan kecil: 一只猫).",
                    'sample_sentence' => '我想买三本书和两张电影票。 (Wǒ xiǎng mǎi sān běn shū hé liǎng zhāng diànyǐng piào.)',
                    'translation' => 'Saya ingin membeli 3 buah buku dan 2 lembar tiket bioskop.',
                ],
                [
                    'slug' => 'zh-shopping-and-bargaining',
                    'title' => 'Berbelanja & Tawar-Menawar di Pasar Mandarin (购物与砍价)',
                    'category' => 'Vocabulary',
                    'level' => 'Intermediate',
                    'content' => "Ketika berbelanja, tanyakan harga dengan '这个多少钱？' (Zhège duōshao qián?). Jika terlalu mahal, katakan '太贵了，便宜一点吧！' (Tài guì le, piányi yìdiǎn ba!). Untuk menanyakan diskon, gunakan istilah 打折 (dǎzhé), misalnya 打八折 (diskon 20%, artinya bayar 80% dari harga asli).",
                    'sample_sentence' => '老板，太贵了，能不能算便宜一点？ (Lǎobǎn, tài guì le, néng bu néng suàn piányi yìdiǎn?)',
                    'translation' => 'Bos, terlalu mahal, bisakah hitung sedikit lebih murah?',
                ],
                [
                    'slug' => 'zh-traditional-festivals-reading',
                    'title' => 'Festival Tradisional & Adat Istiadat Tiongkok (中国传统节日)',
                    'category' => 'Reading',
                    'level' => 'Intermediate',
                    'content' => "中国最重要的传统节日是春节（过年）。在那一天，全家人会聚在一起吃年夜饭、吃饺子，长辈会给晚辈发红包。此外，还有八月十五的中秋节，大家会一边赏月一边吃月饼，象征家庭团圆和美满。",
                    'sample_sentence' => '中秋节时，家人团聚在一起赏月和吃美味的月饼。 (Zhōngqiūjié shí, jiārén tuánjù zài yīqǐ shǎng yuè hé chī měiwèi de yuèbǐng.)',
                    'translation' => 'Saat Festival Kue Bulan, keluarga berkumpul bersama untuk menikmati bulan purnama dan makan kue bulan yang lezat.',
                ],
                [
                    'slug' => 'zh-ba-and-bei-sentences',
                    'title' => 'Menguasai Pola Kalimat 把 (bǎ) & 被 (bèi)',
                    'category' => 'Grammar',
                    'level' => 'Advanced',
                    'content' => "Kalimat 把 (bǎ) digunakan saat subjek melakukan tindakan yang merubah posisi atau keadaan objek. Pola: Subjek + 把 + Objek + Kata Kerja + Hasil/Pelengkap. Contoh: '请把门关上' (Tolong tutup pintunya). Kalimat 被 (bèi) adalah bentuk pasif: Objek + 被 + (Pelaku) + Kata Kerja + Hasil. Contoh: '蛋糕被弟弟吃了' (Kue dimakan oleh adik).",
                    'sample_sentence' => '他把昨天的报告全部整理好了。 (Tā bǎ zuótiān de bàogào quánbù zhěnglǐ hǎo le.)',
                    'translation' => 'Dia telah merapikan seluruh laporan kemarin dengan baik.',
                ],
                [
                    'slug' => 'zh-business-meetings-protocol',
                    'title' => 'Komunikasi Formal di Tempat Kerja & Protokol Rapat',
                    'category' => 'Conversation',
                    'level' => 'Advanced',
                    'content' => "Dalam pertemuan bisnis profesional di Tiongkok, gunakan bahasa yang sangat santun dan diplomatis. Gunakan '贵公司' (guì gōngsī - perusahaan Anda yang terhormat), '合作愉快' (hézuò yúkuài - senang bekerja sama), '请多指教' (qǐng duō zhǐjiào - mohon bimbingannya), dan '达成共识' (dáchéng gòngshí - mencapai kesepakatan bersama).",
                    'sample_sentence' => '我们非常期待与贵公司在新能源领域展开深度合作。 (Wǒmen fēicháng qīdài yǔ guì gōngsī zài xīn néngyuán lǐngyù zhǎnkāi shēndù hézuò.)',
                    'translation' => 'Kami sangat menantikan kerja sama mendalam dengan perusahaan Anda di bidang energi terbarukan.',
                ],
                [
                    'slug' => 'zh-idioms-chengyu-in-depth',
                    'title' => 'Memahami Idiom 4 Karakter (成语 Chéngyǔ)',
                    'category' => 'Reading',
                    'level' => 'Advanced',
                    'content' => "Chéngyǔ (成语) adalah peribahasa 4 karakter yang berakar dari sejarah kuno Tiongkok. Contoh: 一石二鸟 (yī shí èr niǎo - satu lemparan batu mendapat dua burung / sekali dayung dua pulau terlampaui), 半途而废 (bàn tú ér fèi - menyerah di tengah jalan), 入乡随俗 (rù xiāng suí sú - di mana bumi dipijak di situ langit dijunjung).",
                    'sample_sentence' => '学语言必须持之以恒，千万不能半途而废。 (Xué yǔyán bìxū chí zhī yǐ héng, qiānwàn bù néng bàn tú ér fèi.)',
                    'translation' => 'Belajar bahasa harus konsisten dan tekun, sama sekali tidak boleh menyerah di tengah jalan.',
                ],
            ],

            // ==========================================
            // KOREAN (ko) - 10 Materials
            // ==========================================
            'ko' => [
                [
                    'slug' => 'ko-hangul-and-batchim-rules',
                    'title' => 'Pelafalan Alfabet Hangul & Batchim (받침)',
                    'category' => 'Pronunciation',
                    'level' => 'Beginner',
                    'content' => "Hangul terdiri dari 14 konsonan dasar dan 10 vokal dasar. Konsonan di akhir suku kata disebut 'Batchim' (받침). Batchim mengubah bunyi pengucapan: misalnya ㄷ, ㅅ, ㅈ, ㅊ, ㅎ saat menjadi batchim semuanya dibaca seperti bunyi [t]. Jika suku kata berikutnya diawali vokal (ㅇ), bunyi batchim akan berpindah (yeon-eum / liaison).",
                    'sample_sentence' => '한국어 공부는 정말 재미있어요. (Hangugeo gongbuneun jeongmal jaemiisseoyo.)',
                    'translation' => 'Belajar bahasa Korea sungguh sangat menyenangkan.',
                ],
                [
                    'slug' => 'ko-everyday-words-family',
                    'title' => 'Kosakata Sehari-hari & Anggota Keluarga (가족과 일상)',
                    'category' => 'Vocabulary',
                    'level' => 'Beginner',
                    'content' => "Sebutan keluarga dalam bahasa Korea bergantung pada gender penutur. Pria memanggil kakak laki-laki '형' (hyeong) dan kakak perempuan '누나' (nuna). Wanita memanggil kakak laki-laki '오빠' (oppa) dan kakak perempuan '언니' (eonni). Ayah adalah '아버지/아빠' dan ibu adalah '어머니/엄마'.",
                    'sample_sentence' => '우리 가족은 모두 서울에 살고 있습니다. (Uri gajogeun modu Seoure salgo itseumnida.)',
                    'translation' => 'Keluarga kami semuanya tinggal di Seoul.',
                ],
                [
                    'slug' => 'ko-polite-greetings-honorifics',
                    'title' => 'Sapaan Sopan & Tingkat Kesopanan (존댓말)',
                    'category' => 'Conversation',
                    'level' => 'Beginner',
                    'content' => "Bahasa Korea memiliki tingkat kesopanan yang tegas: Banmal (반말 - informal/akrab), Haeyoche (해요체 - sopan santun sehari-hari), dan Hasipsiotche (하십시오체 - formal resmi). Gunakan '안녕하세요' (halo) dan '감사합니다/고맙습니다' (terima kasih) untuk orang yang baru dikenal atau lebih tua.",
                    'sample_sentence' => '처음 뵙겠습니다. 만나서 반갑습니다! (Cheoeum boepgetseumnida. Mannaseo bangapsumnida!)',
                    'translation' => 'Senang pertama kali bertemu dengan Anda. Senang berkenalan dengan Anda!',
                ],
                [
                    'slug' => 'ko-particles-eun-neun-i-ga',
                    'title' => 'Partikel Subjek & Topik (-은/는 vs -이/가)',
                    'category' => 'Grammar',
                    'level' => 'Beginner',
                    'content' => "Partikel topik (-은/는) digunakan untuk mengenalkan topik utama, memberikan kontras, atau menyatakan fakta umum. Partikel subjek (-이/가) digunakan untuk menekankan subjek spesifik yang melakukan tindakan atau menjawab pertanyaan 'siapa/apa'.",
                    'sample_sentence' => '저는 인도네시아 사람입니다. 날씨가 아주 좋아요. (Jeoneun indonesia saramimnida. Nalssiga aju joayo.)',
                    'translation' => 'Saya adalah orang Indonesia. Cuacanya sangat bagus.',
                ],
                [
                    'slug' => 'ko-cause-effect-conjunctions',
                    'title' => 'Menyatakan Sebab & Akibat (-아/어서 vs -(으)니까)',
                    'category' => 'Grammar',
                    'level' => 'Intermediate',
                    'content' => "Kedua tata bahasa ini menyatakan alasan ('karena'). Perbedaannya: -아/어서 menyatakan alasan netral/alami dan TIDAK BISA diikuti kalimat perintah (-세요) atau ajakan (-자/-(으)ㅂ시다). Sebaliknya, -(으)니까 menyatakan alasan subjektif dan BISA diikuti kalimat perintah atau ajakan.",
                    'sample_sentence' => '비가 오니까 우산을 꼭 챙겨가세요. (Biga onikka usaneul kkok chaenggyeogaseyo.)',
                    'translation' => 'Karena sedang hujan, bawalah payung bersamamu.',
                ],
                [
                    'slug' => 'ko-dining-out-restaurant-phrases',
                    'title' => 'Makan di Luar & Etika Restoran Korea (식당과 음식)',
                    'category' => 'Vocabulary',
                    'level' => 'Intermediate',
                    'content' => "Di restoran Korea, panggil pelayan dengan menekan tombol meja atau mengucapkan '여기요/저기요!' (Permisi!). Untuk meminta air minum gratis, katakan '물 좀 주세요'. Untuk menanyakan tingkat kepedasan, tanyakan '이거 많이 매워요?' (Apakah ini sangat pedas?).",
                    'sample_sentence' => '사장님, 여기 비빔밥 하나하고 불고기 일인분 주세요. (Sajangnim, yeogi bibimbap hanahago bulgogi il-inbun juseyo.)',
                    'translation' => 'Pak/Bu pemilik, tolong beri satu bibimbap dan satu porsi bulgogi di sini.',
                ],
                [
                    'slug' => 'ko-modern-culture-insights-reading',
                    'title' => 'Kebudayaan Korea Modern & Fenomena Hallyu',
                    'category' => 'Reading',
                    'level' => 'Intermediate',
                    'content' => "한국의 대중문화는 '한류'라는 이름으로 전 세계적인 인기를 얻고 있습니다. K-pop과 K-drama뿐만 아니라 한국의 독특한 배달 문화와 카페 문화도 큰 주목을 받고 있습니다. 특히 주말마다 한강 공원에서 라면을 끓여 먹는 것은 한국 젊은이들의 대표적인 여가 생활입니다.",
                    'sample_sentence' => '한국의 다채로운 대중문화는 세계 곳곳에서 큰 사랑을 받고 있습니다. (Hangugui dachae-roun daejungmunhwaneun segye gotgoseoseo keun sarangeul batgo itseumnida.)',
                    'translation' => 'Kebudayaan populer Korea yang beragam menerima cinta besar di berbagai penjuru dunia.',
                ],
                [
                    'slug' => 'ko-advanced-expressive-endings',
                    'title' => 'Akhiran Ekspresi Bernuansa (-거든(요), -(으)ㄹ 뿐이다)',
                    'category' => 'Grammar',
                    'level' => 'Advanced',
                    'content' => "Akhiran -거든(요) digunakan untuk memberikan informasi latar belakang atau alasan yang belum diketahui oleh lawan bicara ('soalnya...', 'karena kan...'). Pola -(으)ㄹ 뿐이다 berarti 'hanya sekadar / cuma': contoh '저는 제 할 일을 했을 뿐입니다' (Saya hanya melakukan apa yang harus saya lakukan).",
                    'sample_sentence' => '지금은 바쁘거든요, 잠시 후에 다시 연락해 주시겠어요? (Jigeumeun bappeogeodeunyo, jamsi hue dasi yeollakhae jusigesseoyo?)',
                    'translation' => 'Soalnya saya sedang sibuk sekarang, bisakah Anda menghubungi saya kembali sebentar lagi?',
                ],
                [
                    'slug' => 'ko-business-honorific-mastery',
                    'title' => 'Bahasa Korea Bisnis & Sisipan Honorifik (격식체와 높임말)',
                    'category' => 'Conversation',
                    'level' => 'Advanced',
                    'content' => "Dalam dunia korporat Korea, penggunaan sisipan penghormatan -(으)시- dan kata khusus sangat penting. Gunakan '말씀하시다' (berbicara), '진지/식사' (makanan), '성함' (nama terhormat), '연세' (usia terhormat). Untuk email bisnis, awali dengan '안녕하십니까, [Perusahaan]의 [Nama/Jabatan]입니다'.",
                    'sample_sentence' => '이사님께서 회의 자료를 이미 검토하셨습니다. (Isanimkkeseo hoe-ui jaryoreul imi geomtohasyeotseumnida.)',
                    'translation' => 'Bapak Direktur sudah meninjau dokumen rapat tersebut.',
                ],
                [
                    'slug' => 'ko-proverbs-sokdam-wisdom',
                    'title' => 'Peribahasa Korea (속담) & Ungkapan Idiomatis',
                    'category' => 'Reading',
                    'level' => 'Advanced',
                    'content' => "Sokdam (속담) mencerminkan nilai filosofis masyarakat Korea. Contoh: '가는 말이 고와야 오는 말이 곱다' (Jika perkataan yang kita sampaikan baik, balasan yang datang pun akan baik). '시작이 반이다' (Memulai adalah separuh perjalanan). '발 없는 말이 천 리 간다' (Perkataan tanpa kaki bisa tersebar hingga ribuan mil / gosip cepat tersebar).",
                    'sample_sentence' => '시작이 반이라는 말처럼, 용기를 내어 첫걸음을 내딛는 것이 중요합니다. (Sijagi ban-iraneun malcheoreom, yong-gireul naeeo cheotgeoreumeul naeditneun geosi jung-yohamnida.)',
                    'translation' => 'Seperti peribahasa bahwa memulai adalah separuh perjalanan, memberanikan diri mengambil langkah pertama adalah hal yang penting.',
                ],
            ],

            // ==========================================
            // GERMAN (de) - 10 Materials
            // ==========================================
            'de' => [
                [
                    'slug' => 'de-alphabet-umlauts-pronunciation',
                    'title' => 'Alfabet Jerman, Umlaut (ä, ö, ü) & Eszett (ß)',
                    'category' => 'Pronunciation',
                    'level' => 'Beginner',
                    'content' => "Bahasa Jerman memiliki 3 vokal dengan Umlaut: ä (dibaca seperti 'e' terbuka), ö (bibir membulat 'o' sambil membunyikan 'e'), dan ü (bibir membulat 'u' sambil membunyikan 'i'). Huruf ß (Eszett / Scharfes S) berbunyi 'ss' tajam dan tidak pernah diletakkan di awal kata.",
                    'sample_sentence' => 'Schöne Grüße aus München und Köln! (Schöne Grüße aus München und Köln!)',
                    'translation' => 'Salam manis dari Munich dan Cologne!',
                ],
                [
                    'slug' => 'de-numbers-calendar-basics',
                    'title' => 'Angka, Hari, dan Kalender Bahasa Jerman (Zahlen & Zeit)',
                    'category' => 'Vocabulary',
                    'level' => 'Beginner',
                    'content' => "Perhatikan susunan angka puluhan di Jerman: satuan disebutkan SEBELUM puluhan! 21 adalah 'einundzwanzig' (satu dan dua puluh), 35 adalah 'fünfunddreißig'. Nama hari: Montag (Senin), Dienstag (Selasa), Mittwoch (Rabu), Donnerstag (Kamis), Freitag (Jumat), Samstag (Sabtu), Sonntag (Minggu).",
                    'sample_sentence' => 'Am Montag habe ich um einundzwanzig Uhr einen Termin.',
                    'translation' => 'Pada hari Senin saya ada janji pada pukul 21:00.',
                ],
                [
                    'slug' => 'de-introductions-w-fragen',
                    'title' => 'Perkenalan Diri & Kata Tanya (W-Fragen)',
                    'category' => 'Conversation',
                    'level' => 'Beginner',
                    'content' => "Untuk bertanya informasi dasar, gunakan W-Fragen: Wie (bagaimana: Wie heißen Sie?), Wo (di mana: Wo wohnen Sie?), Woher (dari mana: Woher kommen Sie?), Was (apa: Was machen Sie beruflich?). Dalam kalimat tanya dengan kata tanya, kata kerja selalu menempati posisi ke-2 (Verb-Zweit-Stellung).",
                    'sample_sentence' => 'Guten Tag! Ich heiße Thomas und ich komme aus Deutschland.',
                    'translation' => 'Selamat siang! Nama saya Thomas dan saya berasal dari Jerman.',
                ],
                [
                    'slug' => 'de-genders-and-articles',
                    'title' => 'Gender Kata Benda & Artikel Jerman (der, die, das)',
                    'category' => 'Grammar',
                    'level' => 'Beginner',
                    'content' => "Setiap kata benda dalam bahasa Jerman memiliki gender gramatikal: maskulin (der), feminin (die), atau netral (das). Huruf pertama SEMUA kata benda WAJIB ditulis dengan huruf kapital! Bentuk jamak (plural) untuk nominatif selalu menggunakan artikel 'die'.",
                    'sample_sentence' => 'Der Tisch ist aus Holz, die Lampe ist neu und das Buch ist interessant.',
                    'translation' => 'Meja itu terbuat dari kayu, lampu itu baru dan buku itu menarik.',
                ],
                [
                    'slug' => 'de-two-way-prepositions-cases',
                    'title' => 'Akkusativ vs Dativ: Preposisi Bolak-Balik (Wechselpräpositionen)',
                    'category' => 'Grammar',
                    'level' => 'Intermediate',
                    'content' => "9 preposisi bolak-balik (an, auf, hinter, in, neben, über, unter, vor, zwischen) menggunakan AKUSATIF jika ada perpindahan/arah (Wohin? - Ke mana?) dan menggunakan DATIF jika menunjukkan lokasi diam/posisi tetap (Wo? - Di mana?). Contoh: 'Ich stelle das Glas auf den Tisch (Akk)' vs 'Das Glas steht auf dem Tisch (Dat)'.",
                    'sample_sentence' => 'Ich lege das Buch auf den Tisch, und jetzt liegt es auf dem Tisch.',
                    'translation' => 'Saya meletakkan buku ke atas meja, dan sekarang buku itu terletak di atas meja.',
                ],
                [
                    'slug' => 'de-public-transport-directions',
                    'title' => 'Transportasi Umum & Navigasi Kota di Jerman',
                    'category' => 'Vocabulary',
                    'level' => 'Intermediate',
                    'content' => "Sistem transportasi Jerman meliputi U-Bahn (kereta bawah tanah), S-Bahn (kereta komuter), Tram, dan Bus. Kata penting: der Fahrplan (jadwal), die Fahrkarte (tiket), umsteigen (transit/ganti kereta), der Bahnsteig (peron), pünktlich (tepat waktu), dan Verspätung (keterlambatan).",
                    'sample_sentence' => 'Entschuldigung, auf welchem Bahnsteig fährt der Zug nach Berlin ab?',
                    'translation' => 'Permisi, di peron mana kereta menuju Berlin berangkat?',
                ],
                [
                    'slug' => 'de-culture-and-daily-life-reading',
                    'title' => 'Work-Life Balance & Budaya Daur Ulang di Jerman',
                    'category' => 'Reading',
                    'level' => 'Intermediate',
                    'content' => "In Deutschland spielen Mülltrennung und Umweltschutz eine zentrale Rolle im Alltag. Plastik, Papier, Biomüll und Glas werden strikt getrennt entsorgt. Zudem legen viele Deutsche großen Wert auf den 'Feierabend' – die klare Trennung zwischen Arbeitszeit und Freizeit zur Erholung mit Familie und Freunden.",
                    'sample_sentence' => 'Nach einem produktiven Arbeitstag genießen die Menschen ihren wohlverdienten Feierabend.',
                    'translation' => 'Setelah hari kerja yang produktif, orang-orang menikmati waktu istirahat sore mereka yang memang layak didapatkan.',
                ],
                [
                    'slug' => 'de-konjunktiv-two-hypotheticals',
                    'title' => 'Konjunktiv II untuk Harapan, Kesopanan, & Pengandaian',
                    'category' => 'Grammar',
                    'level' => 'Advanced',
                    'content' => "Konjunktiv II digunakan untuk permohonan sopan ('Könnten Sie mir helfen?', 'Ich hätte gern einen Kaffee') dan situasi pengandaian yang berlawanan dengan kenyataan ('Wenn ich reich wäre, würde ich eine Weltreise machen'). Pola umum menggunakan 'würde + Infinitiv' atau bentuk khusus seperti wäre, hätte, käme, wüsste.",
                    'sample_sentence' => 'Wenn ich mehr Freizeit hätte, würde ich jeden Tag Sport treiben.',
                    'translation' => 'Seandainya saya punya lebih banyak waktu luang, saya akan berolahraga setiap hari.',
                ],
                [
                    'slug' => 'de-job-interview-and-formal-email',
                    'title' => 'Korespondensi Profesional & Wawancara Kerja di Jerman',
                    'category' => 'Conversation',
                    'level' => 'Advanced',
                    'content' => "Dalam korespondensi formal di Jerman, gunakan salam pembuka resmi: 'Sehr geehrte Damen und Herren' (jika nama tidak diketahui) atau 'Sehr geehrte Frau [Nama]' / 'Sehr geehrter Herr [Nama]'. Penutup surat resmi WAJIB menggunakan 'Mit freundlichen Grüßen'. Dalam wawancara kerja, tekankan keandalan (Zuverlässigkeit) dan kualifikasi terstruktur.",
                    'sample_sentence' => 'Sehr geehrte Frau Schmidt, mit großem Interesse bewerbe ich mich um die ausgeschriebene Stelle als Projektmanager.',
                    'translation' => 'Yang terhormat Ibu Schmidt, dengan minat besar saya mengajukan lamaran untuk posisi yang dibuka sebagai Manajer Proyek.',
                ],
                [
                    'slug' => 'de-complex-compound-nouns-reading',
                    'title' => 'Kata Majemuk (Komposita) & Analisis Teks Jerman',
                    'category' => 'Reading',
                    'level' => 'Advanced',
                    'content' => "Bahasa Jerman terkenal dengan pembentukan kata majemuk yang panjang (Komposita) dari penggabungan beberapa kata. Gender kata majemuk SELALU ditentukan oleh kata terakhir (Grundwort). Contoh: das Rind + das Fleisch + das Etikett -> das Rindfleischetikett. Kemampuan membedah kata dasar mempermudah membaca artikel akademik dan berita.",
                    'sample_sentence' => 'Die Geschwindigkeitsbegrenzung auf den Autobahnen bleibt ein heiß diskutiertes Thema.',
                    'translation' => 'Pembatasan batas kecepatan di jalan tol Autobahn tetap menjadi topik yang diperdebatkan hangat.',
                ],
            ],

            // ==========================================
            // JAPANESE (ja) - 10 Materials
            // ==========================================
            'ja' => [
                [
                    'slug' => 'ja-hiragana-katakana-mastery',
                    'title' => 'Dasar Huruf Hiragana & Katakana',
                    'category' => 'Pronunciation',
                    'level' => 'Beginner',
                    'content' => "Sistem tulisan dasar Jepang mencakup Hiragana (untuk kata asli Jepang dan tata bahasa) serta Katakana (untuk kata serapan asing / gairaigo). Masing-masing terdiri dari 46 karakter dasar dengan 5 bunyi vokal utama: a (あ), i (い), u (う), e (え), o (お). Tanda Dakuten (゛) dan Handakuten (゜) mengubah bunyi konsonan (k -> g, s -> z, t -> d, h -> b/p).",
                    'sample_sentence' => 'ひらがなとカタカナをまいにちれんしゅうします。',
                    'translation' => 'Saya berlatih hiragana dan katakana setiap hari.',
                ],
                [
                    'slug' => 'ja-daily-greetings-time',
                    'title' => 'Sapaan Harian & Ungkapan Waktu (挨拶と時間)',
                    'category' => 'Vocabulary',
                    'level' => 'Beginner',
                    'content' => "Sapaan harian penting: おはようございます (selamat pagi - sopan), こんにちは (halo siang), こんばんは (selamat malam), おやすみなさい (selamat tidur), ありがとうございます (terima kasih). Untuk jam, gunakan angka + じ (ji), misalnya 3:00 = さんじ (san-ji). Untuk menit, gunakan angka + ふん/ぷん (fun/pun).",
                    'sample_sentence' => 'おはようございます。いま、なんじですか。',
                    'translation' => 'Selamat pagi. Sekarang jam berapa?',
                ],
                [
                    'slug' => 'ja-self-introduction-jikoshoukai',
                    'title' => 'Perkenalan Diri (自己紹介 Jikoshoukai)',
                    'category' => 'Conversation',
                    'level' => 'Beginner',
                    'content' => "Pola standar Jikoshoukai: Awali dengan '初めまして' (Hajimemashite - Senang pertama kali bertemu). Sebutkan nama: '[Nama] と申します / です'. Sebutkan negara/pekerjaan: 'インドネシアから来ました' (Saya datang dari Indonesia). Akhiri dengan 'どうぞよろしくお願いします' (Mohon bimbingan dan kerja samanya).",
                    'sample_sentence' => '初めまして、田中です。どうぞよろしくお願いします。',
                    'translation' => 'Senang berkenalan dengan Anda, saya Tanaka. Mohon bimbingan dan kerja samanya.',
                ],
                [
                    'slug' => 'ja-fundamental-particles',
                    'title' => 'Partikel Penting: は (wa), を (o), に (ni), で (de)',
                    'category' => 'Grammar',
                    'level' => 'Beginner',
                    'content' => "Partikel menentukan fungsi kata dalam kalimat. は (wa) menandai topik. を (o) menandai objek langsung. に (ni) menandai waktu spesifik atau tujuan gerak. で (de) menandai tempat terjadinya aksi atau alat/kendaraan yang digunakan. Contoh: '図書館で本を読みます' (Membaca buku di perpustakaan).",
                    'sample_sentence' => 'わたしは毎朝七時に電車で学校へ行きます。',
                    'translation' => 'Saya pergi ke sekolah dengan kereta pada jam 7 setiap pagi.',
                ],
                [
                    'slug' => 'ja-verb-te-form-requests',
                    'title' => 'Bentuk Te-Form (て形) & Permohonan Sopan (〜てください)',
                    'category' => 'Grammar',
                    'level' => 'Intermediate',
                    'content' => "Bentuk Te (て形) adalah bentuk konjugasi paling penting dalam bahasa Jepang. Te-form digunakan untuk menyambung kalimat, menyatakan aksi yang sedang berlangsung (〜ています), meminta tolong secara sopan (〜てください), dan meminta izin (〜てもいいですか).",
                    'sample_sentence' => 'すみませんが、もう少しゆっくり話してください。',
                    'translation' => 'Mohon maaf, tolong berbicara sedikit lebih pelan.',
                ],
                [
                    'slug' => 'ja-convenience-store-shopping',
                    'title' => 'Percakapan Berbelanja di Minimarket (コンビニ会話)',
                    'category' => 'Vocabulary',
                    'level' => 'Intermediate',
                    'content' => "Saat berbelanja di konbini Jepang, kasir sering bertanya: '袋はご利用ですか？' (Apakah perlu kantong plastik? Jawab: 'はい、お願いします' atau '大丈夫です'), 'お弁当温めますか？' (Apakah bento-nya mau dihangatkan? Jawab: 'お願いします'). Kata 'これ、いくらですか' berarti 'ini harganya berapa?'.",
                    'sample_sentence' => 'このお弁当を温めて、お箸を一膳つけてください。',
                    'translation' => 'Tolong hangatkan bento ini dan berikan sepasang sumpit.',
                ],
                [
                    'slug' => 'ja-omotenashi-hospitality-reading',
                    'title' => 'Semangat Keramahan Omotenashi (おもてなし) & Etika Budaya',
                    'category' => 'Reading',
                    'level' => 'Intermediate',
                    'content' => "「おもてなし」とは、見返りを求めず、相手の立場に立って心を込めて接客や歓迎をする日本の伝統的な精神です。旅館やレストランでの丁寧な対応だけでなく、電車内でのマナーや街の清潔さにもこの精神が表れています。相手への気配りと感謝の心が根底にあります。",
                    'sample_sentence' => '日本の「おもてなし」の心は、訪れる世界中の観光客を魅了しています。',
                    'translation' => 'Jiwa keramahan "Omotenashi" Jepang memikat wisatawan dari seluruh dunia.',
                ],
                [
                    'slug' => 'ja-keigo-honorific-and-humble',
                    'title' => 'Menguasai Keigo: Sonkeigo (尊敬語) vs Kenjougo (謙譲語)',
                    'category' => 'Grammar',
                    'level' => 'Advanced',
                    'content' => "Keigo terbagi menjadi: Sonkeigo (bahasa penghormatan untuk mengangkat tindakan lawan bicara/atasan) dan Kenjougo (bahasa rendah hati untuk merendahkan tindakan diri sendiri di depan atasan). Contoh kata kerja 'pergi/datang': Normal: 行く/来る, Sonkeigo: いらっしゃる, Kenjougo: 参る (mairu). 'Makan': 召し上がる vs いただく.",
                    'sample_sentence' => '部長はすでに会議室へいらっしゃいました。',
                    'translation' => 'Bapak Kepala Bagian sudah tiba/berada di ruang rapat.',
                ],
                [
                    'slug' => 'ja-business-meetings-phone-calls',
                    'title' => 'Etika Telepon & Rapat Bisnis Bahasa Jepang',
                    'category' => 'Conversation',
                    'level' => 'Advanced',
                    'content' => "Saat menerima telepon kantor di Jepang, ucapkan: 'いつもお世話になっております。[Nama Perusahaan]の[Nama Anda]でございます' (Terima kasih atas kerja samanya selama ini. Saya [Nama] dari [Perusahaan]). Jika rekan sedang tidak di tempat: 'あいにく席を外しております' (Sayang sekali beliau sedang tidak di tempat).",
                    'sample_sentence' => '大変お世話になっております。本日の打ち合わせの件でご連絡いたしました。',
                    'translation' => 'Terima kasih banyak atas kerja samanya. Saya menghubungi terkait agenda rapat hari ini.',
                ],
                [
                    'slug' => 'ja-yojijukugo-idioms-reading',
                    'title' => 'Memahami Idiom 4 Kanji (四字熟語 Yojijukugo)',
                    'category' => 'Reading',
                    'level' => 'Advanced',
                    'content' => "Yojijukugo (四字熟語) adalah idiom 4 kanji dengan makna filosofis yang dalam. Contoh: 一期一会 (Ichigo Ichie - setiap pertemuan adalah momen berharga sekali seumur hidup), 十人十色 (Jūnin Toiro - sepuluh orang sepuluh warna / setiap orang memiliki kepribadian berbeda), 日進月歩 (Nisshin Geppo - kemajuan pesat yang terus berkembang setiap hari).",
                    'sample_sentence' => 'AIの技術は日進月歩で進化を続けています。',
                    'translation' => 'Teknologi AI terus berevolusi dan mengalami kemajuan pesat dari hari ke hari.',
                ],
            ],
        ];

        foreach ($materials as $langCode => $items) {
            $language = Language::where('code', $langCode)->first();
            if (!$language) {
                continue;
            }

            foreach ($items as $item) {
                LearningMaterial::updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'language_id' => $language->id,
                        'created_by' => $adminId,
                        'title' => $item['title'],
                        'category' => $item['category'],
                        'level' => $item['level'],
                        'content' => $item['content'],
                        'sample_sentence' => $item['sample_sentence'] ?? null,
                        'translation' => $item['translation'] ?? null,
                        'is_published' => true,
                    ]
                );
            }
        }
    }
}
