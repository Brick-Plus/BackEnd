<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_a_customer_with_hashed_password(): void
    {
        $response = $this->postJson('/v1/auth/register', [
            'email' => 'jean@example.com',
            'password' => 'secret123',
            'firstName' => 'Jean',
            'lastName' => 'Dupont',
            'role' => 'admin', // doit être ignoré
        ]);

        $response->assertCreated()->assertJsonStructure(['accessToken'])->assertJson(['role' => 'customer']);

        $user = User::firstWhere('email', 'jean@example.com');
        $this->assertSame('customer', $user->role);
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_register_with_existing_email_returns_409(): void
    {
        User::factory()->create(['email' => 'jean@example.com']);

        $this->postJson('/v1/auth/register', [
            'email' => 'jean@example.com',
            'password' => 'secret123',
            'firstName' => 'Jean',
            'lastName' => 'Dupont',
        ])->assertConflict();
    }

    public function test_login_with_email_and_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/v1/auth/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['accessToken', 'role']);

        $this->postJson('/v1/auth/login', ['email' => $user->email, 'password' => 'mauvais'])
            ->assertUnauthorized();
    }

    public function test_google_login_creates_the_account(): void
    {
        config(['services.google.client_id' => 'client-id']);
        Http::fake(['oauth2.googleapis.com/*' => Http::response([
            'aud' => 'client-id',
            'sub' => '123456',
            'email' => 'marie@gmail.com',
            'email_verified' => 'true',
            'given_name' => 'Marie',
            'family_name' => 'Martin',
        ])]);

        $this->postJson('/v1/auth/google', ['idToken' => 'fake'])
            ->assertOk()
            ->assertJsonStructure(['accessToken']);

        $this->assertDatabaseHas('users', ['email' => 'marie@gmail.com', 'google_id' => '123456', 'role' => 'customer']);
    }

    public function test_google_login_rejects_a_token_for_another_app(): void
    {
        config(['services.google.client_id' => 'client-id']);
        Http::fake(['oauth2.googleapis.com/*' => Http::response([
            'aud' => 'autre-app',
            'sub' => '123456',
            'email' => 'marie@gmail.com',
            'email_verified' => 'true',
        ])]);

        $this->postJson('/v1/auth/google', ['idToken' => 'fake'])->assertUnauthorized();
    }

    public function test_customer_cannot_access_admin_space(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum')
            ->getJson('/v1/admin/ping')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_space(): void
    {
        $this->actingAs(User::factory()->admin()->create(), 'sanctum')
            ->getJson('/v1/admin/ping')
            ->assertOk();
    }

    public function test_guest_cannot_access_admin_space(): void
    {
        $this->getJson('/v1/admin/ping')->assertUnauthorized();
    }

    public function test_guest_without_json_header_gets_401_not_500(): void
    {
        $this->get('/v1/admin/ping')->assertUnauthorized();
    }
}
