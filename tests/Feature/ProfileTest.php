<?php

namespace Tests\Feature;

use App\Models\Completion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Signs in as $user with the password just confirmed, as the profile routes require.
     */
    private function actingAsConfirmed(User $user): static
    {
        return $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);
    }

    public function test_profile_page_shows_the_users_details(): void
    {
        $user = User::factory()->create(['name' => 'Siti Aminah', 'email' => 'siti@example.com']);

        $this->actingAsConfirmed($user)
            ->get('/profil')
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertSee('value="Siti Aminah"', false)
            ->assertSee('value="siti@example.com"', false)
            ->assertSee(route('password.edit'))
            ->assertDontSee('Kata sandi saat ini')
            ->assertSee('Hapus akun');
    }

    public function test_name_and_email_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->actingAsConfirmed($user)
            ->patch('/profil', ['name' => ' Siti Rahma ', 'email' => ' Siti.Rahma@Example.com '])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profil')
            ->assertSessionHas('status', 'Profilmu sudah disimpan.');

        $user->refresh();

        $this->assertSame('Siti Rahma', $user->name);
        $this->assertSame('siti.rahma@example.com', $user->email);
    }

    public function test_keeping_the_same_email_is_allowed(): void
    {
        $user = User::factory()->create(['email' => 'siti@example.com']);

        $this->actingAsConfirmed($user)
            ->patch('/profil', ['name' => 'Siti', 'email' => 'siti@example.com'])
            ->assertSessionHasNoErrors();
    }

    public function test_email_of_another_account_cannot_be_used(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);
        $user = User::factory()->create(['email' => 'siti@example.com']);

        $this->actingAsConfirmed($user)
            ->from('/profil')
            ->patch('/profil', ['name' => 'Siti', 'email' => 'Budi@example.com'])
            ->assertRedirect('/profil')
            ->assertSessionHasErrors(['email' => 'Email ini sudah terdaftar. Coba masuk, atau pakai email lain.']);

        $this->assertSame('siti@example.com', $user->fresh()->email);
    }

    public function test_account_and_its_progress_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $user->completions()->create(['type' => Completion::LESSON, 'content_id' => 'python-l1-1']);

        $this->actingAsConfirmed($user)
            ->delete('/profil', ['confirm_delete' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('home'))
            ->assertSessionHas('status', 'Akunmu sudah dihapus. Terima kasih sudah belajar di CodeQuest.');

        $this->assertGuest();
        $this->assertNull($user->fresh());
        $this->assertDatabaseMissing('completions', ['user_id' => $user->id]);
    }

    public function test_deleting_needs_the_checkbox(): void
    {
        $user = User::factory()->create();

        $this->actingAsConfirmed($user)
            ->from('/profil')
            ->delete('/profil')
            ->assertRedirect('/profil')
            ->assertSessionHasErrors(['confirm_delete' => 'Centang kotak ini dulu kalau kamu yakin ingin menghapus akun.']);

        $this->assertNotNull($user->fresh());
        $this->assertAuthenticatedAs($user);
    }

    public function test_changes_need_a_recent_password_confirmation(): void
    {
        $user = User::factory()->create(['name' => 'Siti', 'email' => 'siti@example.com']);

        $this->actingAs($user)
            ->patch('/profil', ['name' => 'Orang Lain', 'email' => 'lain@example.com'])
            ->assertRedirect(route('password.confirm'));

        $this->actingAs($user)
            ->delete('/profil', ['confirm_delete' => '1'])
            ->assertRedirect(route('password.confirm'));

        $this->assertSame('siti@example.com', $user->fresh()->email);
        $this->assertAuthenticatedAs($user);
    }
}
