<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_with_a_legacy_plain_text_password_are_authenticated_and_upgraded(): void
    {
        $user = User::factory()->create([
            'password' => 'legacy-password',
        ]);

        $user->getConnection()->table('users')
            ->where('id', $user->id)
            ->update(['password' => 'legacy-password']);

        $this->assertSame('legacy-password', $user->fresh()->getRawOriginal('password'));
        $this->assertFalse(Hash::isHashed($user->fresh()->getRawOriginal('password')));

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'legacy-password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(RouteServiceProvider::HOME);
        $this->assertTrue(Hash::check('legacy-password', $user->refresh()->password));
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
