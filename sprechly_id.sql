-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 02:52 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sprechly_id`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `xp_reward` int UNSIGNED NOT NULL DEFAULT '0',
  `badge_icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `criteria` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `name`, `description`, `xp_reward`, `badge_icon`, `criteria`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'First Steps', 'Selesaikan materi pertamamu.', 50, 'star', '{\"completed_materials\": 1}', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(2, 'Quiz Master', 'Selesaikan 5 quiz dengan sempurna.', 100, 'trophy', '{\"perfect_quiz_score\": 5}', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(3, 'Dedicated Learner', 'Selesaikan 10 materi pembelajaran.', 150, 'book', '{\"completed_materials\": 10}', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(4, 'XP Hunter', 'Kumpulkan 500 XP.', 200, 'gem', '{\"xp_threshold\": 500}', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(5, 'Week Warrior', 'Main berturut-turut selama 7 hari.', 300, 'fire', '{\"streak_days\": 7}', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_conversations`
--

CREATE TABLE `ai_conversations` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED DEFAULT NULL,
  `mode` enum('AI Conversation','Grammar Correction','AI Writing Correction','AI Roleplay') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prompt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_conversation_messages`
--

CREATE TABLE `ai_conversation_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `session_id` bigint UNSIGNED NOT NULL,
  `role` enum('user','assistant') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_conversation_sessions`
--

CREATE TABLE `ai_conversation_sessions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED DEFAULT NULL,
  `mode` enum('AI Conversation','Grammar Correction','AI Writing Correction','AI Roleplay') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AI Conversation',
  `title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_challenges`
--

CREATE TABLE `daily_challenges` (
  `id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED DEFAULT NULL,
  `challenge_type` enum('Daily','Weekly') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `target` int UNSIGNED NOT NULL DEFAULT '1',
  `xp_reward` int UNSIGNED NOT NULL DEFAULT '25',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `daily_challenges`
--

INSERT INTO `daily_challenges` (`id`, `language_id`, `challenge_type`, `title`, `description`, `target`, `xp_reward`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Daily', 'Vocabulary Sprint (English)', 'Pelajari 10 kosakata baru bahasa English hari ini.', 10, 35, '2026-08-26', '2026-08-26', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(2, 1, 'Weekly', 'Weekly Mastery (English)', 'Selesaikan 3 sesi latihan bahasa English selama seminggu ini.', 3, 80, '2026-08-24', '2026-08-30', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(3, 2, 'Daily', 'Vocabulary Sprint (Mandarin)', 'Pelajari 10 kosakata baru bahasa Mandarin hari ini.', 10, 35, '2026-08-26', '2026-08-26', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(4, 2, 'Weekly', 'Weekly Mastery (Mandarin)', 'Selesaikan 3 sesi latihan bahasa Mandarin selama seminggu ini.', 3, 80, '2026-08-24', '2026-08-30', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(5, 3, 'Daily', 'Vocabulary Sprint (Korean)', 'Pelajari 10 kosakata baru bahasa Korean hari ini.', 10, 35, '2026-08-26', '2026-08-26', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(6, 3, 'Weekly', 'Weekly Mastery (Korean)', 'Selesaikan 3 sesi latihan bahasa Korean selama seminggu ini.', 3, 80, '2026-08-24', '2026-08-30', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(7, 4, 'Daily', 'Vocabulary Sprint (German)', 'Pelajari 10 kosakata baru bahasa German hari ini.', 10, 35, '2026-08-26', '2026-08-26', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(8, 4, 'Weekly', 'Weekly Mastery (German)', 'Selesaikan 3 sesi latihan bahasa German selama seminggu ini.', 3, 80, '2026-08-24', '2026-08-30', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(9, 5, 'Daily', 'Vocabulary Sprint (Japanese)', 'Pelajari 10 kosakata baru bahasa Japanese hari ini.', 10, 35, '2026-08-26', '2026-08-26', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(10, 5, 'Weekly', 'Weekly Mastery (Japanese)', 'Selesaikan 3 sesi latihan bahasa Japanese selama seminggu ini.', 3, 80, '2026-08-24', '2026-08-30', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `native_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `flag_emoji` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `code`, `name`, `native_name`, `flag_emoji`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'en', 'English', 'English', 'US', 1, '2026-08-25 20:34:19', '2026-08-25 20:34:19'),
(2, 'zh', 'Mandarin', 'Putonghua', 'CN', 1, '2026-08-25 20:34:19', '2026-08-25 20:34:19'),
(3, 'ko', 'Korean', 'Hangugeo', 'KR', 1, '2026-08-25 20:34:19', '2026-08-25 20:34:19'),
(4, 'de', 'German', 'Deutsch', 'DE', 1, '2026-08-25 20:34:19', '2026-08-25 20:34:19'),
(5, 'ja', 'Japanese', 'Nihongo', 'JP', 1, '2026-08-25 20:34:19', '2026-08-25 20:34:19');

-- --------------------------------------------------------

--
-- Table structure for table `learning_materials`
--

CREATE TABLE `learning_materials` (
  `id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('Vocabulary','Grammar','Reading','Listening','Conversation','Pronunciation') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('Beginner','Intermediate','Advanced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sample_sentence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `translation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `audio_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_materials`
--

INSERT INTO `learning_materials` (`id`, `language_id`, `created_by`, `title`, `slug`, `category`, `level`, `content`, `sample_sentence`, `translation`, `audio_url`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'Sapaan Harian & Perkenalan Diri', 'en-daily-greetings-introductions', 'Conversation', 'Beginner', 'Dalam bahasa Inggris, sapaan dibagi menjadi formal dan informal. Untuk situasi formal atau profesional, gunakan \'Good morning\', \'Good afternoon\', atau \'Good evening\'. Untuk situasi santai bersama teman, gunakan \'Hello\', \'Hi\', atau \'What\'s up?\'. Saat memperkenalkan diri, gunakan pola: \'My name is [Nama]\' atau \'I\'m [Nama]\', diikuti dengan asal atau profesi.', 'Hello! My name is Sarah, and I am a software engineer from Jakarta.', 'Halo! Nama saya Sarah, dan saya seorang insinyur perangkat lunak dari Jakarta.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(2, 1, 5, 'Simple Present Tense & Rutinitas Harian', 'en-simple-present-routines', 'Grammar', 'Beginner', 'Simple Present Tense digunakan untuk menyatakan kebiasaan (habits), fakta umum (general facts), dan rutinitas harian. Pola kalimat positif: Subject + Verb 1 (+ s/es untuk He/She/It) + Object. Contoh: \'She works from home.\' Pola negatif: Subject + do/does not + Verb 1. Pola tanya: Do/Does + Subject + Verb 1?', 'He drinks a cup of black coffee every morning before work.', 'Dia meminum secangkir kopi hitam setiap pagi sebelum bekerja.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(3, 1, 5, 'Memesan Makanan & Minuman di Restoran', 'en-ordering-food-restaurant', 'Vocabulary', 'Beginner', 'Ketika memesan makanan di restoran, gunakan ungkapan sopan seperti \'I would like to have...\' atau \'Could I get...\'. Jangan menggunakan \'I want\' karena terdengar kurang sopan. Untuk meminta tagihan di akhir makan, ucapkan \'Could we have the bill, please?\' atau \'Check, please!\'.', 'Could I please have the grilled salmon with a glass of iced tea?', 'Bisakah saya memesan salmon panggang dengan segelas es teh?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(4, 1, 5, 'Menguasai Silent Letters dalam Bahasa Inggris', 'en-silent-letters-pronunciation', 'Pronunciation', 'Beginner', 'Bahasa Inggris memiliki banyak huruf yang tidak dibaca (silent letters). Misalnya: Silent \'k\' pada \'knee\', \'knife\', \'know\'; Silent \'w\' pada \'write\', \'wrong\', \'wrist\'; Silent \'b\' pada \'climb\', \'comb\', \'doubt\'; dan Silent \'l\' pada \'walk\', \'talk\', \'half\'. Mengetahui pola ini akan membuat aksen dan pengucapanmu jauh lebih alami.', 'I doubt he knows how to climb that steep hill.', 'Saya ragu dia tahu cara memanjat bukit terjal itu.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(5, 1, 5, 'Past Continuous vs Simple Past', 'en-past-continuous-vs-simple-past', 'Grammar', 'Intermediate', 'Kombinasi Past Continuous (was/were + V-ing) dan Simple Past (V2) digunakan ketika suatu aksi yang sedang berlangsung di masa lalu diinterupsi oleh kejadian lain. Kata penghubung \'while\' biasanya diikuti Past Continuous, sedangkan \'when\' biasanya diikuti Simple Past.', 'While I was studying in the library, the fire alarm suddenly rang.', 'Ketika saya sedang belajar di perpustakaan, alarm kebakaran tiba-tiba berbunyi.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(6, 1, 5, 'Phrasal Verbs Penting dalam Komunikasi Sehari-hari', 'en-essential-phrasal-verbs', 'Vocabulary', 'Intermediate', 'Phrasal verbs adalah gabungan kata kerja dan preposisi yang membentuk arti baru. Contoh penting: \'give up\' (menyerah), \'look forward to\' (menantikan dengan antusias), \'put off\' (menunda), \'run into\' (bertemu secara tak sengaja), dan \'figure out\' (memecahkan/memahami masalah).', 'We had to put off the team meeting until next Monday morning.', 'Kami harus menunda rapat tim sampai hari Senin pagi depan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(7, 1, 5, 'Pentingnya Digital Well-being', 'en-digital-wellbeing-reading', 'Reading', 'Intermediate', 'In an increasingly connected world, digital well-being has become a vital priority for mental health. Constant notifications, infinite scrolling on social media, and blurred boundaries between remote work and leisure often lead to burnout. Taking intentional screen-free breaks and establishing digital curfews can restore cognitive focus and emotional balance.', 'Setting strict boundaries on screen time helps individuals maintain cognitive sharpness.', 'Menetapkan batasan tegas pada waktu layar membantu individu mempertahankan ketajaman kognitif.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(8, 1, 5, 'Menguasai Complex & Mixed Conditionals', 'en-advanced-conditionals', 'Grammar', 'Advanced', 'Mixed conditionals menggabungkan masa lalu dan masa kini. Tipe umum: Jika kondisi masa lalu berbeda, akibatnya dirasakan sekarang (If + Past Perfect, would + Verb 1). Contoh: \'If I had taken that job offer, I would be living in London now.\' Sebaliknya, kondisi permanen masa kini mempengaruhi kejadian masa lalu: \'If she were more confident, she would have applied.\'', 'If they had invested earlier, the company would be thriving today.', 'Jika mereka berinvestasi lebih awal, perusahaan itu akan berkembang pesat saat ini.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(9, 1, 5, 'Negosiasi Bisnis & Bahasa Diplomatik', 'en-business-negotiation-etiquette', 'Conversation', 'Advanced', 'Dalam negosiasi bisnis tingkat tinggi, hindari penolakan langsung (direct blunt refusal). Gunakan softening phrases seperti: \'I see your point, however...\', \'We might need to explore alternative terms regarding...\', \'With all due respect, our budget constraints preclude us from...\', atau \'Could we consider a phased rollout instead?\'.', 'While we appreciate your proposal, our current budgetary framework necessitates a compromise on pricing.', 'Meskipun kami mengapresiasi proposal Anda, kerangka anggaran kami saat ini mengharuskan adanya kompromi terkait harga.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(10, 1, 5, 'Nuansa dalam Academic Writing & Hedging', 'en-academic-writing-nuances', 'Reading', 'Advanced', 'Hedging adalah teknik penulisan akademik untuk menyatakan klaim dengan tingkat kepastian yang proporsional tanpa terdengar terlalu mutlak. Alih-alih menulis \'This proves that X causes Y\', gunakan \'The empirical findings strongly suggest that X correlates with Y\'. Kata kerja modal (may, might, could) dan adverbia (predominantly, plausible) sangat krusial.', 'The empirical evidence indicates a plausible correlation between regular physical exercise and neuroplasticity.', 'Bukti empiris menunjukkan korelasi yang masuk akal antara olahraga teratur dan neuroplastisitas.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(11, 2, 5, 'Dasar Pinyin & 4 Nada Mandarin', 'zh-pinyin-and-four-tones', 'Pronunciation', 'Beginner', 'Bahasa Mandarin adalah bahasa tonal. Perbedaan nada akan mengubah arti kata sepenuhnya. 4 nada utama: Nada 1 (datar tinggi: ā), Nada 2 (naik seperti bertanya: á), Nada 3 (turun lalu naik: ǎ), dan Nada 4 (turun tegas menghentak: à). Contoh klasik kata \'ma\': 妈 (mā - ibu), 麻 (má - rami), 马 (mǎ - kuda), 骂 (mà - memarahi).', '妈妈骑马，马慢，妈妈骂马。 (Māma qí mǎ, mǎ màn, māma mà mǎ.)', 'Ibu menunggang kuda, kudanya lambat, ibu memarahi kuda.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(12, 2, 5, 'Angka, Hari, dan Waktu Mandarin (数字与日期)', 'zh-numbers-days-time', 'Vocabulary', 'Beginner', 'Angka dasar 1-10: 一 (yī), 二 (èr), 三 (sān), 四 (sì), 五 (wǔ), 六 (liù), 七 (qī), 八 (bā), 九 (jiǔ), 十 (shí). Untuk hari dalam seminggu, cukup tambahkan angka setelah kata 星期 (xīngqī): 星期一 (Senin) hingga 星期六 (Sabtu). Khusus hari Minggu disebut 星期日 (xīngqīrì) atau 星期天 (xīngqītiān).', '今天是星期五，明天是星期六。 (Jīntiān shì xīngqīwǔ, míngtiān shì xīngqīliù.)', 'Hari ini adalah hari Jumat, besok adalah hari Sabtu.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(13, 2, 5, 'Menanyakan Arah Jalan dalam Bahasa Mandarin (问路)', 'zh-asking-directions', 'Conversation', 'Beginner', 'Saat tersesat di China atau Taiwan, awali dengan \'请问\' (qǐngwèn - numpang tanya). Kosakata navigasi penting: 哪里 (nǎlǐ - di mana), 在 (zài - berada di), 左转 (zuǒ zhuǎn - belok kiri), 右转 (yòu zhuǎn - belok kanan), 一直走 (yīzhí zǒu - jalan lurus), dan 地铁站 (dìtiě zhàn - stasiun MRT).', '请问，最近的地铁站在哪里？ (Qǐngwèn, zuìjìn de dìtiě zhàn zài nǎlǐ?)', 'Numpang tanya, stasiun MRT terdekat ada di mana?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(14, 2, 5, 'Struktur Kalimat Dasar dengan 是 (shì) & 有 (yǒu)', 'zh-basic-sentence-structure', 'Grammar', 'Beginner', 'Struktur dasar kalimat Mandarin adalah Subjek + Predikat + Objek. Kata 是 (shì) berfungsi menghubungkan dua kata benda (seperti \'to be\'). Kata 有 (yǒu) berarti \'mempunyai\' atau \'ada\'. Untuk menegasikan 是 gunakan 不是 (bú shì), sedangkan untuk menegasikan 有 WAJIB gunakan 没有 (méiyǒu), bukan 不有.', '我不是老师，我有一本中文书。 (Wǒ bú shì lǎoshī, wǒ yǒu yī běn zhōngwén shū.)', 'Saya bukan guru, saya punya sebuah buku bahasa Mandarin.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(15, 2, 5, 'Measure Words & Kata Penggolong Mandarin (量词)', 'zh-chinese-measure-words', 'Grammar', 'Intermediate', 'Dalam bahasa Mandarin, kata benda harus didahului kata penggolong (measure word). Pola: Angka + Measure Word + Noun. Contoh: 个 (gè - umum/orang: 一个人), 本 (běn - buku: 两本书), 张 (zhāng - benda datar/kertas/meja: 一张桌子), 条 (tiáo - benda panjang/celana/ikan: 一条鱼), 只 (zhī - hewan kecil: 一只猫).', '我想买三本书和两张电影票。 (Wǒ xiǎng mǎi sān běn shū hé liǎng zhāng diànyǐng piào.)', 'Saya ingin membeli 3 buah buku dan 2 lembar tiket bioskop.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(16, 2, 5, 'Berbelanja & Tawar-Menawar di Pasar Mandarin (购物与砍价)', 'zh-shopping-and-bargaining', 'Vocabulary', 'Intermediate', 'Ketika berbelanja, tanyakan harga dengan \'这个多少钱？\' (Zhège duōshao qián?). Jika terlalu mahal, katakan \'太贵了，便宜一点吧！\' (Tài guì le, piányi yìdiǎn ba!). Untuk menanyakan diskon, gunakan istilah 打折 (dǎzhé), misalnya 打八折 (diskon 20%, artinya bayar 80% dari harga asli).', '老板，太贵了，能不能算便宜一点？ (Lǎobǎn, tài guì le, néng bu néng suàn piányi yìdiǎn?)', 'Bos, terlalu mahal, bisakah hitung sedikit lebih murah?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(17, 2, 5, 'Festival Tradisional & Adat Istiadat Tiongkok (中国传统节日)', 'zh-traditional-festivals-reading', 'Reading', 'Intermediate', '中国最重要的传统节日是春节（过年）。在那一天，全家人会聚在一起吃年夜饭、吃饺子，长辈会给晚辈发红包。此外，还有八月十五的中秋节，大家会一边赏月一边吃月饼，象征家庭团圆和美满。', '中秋节时，家人团聚在一起赏月和吃美味的月饼。 (Zhōngqiūjié shí, jiārén tuánjù zài yīqǐ shǎng yuè hé chī měiwèi de yuèbǐng.)', 'Saat Festival Kue Bulan, keluarga berkumpul bersama untuk menikmati bulan purnama dan makan kue bulan yang lezat.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(18, 2, 5, 'Menguasai Pola Kalimat 把 (bǎ) & 被 (bèi)', 'zh-ba-and-bei-sentences', 'Grammar', 'Advanced', 'Kalimat 把 (bǎ) digunakan saat subjek melakukan tindakan yang merubah posisi atau keadaan objek. Pola: Subjek + 把 + Objek + Kata Kerja + Hasil/Pelengkap. Contoh: \'请把门关上\' (Tolong tutup pintunya). Kalimat 被 (bèi) adalah bentuk pasif: Objek + 被 + (Pelaku) + Kata Kerja + Hasil. Contoh: \'蛋糕被弟弟吃了\' (Kue dimakan oleh adik).', '他把昨天的报告全部整理好了。 (Tā bǎ zuótiān de bàogào quánbù zhěnglǐ hǎo le.)', 'Dia telah merapikan seluruh laporan kemarin dengan baik.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(19, 2, 5, 'Komunikasi Formal di Tempat Kerja & Protokol Rapat', 'zh-business-meetings-protocol', 'Conversation', 'Advanced', 'Dalam pertemuan bisnis profesional di Tiongkok, gunakan bahasa yang sangat santun dan diplomatis. Gunakan \'贵公司\' (guì gōngsī - perusahaan Anda yang terhormat), \'合作愉快\' (hézuò yúkuài - senang bekerja sama), \'请多指教\' (qǐng duō zhǐjiào - mohon bimbingannya), dan \'达成共识\' (dáchéng gòngshí - mencapai kesepakatan bersama).', '我们非常期待与贵公司在新能源领域展开深度合作。 (Wǒmen fēicháng qīdài yǔ guì gōngsī zài xīn néngyuán lǐngyù zhǎnkāi shēndù hézuò.)', 'Kami sangat menantikan kerja sama mendalam dengan perusahaan Anda di bidang energi terbarukan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(20, 2, 5, 'Memahami Idiom 4 Karakter (成语 Chéngyǔ)', 'zh-idioms-chengyu-in-depth', 'Reading', 'Advanced', 'Chéngyǔ (成语) adalah peribahasa 4 karakter yang berakar dari sejarah kuno Tiongkok. Contoh: 一石二鸟 (yī shí èr niǎo - satu lemparan batu mendapat dua burung / sekali dayung dua pulau terlampaui), 半途而废 (bàn tú ér fèi - menyerah di tengah jalan), 入乡随俗 (rù xiāng suí sú - di mana bumi dipijak di situ langit dijunjung).', '学语言必须持之以恒，千万不能半途而废。 (Xué yǔyán bìxū chí zhī yǐ héng, qiānwàn bù néng bàn tú ér fèi.)', 'Belajar bahasa harus konsisten dan tekun, sama sekali tidak boleh menyerah di tengah jalan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(21, 3, 5, 'Pelafalan Alfabet Hangul & Batchim (받침)', 'ko-hangul-and-batchim-rules', 'Pronunciation', 'Beginner', 'Hangul terdiri dari 14 konsonan dasar dan 10 vokal dasar. Konsonan di akhir suku kata disebut \'Batchim\' (받침). Batchim mengubah bunyi pengucapan: misalnya ㄷ, ㅅ, ㅈ, ㅊ, ㅎ saat menjadi batchim semuanya dibaca seperti bunyi [t]. Jika suku kata berikutnya diawali vokal (ㅇ), bunyi batchim akan berpindah (yeon-eum / liaison).', '한국어 공부는 정말 재미있어요. (Hangugeo gongbuneun jeongmal jaemiisseoyo.)', 'Belajar bahasa Korea sungguh sangat menyenangkan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(22, 3, 5, 'Kosakata Sehari-hari & Anggota Keluarga (가족과 일상)', 'ko-everyday-words-family', 'Vocabulary', 'Beginner', 'Sebutan keluarga dalam bahasa Korea bergantung pada gender penutur. Pria memanggil kakak laki-laki \'형\' (hyeong) dan kakak perempuan \'누나\' (nuna). Wanita memanggil kakak laki-laki \'오빠\' (oppa) dan kakak perempuan \'언니\' (eonni). Ayah adalah \'아버지/아빠\' dan ibu adalah \'어머니/엄마\'.', '우리 가족은 모두 서울에 살고 있습니다. (Uri gajogeun modu Seoure salgo itseumnida.)', 'Keluarga kami semuanya tinggal di Seoul.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(23, 3, 5, 'Sapaan Sopan & Tingkat Kesopanan (존댓말)', 'ko-polite-greetings-honorifics', 'Conversation', 'Beginner', 'Bahasa Korea memiliki tingkat kesopanan yang tegas: Banmal (반말 - informal/akrab), Haeyoche (해요체 - sopan santun sehari-hari), dan Hasipsiotche (하십시오체 - formal resmi). Gunakan \'안녕하세요\' (halo) dan \'감사합니다/고맙습니다\' (terima kasih) untuk orang yang baru dikenal atau lebih tua.', '처음 뵙겠습니다. 만나서 반갑습니다! (Cheoeum boepgetseumnida. Mannaseo bangapsumnida!)', 'Senang pertama kali bertemu dengan Anda. Senang berkenalan dengan Anda!', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(24, 3, 5, 'Partikel Subjek & Topik (-은/는 vs -이/가)', 'ko-particles-eun-neun-i-ga', 'Grammar', 'Beginner', 'Partikel topik (-은/는) digunakan untuk mengenalkan topik utama, memberikan kontras, atau menyatakan fakta umum. Partikel subjek (-이/가) digunakan untuk menekankan subjek spesifik yang melakukan tindakan atau menjawab pertanyaan \'siapa/apa\'.', '저는 인도네시아 사람입니다. 날씨가 아주 좋아요. (Jeoneun indonesia saramimnida. Nalssiga aju joayo.)', 'Saya adalah orang Indonesia. Cuacanya sangat bagus.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(25, 3, 5, 'Menyatakan Sebab & Akibat (-아/어서 vs -(으)니까)', 'ko-cause-effect-conjunctions', 'Grammar', 'Intermediate', 'Kedua tata bahasa ini menyatakan alasan (\'karena\'). Perbedaannya: -아/어서 menyatakan alasan netral/alami dan TIDAK BISA diikuti kalimat perintah (-세요) atau ajakan (-자/-(으)ㅂ시다). Sebaliknya, -(으)니까 menyatakan alasan subjektif dan BISA diikuti kalimat perintah atau ajakan.', '비가 오니까 우산을 꼭 챙겨가세요. (Biga onikka usaneul kkok chaenggyeogaseyo.)', 'Karena sedang hujan, bawalah payung bersamamu.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(26, 3, 5, 'Makan di Luar & Etika Restoran Korea (식당과 음식)', 'ko-dining-out-restaurant-phrases', 'Vocabulary', 'Intermediate', 'Di restoran Korea, panggil pelayan dengan menekan tombol meja atau mengucapkan \'여기요/저기요!\' (Permisi!). Untuk meminta air minum gratis, katakan \'물 좀 주세요\'. Untuk menanyakan tingkat kepedasan, tanyakan \'이거 많이 매워요?\' (Apakah ini sangat pedas?).', '사장님, 여기 비빔밥 하나하고 불고기 일인분 주세요. (Sajangnim, yeogi bibimbap hanahago bulgogi il-inbun juseyo.)', 'Pak/Bu pemilik, tolong beri satu bibimbap dan satu porsi bulgogi di sini.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(27, 3, 5, 'Kebudayaan Korea Modern & Fenomena Hallyu', 'ko-modern-culture-insights-reading', 'Reading', 'Intermediate', '한국의 대중문화는 \'한류\'라는 이름으로 전 세계적인 인기를 얻고 있습니다. K-pop과 K-drama뿐만 아니라 한국의 독특한 배달 문화와 카페 문화도 큰 주목을 받고 있습니다. 특히 주말마다 한강 공원에서 라면을 끓여 먹는 것은 한국 젊은이들의 대표적인 여가 생활입니다.', '한국의 다채로운 대중문화는 세계 곳곳에서 큰 사랑을 받고 있습니다. (Hangugui dachae-roun daejungmunhwaneun segye gotgoseoseo keun sarangeul batgo itseumnida.)', 'Kebudayaan populer Korea yang beragam menerima cinta besar di berbagai penjuru dunia.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(28, 3, 5, 'Akhiran Ekspresi Bernuansa (-거든(요), -(으)ㄹ 뿐이다)', 'ko-advanced-expressive-endings', 'Grammar', 'Advanced', 'Akhiran -거든(요) digunakan untuk memberikan informasi latar belakang atau alasan yang belum diketahui oleh lawan bicara (\'soalnya...\', \'karena kan...\'). Pola -(으)ㄹ 뿐이다 berarti \'hanya sekadar / cuma\': contoh \'저는 제 할 일을 했을 뿐입니다\' (Saya hanya melakukan apa yang harus saya lakukan).', '지금은 바쁘거든요, 잠시 후에 다시 연락해 주시겠어요? (Jigeumeun bappeogeodeunyo, jamsi hue dasi yeollakhae jusigesseoyo?)', 'Soalnya saya sedang sibuk sekarang, bisakah Anda menghubungi saya kembali sebentar lagi?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(29, 3, 5, 'Bahasa Korea Bisnis & Sisipan Honorifik (격식체와 높임말)', 'ko-business-honorific-mastery', 'Conversation', 'Advanced', 'Dalam dunia korporat Korea, penggunaan sisipan penghormatan -(으)시- dan kata khusus sangat penting. Gunakan \'말씀하시다\' (berbicara), \'진지/식사\' (makanan), \'성함\' (nama terhormat), \'연세\' (usia terhormat). Untuk email bisnis, awali dengan \'안녕하십니까, [Perusahaan]의 [Nama/Jabatan]입니다\'.', '이사님께서 회의 자료를 이미 검토하셨습니다. (Isanimkkeseo hoe-ui jaryoreul imi geomtohasyeotseumnida.)', 'Bapak Direktur sudah meninjau dokumen rapat tersebut.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(30, 3, 5, 'Peribahasa Korea (속담) & Ungkapan Idiomatis', 'ko-proverbs-sokdam-wisdom', 'Reading', 'Advanced', 'Sokdam (속담) mencerminkan nilai filosofis masyarakat Korea. Contoh: \'가는 말이 고와야 오는 말이 곱다\' (Jika perkataan yang kita sampaikan baik, balasan yang datang pun akan baik). \'시작이 반이다\' (Memulai adalah separuh perjalanan). \'발 없는 말이 천 리 간다\' (Perkataan tanpa kaki bisa tersebar hingga ribuan mil / gosip cepat tersebar).', '시작이 반이라는 말처럼, 용기를 내어 첫걸음을 내딛는 것이 중요합니다. (Sijagi ban-iraneun malcheoreom, yong-gireul naeeo cheotgeoreumeul naeditneun geosi jung-yohamnida.)', 'Seperti peribahasa bahwa memulai adalah separuh perjalanan, memberanikan diri mengambil langkah pertama adalah hal yang penting.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(31, 4, 5, 'Alfabet Jerman, Umlaut (ä, ö, ü) & Eszett (ß)', 'de-alphabet-umlauts-pronunciation', 'Pronunciation', 'Beginner', 'Bahasa Jerman memiliki 3 vokal dengan Umlaut: ä (dibaca seperti \'e\' terbuka), ö (bibir membulat \'o\' sambil membunyikan \'e\'), dan ü (bibir membulat \'u\' sambil membunyikan \'i\'). Huruf ß (Eszett / Scharfes S) berbunyi \'ss\' tajam dan tidak pernah diletakkan di awal kata.', 'Schöne Grüße aus München und Köln! (Schöne Grüße aus München und Köln!)', 'Salam manis dari Munich dan Cologne!', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(32, 4, 5, 'Angka, Hari, dan Kalender Bahasa Jerman (Zahlen & Zeit)', 'de-numbers-calendar-basics', 'Vocabulary', 'Beginner', 'Perhatikan susunan angka puluhan di Jerman: satuan disebutkan SEBELUM puluhan! 21 adalah \'einundzwanzig\' (satu dan dua puluh), 35 adalah \'fünfunddreißig\'. Nama hari: Montag (Senin), Dienstag (Selasa), Mittwoch (Rabu), Donnerstag (Kamis), Freitag (Jumat), Samstag (Sabtu), Sonntag (Minggu).', 'Am Montag habe ich um einundzwanzig Uhr einen Termin.', 'Pada hari Senin saya ada janji pada pukul 21:00.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(33, 4, 5, 'Perkenalan Diri & Kata Tanya (W-Fragen)', 'de-introductions-w-fragen', 'Conversation', 'Beginner', 'Untuk bertanya informasi dasar, gunakan W-Fragen: Wie (bagaimana: Wie heißen Sie?), Wo (di mana: Wo wohnen Sie?), Woher (dari mana: Woher kommen Sie?), Was (apa: Was machen Sie beruflich?). Dalam kalimat tanya dengan kata tanya, kata kerja selalu menempati posisi ke-2 (Verb-Zweit-Stellung).', 'Guten Tag! Ich heiße Thomas und ich komme aus Deutschland.', 'Selamat siang! Nama saya Thomas dan saya berasal dari Jerman.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(34, 4, 5, 'Gender Kata Benda & Artikel Jerman (der, die, das)', 'de-genders-and-articles', 'Grammar', 'Beginner', 'Setiap kata benda dalam bahasa Jerman memiliki gender gramatikal: maskulin (der), feminin (die), atau netral (das). Huruf pertama SEMUA kata benda WAJIB ditulis dengan huruf kapital! Bentuk jamak (plural) untuk nominatif selalu menggunakan artikel \'die\'.', 'Der Tisch ist aus Holz, die Lampe ist neu und das Buch ist interessant.', 'Meja itu terbuat dari kayu, lampu itu baru dan buku itu menarik.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(35, 4, 5, 'Akkusativ vs Dativ: Preposisi Bolak-Balik (Wechselpräpositionen)', 'de-two-way-prepositions-cases', 'Grammar', 'Intermediate', '9 preposisi bolak-balik (an, auf, hinter, in, neben, über, unter, vor, zwischen) menggunakan AKUSATIF jika ada perpindahan/arah (Wohin? - Ke mana?) dan menggunakan DATIF jika menunjukkan lokasi diam/posisi tetap (Wo? - Di mana?). Contoh: \'Ich stelle das Glas auf den Tisch (Akk)\' vs \'Das Glas steht auf dem Tisch (Dat)\'.', 'Ich lege das Buch auf den Tisch, und jetzt liegt es auf dem Tisch.', 'Saya meletakkan buku ke atas meja, dan sekarang buku itu terletak di atas meja.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(36, 4, 5, 'Transportasi Umum & Navigasi Kota di Jerman', 'de-public-transport-directions', 'Vocabulary', 'Intermediate', 'Sistem transportasi Jerman meliputi U-Bahn (kereta bawah tanah), S-Bahn (kereta komuter), Tram, dan Bus. Kata penting: der Fahrplan (jadwal), die Fahrkarte (tiket), umsteigen (transit/ganti kereta), der Bahnsteig (peron), pünktlich (tepat waktu), dan Verspätung (keterlambatan).', 'Entschuldigung, auf welchem Bahnsteig fährt der Zug nach Berlin ab?', 'Permisi, di peron mana kereta menuju Berlin berangkat?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(37, 4, 5, 'Work-Life Balance & Budaya Daur Ulang di Jerman', 'de-culture-and-daily-life-reading', 'Reading', 'Intermediate', 'In Deutschland spielen Mülltrennung und Umweltschutz eine zentrale Rolle im Alltag. Plastik, Papier, Biomüll und Glas werden strikt getrennt entsorgt. Zudem legen viele Deutsche großen Wert auf den \'Feierabend\' – die klare Trennung zwischen Arbeitszeit und Freizeit zur Erholung mit Familie und Freunden.', 'Nach einem produktiven Arbeitstag genießen die Menschen ihren wohlverdienten Feierabend.', 'Setelah hari kerja yang produktif, orang-orang menikmati waktu istirahat sore mereka yang memang layak didapatkan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(38, 4, 5, 'Konjunktiv II untuk Harapan, Kesopanan, & Pengandaian', 'de-konjunktiv-two-hypotheticals', 'Grammar', 'Advanced', 'Konjunktiv II digunakan untuk permohonan sopan (\'Könnten Sie mir helfen?\', \'Ich hätte gern einen Kaffee\') dan situasi pengandaian yang berlawanan dengan kenyataan (\'Wenn ich reich wäre, würde ich eine Weltreise machen\'). Pola umum menggunakan \'würde + Infinitiv\' atau bentuk khusus seperti wäre, hätte, käme, wüsste.', 'Wenn ich mehr Freizeit hätte, würde ich jeden Tag Sport treiben.', 'Seandainya saya punya lebih banyak waktu luang, saya akan berolahraga setiap hari.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(39, 4, 5, 'Korespondensi Profesional & Wawancara Kerja di Jerman', 'de-job-interview-and-formal-email', 'Conversation', 'Advanced', 'Dalam korespondensi formal di Jerman, gunakan salam pembuka resmi: \'Sehr geehrte Damen und Herren\' (jika nama tidak diketahui) atau \'Sehr geehrte Frau [Nama]\' / \'Sehr geehrter Herr [Nama]\'. Penutup surat resmi WAJIB menggunakan \'Mit freundlichen Grüßen\'. Dalam wawancara kerja, tekankan keandalan (Zuverlässigkeit) dan kualifikasi terstruktur.', 'Sehr geehrte Frau Schmidt, mit großem Interesse bewerbe ich mich um die ausgeschriebene Stelle als Projektmanager.', 'Yang terhormat Ibu Schmidt, dengan minat besar saya mengajukan lamaran untuk posisi yang dibuka sebagai Manajer Proyek.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(40, 4, 5, 'Kata Majemuk (Komposita) & Analisis Teks Jerman', 'de-complex-compound-nouns-reading', 'Reading', 'Advanced', 'Bahasa Jerman terkenal dengan pembentukan kata majemuk yang panjang (Komposita) dari penggabungan beberapa kata. Gender kata majemuk SELALU ditentukan oleh kata terakhir (Grundwort). Contoh: das Rind + das Fleisch + das Etikett -> das Rindfleischetikett. Kemampuan membedah kata dasar mempermudah membaca artikel akademik dan berita.', 'Die Geschwindigkeitsbegrenzung auf den Autobahnen bleibt ein heiß diskutiertes Thema.', 'Pembatasan batas kecepatan di jalan tol Autobahn tetap menjadi topik yang diperdebatkan hangat.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(41, 5, 5, 'Dasar Huruf Hiragana & Katakana', 'ja-hiragana-katakana-mastery', 'Pronunciation', 'Beginner', 'Sistem tulisan dasar Jepang mencakup Hiragana (untuk kata asli Jepang dan tata bahasa) serta Katakana (untuk kata serapan asing / gairaigo). Masing-masing terdiri dari 46 karakter dasar dengan 5 bunyi vokal utama: a (あ), i (い), u (う), e (え), o (お). Tanda Dakuten (゛) dan Handakuten (゜) mengubah bunyi konsonan (k -> g, s -> z, t -> d, h -> b/p).', 'ひらがなとカタカナをまいにちれんしゅうします。', 'Saya berlatih hiragana dan katakana setiap hari.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(42, 5, 5, 'Sapaan Harian & Ungkapan Waktu (挨拶と時間)', 'ja-daily-greetings-time', 'Vocabulary', 'Beginner', 'Sapaan harian penting: おはようございます (selamat pagi - sopan), こんにちは (halo siang), こんばんは (selamat malam), おやすみなさい (selamat tidur), ありがとうございます (terima kasih). Untuk jam, gunakan angka + じ (ji), misalnya 3:00 = さんじ (san-ji). Untuk menit, gunakan angka + ふん/ぷん (fun/pun).', 'おはようございます。いま、なんじですか。', 'Selamat pagi. Sekarang jam berapa?', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(43, 5, 5, 'Perkenalan Diri (自己紹介 Jikoshoukai)', 'ja-self-introduction-jikoshoukai', 'Conversation', 'Beginner', 'Pola standar Jikoshoukai: Awali dengan \'初めまして\' (Hajimemashite - Senang pertama kali bertemu). Sebutkan nama: \'[Nama] と申します / です\'. Sebutkan negara/pekerjaan: \'インドネシアから来ました\' (Saya datang dari Indonesia). Akhiri dengan \'どうぞよろしくお願いします\' (Mohon bimbingan dan kerja samanya).', '初めまして、田中です。どうぞよろしくお願いします。', 'Senang berkenalan dengan Anda, saya Tanaka. Mohon bimbingan dan kerja samanya.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(44, 5, 5, 'Partikel Penting: は (wa), を (o), に (ni), で (de)', 'ja-fundamental-particles', 'Grammar', 'Beginner', 'Partikel menentukan fungsi kata dalam kalimat. は (wa) menandai topik. を (o) menandai objek langsung. に (ni) menandai waktu spesifik atau tujuan gerak. で (de) menandai tempat terjadinya aksi atau alat/kendaraan yang digunakan. Contoh: \'図書館で本を読みます\' (Membaca buku di perpustakaan).', 'わたしは毎朝七時に電車で学校へ行きます。', 'Saya pergi ke sekolah dengan kereta pada jam 7 setiap pagi.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(45, 5, 5, 'Bentuk Te-Form (て形) & Permohonan Sopan (〜てください)', 'ja-verb-te-form-requests', 'Grammar', 'Intermediate', 'Bentuk Te (て形) adalah bentuk konjugasi paling penting dalam bahasa Jepang. Te-form digunakan untuk menyambung kalimat, menyatakan aksi yang sedang berlangsung (〜ています), meminta tolong secara sopan (〜てください), dan meminta izin (〜てもいいですか).', 'すみませんが、もう少しゆっくり話してください。', 'Mohon maaf, tolong berbicara sedikit lebih pelan.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(46, 5, 5, 'Percakapan Berbelanja di Minimarket (コンビニ会話)', 'ja-convenience-store-shopping', 'Vocabulary', 'Intermediate', 'Saat berbelanja di konbini Jepang, kasir sering bertanya: \'袋はご利用ですか？\' (Apakah perlu kantong plastik? Jawab: \'はい、お願いします\' atau \'大丈夫です\'), \'お弁当温めますか？\' (Apakah bento-nya mau dihangatkan? Jawab: \'お願いします\'). Kata \'これ、いくらですか\' berarti \'ini harganya berapa?\'.', 'このお弁当を温めて、お箸を一膳つけてください。', 'Tolong hangatkan bento ini dan berikan sepasang sumpit.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(47, 5, 5, 'Semangat Keramahan Omotenashi (おもてなし) & Etika Budaya', 'ja-omotenashi-hospitality-reading', 'Reading', 'Intermediate', '「おもてなし」とは、見返りを求めず、相手の立場に立って心を込めて接客や歓迎をする日本の伝統的な精神です。旅館やレストランでの丁寧な対応だけでなく、電車内でのマナーや街の清潔さにもこの精神が表れています。相手への気配りと感謝の心が根底にあります。', '日本の「おもてなし」の心は、訪れる世界中の観光客を魅了しています。', 'Jiwa keramahan \"Omotenashi\" Jepang memikat wisatawan dari seluruh dunia.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(48, 5, 5, 'Menguasai Keigo: Sonkeigo (尊敬語) vs Kenjougo (謙譲語)', 'ja-keigo-honorific-and-humble', 'Grammar', 'Advanced', 'Keigo terbagi menjadi: Sonkeigo (bahasa penghormatan untuk mengangkat tindakan lawan bicara/atasan) dan Kenjougo (bahasa rendah hati untuk merendahkan tindakan diri sendiri di depan atasan). Contoh kata kerja \'pergi/datang\': Normal: 行く/来る, Sonkeigo: いらっしゃる, Kenjougo: 参る (mairu). \'Makan\': 召し上がる vs いただく.', '部長はすでに会議室へいらっしゃいました。', 'Bapak Kepala Bagian sudah tiba/berada di ruang rapat.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(49, 5, 5, 'Etika Telepon & Rapat Bisnis Bahasa Jepang', 'ja-business-meetings-phone-calls', 'Conversation', 'Advanced', 'Saat menerima telepon kantor di Jepang, ucapkan: \'いつもお世話になっております。[Nama Perusahaan]の[Nama Anda]でございます\' (Terima kasih atas kerja samanya selama ini. Saya [Nama] dari [Perusahaan]). Jika rekan sedang tidak di tempat: \'あいにく席を外しております\' (Sayang sekali beliau sedang tidak di tempat).', '大変お世話になっております。本日の打ち合わせの件でご連絡いたしました。', 'Terima kasih banyak atas kerja samanya. Saya menghubungi terkait agenda rapat hari ini.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58'),
(50, 5, 5, 'Memahami Idiom 4 Kanji (四字熟語 Yojijukugo)', 'ja-yojijukugo-idioms-reading', 'Reading', 'Advanced', 'Yojijukugo (四字熟語) adalah idiom 4 kanji dengan makna filosofis yang dalam. Contoh: 一期一会 (Ichigo Ichie - setiap pertemuan adalah momen berharga sekali seumur hidup), 十人十色 (Jūnin Toiro - sepuluh orang sepuluh warna / setiap orang memiliki kepribadian berbeda), 日進月歩 (Nisshin Geppo - kemajuan pesat yang terus berkembang setiap hari).', 'AIの技術は日進月歩で進化を続けています。', 'Teknologi AI terus berevolusi dan mengalami kemajuan pesat dari hari ke hari.', NULL, 1, '2026-08-25 20:34:20', '2026-08-25 20:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_08_24_063510_create_languages_table', 1),
(6, '2026_08_24_063511_create_learning_materials_table', 1),
(7, '2026_08_24_063511_create_user_learning_preferences_table', 1),
(8, '2026_08_24_063512_create_quizzes_table', 1),
(9, '2026_08_24_063513_create_activity_logs_table', 1),
(10, '2026_08_24_063513_create_quiz_attempts_table', 1),
(11, '2026_08_24_063513_create_quiz_questions_table', 1),
(12, '2026_08_24_063513_create_user_progress_table', 1),
(13, '2026_08_24_063514_create_achievements_table', 1),
(14, '2026_08_24_063514_create_daily_challenges_table', 1),
(15, '2026_08_24_063515_create_ai_conversations_table', 1),
(16, '2026_08_24_063515_create_user_challenge_progress_table', 1),
(17, '2026_08_24_070000_create_user_achievements_table', 1),
(18, '2026_08_25_151350_add_role_and_is_active_to_users_table', 1),
(19, '2026_08_26_135500_create_ai_conversation_sessions_table', 2),
(20, '2026_08_26_135501_create_ai_conversation_messages_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('Vocabulary Quiz','Grammar Quiz','Listening Question','Mixed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('Beginner','Intermediate','Advanced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `language_id`, `created_by`, `title`, `category`, `level`, `description`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'English Beginner: Everyday Greetings', 'Vocabulary Quiz', 'Beginner', 'Test your understanding of basic English greetings and polite expressions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(2, 1, 5, 'English Beginner: Simple Present & Daily Routines', 'Grammar Quiz', 'Beginner', 'Practice verb conjugations and subject-verb agreement for daily routines.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(3, 1, 5, 'English Beginner: Restaurant & Food Ordering', 'Mixed', 'Beginner', 'Test your skills in ordering food, asking questions, and requesting the bill.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(4, 1, 5, 'English Beginner: Numbers, Time & Calendar', 'Vocabulary Quiz', 'Beginner', 'Check your knowledge of telling time, days of the week, and ordinal numbers.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(5, 1, 5, 'English Intermediate: Past Continuous & Simple Past', 'Grammar Quiz', 'Intermediate', 'Master interrupted actions and past time clauses with when and while.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(6, 1, 5, 'English Intermediate: Phrasal Verbs Challenge', 'Vocabulary Quiz', 'Intermediate', 'Test your grasp of idiomatic multi-word verbs used in daily English.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(7, 1, 5, 'English Intermediate: Reading & Contextual Idioms', 'Mixed', 'Intermediate', 'Analyze contextual passages and decipher common English expressions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(8, 1, 5, 'English Advanced: Complex & Mixed Conditionals', 'Grammar Quiz', 'Advanced', 'Test mastery of unreal past conditions and present consequences.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(9, 1, 5, 'English Advanced: Diplomatic Business Register', 'Mixed', 'Advanced', 'Evaluate high-level diplomatic, hedging, and negotiation phrasing.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(10, 1, 5, 'English Advanced: Inversion & Cleft Sentences', 'Grammar Quiz', 'Advanced', 'Demonstrate mastery of rhetorical inversion and cleft emphatic structures.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(11, 2, 5, 'Mandarin Beginner: Numbers & Days of the Week', 'Vocabulary Quiz', 'Beginner', 'Test your understanding of Chinese digits (1-10) and weekly days.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(12, 2, 5, 'Mandarin Beginner: Basic Sentences with 是 & 有', 'Grammar Quiz', 'Beginner', 'Master the correct negation and usage of 是 (to be) and 有 (to have).', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(13, 2, 5, 'Mandarin Beginner: Tones & Daily Greetings', 'Mixed', 'Beginner', 'Review pronunciation tones and basic courteous greetings.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(14, 2, 5, 'Mandarin Beginner: Food & Drinks Vocabulary', 'Vocabulary Quiz', 'Beginner', 'Test your food, beverage, and dining vocabulary in Chinese.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(15, 2, 5, 'Mandarin Intermediate: Measure Words (量词)', 'Grammar Quiz', 'Intermediate', 'Identify the right measure word for books, paper, animals, and objects.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(16, 2, 5, 'Mandarin Intermediate: Shopping & Bargaining', 'Vocabulary Quiz', 'Intermediate', 'Test your practical phrases for market shopping and discounts in China.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(17, 2, 5, 'Mandarin Intermediate: Completed Action with 了 (le)', 'Mixed', 'Intermediate', 'Check your grasp of action completion and change of state particles.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(18, 2, 5, 'Mandarin Advanced: 把 (bǎ) & 被 (bèi) Sentences', 'Grammar Quiz', 'Advanced', 'Analyze disposal sentences (把) and passive voice structures (被).', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(19, 2, 5, 'Mandarin Advanced: Business & Workplace Etiquette', 'Mixed', 'Advanced', 'Test formal business Chinese vocabulary and negotiation expressions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(20, 2, 5, 'Mandarin Advanced: Four-Character Idioms (成语)', 'Vocabulary Quiz', 'Advanced', 'Deepen your mastery of traditional Chinese idioms and literary proverbs.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(21, 3, 5, 'Korean Beginner: Hangul Basics & Syllables', 'Vocabulary Quiz', 'Beginner', 'Test your understanding of Korean Hangul vowels, consonants, and word construction.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(22, 3, 5, 'Korean Beginner: Topic (-은/는) vs Subject (-이/가)', 'Grammar Quiz', 'Beginner', 'Test particle placement rules after vowels and consonants.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(23, 3, 5, 'Korean Beginner: Polite Greetings & Daily Expressions', 'Mixed', 'Beginner', 'Evaluate your knowledge of everyday polite Korean interactions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(24, 3, 5, 'Korean Beginner: Numbers (Native vs Sino-Korean)', 'Vocabulary Quiz', 'Beginner', 'Distinguish Native Korean numbers from Sino-Korean numbers.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(25, 3, 5, 'Korean Intermediate: Reasons (-아/어서 vs -(으)니까)', 'Grammar Quiz', 'Intermediate', 'Master the nuanced rules for expressing cause and effect in Korean.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(26, 3, 5, 'Korean Intermediate: Restaurant & Dining Out', 'Vocabulary Quiz', 'Intermediate', 'Test ordering phrases, counters for food, and restaurant etiquette.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(27, 3, 5, 'Korean Intermediate: Future & Intentions (-(으)ㄹ 거예요)', 'Mixed', 'Intermediate', 'Test expressions of future plans, promises, and intentions in Korean.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(28, 3, 5, 'Korean Advanced: Honorific Infixes & Respect (-시-)', 'Grammar Quiz', 'Advanced', 'Master high-level honorific infixes and dedicated honorific vocabulary.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(29, 3, 5, 'Korean Advanced: Business Korean & Formal Reports', 'Mixed', 'Advanced', 'Test formal corporate writing style (Hasipsio-che and Plain form).', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(30, 3, 5, 'Korean Advanced: Proverbs & Cultural Wisdom (속담)', 'Vocabulary Quiz', 'Advanced', 'Analyze traditional Korean proverbs and idiomatic wisdom.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(31, 4, 5, 'German Beginner: Basics, Numbers & Days', 'Vocabulary Quiz', 'Beginner', 'Test your German numbers, days of the week, and basic phrases.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(32, 4, 5, 'German Beginner: Genders & Nominative Articles', 'Grammar Quiz', 'Beginner', 'Test your mastery of German definite articles (der, die, das).', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(33, 4, 5, 'German Beginner: Introductions & W-Fragen', 'Mixed', 'Beginner', 'Practice question words (Wie, Wo, Woher, Was) and personal introductions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(34, 4, 5, 'German Beginner: Family & Household Objects', 'Vocabulary Quiz', 'Beginner', 'Test vocabulary relating to family relationships and household furniture.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(35, 4, 5, 'German Intermediate: Two-Way Prepositions (Wechselpräpositionen)', 'Grammar Quiz', 'Intermediate', 'Master Accusative (movement) vs Dative (location) with 9 prepositions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(36, 4, 5, 'German Intermediate: Transportation & Navigating Cities', 'Vocabulary Quiz', 'Intermediate', 'Evaluate terms for public transit, platforms, and asking directions.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(37, 4, 5, 'German Intermediate: Modal Verbs (Modalverben)', 'Mixed', 'Intermediate', 'Check your conjugations and sentence bracket rules for German modal verbs.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(38, 4, 5, 'German Advanced: Konjunktiv II & Passive Voice', 'Grammar Quiz', 'Advanced', 'Test hypothetical mood forms (wäre, hätte, würde) and passive structures.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(39, 4, 5, 'German Advanced: Professional Business German', 'Mixed', 'Advanced', 'Test formal corporate correspondence and formal letter salutations.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(40, 4, 5, 'German Advanced: Relative Clauses with Prepositions', 'Grammar Quiz', 'Advanced', 'Analyze complex relative clauses with prepositions and noun genders.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(41, 5, 5, 'Japanese Beginner: Basic Hiragana & Greetings', 'Vocabulary Quiz', 'Beginner', 'Test your knowledge of the hiragana syllabary and everyday greetings.', 1, '2026-08-25 20:34:20', '2026-08-25 20:34:20'),
(42, 5, 5, 'Japanese Beginner: Core Particles (は, を, に, で)', 'Grammar Quiz', 'Beginner', 'Test the correct application of case marking particles in Japanese sentences.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(43, 5, 5, 'Japanese Beginner: Self-Introductions (自己紹介)', 'Mixed', 'Beginner', 'Practice the essential phrases used during first meetings in Japan.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(44, 5, 5, 'Japanese Beginner: Katakana & Loanwords (外来語)', 'Vocabulary Quiz', 'Beginner', 'Test your reading of Katakana loanwords borrowed from foreign languages.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(45, 5, 5, 'Japanese Intermediate: Verb Te-Form (て形) & Requests', 'Grammar Quiz', 'Intermediate', 'Test your verb group conjugations into Te-form for polite requests.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(46, 5, 5, 'Japanese Intermediate: Shopping & Convenience Stores', 'Vocabulary Quiz', 'Intermediate', 'Test practical phrases and counters used in Japanese convenience stores.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(47, 5, 5, 'Japanese Intermediate: Desires & Invitations (〜たい, 〜ませんか)', 'Mixed', 'Intermediate', 'Test how to express personal desires and invite friends politely.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(48, 5, 5, 'Japanese Advanced: Keigo (Sonkeigo vs Kenjougo)', 'Grammar Quiz', 'Advanced', 'Distinguish honorific language (尊敬語) from humble language (謙譲語).', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(49, 5, 5, 'Japanese Advanced: Business Telephone Etiquette', 'Mixed', 'Advanced', 'Evaluate formal business telephone conversations and polite set-phrases.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21'),
(50, 5, 5, 'Japanese Advanced: Yojijukugo (四字熟語) & Idioms', 'Vocabulary Quiz', 'Advanced', 'Test understanding of profound four-character Kanji idioms.', 1, '2026-08-25 20:34:21', '2026-08-25 20:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `quiz_id` bigint UNSIGNED NOT NULL,
  `score` int UNSIGNED NOT NULL DEFAULT '0',
  `total_questions` int UNSIGNED NOT NULL DEFAULT '0',
  `correct_answers` int UNSIGNED NOT NULL DEFAULT '0',
  `submitted_answers` json DEFAULT NULL,
  `recommendation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `quiz_id` bigint UNSIGNED NOT NULL,
  `question_type` enum('Multiple Choice','Fill in the Blank','Matching Words','Arrange Sentence','True/False','Translation','Listening Question','Vocabulary Quiz','Grammar Quiz') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `choices` json DEFAULT NULL,
  `correct_answer` json NOT NULL,
  `explanation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `audio_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `point` tinyint UNSIGNED NOT NULL DEFAULT '10',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_type`, `question`, `choices`, `correct_answer`, `explanation`, `audio_url`, `point`, `created_at`, `updated_at`) VALUES
(211, 1, 'Multiple Choice', 'What is the appropriate formal greeting to use at 9:00 AM?', '[\"Good morning\", \"Good afternoon\", \"Good evening\", \"Good night\"]', '[\"Good morning\"]', 'Good morning is used from early morning until noon (12:00 PM).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(212, 1, 'Fill in the Blank', 'When meeting someone for the first time, you say: \"Nice to ______ you.\"', NULL, '[\"meet\"]', 'The complete phrase is \"Nice to meet you\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(213, 1, 'True/False', '\"Good night\" is commonly used as a greeting when arriving at an evening party.', '[\"True\", \"False\"]', '[\"False\"]', '\"Good night\" is a farewell used before going to bed, whereas \"Good evening\" is used upon arrival in the evening.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(214, 2, 'Multiple Choice', 'Choose the correct sentence:', '[\"She drinks coffee every morning.\", \"She drink coffee every morning.\", \"She is drink coffee every morning.\", \"She drinking coffee every morning.\"]', '[\"She drinks coffee every morning.\"]', 'Third-person singular subjects (he, she, it) take verb + s/es in Simple Present.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(215, 2, 'Fill in the Blank', 'They ______ (not / work) on Sundays.', NULL, '[\"do not work\", \"don\'t work\"]', 'For the subject \"They\", use \"do not work\" or \"don\'t work\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(216, 2, 'Multiple Choice', '______ your brother live in London?', '[\"Does\", \"Do\", \"Is\", \"Are\"]', '[\"Does\"]', '\"Your brother\" is third-person singular (he), requiring auxiliary \"Does\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(217, 3, 'Multiple Choice', 'What is the most polite way to ask for a glass of water in a restaurant?', '[\"Could I please have a glass of water?\", \"I want water now.\", \"Bring me water.\", \"Give water to me.\"]', '[\"Could I please have a glass of water?\"]', '\"Could I please have...\" is polite and standard in English hospitality.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(218, 3, 'Fill in the Blank', 'At the end of a meal, you ask the waiter: \"Could we have the ______, please?\"', NULL, '[\"bill\", \"check\"]', '\"Bill\" (British) or \"check\" (American) is used to request the payment slip.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(219, 3, 'True/False', 'Saying \"I want this\" is considered the standard formal way to order at fine dining restaurants.', '[\"True\", \"False\"]', '[\"False\"]', '\"I would like...\" or \"Could I have...\" is preferred over \"I want\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(220, 4, 'Multiple Choice', 'Which day comes immediately after Wednesday?', '[\"Thursday\", \"Tuesday\", \"Friday\", \"Saturday\"]', '[\"Thursday\"]', 'Thursday is the fourth day of the standard work week.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(221, 4, 'Fill in the Blank', 'Half past seven in numbers is ______:30.', NULL, '[\"7\", \"07\"]', 'Half past seven corresponds to 7:30.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(222, 4, 'Multiple Choice', 'The ordinal number for 3 is:', '[\"Third\", \"Three\", \"Threeth\", \"Tripled\"]', '[\"Third\"]', '1st = First, 2nd = Second, 3rd = Third.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(223, 5, 'Multiple Choice', 'While my brother ______ video games, the electricity went out.', '[\"was playing\", \"played\", \"is playing\", \"has played\"]', '[\"was playing\"]', 'Past Continuous (was playing) represents the background ongoing action.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(224, 5, 'Fill in the Blank', 'I was cooking dinner when the phone ______ (ring).', NULL, '[\"rang\"]', 'The simple past of \"ring\" is \"rang\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(225, 5, 'True/False', '\"While\" is generally followed by continuous aspect tenses describing extended duration.', '[\"True\", \"False\"]', '[\"True\"]', '\"While\" connects with continuous duration, e.g., \"While I was working...\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(226, 6, 'Multiple Choice', 'Which phrasal verb means \"to postpone or delay an event\"?', '[\"Put off\", \"Call off\", \"Give up\", \"Take off\"]', '[\"Put off\"]', '\"Put off\" means to postpone. \"Call off\" means to cancel entirely.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(227, 6, 'Fill in the Blank', 'I am really looking ______ to my upcoming trip to Bali next month.', NULL, '[\"forward\"]', '\"Look forward to\" means to anticipate something eagerly.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(228, 6, 'Multiple Choice', 'If you unexpectedly meet an old friend in a grocery store, you ______ them.', '[\"ran into\", \"ran out of\", \"looked up\", \"turned down\"]', '[\"ran into\"]', '\"Run into someone\" means to meet them unexpectedly.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(229, 7, 'Multiple Choice', 'What does the idiom \"bite the bullet\" mean?', '[\"Face a difficult situation with courage\", \"Eat food very quickly\", \"Start a fight with someone\", \"Buy expensive military equipment\"]', '[\"Face a difficult situation with courage\"]', '\"Bite the bullet\" means accepting an unavoidable unpleasant situation.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(230, 7, 'True/False', 'The idiom \"once in a blue moon\" means something happens extremely frequently.', '[\"True\", \"False\"]', '[\"False\"]', '\"Once in a blue moon\" means very rarely.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(231, 7, 'Fill in the Blank', 'To \"break the ______\" means to make people feel more relaxed at the start of a meeting.', NULL, '[\"ice\"]', 'The idiom is \"break the ice\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(232, 8, 'Multiple Choice', 'If I ______ harder in college, I would have a better job right now.', '[\"had studied\", \"studied\", \"have studied\", \"would study\"]', '[\"had studied\"]', 'Mixed conditional (Past action affecting present status): If + Past Perfect, would + Verb 1.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(233, 8, 'Fill in the Blank', 'Had you informed us earlier, we ______ have modified the schedule.', NULL, '[\"would\", \"could\"]', 'Inverted third conditional: \"Had you informed us... we would have modified...\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(234, 8, 'Multiple Choice', 'Choose the grammatically sound subjunctive sentence:', '[\"The manager insisted that he be present at the review.\", \"The manager insisted that he is present at the review.\", \"The manager insisted that he was being present at the review.\", \"The manager insisted that he will present at the review.\"]', '[\"The manager insisted that he be present at the review.\"]', 'Mandative subjunctive requires base form verb (be) regardless of person.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(235, 9, 'Multiple Choice', 'Which statement is the most diplomatic refusal in a formal negotiation?', '[\"We appreciate the proposal; however, budget constraints preclude us from proceeding at this price point.\", \"Your price is way too high and we refuse to pay.\", \"No way, we will never accept these conditions.\", \"This deal is bad for us.\"]', '[\"We appreciate the proposal; however, budget constraints preclude us from proceeding at this price point.\"]', 'Diplomatic register softens disagreement while maintaining professional clarity.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(236, 9, 'True/False', 'In academic discourse, \"hedging\" refers to making cautious, non-absolute claims supported by evidence.', '[\"True\", \"False\"]', '[\"True\"]', 'Hedging uses modal qualifiers (e.g. suggests, may indicate) to avoid dogmatic assertions.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(237, 9, 'Fill in the Blank', 'With all ______ respect, I believe our initial calculations were more precise.', NULL, '[\"due\"]', 'The standard polite formula is \"With all due respect\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(238, 10, 'Multiple Choice', 'Rarely ______ such an extraordinary display of talent in a junior developer.', '[\"have I witnessed\", \"I have witnessed\", \"I witnessed\", \"did I witnessed\"]', '[\"have I witnessed\"]', 'Negative/restrictive adverbs (Rarely, Seldom, Never) trigger subject-auxiliary inversion.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(239, 10, 'Fill in the Blank', 'No sooner had she arrived at the airport ______ the flight was announced.', NULL, '[\"than\"]', '\"No sooner... than...\" is the correlative conjunction pairing for inverted past sequences.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(240, 10, 'Multiple Choice', 'Which is a correct it-cleft sentence emphasizing the founder?', '[\"It was Elena who spearheaded the entire green initiative.\", \"Elena it was who spearheaded the entire green initiative.\", \"That Elena spearheaded the initiative was it.\", \"It spearheaded Elena who the initiative.\"]', '[\"It was Elena who spearheaded the entire green initiative.\"]', 'It-cleft structure: It + form of be + emphasized element + who/that clause.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(241, 11, 'Multiple Choice', 'Which character represents the number 8 in Mandarin?', '[\"八 (bā)\", \"四 (sì)\", \"六 (liù)\", \"十 (shí)\"]', '[\"八 (bā)\"]', '八 (bā) is eight, 四 is four, 六 is six, 十 is ten.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(242, 11, 'Fill in the Blank', 'Hari Rabu dalam bahasa Mandarin adalah 星期______ (xīngqī...).', NULL, '[\"三\", \"san\", \"sān\"]', '星期三 (xīngqīsān) adalah hari Rabu.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(243, 11, 'True/False', 'Hari Minggu dalam bahasa Mandarin disebut 星期七 (xīngqīqī).', '[\"True\", \"False\"]', '[\"False\"]', 'Hari Minggu disebut 星期日 (xīngqīrì) atau 星期天 (xīngqītiān), bukan 星期七.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(244, 12, 'Multiple Choice', 'Bagaimana bentuk negatif yang benar untuk \"我有中文书\" (Saya punya buku Mandarin)?', '[\"我没有中文书\", \"我不有中文书\", \"我不是中文书\", \"我无有中文书\"]', '[\"我没有中文书\"]', 'Kata 有 (yǒu) SELALU dinegasikan dengan 没有 (méiyǒu), tidak pernah 不有.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(245, 12, 'Fill in the Blank', '他______印尼人 (Tā bú shì yìnní rén - Dia bukan orang Indonesia).', NULL, '[\"不是\", \"bu shi\", \"bú shì\"]', 'Bentuk negatif dari 是 adalah 不是 (bú shì).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(246, 12, 'Multiple Choice', 'Manakah kalimat tanya yang benar untuk \"Apakah kamu seorang guru?\"', '[\"你是老师吗？\", \"你有老师吗？\", \"你是不是有老师？\", \"你老师在吗？\"]', '[\"你是老师吗？\"]', 'Subjek + 是 + Profesi + 吗 adalah pola pertanyaan ya/tidak standar.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(247, 13, 'Multiple Choice', 'Apa arti dari sapaan \"早上好\" (zǎoshang hǎo)?', '[\"Selamat pagi\", \"Selamat malam\", \"Sampai jumpa\", \"Terima kasih\"]', '[\"Selamat pagi\"]', '早上好 (zǎoshang hǎo) berarti selamat pagi.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(248, 13, 'True/False', 'Mandarin memiliki 4 nada utama dan 1 nada netral.', '[\"True\", \"False\"]', '[\"True\"]', 'Mandarin memiliki nada 1 (datar), 2 (naik), 3 (turun-naik), 4 (turun), dan nada netral (ringan).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(249, 13, 'Fill in the Blank', 'Balasan yang tepat untuk \"谢谢\" (xièxie) adalah \"不______\" (bú kèqi).', NULL, '[\"客气\", \"keqi\", \"kèqi\"]', '不客气 (bú kèqi) berarti \"sama-sama / jangan sungkan\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(250, 14, 'Multiple Choice', 'Apa arti kata \"茶\" (chá) dan \"水\" (shuǐ)?', '[\"Teh dan Air\", \"Kopi dan Teh\", \"Air dan Nasi\", \"Jus dan Susu\"]', '[\"Teh dan Air\"]', '茶 adalah teh, dan 水 adalah air.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(251, 14, 'Fill in the Blank', 'Saya ingin makan nasi goreng: 我想吃炒______ (Wǒ xiǎng chī chǎo...).', NULL, '[\"饭\", \"fan\", \"fàn\"]', '炒饭 (chǎofàn) adalah nasi goreng.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(252, 14, 'Multiple Choice', 'Kata kerja untuk \"minum\" dalam bahasa Mandarin adalah:', '[\"喝 (hē)\", \"吃 (chī)\", \"买 (mǎi)\", \"看 (kàn)\"]', '[\"喝 (hē)\"]', '喝 (hē) = minum, 吃 (chī) = makan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(253, 15, 'Multiple Choice', 'Pilihlah kata penggolong (量词) yang tepat untuk \"dua buah buku\" (两___书):', '[\"本 (běn)\", \"个 (gè)\", \"张 (zhāng)\", \"条 (tiáo)\"]', '[\"本 (běn)\"]', '本 (běn) adalah measure word khusus untuk buku atau jilidan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(254, 15, 'Fill in the Blank', 'Untuk selembar kertas atau sebuah meja datar, gunakan kata penggolong 一______纸 (yī ... zhǐ).', NULL, '[\"张\", \"zhang\", \"zhāng\"]', '张 (zhāng) digunakan untuk benda datar dan tipis seperti kertas, tiket, meja.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(255, 15, 'Multiple Choice', 'Kata penggolong \"条\" (tiáo) paling tepat digunakan untuk benda yang berbentuk:', '[\"Panjang dan fleksibel (celana, ikan, jalan, sungai)\", \"Buku dan majalah\", \"Kendaraan bermotor\", \"Bangunan tinggi\"]', '[\"Panjang dan fleksibel (celana, ikan, jalan, sungai)\"]', '条 (tiáo) digunakan untuk objek panjang seperti 一条鱼 (seekor ikan), 一条裤子 (sehelai celana).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(256, 16, 'Multiple Choice', 'Jika toko memasang tanda \"打八折\" (dǎ bā zhé), berapa diskon yang Anda dapatkan?', '[\"Diskon 20% (bayar 80%)\", \"Diskon 80% (bayar 20%)\", \"Diskon 8%\", \"Beli 8 gratis 1\"]', '[\"Diskon 20% (bayar 80%)\"]', 'Dalam sistem Tiongkok, 打八折 berarti Anda membayar 80% dari harga asli, sehingga diskonnya adalah 20%.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(257, 16, 'Fill in the Blank', '\"太贵了，便宜一点吧！\" Kata \"便宜\" (piányi) memiliki arti ______.', NULL, '[\"murah\", \"lebih murah\"]', '便宜 (piányi) berarti murah.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(258, 16, 'True/False', '\"买单\" (mǎidān) digunakan untuk meminta tagihan pembayaran di restoran.', '[\"True\", \"False\"]', '[\"True\"]', '买单 (mǎidān) atau 结账 (jiézhàng) adalah ungkapan standar meminta tagihan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(259, 17, 'Multiple Choice', 'Manakah kalimat yang menyatakan \"Saya sudah makan siang\"?', '[\"我吃午饭了。\", \"我在吃午饭。\", \"我要吃午饭。\", \"我不吃午饭。\"]', '[\"我吃午饭了。\"]', 'Partikel 了 di akhir kalimat menandakan aksi telah selesai dilakukan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(260, 17, 'Fill in the Blank', 'Untuk menyangkal aksi lampau (misal: belum makan), gunakan: 我______吃 (Wǒ ... chī).', NULL, '[\"没\", \"没有\", \"mei\", \"meiyou\", \"méiyǒu\"]', 'Gunakan 没 atau 没有 sebelum kata kerja untuk menyatakan belum melakukan tindakan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(261, 17, 'True/False', 'Partikel 了 selalu berarti bentuk lampau dan tidak bisa digunakan untuk perubahan kondisi saat ini.', '[\"True\", \"False\"]', '[\"False\"]', '了 juga berfungsi sebagai modal particle yang menandakan perubahan status (change of state), misal 下雨了 (sudah mulai turun hujan).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(262, 18, 'Multiple Choice', 'Susun kalimat 把 yang benar untuk \"Dia meminum habis kopi itu\":', '[\"他把咖啡喝完了。\", \"他咖啡把喝完了。\", \"他喝把咖啡完了。\", \"把咖啡他喝完了。\"]', '[\"他把咖啡喝完了。\"]', 'Struktur: Subjek (他) + 把 + Objek (咖啡) + Verb (喝) + Result Complement (完了).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(263, 18, 'Fill in the Blank', 'Apel itu telah dimakan oleh adik: 苹果______弟弟吃了 (Píngguǒ ... dìdi chī le).', NULL, '[\"被\", \"bei\", \"bèi\"]', 'Partikel 被 (bèi) menandai kalimat pasif.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(264, 18, 'Multiple Choice', 'Kapan struktur 把 (bǎ) TIDAK BOLEH digunakan?', '[\"Ketika kata kerja tidak memberikan dampak/perubahan kondisi pada objek (misal: 喜欢, 知道, 看见)\", \"Ketika objek dipindahkan ke tempat lain\", \"Ketika objek mengalami perubahan bentuk fisik\", \"Ketika kalimat merupakan instruksi tindakan nyata\"]', '[\"Ketika kata kerja tidak memberikan dampak/perubahan kondisi pada objek (misal: 喜欢, 知道, 看见)\"]', 'Kata kerja statis/kognitif tanpa dampak nyata pada objek tidak dapat menggunakan 把.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(265, 19, 'Multiple Choice', 'Kata sopan formal untuk menyebut \"Perusahaan Anda\" dalam komunikasi bisnis adalah:', '[\"贵公司 (guì gōngsī)\", \"你公司 (nǐ gōngsī)\", \"这公司 (zhè gōngsī)\", \"公公司 (gōng gōngsī)\"]', '[\"贵公司 (guì gōngsī)\"]', '贵公司 (guì gōngsī) adalah sebutan hormat standar untuk perusahaan mitra.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(266, 19, 'Fill in the Blank', 'Untuk menyatakan \"mencapai kesepakatan bersama\", gunakan frasa 达成______ (dáchéng gòngshí).', NULL, '[\"共识\", \"gongshi\", \"gòngshí\"]', '达成共识 (dáchéng gòngshí) berarti mencapai konsensus / kesepakatan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(267, 19, 'True/False', '\"合作愉快\" (hézuò yúkuài) biasa diucapkan saat menandatangani kerja sama yang sukses.', '[\"True\", \"False\"]', '[\"True\"]', '合作愉快 berarti \"senang dapat bekerja sama dengan baik\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(268, 20, 'Multiple Choice', 'Apa arti dari peribahasa 成语 \"一石二鸟\" (yī shí èr niǎo)?', '[\"Satu tindakan menyelesaikan dua hal sekaligus (sekali dayung dua pulau terlampaui)\", \"Menyerah di tengah jalan karena kesulitan\", \"Membuang-buang waktu tanpa hasil\", \"Melihat burung di atas batu\"]', '[\"Satu tindakan menyelesaikan dua hal sekaligus (sekali dayung dua pulau terlampaui)\"]', '一石二鸟 secara harfiah \"satu batu dua burung\", maknanya mencapai dua tujuan sekaligus.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(269, 20, 'Fill in the Blank', 'Peribahasa \"Di mana bumi dipijak, di situ langit dijunjung\" dalam Mandarin adalah 入乡随______ (rù xiāng suí...).', NULL, '[\"俗\", \"su\", \"sú\"]', '入乡随俗 (rù xiāng suí sú) berarti beradaptasi dengan adat istiadat setempat.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(270, 20, 'Multiple Choice', 'Chengyu yang bermakna \"pantang menyerah dan terus berusaha tanpa henti\" adalah:', '[\"坚持不懈 (jiānchí bú xiè)\", \"半途而废 (bàn tú ér fèi)\", \"画蛇添足 (huà shé tiān zú)\", \"掩耳盗铃 (yǎn ěr dào líng)\"]', '[\"坚持不懈 (jiānchí bú xiè)\"]', '坚持不懈 berarti gigih tekun tanpa kenal lelah.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(271, 21, 'Multiple Choice', 'Huruf Hangul manakah yang melambangkan vokal [a]?', '[\"ㅏ\", \"ㅓ\", \"ㅗ\", \"ㅜ\"]', '[\"ㅏ\"]', 'ㅏ adalah vokal [a], ㅓ adalah [eo], ㅗ adalah [o], ㅜ adalah [u].', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(272, 21, 'Fill in the Blank', 'Konsonan akhir pada suku kata Hangul disebut ______ (tulis dalam romaji atau hangul).', NULL, '[\"batchim\", \"받침\"]', 'Konsonan penutup bawah suku kata disebut 받침 (batchim).', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(273, 21, 'True/False', 'Karakter \"ㅇ\" di awal suku kata (misal: 아) tidak memiliki bunyi konsonan dan hanya menjadi penampung vokal.', '[\"True\", \"False\"]', '[\"True\"]', 'Jika di awal suku kata, ㅇ adalah silent consonant; jika di akhir suku kata (batchim), ㅇ berbunyi [ng].', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(274, 22, 'Multiple Choice', 'Isilah partikel topik yang tepat: \"저 (saya) + [partikel] = ______\"', '[\"저는\", \"저은\", \"저이\", \"저을\"]', '[\"저는\"]', 'Karena \"저\" berakhiran huruf vokal, gunakan partikel topik \"는\" -> 저는.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(275, 22, 'Fill in the Blank', 'Isilah partikel subjek untuk kata berakhiran konsonan: 책 (buku) + [partikel] = 책______.', NULL, '[\"이\", \"i\"]', 'Kata yang berakhiran batchim (konsonan) menggunakan partikel subjek \"이\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(276, 22, 'Multiple Choice', 'Manakah pasangan kata dan partikel yang keliru?', '[\"사람는 (orang)\", \"선생님은 (guru)\", \"날씨가 (cuaca)\", \"이름이 (nama)\"]', '[\"사람는 (orang)\"]', '사람 berakhiran batchim \"ㅁ\", sehingga harus menggunakan \"은\" (사람은), bukan \"는\".', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(277, 23, 'Multiple Choice', 'Apa ungkapan sopan yang tepat untuk mengucapkan terima kasih?', '[\"감사합니다\", \"미안합니다\", \"안녕\", \"실례합니다\"]', '[\"감사합니다\"]', '감사합니다 (gamsahamnida) adalah ucapan terima kasih formal sopan.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(278, 23, 'Fill in the Blank', 'Ketika berpisah dengan orang yang akan tinggal di tempat, ucapkan: \"안녕히 ______세요\" (tinggallah dengan damai).', NULL, '[\"계\", \"gye\"]', '안녕히 계세요 (annyeonghi gyeseyo) diucapkan kepada orang yang tetap tinggal.', NULL, 10, '2026-08-26 06:48:13', '2026-08-26 06:48:13'),
(279, 23, 'True/False', '죄송합니다 (joesonghamnida) digunakan untuk meminta maaf secara sopan.', '[\"True\", \"False\"]', '[\"True\"]', '죄송합니다 adalah bentuk permintaan maaf formal dan sopan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(280, 24, 'Multiple Choice', 'Sistem angka manakah yang digunakan untuk menyebutkan menit (분) dan uang (원)?', '[\"Sino-Korean (일, 이, 삼, 사...)\", \"Native Korean (하나, 둘, 셋, 넷...)\", \"Campuran acak\", \"Angka Romawi\"]', '[\"Sino-Korean (일, 이, 삼, 사...)\"]', 'Menit, uang, tanggal, dan nomor telepon menggunakan sistem Sino-Korean.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(281, 24, 'Fill in the Blank', 'Sebutkan angka 3 dalam sistem Native Korean: ______ (tulis dalam romaji atau hangul).', NULL, '[\"셋\", \"set\"]', '하나 (1), 둘 (2), 셋 (3).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(282, 24, 'Multiple Choice', 'Bagaimana cara menyebutkan jam 4 (4:00)?', '[\"네 시\", \"사 시\", \"셋 시\", \"삼 시\"]', '[\"네 시\"]', 'Jam menggunakan Native Korean. Angka 넷 berubah menjadi bentuk pemendekan \"네\" di depan counter \"시\" (네 시).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(283, 25, 'Multiple Choice', 'Manakah kalimat perintah/ajakan yang tata bahasanya BENAR?', '[\"날씨가 추우니까 따뜻하게 입으세요.\", \"날씨가 추워서 따뜻하게 입으세요.\", \"비가 와서 우산을 쓰세요.\", \"시간이 없어서 빨리 갑시다.\"]', '[\"날씨가 추우니까 따뜻하게 입으세요.\"]', 'Akhiran -아/어서 TIDAK BISA diikuti kalimat perintah (-세요) atau ajakan (-ㅂ시다). Wajib gunakan -(으)니까.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(284, 25, 'Fill in the Blank', 'Senang bertemu denganmu: 만나서 반갑______ (akhiri dengan bentuk haeyoche).', NULL, '[\"습니다\", \"습니다.\", \"습니다!\", \"습니다\"]', '만나서 반갑습니다 atau 만나서 반가워요.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(285, 25, 'True/False', 'Bentuk lampau (-았/었-) boleh digabungkan langsung di dalam klausa -아/어서 (contoh: 밥을 먹었어서 배불러요).', '[\"True\", \"False\"]', '[\"False\"]', '-아/어서 tidak boleh ditempeli penanda lampau -았/었-. Kalimat yang benar: 밥을 먹어서 배불러요.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(286, 26, 'Multiple Choice', 'Kata satuan (counter) untuk memesan \"satu porsi\" makanan adalah:', '[\"인분 (inbun)\", \"개 (gae)\", \"병 (byeong)\", \"잔 (jan)\"]', '[\"인분 (inbun)\"]', '1인분 (il-inbun) berarti 1 porsi makanan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(287, 26, 'Fill in the Blank', 'Untuk meminta tolong memberikan air putih: \"물 좀 ______\" (berikanlah tolong).', NULL, '[\"주세요\", \"juseyo\"]', 'Ungkapan standar meminta sesuatu adalah [Kata Benda] + 주세요.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(288, 26, 'Multiple Choice', 'Apa arti kata \"포장해 주세요\" (pojanghae juseyo)?', '[\"Tolong bungkus untuk dibawa pulang (take away)\", \"Tolong panaskan makanan ini\", \"Tolong beri saya sendok baru\", \"Tolong batalkan pesanan saya\"]', '[\"Tolong bungkus untuk dibawa pulang (take away)\"]', '포장 (pojang) berarti pembungkusan / takeaway.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(289, 27, 'Multiple Choice', 'Ubah kata kerja \"가다\" (pergi) menjadi bentuk masa depan (akan pergi):', '[\"갈 거예요\", \"갔어요\", \"가고 있어요\", \"가세요\"]', '[\"갈 거예요\"]', '가다 + -ㄹ 거예요 = 갈 거예요 (akan pergi).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(290, 27, 'Fill in the Blank', 'Akhiran -(으)려고 하다 digunakan untuk menyatakan ______ (rencana/niat).', NULL, '[\"niat\", \"rencana\", \"keinginan\"]', '-(으)려고 하다 menyatakan niat atau rencana yang hendak dilakukan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(291, 27, 'True/False', '\"내일 친구를 만날 거예요\" berarti \"Besok saya akan bertemu teman\".', '[\"True\", \"False\"]', '[\"True\"]', '내일 (besok) + 친구를 (teman) + 만날 거예요 (akan bertemu).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(292, 28, 'Multiple Choice', 'Bentuk honorifik terhormat dari kata kerja \"먹다\" (makan) untuk orang yang dihormati adalah:', '[\"드시다 / 잡수시다\", \"먹으시다\", \"주시다\", \"계시다\"]', '[\"드시다 / 잡수시다\"]', '드시다 atau 잡수시다 adalah bentuk honorifik khusus pengganti 먹다.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(293, 28, 'Fill in the Blank', 'Bentuk terhormat dari kata \"나이\" (usia) untuk orang tua adalah ______ (seongham/yeonse).', NULL, '[\"연세\", \"yeonse\"]', '연세 (yeonse) adalah sebutan terhormat untuk usia kakek/nenek/orang tua.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(294, 28, 'Multiple Choice', 'Partikel subjek penghormatan pengganti \"-이/가\" untuk orang yang sangat dihormati adalah:', '[\"께서 (kkeseo)\", \"에게 (ege)\", \"한테 (hante)\", \"보다 (boda)\"]', '[\"께서 (kkeseo)\"]', '께서 adalah partikel subjek penghormatan (contoh: 할아버지께서).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(295, 29, 'Multiple Choice', 'Dalam laporan resmi atau artikel tertulis, gaya bahasa apakah yang baku digunakan?', '[\"Bentuk dasar tertulis / Haerache (-ㄴ/는다, -다)\", \"Bentuk santai Banmal (-아/어)\", \"Bentuk slang internet\", \"Bentuk pertanyaan santai (-냐)\"]', '[\"Bentuk dasar tertulis / Haerache (-ㄴ/는다, -다)\"]', 'Gaya tulisan laporan, surat kabar, dan karya ilmiah Korea menggunakan bentuk netral -ㄴ/는다.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(296, 29, 'True/False', 'Frasa \"검토해 주시기 바랍니다\" berarti \"Mohon berkenan untuk meninjau/memeriksa hal ini\".', '[\"True\", \"False\"]', '[\"True\"]', 'Ini adalah frasa standar email bisnis di Korea.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(297, 29, 'Fill in the Blank', 'Kata benda terhormat untuk menyebut \"nama\" klien/atasan adalah ______ (seongham).', NULL, '[\"성함\", \"seongham\"]', '성함 (seongham) adalah bentuk honorifik dari 이름 (nama).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(298, 30, 'Multiple Choice', 'Apa arti dari peribahasa \"시작이 반이다\" (Sijagi ban-ida)?', '[\"Memulai adalah separuh perjalanan (langkah awal sangat menentukan keberhasilan)\", \"Jangan pernah memulai hal yang sulit\", \"Uang adalah segalanya\", \"Makanan enak membuat hati senang\"]', '[\"Memulai adalah separuh perjalanan (langkah awal sangat menentukan keberhasilan)\"]', '시작 (awal) + 반 (setengah) -> mengambil langkah awal berarti telah menyelesaikan separuh kesulitan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(299, 30, 'Fill in the Blank', 'Lengkapi peribahasa: \"가는 말이 고와야 ______ 말이 곱다\" (Jika perkataan yang diucapkan baik, perkataan yang datang membalas pun akan baik).', NULL, '[\"오는\", \"oneun\"]', '가는 말 (kata yang pergi) vs 오는 말 (kata yang datang kembali).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(300, 30, 'Multiple Choice', 'Peribahasa \"발 없는 말이 천 리 간다\" mengajarkan kita tentang:', '[\"Hati-hati dalam berbicara karena perkataan atau gosip menyebar dengan sangat cepat\", \"Kuda yang cepat bisa berlari jauh\", \"Belajar berjalan sejak dini\", \"Pentingnya menjaga kesehatan kaki\"]', '[\"Hati-hati dalam berbicara karena perkataan atau gosip menyebar dengan sangat cepat\"]', 'Perkataan (말) tanpa kaki bisa berjalan seribu mil, mengingatkan pentingnya menjaga ucapan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(301, 31, 'Multiple Choice', 'Bagaimana cara mengucapkan angka 24 dalam bahasa Jerman?', '[\"vierundzwanzig\", \"zwanzigvier\", \"vierzehn\", \"zweivierzig\"]', '[\"vierundzwanzig\"]', 'Satuan disebut sebelum puluhan: vier (4) + und (dan) + zwanzig (20) = vierundzwanzig.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(302, 31, 'Fill in the Blank', 'Hari Sabtu dalam bahasa Jerman adalah ______ (Samstag/Sonntag).', NULL, '[\"Samstag\", \"Sonnabend\"]', 'Samstag adalah hari Sabtu, sedangkan Sonntag adalah hari Minggu.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(303, 31, 'True/False', 'Semua kata benda dalam bahasa Jerman harus selalu diawali dengan huruf kapital.', '[\"True\", \"False\"]', '[\"True\"]', 'Ini adalah aturan ortografi mutlak dalam bahasa Jerman.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(304, 32, 'Multiple Choice', 'Pilihlah artikel definit yang benar untuk kata benda: ___ Tisch (meja), ___ Frau (wanita), ___ Kind (anak):', '[\"der Tisch, die Frau, das Kind\", \"das Tisch, der Frau, die Kind\", \"die Tisch, das Frau, der Kind\", \"der Tisch, das Frau, die Kind\"]', '[\"der Tisch, die Frau, das Kind\"]', 'Tisch = maskulin (der), Frau = feminin (die), Kind = netral (das).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(305, 32, 'Fill in the Blank', 'Artikel jamak (plural) nominatif untuk semua kata benda di Jerman adalah ______ (der/die/das).', NULL, '[\"die\"]', 'Bentuk plural nominatif selalu menggunakan artikel \"die\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(306, 32, 'Multiple Choice', 'Artikel indefinit untuk kata benda netral tunggal (misal: sebuah buku / Buch) adalah:', '[\"ein\", \"eine\", \"einen\", \"einem\"]', '[\"ein\"]', 'Maskulin & netral nominatif menggunakan \"ein\", sedangkan feminin menggunakan \"eine\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(307, 33, 'Multiple Choice', '\"______ kommen Sie?\" - \"Ich komme aus Indonesien.\"', '[\"Woher\", \"Wo\", \"Wohin\", \"Wie\"]', '[\"Woher\"]', 'Woher menanyakan asal (\"dari mana\").', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(308, 33, 'Fill in the Blank', 'Wie heißen ______? (Siapa nama Anda? - kata ganti formal).', NULL, '[\"Sie\"]', 'Sie (dengan S kapital) adalah kata ganti hormat untuk \"Anda\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(309, 33, 'True/False', 'Dalam kalimat tanya dengan kata tanya (W-Frage), kata kerja selalu berada pada posisi ke-2.', '[\"True\", \"False\"]', '[\"True\"]', 'Posisi 1: W-Wort, Posisi 2: Konjugiertes Verb, Posisi 3: Subjekt.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(310, 34, 'Multiple Choice', 'Apa arti kata \"die Geschwister\"?', '[\"Saudara kandung (kakak/adik)\", \"Orang tua\", \"Kakek-nenek\", \"Tetangga\"]', '[\"Saudara kandung (kakak/adik)\"]', 'die Geschwister merujuk pada saudara kandung secara kolektif.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(311, 34, 'Fill in the Blank', 'Ayah dan ibu secara kolektif disebut die ______ (orang tua).', NULL, '[\"Eltern\"]', 'die Eltern adalah orang tua.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(312, 34, 'Multiple Choice', 'Benda dapur \"der Kühlschrank\" berarti:', '[\"Kulkas / lemari es\", \"Kompor\", \"Mesin cuci\", \"Piring\"]', '[\"Kulkas / lemari es\"]', 'Kühl (dingin) + Schrank (lemari) = kulkas.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(313, 35, 'Multiple Choice', '\"Ich gehe in ______ Park (der Park)\" - Perpindahan gerak (Akkusativ):', '[\"den\", \"dem\", \"der\", \"das\"]', '[\"den\"]', 'Pertanyaan \"Wohin?\" memicu Akkusativ maskulin: der -> den.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(314, 35, 'Fill in the Blank', '\"Das Buch liegt auf ______ Tisch (der Tisch)\" - Lokasi diam (Dativ): auf ______ Tisch.', NULL, '[\"dem\"]', 'Pertanyaan \"Wo?\" memicu Dativ maskulin: der -> dem.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(315, 35, 'True/False', 'Kata kerja \"stellen\" (meletakkan berdiri) selalu membutuhkan kasus Akkusativ karena merupakan aksi gerak.', '[\"True\", \"False\"]', '[\"True\"]', 'stellen, legen, setzen berpasangan dengan Akkusativ; stehen, liegen, sitzen berpasangan dengan Dativ.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(316, 36, 'Multiple Choice', 'Jika Anda harus berpindah/ganti kereta di suatu stasiun, kata kerja yang digunakan adalah:', '[\"umsteigen\", \"einsteigen\", \"aussteigen\", \"abfahren\"]', '[\"umsteigen\"]', 'umsteigen = transit/ganti kereta, einsteigen = naik kereta, aussteigen = turun kereta.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(317, 36, 'Fill in the Blank', 'Kereta mengalami keterlambatan 10 menit: Der Zug hat 10 Minuten ______ (Verspätung/Pünktlichkeit).', NULL, '[\"Verspätung\", \"verspätung\"]', 'die Verspätung adalah keterlambatan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(318, 36, 'Multiple Choice', 'Tempat tunggu kereta di stasiun (peron) disebut:', '[\"der Bahnsteig / das Gleis\", \"die Haltestelle\", \"der Flughafen\", \"die Ampel\"]', '[\"der Bahnsteig / das Gleis\"]', 'der Bahnsteig atau das Gleis adalah peron rel kereta.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(319, 37, 'Multiple Choice', 'Manakah posisi kata kerja yang benar dalam kalimat bermodal verb?', '[\"Er kann sehr gut Deutsch sprechen.\", \"Er kann sprechen sehr gut Deutsch.\", \"Er sprechen kann sehr gut Deutsch.\", \"Er sehr gut Deutsch sprechen kann.\"]', '[\"Er kann sehr gut Deutsch sprechen.\"]', 'Satzklammer (kurung kalimat): Modal verb di posisi 2, Infinitiv di akhir kalimat.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(320, 37, 'Fill in the Blank', 'Di sini dilarang merokok: Hier ______ man nicht rauchen (dürfen - konjugasikan untuk man).', NULL, '[\"darf\"]', 'Konjugasi untuk \"man\" (orang ke-3 tunggal) adalah \"darf\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(321, 37, 'True/False', '\"müssen\" berarti keharusan (must), sedangkan \"nicht müssen\" berarti tidak wajib/tidak perlu (don\'t have to).', '[\"True\", \"False\"]', '[\"True\"]', 'nicht müssen = tidak harus/tidak wajib (berbeda dengan nicht dürfen = dilarang).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(322, 38, 'Multiple Choice', '\"Wenn ich mehr Zeit ______, ______ ich dich besuchen.\"', '[\"hätte / würde\", \"habe / werde\", \"wäre / hätte\", \"hatte / wurde\"]', '[\"hätte / würde\"]', 'Pengandaian tidak nyata: hätte (punya) dan würde besuchen (akan mengunjungi).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(323, 38, 'Fill in the Blank', 'Ubah ke kalimat pasif sekarang: Das Auto ______ von dem Mechaniker repariert (werden).', NULL, '[\"wird\"]', 'Vorgangspassiv Präsens dibentuk dari: wird + Partizip II (repariert).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(324, 38, 'Multiple Choice', 'Frasa permohonan paling sopan untuk memesan kopi adalah:', '[\"Ich hätte gern einen Kaffee, bitte.\", \"Ich will einen Kaffee sofort.\", \"Gib mir Kaffee.\", \"Ich habe einen Kaffee jetzt.\"]', '[\"Ich hätte gern einen Kaffee, bitte.\"]', '\"Ich hätte gern...\" adalah formula standar kesopanan Konjunktiv II.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(325, 39, 'Multiple Choice', 'Salam pembuka surat formal resmi jika nama penerima belum diketahui adalah:', '[\"Sehr geehrte Damen und Herren,\", \"Hallo zusammen,\", \"Liebe Freunde,\", \"Guten Tag Leute,\"]', '[\"Sehr geehrte Damen und Herren,\"]', 'Sehr geehrte Damen und Herren adalah formula pembuka formal standar.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(326, 39, 'Fill in the Blank', 'Salam penutup standar surat resmi bahasa Jerman adalah: \"Mit ______ Grüßen\".', NULL, '[\"freundlichen\"]', '\"Mit freundlichen Grüßen\" adalah penutup formal terpopuler.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(327, 39, 'True/False', 'Dalam email bisnis di Jerman, setelah salam pembuka dan tanda koma, baris berikutnya diawali dengan huruf kecil (kecuali kata benda).', '[\"True\", \"False\"]', '[\"True\"]', 'Contoh: \"Sehr geehrte Frau Müller,\\n ich bedanke mich für Ihre Nachricht...\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(328, 40, 'Multiple Choice', '\"Das ist der Kollege, mit ______ ich das Projekt leite (der Kollege -> Dativ):\"', '[\"dem\", \"den\", \"der\", \"des\"]', '[\"dem\"]', 'Preposisi \"mit\" selalu menuntut Dativ. Maskulin Dativ = dem.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(329, 40, 'Fill in the Blank', 'Dalam anak kalimat (Nebensatz/Relativsatz), kata kerja yang terkonjugasi SELALU diletakkan di posisi paling ______ kalimat.', NULL, '[\"akhir\", \"belakang\", \"ende\"]', 'Verb-Letzt-Stellung adalah hukum sintaksis anak kalimat bahasa Jerman.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(330, 40, 'Multiple Choice', '\"Die Stadt, in ______ ich seit fünf Jahren lebe, ist wunderschön (die Stadt -> Dativ):\"', '[\"der\", \"die\", \"den\", \"dem\"]', '[\"der\"]', 'in + die Stadt (lokasi diam Dativ) -> in der.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(331, 41, 'Multiple Choice', 'Manakah huruf Hiragana untuk bunyi \"ka\" dan \"sa\"?', '[\"か dan さ\", \"き dan し\", \"た dan な\", \"ま dan ら\"]', '[\"か dan さ\"]', 'か adalah \"ka\", dan さ adalah \"sa\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(332, 41, 'Fill in the Blank', 'Sapaan selamat pagi formal dalam bahasa Jepang adalah: おはよう______ (ohayou ...).', NULL, '[\"ございます\", \"gozaimasu\"]', 'おはようございます (ohayou gozaimasu) adalah bentuk sopan selamat pagi.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(333, 41, 'True/False', 'こんばんは (konbanwa) digunakan untuk menyapa orang di waktu malam hari.', '[\"True\", \"False\"]', '[\"True\"]', 'こんばんは digunakan saat menyapa pada petang/malam hari.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(334, 42, 'Multiple Choice', '\"わたし___ 本___ 読みます\" (Saya membaca buku). Isilah partikel yang tepat secara berurutan:', '[\"は / を\", \"を / は\", \"に / で\", \"で / を\"]', '[\"は / を\"]', 'は menandai topik (watashi wa), を menandai objek langsung yang dibaca (hon o).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(335, 42, 'Fill in the Blank', '\"レストラン___ ごはんを食べます\" (Makan nasi DI restoran - tempat aksi terjadi): partikel yang digunakan adalah ______ (de/ni).', NULL, '[\"で\", \"de\"]', 'Partikel で (de) menandai tempat terjadinya suatu aktivitas aktif.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(336, 42, 'Multiple Choice', 'Partikel yang digunakan untuk menandai waktu spesifik (misal: jam 7) adalah:', '[\"に (ni)\", \"で (de)\", \"を (o)\", \"と (to)\"]', '[\"に (ni)\"]', '7時に (shichi-ji ni) menggunakan partikel に.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(337, 43, 'Multiple Choice', 'Kata pembuka standar saat pertama kali bertemu seseorang dalam jikoshoukai adalah:', '[\"初めまして (Hajimemashite)\", \"さようなら (Sayounara)\", \"ごちそうさまでした (Gochisousama)\", \"いただきます (Itadakimasu)\"]', '[\"初めまして (Hajimemashite)\"]', '初めまして (Hajimemashite) berarti \"senang pertama kali bertemu dengan Anda\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(338, 43, 'Fill in the Blank', 'Frasa penutup perkenalan diri adalah: \"どうぞよろしくお願い______\" (onegaishimasu).', NULL, '[\"します\", \"shimasu\"]', 'どうぞよろしくお願いします (Douzo yoroshiku onegaishimasu).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(339, 43, 'True/False', '\"インドネシア人です\" berarti \"Saya adalah orang Indonesia\".', '[\"True\", \"False\"]', '[\"True\"]', 'Nama negara + 人 (jin) menyatakan kewarganegaraan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(340, 44, 'Multiple Choice', 'Kata katakana \"コーヒー\" (kōhī) berarti:', '[\"Kopi\", \"Kue\", \"Teh\", \"Cola\"]', '[\"Kopi\"]', 'コーヒー berasal dari kata serapan \"coffee\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(341, 44, 'Fill in the Blank', 'Garis panjang mendatar \"ー\" pada katakana (contoh: ケーキ) berfungsi untuk memperpanjang bunyi ______ (vokal/konsonan).', NULL, '[\"vokal\", \"suara\", \"bunyi\"]', 'Chōonpu (ー) adalah tanda vokal panjang dalam katakana.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(342, 44, 'Multiple Choice', 'Manakah penulisan kata \"Hotel\" dalam Katakana?', '[\"ホテル\", \"トイレ\", \"テレビ\", \"カメラ\"]', '[\"ホテル\"]', 'ホテル = Hotel, トイレ = Toilet, テレビ = TV, カメラ = Kamera.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(343, 45, 'Multiple Choice', 'Ubah kata kerja \"待つ\" (matsu - menunggu) ke dalam bentuk Te-form (〜てください):', '[\"待ってください (matte kudasai)\", \"待ちてください (machite kudasai)\", \"待んでください (mande kudasai)\", \"待いてください (maite kudasai)\"]', '[\"待ってください (matte kudasai)\"]', 'Kata kerja Golongan 1 berakhiran つ berubah menjadi って (促音便) -> 待って.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(344, 45, 'Fill in the Blank', 'Bentuk Te-form dari kata kerja \"食べる\" (taberu - makan) adalah ______ (tabete).', NULL, '[\"食べて\", \"たべて\", \"tabete\"]', 'Golongan 2 (Ichidan) cukup mengganti る dengan て -> 食べて.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(345, 45, 'True/False', 'Pola \"〜てもいいですか\" digunakan untuk meminta izin melakukan sesuatu (\"Bolehkah saya...?\").', '[\"True\", \"False\"]', '[\"True\"]', 'Contoh: 写真を撮ってもいいですか (Bolehkah saya mengambil foto?).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(346, 46, 'Multiple Choice', 'Jika kasir bertanya \"お弁当温めますか？\" (Obentou atatamemasu ka?), kasir bermaksud menanyakan:', '[\"Apakah nasi bento-nya mau dihangatkan?\", \"Apakah Anda mau membeli bento tambahan?\", \"Berapa banyak bento yang Anda inginkan?\", \"Apakah bento ini enak?\"]', '[\"Apakah nasi bento-nya mau dihangatkan?\"]', '温める (atatameru) berarti menghangatkan dengan microwave.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(347, 46, 'Fill in the Blank', 'Untuk menanyakan harga: \"これ、______ですか\" (Berapa harganya?).', NULL, '[\"いくら\", \"ikura\"]', 'いくら (ikura) digunakan untuk menanyakan harga uang.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(348, 46, 'Multiple Choice', 'Kata penghitung (counter) untuk sepasang sumpit adalah:', '[\"一膳 (ichizen)\", \"一本 (ippon)\", \"一枚 (ichimai)\", \"一個 (ikko)\"]', '[\"一膳 (ichizen)\"]', 'Sumpit dihitung dengan counter 膳 (zen).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(349, 47, 'Multiple Choice', 'Bagaimana cara mengajak teman secara sopan: \"Maukah minum kopi bersama?\"', '[\"いっしょにコーヒーを飲みませんか。\", \"いっしょにコーヒーを飲みたいです。\", \"コーヒーを飲んでください。\", \"コーヒーを飲みましたか。\"]', '[\"いっしょにコーヒーを飲みませんか。\"]', 'Bentuk 〜ませんか adalah pola standar ajakan sopan dalam bahasa Jepang.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(350, 47, 'Fill in the Blank', 'Untuk menyatakan \"Saya ingin pergi ke Jepang\": 日本へ行き______ (ikitai desu).', NULL, '[\"たいです\", \"たい\", \"taidesu\", \"tai\"]', 'Masu-stem + たいです menyatakan keinginan diri sendiri.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(351, 47, 'True/False', 'Pola 〜ましょうか digunakan untuk menawarkan bantuan (misal: \"Bagaimana kalau saya bantu bawakan tasnya?\").', '[\"True\", \"False\"]', '[\"True\"]', 'Contoh: 荷物を持ちましょうか (Bolehkah saya bantu bawakan barangnya?).', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(352, 48, 'Multiple Choice', 'Bentuk merendahkan diri (Kenjougo / 謙譲語) dari kata kerja \"行く\" (pergi) atau \"来る\" (datang) adalah:', '[\"参る (mairu)\", \"いらっしゃる (irassharu)\", \"おっしゃる (ossharu)\", \"なさる (nasaru)\"]', '[\"参る (mairu)\"]', '参る (mairu) adalah bentuk kenjougo (merendahkan diri sendiri), sedangkan いらっしゃる adalah sonkeigo.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(353, 48, 'Fill in the Blank', 'Bentuk Sonkeigo (menghormati atasan/klien) dari kata kerja \"言う\" (berkata) adalah ______ (ossharu).', NULL, '[\"おっしゃる\", \"ossharu\"]', 'おっしゃる adalah bentuk penghormatan tinggi untuk \"berkata\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(354, 48, 'Multiple Choice', 'Ketika berbicara dengan klien luar mengenai bos Anda sendiri (misal: Direktur Tanaka), Anda menyebutnya sebagai:', '[\"Tanaka (tanpa gelar kehormatan sama sekali di depan pihak luar)\", \"Tanaka-shachou-sama\", \"Tanaka-san\", \"Tanaka-sensei\"]', '[\"Tanaka (tanpa gelar kehormatan sama sekali di depan pihak luar)\"]', 'Konsep Uchi vs Soto: orang dalam perusahaan sendiri tidak diberi imbuhan kehormatan saat berbicara dengan pihak luar.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(355, 49, 'Multiple Choice', 'Salam pembuka mutlak saat mengangkat telepon bisnis di kantor Jepang adalah:', '[\"お世話になっております。(Osewa ni natte orimasu)\", \"もしもし、誰ですか。(Moshi moshi, dare desu ka)\", \"こんにちは、元気ですか。(Konnichiwa, genki desu ka)\", \"はい、何ですか。(Hai, nan desu ka)\"]', '[\"お世話になっております。(Osewa ni natte orimasu)\"]', 'Dalam etiket bisnis profesional Jepang, jangan gunakan \"moshi moshi\", melainkan \"osewa ni natte orimasu\".', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(356, 49, 'Fill in the Blank', 'Untuk mengabarkan bahwa rekan kerja sedang tidak berada di mejanya: \"あいにく席を______おります\" (hazushite orimasu).', NULL, '[\"外して\", \"はずして\", \"hazushite\"]', '席を外しております (seki o hazushite orimasu) berarti sedang meninggalkan tempat duduk.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(357, 49, 'True/False', '\"少々お待ちください\" (Shoushou omachi kudasai) berarti \"Mohon tunggu sebentar\".', '[\"True\", \"False\"]', '[\"True\"]', 'Ini adalah ungkapan sopan meminta pihak lain menunggu sejenak.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(358, 50, 'Multiple Choice', 'Apa arti dari peribahasa 4 Kanji \"一期一会\" (Ichigo Ichie)?', '[\"Setiap pertemuan adalah kesempatan unik sekali seumur hidup yang patut dihargai\", \"Satu hari belajar satu kata kanji baru\", \"Pertemuan bisnis yang diadakan setahun sekali\", \"Membeli satu stroberi mendapat satu buah gratis\"]', '[\"Setiap pertemuan adalah kesempatan unik sekali seumur hidup yang patut dihargai\"]', '一期一会 berakar dari upacara minum teh (Chado) yang mengajarkan menghargai setiap momen pertemuan.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(359, 50, 'Fill in the Blank', 'Yojijukugo untuk menyatakan \"setiap orang memiliki karakter dan keunikan yang berbeda-beda\": 十人十______ (Jūnin Toiro).', NULL, '[\"色\", \"iro\", \"イロ\"]', '十人十色 (sepuluh orang sepuluh warna) berarti setiap individu memiliki kepribadian berbeda.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14'),
(360, 50, 'Multiple Choice', 'Peribahasa \"日進月歩\" (Nisshin Geppo) biasa digunakan untuk menggambarkan:', '[\"Kemajuan teknologi yang berkembang pesat dan tanpa henti setiap hari\", \"Bulan dan matahari yang berganti posisi\", \"Orang yang berjalan kaki di malam hari\", \"Kekalahan yang terjadi berulang-ulang\"]', '[\"Kemajuan teknologi yang berkembang pesat dan tanpa henti setiap hari\"]', '日進月歩 berarti kemajuan pesat yang terus meningkat dari hari ke hari.', NULL, 10, '2026-08-26 06:48:14', '2026-08-26 06:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `proficiency_level` enum('Beginner','Intermediate','Advanced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Beginner',
  `xp` int UNSIGNED NOT NULL DEFAULT '0',
  `app_level` int UNSIGNED NOT NULL DEFAULT '1',
  `daily_streak` int UNSIGNED NOT NULL DEFAULT '0',
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_active`, `role`, `email_verified_at`, `password`, `proficiency_level`, `xp`, `app_level`, `daily_streak`, `last_activity_at`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(5, 'Sprechly Admin', 'admin@sprechly.test', 1, 'admin', '2026-08-26 06:48:13', '$2y$12$w5OEwItsRXdT.BjGMQNnneTr0UYIc61N0E3zpT/pL52llMVr4zgVe', 'Advanced', 0, 1, 1, '2026-08-25 20:44:22', 1, NULL, '2026-08-25 20:34:20', '2026-12-25 19:11:28'),
(9, 'User2', 'user2@test.com', 1, 'user', '2026-08-28 02:23:18', 'password2', 'Beginner', 0, 1, 0, NULL, 0, NULL, '2026-08-28 02:23:18', '2026-08-28 02:23:18'),
(10, 'User3', 'user3@test.com', 1, 'user', '2026-08-28 02:23:43', 'password3', 'Beginner', 0, 1, 0, NULL, 0, NULL, '2026-08-28 02:23:43', '2026-08-28 02:23:43'),
(11, 'User4', 'user4@test.com', 1, 'user', '2026-08-28 02:24:04', 'password4', 'Beginner', 0, 1, 0, NULL, 0, NULL, '2026-08-28 02:24:04', '2026-08-28 02:24:29'),
(12, 'User5', 'user5@test.com', 1, 'user', '2026-08-28 02:24:44', 'password 5', 'Beginner', 0, 1, 0, NULL, 0, NULL, '2026-08-28 02:24:44', '2026-08-28 02:24:44');

-- --------------------------------------------------------

--
-- Table structure for table `user_achievements`
--

CREATE TABLE `user_achievements` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `achievement_id` bigint UNSIGNED NOT NULL,
  `awarded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_challenge_progresses`
--

CREATE TABLE `user_challenge_progresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `daily_challenge_id` bigint UNSIGNED NOT NULL,
  `progress` int UNSIGNED NOT NULL DEFAULT '0',
  `target` int UNSIGNED NOT NULL DEFAULT '1',
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_learning_preferences`
--

CREATE TABLE `user_learning_preferences` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED NOT NULL,
  `target_level` enum('Beginner','Intermediate','Advanced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Beginner',
  `progress_percent` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_progresses`
--

CREATE TABLE `user_progresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `language_id` bigint UNSIGNED NOT NULL,
  `learning_material_id` bigint UNSIGNED DEFAULT NULL,
  `quiz_id` bigint UNSIGNED DEFAULT NULL,
  `progress_percent` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `status` enum('Not Started','In Progress','Completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Not Started',
  `xp_earned` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_action_index` (`user_id`,`action`);

--
-- Indexes for table `ai_conversations`
--
ALTER TABLE `ai_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_conversations_language_id_foreign` (`language_id`),
  ADD KEY `ai_conversations_user_id_mode_index` (`user_id`,`mode`);

--
-- Indexes for table `ai_conversation_messages`
--
ALTER TABLE `ai_conversation_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_conversation_messages_session_id_created_at_index` (`session_id`,`created_at`);

--
-- Indexes for table `ai_conversation_sessions`
--
ALTER TABLE `ai_conversation_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_conversation_sessions_language_id_foreign` (`language_id`),
  ADD KEY `ai_conversation_sessions_user_id_updated_at_index` (`user_id`,`updated_at`);

--
-- Indexes for table `daily_challenges`
--
ALTER TABLE `daily_challenges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `daily_challenges_language_id_foreign` (`language_id`),
  ADD KEY `daily_challenges_challenge_type_start_date_end_date_index` (`challenge_type`,`start_date`,`end_date`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `languages_code_unique` (`code`);

--
-- Indexes for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `learning_materials_slug_unique` (`slug`),
  ADD KEY `learning_materials_created_by_foreign` (`created_by`),
  ADD KEY `learning_materials_language_id_level_category_index` (`language_id`,`level`,`category`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quizzes_created_by_foreign` (`created_by`),
  ADD KEY `quizzes_language_id_level_category_index` (`language_id`,`level`,`category`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_attempts_quiz_id_foreign` (`quiz_id`),
  ADD KEY `quiz_attempts_user_id_quiz_id_index` (`user_id`,`quiz_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_questions_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_achievements_user_id_achievement_id_unique` (`user_id`,`achievement_id`),
  ADD KEY `user_achievements_achievement_id_foreign` (`achievement_id`);

--
-- Indexes for table `user_challenge_progresses`
--
ALTER TABLE `user_challenge_progresses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_challenge_progresses_user_id_daily_challenge_id_unique` (`user_id`,`daily_challenge_id`),
  ADD KEY `user_challenge_progresses_daily_challenge_id_foreign` (`daily_challenge_id`);

--
-- Indexes for table `user_learning_preferences`
--
ALTER TABLE `user_learning_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_learning_preferences_user_id_language_id_unique` (`user_id`,`language_id`),
  ADD KEY `user_learning_preferences_language_id_foreign` (`language_id`);

--
-- Indexes for table `user_progresses`
--
ALTER TABLE `user_progresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_progresses_language_id_foreign` (`language_id`),
  ADD KEY `user_progresses_learning_material_id_foreign` (`learning_material_id`),
  ADD KEY `user_progresses_quiz_id_foreign` (`quiz_id`),
  ADD KEY `user_progresses_user_id_language_id_status_index` (`user_id`,`language_id`,`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `ai_conversations`
--
ALTER TABLE `ai_conversations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ai_conversation_messages`
--
ALTER TABLE `ai_conversation_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `ai_conversation_sessions`
--
ALTER TABLE `ai_conversation_sessions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `daily_challenges`
--
ALTER TABLE `daily_challenges`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `learning_materials`
--
ALTER TABLE `learning_materials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user_achievements`
--
ALTER TABLE `user_achievements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_challenge_progresses`
--
ALTER TABLE `user_challenge_progresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_learning_preferences`
--
ALTER TABLE `user_learning_preferences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_progresses`
--
ALTER TABLE `user_progresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_conversations`
--
ALTER TABLE `ai_conversations`
  ADD CONSTRAINT `ai_conversations_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ai_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_conversation_messages`
--
ALTER TABLE `ai_conversation_messages`
  ADD CONSTRAINT `ai_conversation_messages_session_id_foreign` FOREIGN KEY (`session_id`) REFERENCES `ai_conversation_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_conversation_sessions`
--
ALTER TABLE `ai_conversation_sessions`
  ADD CONSTRAINT `ai_conversation_sessions_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ai_conversation_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `daily_challenges`
--
ALTER TABLE `daily_challenges`
  ADD CONSTRAINT `daily_challenges_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD CONSTRAINT `learning_materials_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `learning_materials_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quizzes_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `quiz_attempts_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD CONSTRAINT `user_achievements_achievement_id_foreign` FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_achievements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_challenge_progresses`
--
ALTER TABLE `user_challenge_progresses`
  ADD CONSTRAINT `user_challenge_progresses_daily_challenge_id_foreign` FOREIGN KEY (`daily_challenge_id`) REFERENCES `daily_challenges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_challenge_progresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_learning_preferences`
--
ALTER TABLE `user_learning_preferences`
  ADD CONSTRAINT `user_learning_preferences_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_learning_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_progresses`
--
ALTER TABLE `user_progresses`
  ADD CONSTRAINT `user_progresses_language_id_foreign` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_progresses_learning_material_id_foreign` FOREIGN KEY (`learning_material_id`) REFERENCES `learning_materials` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_progresses_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_progresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
