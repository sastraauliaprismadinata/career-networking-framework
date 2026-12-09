<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;

class CandidateTest extends FiturTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        [$hr] = $this->buatHr();
        $this->actingAs($hr);
    }

    public function test_hr_melihat_daftar_kandidat(): void
    {
        $this->buatMahasiswa(['name' => 'Budi Santoso']);

        $this->get(route('hr.candidates.index'))
            ->assertOk()
            ->assertSee('Budi Santoso');
    }

    public function test_pencarian_berdasarkan_nama(): void
    {
        $this->buatMahasiswa(['name' => 'Budi Santoso']);
        $this->buatMahasiswa(['name' => 'Citra Lestari']);

        $this->get(route('hr.candidates.index', ['q' => 'budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Lestari');
    }

    public function test_filter_hanya_yang_tersedia(): void
    {
        $this->buatMahasiswa(['name' => 'Budi Tersedia'], true);
        $this->buatMahasiswa(['name' => 'Citra Sibuk'], false);

        $this->get(route('hr.candidates.index', ['open' => 1]))
            ->assertOk()
            ->assertSee('Budi Tersedia')
            ->assertDontSee('Citra Sibuk');
    }

    public function test_filter_berdasarkan_skill(): void
    {
        [$budi] = $this->buatMahasiswa(['name' => 'Budi Laravel']);
        $this->buatMahasiswa(['name' => 'Citra Tanpa Skill']);

        $kategori = DB::table('experience_categories')->insertGetId([
            'nama_kategori' => 'Proyek', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $skill = DB::table('skills')->insertGetId([
            'nama_skill' => 'Laravel', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $portfolio = DB::table('portfolios')->insertGetId([
            'user_id' => $budi->id, 'experience_category_id' => $kategori,
            'judul' => 'Aplikasi Kasir', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('portfolio_skill')->insert(['portfolio_id' => $portfolio, 'skill_id' => $skill]);

        $this->get(route('hr.candidates.index', ['skill_id' => $skill]))
            ->assertOk()
            ->assertSee('Budi Laravel')
            ->assertDontSee('Citra Tanpa Skill');
    }

    public function test_akun_mahasiswa_nonaktif_tidak_muncul(): void
    {
        $this->buatMahasiswa(['name' => 'Dedi Nonaktif', 'status_akun' => 'Inactive']);

        $this->get(route('hr.candidates.index'))
            ->assertOk()
            ->assertDontSee('Dedi Nonaktif');
    }

    public function test_hr_melihat_detail_profil_dan_portofolio(): void
    {
        [$budi, $studentId] = $this->buatMahasiswa(['name' => 'Budi Santoso']);

        $kategori = DB::table('experience_categories')->insertGetId([
            'nama_kategori' => 'Proyek', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('portfolios')->insert([
            'user_id' => $budi->id, 'experience_category_id' => $kategori,
            'judul' => 'Aplikasi Kasir', 'tahun' => 2025,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get(route('hr.candidates.show', $studentId))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Aplikasi Kasir');
    }

    public function test_detail_kandidat_yang_tidak_ada_mendapat_404(): void
    {
        $this->get(route('hr.candidates.show', 9999))->assertNotFound();
    }
}
