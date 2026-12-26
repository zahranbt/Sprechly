<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoLiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_gemini_key_is_sent_in_a_header_and_not_in_the_address(): void
    {
        config(['services.gemini.api_key' => 'rahasia-123']);
        Http::fake(['*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'Halo!']]]]]])]);

        $this->assertSame('Halo!', app(GeminiService::class)->generate('AI Conversation', 'Hai'));

        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'rahasia-123')
            && ! str_contains($request->url(), 'rahasia-123'));
    }

    public function test_gemini_errors_do_not_show_technical_details_to_learners(): void
    {
        config(['services.gemini.api_key' => 'rahasia-123']);
        Http::fake(fn () => throw new ConnectionException('cURL error 28 rahasia-123'));

        $reply = app(GeminiService::class)->generate('AI Conversation', 'Hai');

        $this->assertStringStartsWith('Error:', $reply);
        $this->assertStringNotContainsString('rahasia-123', $reply);
        $this->assertStringNotContainsString('cURL', $reply);
    }

    public function test_online_setup_uses_the_private_admin_password_and_runs_once(): void
    {
        $this->app['env'] = 'production';
        config(['sprechly.admin' => ['email' => 'bos@example.com', 'password' => 'sandi-panjang-sekali']]);

        $this->artisan('sprechly:setup')->assertSuccessful();

        $admin = User::where('is_admin', true)->sole();
        $this->assertSame('bos@example.com', $admin->email);
        $this->assertTrue(Hash::check('sandi-panjang-sekali', $admin->password));
        $this->assertDatabaseMissing('users', ['email' => 'learner@sprechly.test']);
        $this->assertDatabaseCount('learning_materials', 50);

        Language::where('code', 'en')->update(['name' => 'Diubah admin']);
        $this->artisan('sprechly:setup')->assertSuccessful();
        $this->assertDatabaseHas('languages', ['name' => 'Diubah admin']);
    }

    public function test_online_setup_stops_without_a_strong_admin_password(): void
    {
        $this->app['env'] = 'production';
        config(['sprechly.admin' => ['email' => 'bos@example.com', 'password' => 'password']]);

        $this->artisan('sprechly:setup')->assertFailed();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('languages', 0);
    }
}
