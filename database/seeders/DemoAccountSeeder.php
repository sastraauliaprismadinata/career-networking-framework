<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {

            // Mengambil role yang sudah dibuat RoleSeeder
            $studentRole = Role::where('nama_role', 'Student')
                ->firstOrFail();

            $hrRole = Role::where('nama_role', 'HR')
                ->firstOrFail();

            // Mengambil perusahaan dari CompanySeeder
            $companyId = DB::table('companies')
                ->where('nama_perusahaan', 'PT Demo Solusi Digital')
                ->value('id');

            if (!$companyId) {
                throw new \RuntimeException(
                    'Perusahaan demo belum tersedia.'
                );
            }

            // 1. Membuat akun Student
            $student = User::firstOrCreate(
                ['email' => 'student.demo@example.test'],
                [
                    'name' => 'Student Demo',
                    'password' => Hash::make('StudentDemo123!'),
                    'role_id' => $studentRole->id,
                    'status_akun' => 'Active',
                    'status_persetujuan_hr' => null,
                ]
            );

            // Membuat profil Student jika belum ada
            if (!DB::table('student_profiles')
                ->where('user_id', $student->id)
                ->exists()) {

                DB::table('student_profiles')->insert([
                    'user_id' => $student->id,
                    'angkatan' => 2024,
                    'bio' => 'Mahasiswa IT yang tertarik pada pengembangan web.',
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 2. Membuat akun HR
            $hr = User::firstOrCreate(
                ['email' => 'hr.demo@example.test'],
                [
                    'name' => 'HR Demo',
                    'password' => Hash::make('HrDemo123!'),
                    'role_id' => $hrRole->id,
                    'status_akun' => 'Active',
                    'status_persetujuan_hr' => 'Approved',
                ]
            );

            // Membuat profil HR jika belum ada
            if (!DB::table('hr_profiles')
                ->where('user_id', $hr->id)
                ->exists()) {

                DB::table('hr_profiles')->insert([
                    'user_id' => $hr->id,
                    'company_id' => $companyId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
