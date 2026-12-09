<?php

namespace Tests\Feature;

class RbacTest extends FiturTestCase
{
    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/companies')->assertRedirect(route('login'));
        $this->get('/hr/candidates')->assertRedirect(route('login'));
    }

    public function test_mahasiswa_mendapat_403_di_halaman_admin_dan_hr(): void
    {
        $this->actingAs($this->buatUser('Student'));

        $this->get('/admin/companies')->assertForbidden();
        $this->get('/hr/candidates')->assertForbidden();
        $this->get('/hr/invitations')->assertForbidden();
    }

    public function test_hr_mendapat_403_di_halaman_admin(): void
    {
        $this->actingAs($this->buatUser('HR'))
            ->get('/admin/companies')
            ->assertForbidden();
    }
}
