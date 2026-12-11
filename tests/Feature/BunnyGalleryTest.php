<?php

namespace Tests\Feature;

use App\Http\Middleware\LogRequestMiddleware;
use App\Models\Bunny;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BunnyGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_users_see_gallery_and_detail(): void
    {
        $bunny = Bunny::factory()->create(['name' => 'Mochi']);

        $user = User::factory()->create();

        $this->actingAs($user)->get(route('bunnies.index'))->assertOk()->assertSee('Mochi');
        $this->actingAs($user)->get(route('bunnies.show', $bunny))->assertOk()->assertSee('Mochi');
    }

    public function test_api_returns_bunnies_as_json_without_login(): void
    {
        Bunny::factory()->count(2)->create();

        $this->getJson('/api/bunnies')->assertOk()->assertJsonCount(2);
    }

    public function test_missing_page_shows_plain_404(): void
    {
        $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('404')->assertDontSee('Stack trace');
    }

    public function test_seeder_works_and_creates_login_account(): void
    {
        $this->seed();

        $this->assertDatabaseCount('bunnies', 6);
        $this->post(route('login.store'), ['email' => 'admin@lapine.test', 'password' => 'password'])
            ->assertRedirect(route('bunnies.index'));
    }

    public function test_gallery_routes_require_auth_and_requests_are_logged(): void
    {
        app(\Illuminate\Contracts\Http\Kernel::class); // registers the web middleware group
        $middleware = app('router')->getRoutes()->getByName('bunnies.index')->gatherMiddleware();
        $this->assertContains('auth', $middleware);
        $this->assertContains(LogRequestMiddleware::class, app('router')->getMiddlewareGroups()['web']);
    }

    public function test_creator_cannot_be_mass_assigned(): void
    {
        $this->assertNull((new Bunny(['created_by' => 999]))->created_by);
    }
}
