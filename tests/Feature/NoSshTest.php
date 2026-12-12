<?php

namespace Tests\Feature;

use Tests\TestCase;

class NoSshTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // the real guide is not in git; use a stand-in folder
        $dir = sys_get_temp_dir().'/lapine-no-ssh-test';
        @mkdir($dir);
        file_put_contents($dir.'/guide.blade.php', '<p>update-alternatives</p>');
        config(['asprak.guide_path' => $dir]);
    }

    public function test_page_is_404_when_guide_folder_is_missing(): void
    {
        config(['asprak.pin' => '4321', 'asprak.guide_path' => '/nonexistent']);

        $this->get('/no-ssh')->assertNotFound();
        $this->post('/no-ssh', ['pin' => '4321'])->assertNotFound();
    }

    public function test_page_is_404_when_no_pin_is_configured(): void
    {
        config(['asprak.pin' => '']);

        $this->get('/no-ssh')->assertNotFound();
        $this->post('/no-ssh', ['pin' => ''])->assertNotFound();
    }

    public function test_wrong_pin_keeps_page_locked(): void
    {
        config(['asprak.pin' => '4321']);

        $this->get('/no-ssh')->assertOk()->assertSee('PIN')->assertDontSee('update-alternatives');
        $this->from('/no-ssh')->post('/no-ssh', ['pin' => '1234'])->assertRedirect('/no-ssh')->assertSessionHasErrors('pin');
        $this->get('/no-ssh')->assertDontSee('update-alternatives');
    }

    public function test_right_pin_unlocks_until_locked_or_expired(): void
    {
        config(['asprak.pin' => '4321']);

        $this->post('/no-ssh', ['pin' => '4321'])->assertRedirect('/no-ssh');
        $this->get('/no-ssh')->assertOk()->assertSee('update-alternatives');

        $this->travel(241)->minutes();
        $this->get('/no-ssh')->assertDontSee('update-alternatives');
        $this->travelBack();

        $this->post('/no-ssh', ['pin' => '4321']);
        $this->post('/no-ssh/lock')->assertRedirect('/no-ssh');
        $this->get('/no-ssh')->assertDontSee('update-alternatives');
    }

    public function test_pin_attempts_are_rate_limited(): void
    {
        config(['asprak.pin' => '4321']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/no-ssh', ['pin' => 'nope']);
        }

        $this->post('/no-ssh', ['pin' => '4321'])->assertStatus(429);
    }
}
