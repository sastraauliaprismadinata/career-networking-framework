<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;

class InvitationTest extends FiturTestCase
{
    private int $hrId;

    private int $studentId;

    protected function setUp(): void
    {
        parent::setUp();

        [$hr, $this->hrId] = $this->buatHr();
        [, $this->studentId] = $this->buatMahasiswa(['name' => 'Budi Santoso']);
        $this->actingAs($hr);
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'student_id' => $this->studentId,
            'posisi_magang' => 'Backend Developer',
            'jadwal_wawancara' => now()->addDays(7)->format('Y-m-d H:i'),
            'metode_wawancara' => 'Online',
            'lokasi_atau_link' => 'https://meet.google.com/abc-defg-hij',
            'batas_respons' => now()->addDays(3)->format('Y-m-d H:i'),
            'pesan_hr' => 'Mohon konfirmasi kehadiran.',
        ], $ubah);
    }

    public function test_hr_bisa_mengirim_undangan(): void
    {
        $this->post(route('hr.invitations.store'), $this->data())
            ->assertRedirect(route('hr.invitations.index'));

        $this->assertDatabaseHas('interview_invitations', [
            'hr_id' => $this->hrId,
            'student_id' => $this->studentId,
            'posisi_magang' => 'Backend Developer',
            'status_undangan' => 'Pending',
            'hasil_akhir' => 'Pending',
        ]);
    }

    public function test_form_kosong_ditolak(): void
    {
        $this->post(route('hr.invitations.store'), [])
            ->assertSessionHasErrors([
                'student_id', 'posisi_magang', 'jadwal_wawancara',
                'metode_wawancara', 'lokasi_atau_link', 'batas_respons',
            ]);
    }

    public function test_jadwal_di_masa_lalu_ditolak(): void
    {
        $this->post(route('hr.invitations.store'), $this->data([
            'jadwal_wawancara' => now()->subDay()->format('Y-m-d H:i'),
        ]))->assertSessionHasErrors('jadwal_wawancara');
    }

    public function test_batas_respons_harus_sebelum_jadwal(): void
    {
        $this->post(route('hr.invitations.store'), $this->data([
            'batas_respons' => now()->addDays(10)->format('Y-m-d H:i'),
        ]))->assertSessionHasErrors('batas_respons');
    }

    public function test_wawancara_online_wajib_pakai_link_valid(): void
    {
        $this->post(route('hr.invitations.store'), $this->data(['lokasi_atau_link' => 'bukan link']))
            ->assertSessionHasErrors('lokasi_atau_link');
    }

    public function test_wawancara_offline_boleh_pakai_alamat(): void
    {
        $this->post(route('hr.invitations.store'), $this->data([
            'metode_wawancara' => 'Offline',
            'lokasi_atau_link' => 'Gedung Fakultas Sains dan Teknologi, Ruang 301',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('interview_invitations', 1);
    }

    public function test_undangan_aktif_yang_sama_tidak_bisa_dikirim_dua_kali(): void
    {
        $this->post(route('hr.invitations.store'), $this->data());
        $this->post(route('hr.invitations.store'), $this->data())
            ->assertSessionHas('error');

        $this->assertDatabaseCount('interview_invitations', 1);
    }

    public function test_undangan_ke_mahasiswa_nonaktif_ditolak(): void
    {
        [, $nonaktif] = $this->buatMahasiswa(['status_akun' => 'Inactive']);

        $this->post(route('hr.invitations.store'), $this->data(['student_id' => $nonaktif]))
            ->assertNotFound();

        $this->assertDatabaseCount('interview_invitations', 0);
    }

    public function test_hr_hanya_melihat_undangan_miliknya(): void
    {
        $this->post(route('hr.invitations.store'), $this->data());

        [$hrLain, $hrLainId] = $this->buatHr();
        [, $studentLain] = $this->buatMahasiswa(['name' => 'Citra Lestari']);
        DB::table('interview_invitations')->insert([
            'hr_id' => $hrLainId, 'student_id' => $studentLain,
            'posisi_magang' => 'Designer', 'jadwal_wawancara' => now()->addDays(5),
            'metode_wawancara' => 'Online', 'batas_respons' => now()->addDays(2),
            'status_undangan' => 'Pending', 'hasil_akhir' => 'Pending',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get(route('hr.invitations.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Lestari');
    }

    public function test_hr_yang_belum_disetujui_tidak_bisa_mengirim_undangan(): void
    {
        [$hrPending] = $this->buatHr(['status_persetujuan_hr' => 'Pending']);

        $this->actingAs($hrPending)
            ->post(route('hr.invitations.store'), $this->data())
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('interview_invitations', 0);
    }
}
