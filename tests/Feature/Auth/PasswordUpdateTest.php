<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_change_password_page_loads(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->create())
            ->get('/ganti-password')
            ->assertOk()
            ->assertViewIs('profile.password')
            ->assertSee('Kata sandi saat ini')
            ->assertSee(route('profile.edit'));
    }

    public function test_guests_cannot_open_the_change_password_page(): void
    {
        $this->get('/ganti-password')->assertRedirect(route('login'));
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/ganti-password')
            ->put('/ganti-password', [
                'current_password' => 'password',
                'password' => 'sandi-baru-123',
                'password_confirmation' => 'sandi-baru-123',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profil')
            ->assertSessionHas('status', 'Kata sandimu sudah diganti.');

        $this->assertTrue(Hash::check('sandi-baru-123', $user->fresh()->password));
    }

    public function test_current_password_must_be_right(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/ganti-password')
            ->put('/ganti-password', [
                'current_password' => 'salah-sandi',
                'password' => 'sandi-baru-123',
                'password_confirmation' => 'sandi-baru-123',
            ])
            ->assertRedirect('/ganti-password')
            ->assertSessionHasErrors(['current_password' => 'Kata sandi salah.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_new_password_follows_the_registration_rules(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/ganti-password')
            ->put('/ganti-password', [
                'current_password' => 'password',
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ])
            ->assertSessionHasErrors(['password' => 'Kata sandi minimal 8 karakter.']);

        $this->actingAs($user)
            ->from('/ganti-password')
            ->put('/ganti-password', [
                'current_password' => 'password',
                'password' => 'sandi-baru-123',
                'password_confirmation' => 'sandi-baru-124',
            ])
            ->assertSessionHasErrors(['password_confirmation' => 'Kata sandi tidak cocok. Ketik ulang kata sandi yang sama.'])
            ->assertSessionDoesntHaveErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
