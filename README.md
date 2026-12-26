# Sprechly Indonesia

![Sprechly Indonesia](sprechly.jpg)

A language learning platform that helps young Indonesians feel confident speaking, not just memorizing vocabulary and grammar.

## The problem

Many people skip job interviews, scholarships, and international communities. Often it is not because they lack ability, but because they are afraid to speak.

## Status

This started as a team project for the Startup Challenge at Cakrawala University in 2026, where we finished the concept and the app design. This repository now holds the first version of the web app, with code by [Ataya24](https://github.com/Ataya24).

## Features

- Five languages: English, Mandarin, Korean, German, and Japanese
- Register, log in, and choose a language and level
- Learning materials by level and category
- Quizzes with automatic scoring
- AI assistant powered by Gemini
- Progress dashboard with XP, streaks, achievements, and a leaderboard
- Admin pages for materials, quizzes, languages, users, and AI content

## Built with

Laravel 10, Blade, Tailwind CSS, MySQL, Laravel Breeze, and the Gemini API.

## Run it on your computer

You need PHP 8.1 or newer, Composer, Node.js, and MySQL.

1. Install everything:

   ```bash
   composer install
   npm install
   ```

2. Create your settings file:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Open `.env` and fill in your MySQL connection. For the AI assistant, also fill in `GEMINI_API_KEY` (see [GEMINI_API_SETUP.md](GEMINI_API_SETUP.md)). Never upload your `.env` file.

4. Create the tables and sample data:

   ```bash
   php artisan migrate --seed
   ```

5. Start the app. Run each command in its own terminal:

   ```bash
   php artisan serve
   npm run dev
   ```

Sample accounts, for local testing only:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@sprechly.test` | `password` |
| Learner | `learner@sprechly.test` | `password` |

## What I am building next

I am [Zahran](https://github.com/zahranbt), an AI student, and I am continuing the project with one small feature: a practice partner for English job interviews, using text.

- [x] Choose one focus: job interviews in English
- [ ] Write example conversations by hand
- [ ] Build a simple Python program that asks questions and saves answers
- [ ] Connect it to an AI model that runs on my laptop
- [ ] Compare the AI feedback with my own examples
- [ ] Test it with three friends

## Links

- Instagram: [@sprechly.id](https://instagram.com/sprechly.id)
