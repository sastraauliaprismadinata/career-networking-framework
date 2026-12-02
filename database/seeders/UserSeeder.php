<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where(
            'nama_role',
            'Admin'
        )->firstOrFail();

        User::firstOrCreate(
            ['email' => 'admin.demo@example.test'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('DemoAdmin123!'),
                'role_id' => $adminRole->id,
                'status_akun' => 'Active',
                'status_persetujuan_hr' => null,
            ]
        );
    }
}
