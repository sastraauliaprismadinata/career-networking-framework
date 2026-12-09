<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

abstract class FiturTestCase extends TestCase
{
    use RefreshDatabase;

    // Pengaman: tes hanya boleh mengosongkan database berakhiran "_test"
    protected function beforeRefreshingDatabase()
    {
        $db = (string) config('database.connections.'.config('database.default').'.database');

        if (! str_ends_with($db, '_test')) {
            throw new RuntimeException("Tes dibatalkan: database '{$db}' bukan database tes.");
        }
    }

    protected function buatUser(string $role, array $ubah = []): User
    {
        $roleModel = Role::firstOrCreate(['nama_role' => $role]);

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'status_akun' => 'Active',
            'status_persetujuan_hr' => $role === 'HR' ? 'Approved' : null,
        ], $ubah));
    }

    protected function buatPerusahaan(array $ubah = []): Company
    {
        return Company::create(array_merge([
            'nama_perusahaan' => 'PT Contoh',
            'industri' => 'Teknologi',
            'status_perusahaan' => 'Active',
        ], $ubah));
    }

    // Buat akun HR beserta hr_profiles; kembalikan [user, hr_profiles.id]
    protected function buatHr(array $ubah = []): array
    {
        $user = $this->buatUser('HR', $ubah);
        $hrId = DB::table('hr_profiles')->insertGetId([
            'user_id' => $user->id,
            'company_id' => $this->buatPerusahaan(['nama_perusahaan' => 'PT '.uniqid()])->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$user, $hrId];
    }

    // Buat akun mahasiswa beserta student_profiles; kembalikan [user, student_profiles.id]
    protected function buatMahasiswa(array $ubah = [], bool $tersedia = false): array
    {
        $user = $this->buatUser('Student', $ubah);
        $studentId = DB::table('student_profiles')->insertGetId([
            'user_id' => $user->id,
            'angkatan' => 2023,
            'is_available' => $tersedia,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$user, $studentId];
    }
}
