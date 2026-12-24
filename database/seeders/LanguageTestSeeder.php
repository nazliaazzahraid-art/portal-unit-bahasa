<?php

namespace Database\Seeders;

use App\Models\LanguageTest;
use Illuminate\Database\Seeder;

class LanguageTestSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'name' => 'TOEFL ITP® Institutional Sesi 014',
                'type' => 'TOEFL ITP',
                'test_date' => '2027-01-14',
                'start_time' => '08.00',
                'end_time' => '11.30',
                'location' => 'Lab Bahasa Multimedia Lt. 3',
                'fee' => 550000,
                'quota' => 40,
                'registered_count' => 12,
                'registration_deadline' => '2027-01-11',
                'status' => LanguageTest::STATUS_OPEN,
                'description' => 'Tes kemahiran bahasa Inggris tingkat institusional untuk mahasiswa dan umum.',
            ],
            [
                'name' => 'IELTS Academic (CBT) Sesi 008',
                'type' => 'IELTS',
                'test_date' => '2027-01-21',
                'start_time' => '09.00',
                'end_time' => '13.00',
                'location' => 'Ruang CBT Gedung Rektorat',
                'fee' => 3150000,
                'quota' => 24,
                'registered_count' => 6,
                'registration_deadline' => '2027-01-16',
                'status' => LanguageTest::STATUS_OPEN,
                'description' => 'Tes IELTS Academic berbasis komputer untuk persyaratan studi lanjut.',
            ],
            [
                'name' => 'TOAFL Kemahiran Arab Sesi 003',
                'type' => 'TOAFL',
                'test_date' => '2027-01-09',
                'start_time' => '08.30',
                'end_time' => '11.00',
                'location' => 'Lab Bahasa Ruang 202',
                'fee' => 150000,
                'quota' => 35,
                'registered_count' => 35,
                'registration_deadline' => '2027-01-05',
                'status' => LanguageTest::STATUS_CLOSED,
                'description' => 'Tes of Arabic as a Foreign Language untuk kemahiran bahasa Arab.',
            ],
            [
                'name' => 'Uji Kemahiran Berbahasa Indonesia',
                'type' => 'UKBI',
                'test_date' => '2027-01-28',
                'start_time' => '13.00',
                'end_time' => '15.30',
                'location' => 'Lab Bahasa Multimedia Lt. 3',
                'fee' => 300000,
                'quota' => 40,
                'registered_count' => 22,
                'registration_deadline' => '2027-01-24',
                'status' => LanguageTest::STATUS_OPEN,
                'description' => 'Uji kemahiran berbahasa Indonesia bagi penutur asing dan mahasiswa.',
            ],
            [
                'name' => 'TOEFL ITP® Institutional Sesi 015',
                'type' => 'TOEFL ITP',
                'test_date' => '2027-02-04',
                'start_time' => '08.00',
                'end_time' => '11.30',
                'location' => 'Lab Bahasa Multimedia Lt. 3',
                'fee' => 550000,
                'quota' => 40,
                'registered_count' => 31,
                'registration_deadline' => '2027-02-01',
                'status' => LanguageTest::STATUS_OPEN,
                'description' => 'Tes kemahiran bahasa Inggris tingkat institusional untuk mahasiswa dan umum.',
            ],
            [
                'name' => 'TOAFL Kemahiran Arab Sesi 004',
                'type' => 'TOAFL',
                'test_date' => '2027-02-11',
                'start_time' => '08.30',
                'end_time' => '11.00',
                'location' => 'Lab Bahasa Ruang 202',
                'fee' => 150000,
                'quota' => 35,
                'registered_count' => 18,
                'registration_deadline' => '2027-02-07',
                'status' => LanguageTest::STATUS_OPEN,
                'description' => 'Tes of Arabic as a Foreign Language untuk kemahiran bahasa Arab.',
            ],
        ];

        foreach ($schedules as $schedule) {
            LanguageTest::updateOrCreate(['name' => $schedule['name']], $schedule);
        }
    }
}
