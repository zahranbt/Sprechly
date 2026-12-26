<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_leaked_password_hash_can_not_be_used_as_the_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => $user->getRawOriginal('password')]);

        $this->assertGuest();
    }

    /** Daftar di laptop, lalu tautan emailnya dibuka di HP yang belum login. */
    public function test_verification_link_works_on_another_device_after_logging_in(): void
    {
        $user = User::factory()->unverified()->create();
        $link = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);

        $this->get($link)->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($link);
        $this->get($link);

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_unverified_users_still_can_not_open_the_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->get('/dashboard')->assertRedirect(route('verification.notice'));
    }

    public function test_verification_email_is_sent_through_brevo(): void
    {
        config(['mail.default' => 'brevo', 'services.brevo.key' => 'kunci-tes', 'mail.from.address' => 'halo@sprechly.test']);
        Http::fake(['api.brevo.com/*' => Http::response(['messageId' => '1'], 201)]);

        User::factory()->unverified()->create(['email' => 'baru@example.com'])->sendEmailVerificationNotification();

        Http::assertSent(fn ($request) => $request->url() === 'https://api.brevo.com/v3/smtp/email'
            && $request->hasHeader('api-key', 'kunci-tes')
            && $request['to'][0]['email'] === 'baru@example.com'
            && $request['sender']['email'] === 'halo@sprechly.test'
            && str_contains($request['htmlContent'], '/verify-email/'));
    }

    public function test_registration_continues_when_brevo_rejects_the_email(): void
    {
        config(['mail.default' => 'brevo', 'services.brevo.key' => 'salah']);
        Http::fake(['api.brevo.com/*' => Http::response(['message' => 'Key not found'], 401)]);

        $this->post('/register', [
            'name' => 'Baru', 'email' => 'baru@example.com', 'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHas('status', 'verification-email-failed');
    }

    public function test_forgot_password_shows_a_message_when_the_email_can_not_be_sent(): void
    {
        config(['mail.default' => 'brevo', 'services.brevo.key' => 'salah']);
        Http::fake(['api.brevo.com/*' => Http::response([], 500)]);
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasErrors('email');
    }
}
