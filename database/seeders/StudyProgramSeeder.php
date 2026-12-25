<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'English for Academic Purposes',
                'degree' => 'Program Universitas',
                'description' => 'Mata kuliah wajib universitas untuk keterampilan membaca, menulis, dan presentasi ilmiah.',
                'icon' => 'school',
            ],
            [
                'name' => 'Persiapan TOEFL & IELTS',
                'degree' => 'Pelatihan Sertifikasi',
                'description' => 'Kelas intensif strategi pengerjaan soal dan simulasi skor berkala.',
                'icon' => 'menu_book',
            ],
            [
                'name' => 'Program BIPA',
                'degree' => 'Bahasa Indonesia Penutur Asing',
                'description' => 'Bahasa Indonesia bagi Penutur Asing untuk mahasiswa pertukaran dan peneliti tamu.',
                'icon' => 'public',
            ],
            [
                'name' => 'Bahasa Asing Pilihan',
                'degree' => 'Kursus Tingkat Dasar – Menengah',
                'description' => 'Kursus Bahasa Arab (TOAFL), Jepang (JLPT), Mandarin, dan Jerman tingkat dasar hingga menengah.',
                'icon' => 'language',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['name' => $program['name']], $program);
        }
    }
}
