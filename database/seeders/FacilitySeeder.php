<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Ruang Tes CBT Standar ETS',
                'description' => '40 unit komputer terisolasi dengan perangkat audio kedap suara dan pengawasan kamera.',
                'icon' => 'computer',
            ],
            [
                'name' => 'Lab Bahasa Multimedia',
                'description' => 'Dilengkapi konsol audio interaktif untuk latihan menyimak, pelafalan, dan diskusi kelompok.',
                'icon' => 'headphones',
            ],
            [
                'name' => 'Pojok Baca & Konsultasi Mandiri',
                'description' => 'Koleksi buku persiapan tes, jurnal akademik, serta jadwal konsultasi penulisan esai.',
                'icon' => 'auto_stories',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
