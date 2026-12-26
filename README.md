# SprechlyID

Platform pembelajaran bahasa asing berbasis Laravel + Blade + Tailwind CSS dengan fokus pada 5 bahasa utama: English, Mandarin, Korean, German, dan Japanese.

## Fitur Yang Sudah Dibangun

- Registrasi, login, verifikasi email (Laravel Breeze)
- Profil user + pengaturan bahasa dipelajari + level kemampuan
- Materi pembelajaran per level dan kategori
- Quiz multi format dengan penilaian otomatis, pembahasan, progress, dan rekomendasi materi
- AI Assistant (Gemini) untuk:
  - AI Conversation
  - Grammar Correction
  - AI Writing Correction
  - AI Roleplay
- Progress dashboard:
  - XP, level, streak
  - riwayat aktivitas
  - challenge aktif
- Gamifikasi:
  - XP
  - app level
  - daily streak
  - achievement
  - badge (struktur)
  - leaderboard
  - daily/weekly challenge
- Admin dashboard:
  - kelola materi
  - kelola quiz
  - kelola bahasa
  - kelola user
  - kelola konten AI
- REST API v1 dengan Sanctum

## Teknologi

- Laravel 10
- Blade + Tailwind CSS
- MySQL
- Laravel Auth (Breeze)
- Laravel REST API
- Storage local / S3-compatible (siap konfigurasi)
- Git + GitHub

## Warna Tema

- Primary: Indigo (`#4F46E5`)
- Primary Hover: Dark Indigo (`#3730A3`)
- Secondary: Sky Blue (`#0EA5E9`)
- Background: Soft Gray (`#F8FAFC`)
- Surface/Card: White (`#FFFFFF`)
- Text Utama: Slate (`#334155`)
- Text Sekunder: Slate Gray (`#64748B`)
- Border: Light Slate (`#CBD5E1`)

## Setup Lokal

1. Install dependency PHP

```bash
composer install
```

2. Install dependency frontend

```bash
npm install
```

3. Generate key dan konfigurasi env

```bash
cp .env.example .env
php artisan key:generate
```

4. Atur koneksi database MySQL di `.env`

5. Jalankan migration + seeder

```bash
php artisan migrate --seed
```

6. Jalankan aplikasi

```bash
php artisan serve
npm run dev
```

## Default Akun Admin & User

- Email: `admin@sprechly.test`
- Password: `admin@sprechly.test`
- Email: `user1@test.com`
- Password: `password1`

## Gemini API

Set env berikut:

- `GEMINI_API_KEY`
- `GEMINI_ENDPOINT` (default: `https://generativelanguage.googleapis.com/v1beta`)

## Endpoint API v1

- `GET /api/v1/materials`
- `GET /api/v1/materials/{id}`
- `GET /api/v1/quizzes`
- `GET /api/v1/quizzes/{id}`
- `POST /api/v1/quizzes/{id}/submit`
- `GET /api/v1/progress/dashboard`
- `GET /api/v1/progress/history`

Semua endpoint API v1 menggunakan middleware `auth:sanctum`.
