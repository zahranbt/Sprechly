<?php

namespace Tests\Feature\Auth;

use App\Models\Language;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->register();

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice'));
    }

    public function test_language_card_sets_the_avatar_and_learning_language(): void
    {
        Language::create(['code' => 'ja', 'name' => 'Japanese', 'native_name' => 'Nihongo', 'is_active' => true]);

        $this->register(['bahasa' => 'ja'])->assertSessionHasNoErrors();

        $user = User::where('email', 'test@example.com')->first();
        $this->assertSame('ja', $user->avatar);
        $this->assertSame('ja', $user->activePreference()->language->code);
    }

    public function test_account_is_kept_when_the_verification_email_cannot_be_sent(): void
    {
        Event::listen(Registered::class, fn () => throw new \RuntimeException('mail server down'));

        $this->register()
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-email-failed');

        $this->assertAuthenticated();
    }

    private function register(array $data = []): TestResponse
    {
        return $this->post('/register', $data + [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
    }
}
