<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;

class ShortlistTest extends FiturTestCase
{
    private int $hrId;

    protected function setUp(): void
    {
        parent::setUp();

        [$hr, $this->hrId] = $this->buatHr();
        $this->actingAs($hr);
    }

    private function buatDaftar(int $hrId, string $nama = 'Calon Backend'): int
    {
        return DB::table('shortlist_lists')->insertGetId([
            'hr_id' => $hrId,
            'nama_shortlist' => $nama,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_hr_bisa_membuat_daftar(): void
    {
        $this->post(route('hr.shortlists.store'), ['nama_shortlist' => 'Calon Backend'])
            ->assertRedirect(route('hr.shortlists.index'));

        $this->assertDatabaseHas('shortlist_lists', [
            'hr_id' => $this->hrId,
            'nama_shortlist' => 'Calon Backend',
        ]);
    }

    public function test_nama_daftar_wajib_diisi(): void
    {
        $this->post(route('hr.shortlists.store'), [])
            ->assertSessionHasErrors('nama_shortlist');
    }

    public function test_hr_bisa_menambah_kandidat_ke_daftar(): void
    {
        $daftar = $this->buatDaftar($this->hrId);
        [, $studentId] = $this->buatMahasiswa();

        $this->post(route('hr.shortlists.candidates.add', $daftar), ['student_id' => $studentId])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('candidate_shortlists', [
            'shortlist_list_id' => $daftar,
            'student_id' => $studentId,
        ]);
    }

    public function test_kandidat_yang_sama_tidak_bisa_ditambah_dua_kali(): void
    {
        $daftar = $this->buatDaftar($this->hrId);
        [, $studentId] = $this->buatMahasiswa();

        $this->post(route('hr.shortlists.candidates.add', $daftar), ['student_id' => $studentId]);
        $this->post(route('hr.shortlists.candidates.add', $daftar), ['student_id' => $studentId])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('candidate_shortlists', 1);
    }

    public function test_hr_bisa_menghapus_kandidat_dari_daftar(): void
    {
        $daftar = $this->buatDaftar($this->hrId);
        [, $studentId] = $this->buatMahasiswa();
        $this->post(route('hr.shortlists.candidates.add', $daftar), ['student_id' => $studentId]);

        $this->delete(route('hr.shortlists.candidates.remove', [$daftar, $studentId]));

        $this->assertDatabaseCount('candidate_shortlists', 0);
    }

    public function test_hr_bisa_menghapus_daftar_beserta_isinya(): void
    {
        $daftar = $this->buatDaftar($this->hrId);
        [, $studentId] = $this->buatMahasiswa();
        $this->post(route('hr.shortlists.candidates.add', $daftar), ['student_id' => $studentId]);

        $this->delete(route('hr.shortlists.destroy', $daftar))
            ->assertRedirect(route('hr.shortlists.index'));

        $this->assertDatabaseMissing('shortlist_lists', ['id' => $daftar]);
        $this->assertDatabaseCount('candidate_shortlists', 0);
    }

    public function test_hr_tidak_bisa_membuka_atau_mengubah_daftar_hr_lain(): void
    {
        [, $hrLain] = $this->buatHr();
        $daftarLain = $this->buatDaftar($hrLain, 'Daftar Rahasia');
        [, $studentId] = $this->buatMahasiswa();

        $this->get(route('hr.shortlists.show', $daftarLain))->assertNotFound();
        $this->post(route('hr.shortlists.candidates.add', $daftarLain), ['student_id' => $studentId])
            ->assertNotFound();
        $this->delete(route('hr.shortlists.destroy', $daftarLain))->assertNotFound();

        $this->assertDatabaseHas('shortlist_lists', ['id' => $daftarLain]);
    }

    public function test_daftar_hr_lain_tidak_tampil_di_halaman_index(): void
    {
        [, $hrLain] = $this->buatHr();
        $this->buatDaftar($hrLain, 'Daftar Rahasia');
        $this->buatDaftar($this->hrId, 'Daftar Saya');

        $this->get(route('hr.shortlists.index'))
            ->assertOk()
            ->assertSee('Daftar Saya')
            ->assertDontSee('Daftar Rahasia');
    }
}
