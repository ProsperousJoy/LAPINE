<?php

namespace Tests\Feature;

use App\Models\Bunny;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_opening_gallery_or_detail_is_redirected_to_login(): void
    {
        $bunny = Bunny::factory()->create();

        $this->get(route('bunnies.index'))
            ->assertRedirect(route('login'));

        $this->get(route('bunnies.show', $bunny))
            ->assertRedirect(route('login'));
    }

    public function test_valid_admin_logs_in_and_redirects_to_gallery(): void
    {
        $admin = User::factory()->create([
            'password' => 'secret-password',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('bunnies.index'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_valid_regular_user_logs_in_and_redirects_to_gallery(): void
    {
        $user = User::factory()->create([
            'password' => 'secret-password',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('bunnies.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_validation_error_and_do_not_authenticate(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-password',
        ]);

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_users_are_redirected_away_from_login_page(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('bunnies.index'));

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('bunnies.index'));
    }

    public function test_logout_invalidates_session_and_regenerates_csrf_token(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->session(['custom_key' => 'custom_value']);
        $previousToken = csrf_token();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNull(session('custom_key'));
        $this->assertNotSame($previousToken, csrf_token());

        $this->get(route('bunnies.index'))
            ->assertRedirect(route('login'));
    }

    public function test_logout_rejects_get_requests(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/logout')
            ->assertMethodNotAllowed();
    }
}
