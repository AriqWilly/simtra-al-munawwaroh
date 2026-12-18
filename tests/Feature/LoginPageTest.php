<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke Akun Anda');
        $response->assertSee('Username');
        $response->assertSee('Kata Sandi');
    }

    public function test_login_requires_valid_username_and_password(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'ab',
            'password' => '123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['username', 'password']);
    }

    public function test_login_rejects_invalid_demo_credentials(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salahbanget',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['username']);
    }

    public function test_login_redirects_to_role_dashboard_with_valid_demo_account(): void
    {
        $response = $this->post('/login', [
            'username' => 'ustadz',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard', ['role' => 'ustadz']));
        $response->assertSessionHas('demo_user.role', 'ustadz');
    }

    public function test_logout_clears_session_and_redirects_to_login(): void
    {
        $response = $this->withSession([
            'demo_user' => ['username' => 'admin', 'role' => 'admin', 'name' => 'Kepala Sekolah (Admin)'],
        ])->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('demo_user');
    }
}
