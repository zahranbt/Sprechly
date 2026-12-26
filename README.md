# Sprechly Indonesia

![Sprechly Indonesia](sprechly.jpg)

A language learning platform that helps young Indonesians feel confident speaking, not just memorizing vocabulary and grammar.

**Try it: [sprechly-production.up.railway.app](https://sprechly-production.up.railway.app)**

## The problem

Many people skip job interviews, scholarships, and international communities. Often it is not because they lack ability, but because they are afraid to speak.

## Status

We are a team of about 10 people. Sprechly started as our project for the Startup Challenge at Cakrawala University in 2026, where we finished the concept and the app design. This repository holds the first version of our web app, which is now online.

## Features

- Five languages: English, Mandarin, Korean, German, and Japanese
- Register with email verification, log in, and choose a language and level
- A practice microphone that records your voice and plays it back
- Learning materials by level and category
- Quizzes with automatic scoring
- AI tutor powered by Gemini for casual chat, interview practice, and writing correction
- Progress dashboard with XP, streaks, achievements, and a leaderboard
- Admin pages for materials, quizzes, languages, users, and AI content

## Built with

Laravel 10, Blade, Tailwind CSS, Alpine.js, SQLite, Laravel Breeze, the Gemini API, and Brevo for email. The online version runs on Railway.

## Run it on your computer

You need PHP 8.2 or newer, Composer, and Node.js. The database is SQLite, a single file, so there is no database server to install.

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

3. For the AI tutor, open `.env` and fill in `GEMINI_API_KEY` (see [GEMINI_API_SETUP.md](GEMINI_API_SETUP.md)). Everything else works without it. Never upload your `.env` file.

4. Create the tables and sample data. Answer `yes` when it asks to create the database file:

   ```bash
   php artisan migrate --seed
   ```

5. Build the styles and start the app:

   ```bash
   npm run build
   php artisan serve
   ```

6. Open http://127.0.0.1:8000. Run `npm run build` again whenever you change CSS or JavaScript.

To check that everything still works, run `php artisan test`.

Sample accounts, for local testing only:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@sprechly.test` | `password` |
| Learner | `learner@sprechly.test` | `password` |

## What we are building next

We are continuing the project with one small feature: a practice partner for English job interviews, using text.

- [x] Choose one focus: job interviews in English
- [ ] Write example conversations by hand
- [ ] Build a simple Python program that asks questions and saves answers
- [ ] Connect it to an AI model that runs on a laptop
- [ ] Compare the AI feedback with our own examples
- [ ] Test it with three friends

## Links

- Website: [sprechly-production.up.railway.app](https://sprechly-production.up.railway.app)
- Instagram: [@sprechly.id](https://instagram.com/sprechly.id)
- LinkedIn: [Sprechly.id](https://www.linkedin.com/in/sprechly-id-88554b430/)
- Email: sprechly.id@gmail.com

## License

© 2026 Sprechly team. All rights reserved. You are welcome to read this code and learn from it, but please ask us before you copy, publish, or sell any part of it. See [LICENSE](LICENSE).
