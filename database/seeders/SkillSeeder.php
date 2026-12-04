<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['nama_skill' => 'PHP', 'kategori_teknis' => 'Programming'],
            ['nama_skill' => 'Python', 'kategori_teknis' => 'Programming'],
            ['nama_skill' => 'Java', 'kategori_teknis' => 'Programming'],
            ['nama_skill' => 'JavaScript', 'kategori_teknis' => 'Programming'],
            ['nama_skill' => 'HTML', 'kategori_teknis' => 'Web Development'],
            ['nama_skill' => 'CSS', 'kategori_teknis' => 'Web Development'],
            ['nama_skill' => 'Laravel', 'kategori_teknis' => 'Web Development'],
            ['nama_skill' => 'React', 'kategori_teknis' => 'Web Development'],
            ['nama_skill' => 'MySQL', 'kategori_teknis' => 'Database'],
            ['nama_skill' => 'PostgreSQL', 'kategori_teknis' => 'Database'],
            ['nama_skill' => 'Figma', 'kategori_teknis' => 'UI/UX Design'],
            ['nama_skill' => 'UI Design', 'kategori_teknis' => 'UI/UX Design'],
            ['nama_skill' => 'UX Research', 'kategori_teknis' => 'UI/UX Design'],
            ['nama_skill' => 'Machine Learning', 'kategori_teknis' => 'Artificial Intelligence'],
            ['nama_skill' => 'Data Analysis', 'kategori_teknis' => 'Data Science'],
        ];

        foreach ($skills as $skill) {
            $exists = DB::table('skills')
                ->where('nama_skill', $skill['nama_skill'])
                ->exists();

            if (!$exists) {
                DB::table('skills')->insert([
                    'nama_skill' => $skill['nama_skill'],
                    'kategori_teknis' => $skill['kategori_teknis'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
