<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_confirm_password_page_loads(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/confirm-password')
            ->assertOk()
            ->assertSee('Konfirmasi kata sandi');
    }

    public function test_profile_asks_for_the_password_first(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/profil')
            ->assertRedirect(route('password.confirm'));
    }

    public function test_right_password_goes_on_to_the_profile(): void
    {
        $this->actingAs(User::factory()->create())->get('/profil');

        $this->post('/confirm-password', ['password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(url('/profil'));

        $this->get('/profil')->assertOk();
    }

    public function test_wrong_password_is_refused(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/confirm-password')
            ->post('/confirm-password', ['password' => 'salah-sandi'])
            ->assertRedirect('/confirm-password')
            ->assertSessionHasErrors(['password' => 'Kata sandi salah.']);

        $this->get('/profil')->assertRedirect(route('password.confirm'));
    }
}
