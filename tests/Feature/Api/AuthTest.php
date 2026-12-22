<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_user_and_returns_201(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $user = User::sole();

        $response->assertCreated()->assertExactJson([
            'message' => 'Akun berhasil dibuat',
            'data' => ['id' => $user->id, 'name' => 'Budi', 'email' => 'budi@example.com'],
        ]);

        $this->postJson('/api/login', ['email' => 'budi@example.com', 'password' => 'rahasia123'])->assertOk();
    }

    public function test_register_returns_422_when_payload_is_empty(): void
    {
        $this->postJson('/api/register')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Data tidak valid')
            ->assertJsonValidationErrors([
                'name' => 'Nama wajib diisi',
                'email' => 'Email wajib diisi',
                'password' => 'Password wajib diisi',
            ]);
    }

    public function test_register_returns_422_when_email_is_taken_and_password_is_not_confirmed(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/register', [
            'name' => 'Budi',
            'email' => $user->email,
            'password' => 'rahasia123',
            'password_confirmation' => 'beda12345',
        ])->assertUnprocessable()->assertJsonValidationErrors([
            'email' => 'Email sudah terdaftar',
            'password' => 'Konfirmasi password tidak cocok',
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_returns_token_that_opens_protected_endpoints(): void
    {
        $user = User::factory()->create();

        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('data.user.id', $user->id)
            ->json('data.token');

        $this->withToken($token)->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_login_returns_401_when_password_is_wrong(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Email atau password salah']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_returns_429_after_too_many_attempts(): void
    {
        $credentials = ['email' => 'budi@example.com', 'password' => 'salah'];

        for ($attempt = 1; $attempt <= 10; $attempt++) {
            $this->postJson('/api/login', $credentials)->assertUnauthorized();
        }

        $this->postJson('/api/login', $credentials)->assertTooManyRequests();
    }

    public function test_logout_returns_204_and_only_revokes_the_token_in_use(): void
    {
        $user = User::factory()->create();
        $usedToken = $user->createToken('api');
        $otherToken = $user->createToken('api');

        $this->withToken($usedToken->plainTextToken)->postJson('/api/logout')->assertNoContent();

        $this->assertModelMissing($usedToken->accessToken);
        $this->assertModelExists($otherToken->accessToken);
    }

    public function test_web_session_can_use_the_api_and_logout_ends_the_session(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->withHeader('Origin', config('app.url'));

        $this->getJson('/api/user')->assertOk()->assertJsonPath('data.id', $user->id);
        $this->postJson('/api/logout')->assertNoContent();

        $this->assertGuest('web');
    }

    #[TestWith(['GET', '/api/user'])]
    #[TestWith(['POST', '/api/logout'])]
    public function test_returns_401_json_without_login(string $method, string $uri): void
    {
        $this->call($method, $uri)
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Kamu harus login dulu']);
    }
}
