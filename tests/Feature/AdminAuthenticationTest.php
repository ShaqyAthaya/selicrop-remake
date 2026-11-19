<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_with_username_and_password(): void
    {
        Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->post('/admin/login', [
            'username' => 'seli-admin',
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_invalid_password_is_rejected(): void
    {
        Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'username' => 'seli-admin',
            'password' => 'wrong-password',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('username');
    }

    public function test_authenticated_admin_can_log_out(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_route_is_throttled(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $response = $this->post('/admin/login', [
                'username' => 'unknown-admin',
                'password' => 'wrong-password',
            ]);
        }

        $this->assertSame(429, $response->status());
    }
}
