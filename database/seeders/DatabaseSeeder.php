<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\DailyChallenge;
use App\Models\Language;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $languages = [
            ['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'flag_emoji' => 'US', 'is_active' => true],
            ['code' => 'zh', 'name' => 'Mandarin', 'native_name' => 'Putonghua', 'flag_emoji' => 'CN', 'is_active' => true],
            ['code' => 'ko', 'name' => 'Korean', 'native_name' => 'Hangugeo', 'flag_emoji' => 'KR', 'is_active' => true],
            ['code' => 'de', 'name' => 'German', 'native_name' => 'Deutsch', 'flag_emoji' => 'DE', 'is_active' => true],
            ['code' => 'ja', 'name' => 'Japanese', 'native_name' => 'Nihongo', 'flag_emoji' => 'JP', 'is_active' => true],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(['code' => $language['code']], $language);
        }

        // Di web online, email dan password admin diambil dari pengaturan hosting (lihat sprechly:setup).
        $online = app()->isProduction();

        User::updateOrCreate(
            ['email' => $online ? strtolower(trim(config('sprechly.admin.email'))) : 'admin@sprechly.test'],
            [
                'name' => 'Sprechly Admin',
                'password' => Hash::make($online ? config('sprechly.admin.password') : 'password'),
                'email_verified_at' => now(),
                'proficiency_level' => 'Advanced',
                'is_admin' => true,
                'is_active' => true,
                'role' => 'admin',
            ]
        );

        // Akun contoh dengan password mudah hanya untuk di laptop
        if (! $online) {
            User::updateOrCreate(
                ['email' => 'learner@sprechly.test'],
                [
                    'name' => 'Sprechly Learner',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'proficiency_level' => 'Beginner',
                    'is_admin' => false,
                    'is_active' => true,
                    'role' => 'user',
                ]
            );
        }

        Achievement::updateOrCreate(
            ['name' => 'First Steps'],
            [
                'description' => 'Selesaikan materi pertamamu.',
                'xp_reward' => 50,
                'badge_icon' => 'star',
                'criteria' => ['completed_materials' => 1],
                'is_active' => true,
            ]
        );

        Achievement::updateOrCreate(
            ['name' => 'Quiz Master'],
            [
                'description' => 'Dapat nilai sempurna di 5 kuis.',
                'xp_reward' => 100,
                'badge_icon' => 'trophy',
                'criteria' => ['perfect_quiz_score' => 5],
                'is_active' => true,
            ]
        );

        Achievement::updateOrCreate(
            ['name' => 'Dedicated Learner'],
            [
                'description' => 'Selesaikan 10 materi.',
                'xp_reward' => 150,
                'badge_icon' => 'book',
                'criteria' => ['completed_materials' => 10],
                'is_active' => true,
            ]
        );

        Achievement::updateOrCreate(
            ['name' => 'XP Hunter'],
            [
                'description' => 'Kumpulkan 500 XP.',
                'xp_reward' => 200,
                'badge_icon' => 'gem',
                'criteria' => ['xp_threshold' => 500],
                'is_active' => true,
            ]
        );

        Achievement::updateOrCreate(
            ['name' => 'Week Warrior'],
            [
                'description' => 'Belajar 7 hari berturut-turut.',
                'xp_reward' => 300,
                'badge_icon' => 'fire',
                'criteria' => ['streak_days' => 7],
                'is_active' => true,
            ]
        );

        // Daily Challenges for languages
        foreach ($languages as $langData) {
            $lang = Language::where('code', $langData['code'])->first();
            if ($lang) {
                DailyChallenge::updateOrCreate(
                    ['title' => "Vocabulary Sprint ({$lang->name})"],
                    [
                        'language_id' => $lang->id,
                        'challenge_type' => 'Daily',
                        'description' => "Pelajari 10 kosakata baru bahasa {$lang->name} hari ini.",
                        'target' => 10,
                        'xp_reward' => 35,
                        'start_date' => now()->toDateString(),
                        'end_date' => now()->toDateString(),
                        'is_active' => true,
                    ]
                );

                DailyChallenge::updateOrCreate(
                    ['title' => "Weekly Mastery ({$lang->name})"],
                    [
                        'language_id' => $lang->id,
                        'challenge_type' => 'Weekly',
                        'description' => "Selesaikan 3 sesi latihan bahasa {$lang->name} selama seminggu ini.",
                        'target' => 3,
                        'xp_reward' => 80,
                        'start_date' => now()->startOfWeek()->toDateString(),
                        'end_date' => now()->endOfWeek()->toDateString(),
                        'is_active' => true,
                    ]
                );
            }
        }

        // Call dedicated Seeders for Learning Materials and Quizzes
        $this->call([
            LearningMaterialSeeder::class,
            QuizSeeder::class,
        ]);
    }
}
