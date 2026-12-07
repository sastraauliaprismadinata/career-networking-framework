<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'nama_perusahaan' => 'PT Demo Solusi Digital',
                'lokasi_kota' => 'Surabaya',
                'deskripsi' => 'Perusahaan simulasi yang bergerak dalam pengembangan aplikasi web dan sistem informasi.',
                'industri' => 'Information Technology',
                'website' => null,
                'alamat' => null,
                'logo' => null,
                'status_perusahaan' => 'Active',
            ],
            [
                'nama_perusahaan' => 'PT Demo Analitika Data',
                'lokasi_kota' => 'Jakarta',
                'deskripsi' => 'Perusahaan simulasi yang berfokus pada analisis data dan kecerdasan buatan.',
                'industri' => 'Data Analytics',
                'website' => null,
                'alamat' => null,
                'logo' => null,
                'status_perusahaan' => 'Active',
            ],
            [
                'nama_perusahaan' => 'PT Demo Kreasi Teknologi',
                'lokasi_kota' => 'Malang',
                'deskripsi' => 'Perusahaan simulasi yang mengembangkan produk digital dan solusi desain antarmuka.',
                'industri' => 'Software Development',
                'website' => null,
                'alamat' => null,
                'logo' => null,
                'status_perusahaan' => 'Active',
            ],
        ];

        foreach ($companies as $company) {
            $exists = DB::table('companies')
                ->where('nama_perusahaan', $company['nama_perusahaan'])
                ->exists();

            if (!$exists) {
                DB::table('companies')->insert(
                    array_merge($company, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        }
    }
}
