<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Peserta');
    }

    public function test_new_user_can_register_and_is_forced_to_peserta_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Attempt privilege escalation; must be ignored
        ]);

        $response->assertRedirect('/peserta/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'siti@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_PESERTA, $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_register_validation_rejects_invalid_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => '',
            'email' => 'taken@example.com',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login Sistem');
    }

    public function test_peserta_can_authenticate_and_is_redirected_to_peserta_dashboard(): void
    {
        $user = User::factory()->peserta()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->post('/login', [
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect('/peserta/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_authenticate_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'peserta@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication_and_dispatches_by_role(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');

        $peserta = User::factory()->peserta()->create();
        $this->actingAs($peserta)->get('/dashboard')->assertRedirect('/peserta/dashboard');
    }

    public function test_role_middleware_protects_admin_and_peserta_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/peserta/dashboard')->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/peserta/dashboard')->assertForbidden();

        $peserta = User::factory()->peserta()->create();
        $this->actingAs($peserta)->get('/peserta/dashboard')->assertOk();
        $this->actingAs($peserta)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_authenticated_users_are_redirected_away_from_guest_auth_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect('/dashboard');
        $this->actingAs($user)->get('/register')->assertRedirect('/dashboard');
    }

    public function test_database_seeder_creates_one_admin_and_two_peserta_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@limbah.test',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'peserta@limbah.test',
            'role' => User::ROLE_PESERTA,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'budi@limbah.test',
            'role' => User::ROLE_PESERTA,
        ]);

        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(2, User::where('role', User::ROLE_PESERTA)->count());
    }
}
