<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_cannot_access_dashboard_without_auth(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
    }

    public function test_cann_access_dashboard_with_auth(): void
    {
        $admin = Admin::factory()->create([
            'password' => Hash::make('password')
        ]);

        $this->actingAs($admin);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_login_form(): void
    {
        $response = $this->get('/letadminin');

        $response->assertSuccessful();
        $response->assertViewIs('auth.login');
    }

    public function test_admin_cannot_login_with_incorrect_password(): void
    {
        $admin = Admin::factory()->create([
            'password' => Hash::make('password')
        ]);

        $response = $this->from('/letadminin')->post('/letadminin', [
            'email' => $admin->email,
            'password' => 'wrongPassword'
        ]);

        $response->assertRedirect('/letadminin');
        $response->assertSessionHasErrors('email');

        $this->assertTrue(session()->hasOldInput('email'));
        $this->assertGuest();
    }

    public function test_admin_can_login_with_correct_credential(): void
    {
        $admin = Admin::factory()->create([
            'password' => Hash::make('password')
        ]);

        $response = $this->post('/letadminin', [
            'email' => $admin->email,
            'password' => 'password'
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_remember_me_functionality(): void
    {
        $admin = Admin::factory()->create([
            'password' => Hash::make('password')
        ]);

        $response = $this->post('/letadminin', [
            'email' => $admin->email,
            'password' => 'password',
            'remember' => 'on'
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }
}
