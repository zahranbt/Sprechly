<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_when_the_email_was_configured_with_capital_letters(): void
    {
        $this->setUpOnline('Sprechly.id@example.com');

        $this->post('/login', ['email' => 'Sprechly.id@example.com', 'password' => 'sandi-panjang-sekali'])
            ->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();
    }

    /** Akun yang sudah terlanjur tersimpan dengan huruf besar dibetulkan pada deploy berikutnya. */
    public function test_setup_repairs_emails_that_were_already_saved_with_capital_letters(): void
    {
        $this->setUpOnline('bos@example.com');
        DB::table('users')->where('is_admin', true)->update(['email' => 'Bos@Example.com']);

        $this->artisan('sprechly:setup')->assertSuccessful();

        $this->assertSame('bos@example.com', User::where('is_admin', true)->value('email'));
    }

    public function test_setup_does_not_stop_the_website_when_two_accounts_share_an_email(): void
    {
        $this->setUpOnline('bos@example.com');
        DB::table('users')->where('is_admin', true)->update(['email' => 'Bos@Example.com']);
        User::factory()->create(['email' => 'bos@example.com']);

        $this->artisan('sprechly:setup')->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'Bos@Example.com']);
    }

    public function test_admin_dashboard_counts_online_active_and_verified_learners(): void
    {
        config(['session.driver' => 'database']);
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $online = User::factory()->create(['last_activity_at' => now()]);
        $away = User::factory()->create(['last_activity_at' => now()->subDays(2)]);
        User::factory()->unverified()->create();

        foreach ([[$online, 1], [$online, 2], [$away, 30], [$admin, 1]] as $i => [$user, $minutesAgo]) {
            DB::table('sessions')->insert([
                'id' => "sesi-$i", 'user_id' => $user->id, 'payload' => '',
                'last_activity' => now()->subMinutes($minutesAgo)->timestamp,
            ]);
        }

        $stats = $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->viewData('stats');

        $this->assertSame(3, $stats['users']);
        $this->assertSame(1, $stats['online']);
        $this->assertSame(1, $stats['activeToday']);
        $this->assertSame(2, $stats['verified']);
    }

    private function setUpOnline(string $email): void
    {
        $this->app['env'] = 'production';
        config(['sprechly.admin' => ['email' => $email, 'password' => 'sandi-panjang-sekali']]);
        $this->artisan('sprechly:setup')->assertSuccessful();
        $this->app['env'] = 'testing'; // di mode production, form dalam tes ditolak perlindungan CSRF
    }
}
