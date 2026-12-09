<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Organisasi',
                'deskripsi' => 'Pengalaman mengikuti atau mengelola organisasi mahasiswa maupun komunitas.',
            ],
            [
                'nama_kategori' => 'Magang',
                'deskripsi' => 'Pengalaman kerja praktik atau internship di perusahaan maupun instansi.',
            ],
            [
                'nama_kategori' => 'Proyek',
                'deskripsi' => 'Pengalaman mengembangkan proyek individu maupun kelompok di bidang teknologi.',
            ],
            [
                'nama_kategori' => 'Kompetisi',
                'deskripsi' => 'Pengalaman mengikuti perlombaan atau kompetisi akademik dan nonakademik.',
            ],
        ];

        foreach ($categories as $category) {
            $exists = DB::table('experience_categories')
                ->where('nama_kategori', $category['nama_kategori'])
                ->exists();

            if (!$exists) {
                DB::table('experience_categories')->insert([
                    'nama_kategori' => $category['nama_kategori'],
                    'deskripsi' => $category['deskripsi'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
