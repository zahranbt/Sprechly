<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_cards_open_registration_with_that_language(): void
    {
        $response = $this->get('/');

        foreach (array_keys(config('sprechly.languages')) as $code) {
            $response->assertSee(route('register', ['bahasa' => $code]), false);
        }
    }

    public function test_learner_can_open_every_page_before_and_after_choosing_a_language(): void
    {
        $language = Language::create(['code' => 'ja', 'name' => 'Japanese', 'native_name' => 'Nihongo', 'is_active' => true]);
        $learner = User::factory()->create()->refresh();
        $pages = ['/dashboard', '/materials', '/quizzes', '/ai', '/leaderboard', '/profile'];

        $this->assertPagesOpen($learner, $pages);

        $learner->learningPreferences()->create(['language_id' => $language->id, 'target_level' => 'Beginner']);
        $this->assertPagesOpen($learner, $pages);
    }

    public function test_admin_can_open_every_page(): void
    {
        $this->assertPagesOpen(User::factory()->admin()->create(), [
            '/admin/dashboard', '/admin/users', '/admin/users/create', '/admin/languages', '/admin/languages/create',
            '/admin/materials', '/admin/materials/create', '/admin/quizzes', '/admin/quizzes/create', '/profile',
        ]);
    }

    public function test_streak_ends_after_a_full_day_without_learning(): void
    {
        $user = User::factory()->make()->forceFill(['daily_streak' => 4]);

        $user->last_activity_at = now()->subDay();
        $this->assertSame(4, $user->currentStreak());

        $user->last_activity_at = now()->subDays(2);
        $this->assertSame(0, $user->currentStreak());
    }

    private function assertPagesOpen(User $user, array $pages): void
    {
        foreach ($pages as $page) {
            $this->assertSame(200, $this->actingAs($user)->get($page)->status(), "Halaman $page tidak terbuka");
        }
    }
}
