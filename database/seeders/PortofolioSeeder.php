<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortofolioSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user mahasiswa (nama_role = 'student', tidak peduli huruf besar/kecil)
        $studentIds = DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->whereRaw('LOWER(roles.nama_role) = ?', ['student'])
            ->pluck('users.id')
            ->take(3)
            ->values();

        $skillIds     = DB::table('skills')->pluck('id');
        $categoryIds  = DB::table('experience_categories')->pluck('id', 'nama_kategori');

        if ($studentIds->isEmpty() || $skillIds->isEmpty() || $categoryIds->isEmpty()) {
            $this->command?->warn(
                'PortfolioSeeder dilewati: users (student), skills, atau experience_categories masih kosong. '
                . 'Jalankan seeder tersebut dulu.'
            );
            return;
        }

        $portfolios = [
            [
                'kategori'  => 'Proyek',
                'judul'     => 'Aplikasi Manajemen Inventaris',
                'deskripsi' => 'Aplikasi web untuk mencatat stok barang dengan Laravel dan PostgreSQL.',
                'tahun'     => 2025,
                'lampiran'  => [
                    ['tipe' => 'link', 'nama' => 'Repository GitHub', 'url' => 'https://github.com/contoh/inventaris'],
                    ['tipe' => 'link', 'nama' => 'Demo Aplikasi',     'url' => 'https://inventaris.contoh.com'],
                ],
            ],
            [
                'kategori'  => 'Magang',
                'judul'     => 'Magang Backend Developer',
                'deskripsi' => 'Membangun REST API dan optimasi query selama 3 bulan.',
                'tahun'     => 2025,
                'lampiran'  => [
                    ['tipe' => 'file', 'nama' => 'Sertifikat Magang.pdf', 'path' => 'portfolio/sertifikat-magang.pdf'],
                ],
            ],
            [
                'kategori'  => 'Kompetisi',
                'judul'     => 'Juara 2 Hackathon Kampus',
                'deskripsi' => 'Mengembangkan prototipe aplikasi kesehatan dalam 48 jam.',
                'tahun'     => 2024,
                'lampiran'  => [
                    ['tipe' => 'file', 'nama' => 'Foto Penghargaan.jpg', 'path' => 'portfolio/penghargaan.jpg'],
                    ['tipe' => 'link', 'nama' => 'Slide Presentasi',     'url' => 'https://contoh.com/slide'],
                ],
            ],
            [
                'kategori'  => 'Organisasi',
                'judul'     => 'Staf Divisi Teknologi Himpunan',
                'deskripsi' => 'Mengelola website dan sistem informasi himpunan mahasiswa.',
                'tahun'     => 2024,
                'lampiran'  => [],
            ],
        ];

        foreach ($portfolios as $i => $data) {
            $categoryId = $categoryIds[$data['kategori']] ?? null;
            if (! $categoryId) {
                continue;
            }

            // Bagi rata ke mahasiswa yang ada
            $userId = $studentIds[$i % $studentIds->count()];

            $portfolio = DB::table('portfolios')
                ->where('user_id', $userId)
                ->where('judul', $data['judul'])
                ->first();

            if (! $portfolio) {
                $portfolioId = DB::table('portfolios')->insertGetId([
                    'user_id'                => $userId,
                    'experience_category_id' => $categoryId,
                    'judul'                  => $data['judul'],
                    'deskripsi'              => $data['deskripsi'],
                    'tahun'                  => $data['tahun'],
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);

                // Skill: ambil 2-3 skill acak yang sudah ada
                foreach ($skillIds->shuffle()->take(3) as $skillId) {
                    DB::table('portfolio_skill')->insertOrIgnore([
                        'portfolio_id' => $portfolioId,
                        'skill_id'     => $skillId,
                        'created_at'   => now(),
                    ]);
                }

                // Lampiran
                foreach ($data['lampiran'] as $att) {
                    DB::table('portfolio_attachments')->insert([
                        'portfolio_id'  => $portfolioId,
                        'tipe_lampiran' => $att['tipe'],
                        'nama_file'     => $att['nama'],
                        'path_file'     => $att['tipe'] === 'file' ? $att['path'] : null,
                        'url'           => $att['tipe'] === 'link' ? $att['url'] : null,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }
        }
    }
}
