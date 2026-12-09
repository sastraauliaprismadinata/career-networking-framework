<?php

namespace Tests\Feature;

use App\Models\Role;

class AuthTest extends FiturTestCase
{
    public function test_login_berhasil_dengan_password_benar(): void
    {
        $user = $this->buatUser('Student');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('auth.home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_ditolak_jika_password_salah(): void
    {
        $user = $this->buatUser('Student');

        $this->post('/login', ['email' => $user->email, 'password' => 'salah123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_hr_belum_disetujui_tidak_bisa_login(): void
    {
        $user = $this->buatUser('HR', ['status_persetujuan_hr' => 'Pending']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs($this->buatUser('Student'))
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_mahasiswa_bisa_register(): void
    {
        Role::create(['nama_role' => 'Student']);

        $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@student.unair.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'Student',
            'angkatan' => 2024,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['email' => 'baru@student.unair.ac.id']);
        $this->assertDatabaseHas('student_profiles', ['angkatan' => 2024]);
    }
}
