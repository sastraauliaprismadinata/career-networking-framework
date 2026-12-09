<?php

namespace Tests\Feature;

use App\Models\HrProfile;

class CompanyTest extends FiturTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs($this->buatUser('Admin'));
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'nama_perusahaan' => 'PT Maju',
            'industri' => 'Teknologi',
            'status_perusahaan' => 'Active',
        ], $ubah);
    }

    public function test_admin_bisa_menambah_perusahaan(): void
    {
        $this->post(route('admin.companies.store'), $this->data())
            ->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseHas('companies', ['nama_perusahaan' => 'PT Maju']);
    }

    public function test_form_kosong_ditolak(): void
    {
        $this->post(route('admin.companies.store'), [])
            ->assertSessionHasErrors(['nama_perusahaan', 'industri', 'status_perusahaan']);
    }

    public function test_nama_duplikat_beda_kapital_ditolak(): void
    {
        $this->buatPerusahaan(['nama_perusahaan' => 'PT Maju']);

        $this->post(route('admin.companies.store'), $this->data(['nama_perusahaan' => 'pt maju']))
            ->assertSessionHasErrors('nama_perusahaan');

        $this->assertDatabaseCount('companies', 1);
    }

    public function test_admin_bisa_mengubah_perusahaan(): void
    {
        $company = $this->buatPerusahaan();

        $this->put(route('admin.companies.update', $company->id), $this->data(['nama_perusahaan' => 'PT Baru']))
            ->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseHas('companies', ['id' => $company->id, 'nama_perusahaan' => 'PT Baru']);
    }

    public function test_pencarian_perusahaan(): void
    {
        $this->buatPerusahaan(['nama_perusahaan' => 'PT Alpha']);
        $this->buatPerusahaan(['nama_perusahaan' => 'PT Beta']);

        $this->get(route('admin.companies.index', ['q' => 'alpha']))
            ->assertOk()
            ->assertSee('PT Alpha')
            ->assertDontSee('PT Beta');
    }

    public function test_perusahaan_tanpa_hr_bisa_dihapus(): void
    {
        $company = $this->buatPerusahaan();

        $this->delete(route('admin.companies.destroy', $company->id));

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
    }

    public function test_perusahaan_dengan_hr_tidak_bisa_dihapus(): void
    {
        $company = $this->buatPerusahaan();
        HrProfile::create([
            'user_id' => $this->buatUser('HR')->id,
            'company_id' => $company->id,
        ]);

        $this->delete(route('admin.companies.destroy', $company->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('companies', ['id' => $company->id]);
    }
}
