<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_forgot_password_page_loads(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Lupa kata sandi?');
    }

    public function test_reset_link_is_emailed_in_indonesian(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status', 'Tautan untuk membuat kata sandi baru sudah dikirim ke emailmu.');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);

            return $mail->subject === 'Buat kata sandi baru CodeQuest'
                && $mail->actionText === 'Buat kata sandi baru';
        });
    }

    public function test_unknown_email_gets_an_indonesian_error(): void
    {
        Notification::fake();

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => 'tidak-ada@example.com'])
            ->assertRedirect('/forgot-password')
            ->assertSessionHasErrors(['email' => 'Tidak ada akun dengan email itu.']);

        Notification::assertNothingSent();
    }

    public function test_reset_links_cannot_be_requested_back_to_back(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasErrors(['email' => 'Tunggu sebentar sebelum meminta tautan lagi.']);

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_reset_page_loads_with_the_email_filled_in(): void
    {
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $token = Password::createToken($user);

        $this->get('/reset-password/'.$token.'?email=siti@example.com')
            ->assertOk()
            ->assertSee('Buat kata sandi baru')
            ->assertSee('value="'.$token.'"', false)
            ->assertSee('value="siti@example.com"', false);
    }

    public function test_password_can_be_reset_with_the_emailed_token(): void
    {
        $user = User::factory()->create(['email' => 'siti@example.com']);

        $this->post('/reset-password', [
            'token' => Password::createToken($user),
            'email' => 'siti@example.com',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Kata sandimu sudah diganti. Silakan masuk dengan kata sandi baru.');

        $this->assertTrue(Hash::check('sandi-baru-123', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_invalid_token_is_refused(): void
    {
        $user = User::factory()->create(['email' => 'siti@example.com']);

        $this->from('/reset-password/salah')->post('/reset-password', [
            'token' => 'salah',
            'email' => 'siti@example.com',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ])
            ->assertRedirect('/reset-password/salah')
            ->assertSessionHasErrors(['email' => 'Tautan ini sudah tidak berlaku. Minta tautan baru dari halaman lupa kata sandi.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_new_password_follows_the_registration_rules(): void
    {
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'siti@example.com',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors(['password' => 'Kata sandi minimal 8 karakter.']);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'siti@example.com',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-124',
        ])
            ->assertSessionHasErrors(['password_confirmation' => 'Kata sandi tidak cocok. Ketik ulang kata sandi yang sama.'])
            ->assertSessionDoesntHaveErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
