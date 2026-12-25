<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Penyesuaian Jam Layanan Pengambilan Sertifikat Libur Akhir Tahun',
                'slug' => 'penyesuaian-jam-layanan-pengambilan-sertifikat-libur-akhir-tahun',
                'published_at' => '2026-12-22 09:00:00',
                'content' => "Sehubungan dengan libur akhir tahun akademik, layanan loket pengambilan sertifikat TOEFL ITP® dan TOAFL tutup sementara pada 30 Desember 2026 hingga 2 Januari 2027.\n\nLayanan akan kembali beroperasi normal pada hari Senin, 4 Januari 2027 pukul 08.00 – 16.00 WIB di Gedung Rektorat Sayap Timur Lt. 3.",
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Pembukaan Kelas Intensif Persiapan IELTS Semester Genap 2026/2027',
                'slug' => 'pembukaan-kelas-intensif-persiapan-ielts-semester-genap-2026-2027',
                'published_at' => '2026-12-20 10:00:00',
                'content' => "Program pelatihan 8 minggu dengan simulasi tes mingguan dan umpan balik penulisan akademik kini dibuka bagi mahasiswa tingkat akhir dan dosen.\n\nKelas intensif dibimbing oleh penguji bersertifikat dan dilaksanakan di Lab Bahasa Multimedia Lt. 3 dengan kapasitas terbatas agar setiap peserta memperoleh pendampingan yang memadai.",
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Pembukaan Lokakarya Penulisan Abstrak Jurnal Internasional Q1/Q2',
                'slug' => 'pembukaan-lokakarya-penulisan-abstrak-jurnal-internasional-q1-q2',
                'published_at' => '2026-12-20 08:30:00',
                'content' => "UPT Bahasa Universitas Nusantara menyelenggarakan lokakarya penulisan abstrak dan penyuntingan naskah ilmiah berbahasa Inggris bagi mahasiswa pascasarjana dan dosen peneliti. Kegiatan ini bertujuan meningkatkan mutu publikasi sivitas akademika pada jurnal internasional bereputasi.\n\nSesi pendampingan mencakup struktur retorika abstrak, ketepatan tata bahasa akademik, serta klinik konsultasi naskah secara langsung bersama tim editor bahasa tersertifikasi di Gedung Rektorat Lt. 3.",
            ],
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Batas Akhir Unggah Skor TOEFL untuk Periode Wisuda Februari 2027',
                'slug' => 'batas-akhir-unggah-skor-toefl-untuk-periode-wisuda-februari-2027',
                'published_at' => '2026-12-15 09:00:00',
                'content' => "Calon wisudawan periode Februari 2027 wajib mengunggah sertifikat kemahiran bahasa Inggris yang masih berlaku paling lambat 25 Januari 2027 melalui portal akademik.\n\nPeserta yang belum memiliki sertifikat dapat memantau ketersediaan sesi terdekat pada halaman Jadwal Tes Bahasa.",
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Kerja Sama Uji Kemahiran UKBI bersama Badan Pengembangan Bahasa',
                'slug' => 'kerja-sama-uji-kemahiran-ukbi-bersama-badan-pengembangan-bahasa',
                'published_at' => '2026-12-12 11:00:00',
                'content' => "Universitas Nusantara resmi memperpanjang nota kesepahaman penyelenggaraan Uji Kemahiran Berbahasa Indonesia (UKBI) Adaptif Merdeka di lingkungan kampus.\n\nFasilitas ruang CBT di Gedung Rektorat Lt. 3 telah terverifikasi siap melayani hingga 40 peserta dalam satu sesi ujian.",
            ],
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Pengambilan Sertifikat TOEFL ITP® Sesi 11 Desember Telah Tersedia',
                'slug' => 'pengambilan-sertifikat-toefl-itp-sesi-11-desember-telah-tersedia',
                'published_at' => '2026-12-08 13:00:00',
                'content' => "Sertifikat hasil TOEFL ITP® Institutional Sesi 11 Desember 2026 dapat diambil di loket UPT Bahasa Gedung Rektorat Sayap Timur Lt. 3 pada jam kerja.\n\nPeserta diharapkan membawa kartu identitas resmi dan bukti penerimaan peserta ujian.",
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Pelatihan Bahasa Akademik untuk Mahasiswa Program Magister',
                'slug' => 'pelatihan-bahasa-akademik-untuk-mahasiswa-program-magister',
                'published_at' => '2026-12-04 09:30:00',
                'content' => "UPT Bahasa meluncurkan modul pelatihan membaca dan menulis jurnal bagi mahasiswa program magister lintas fakultas.\n\nPelatihan mencakup teknik ringkasan literatur, parafrasa akademik, dan penyusunan proposal penelitian berbahasa Inggris.",
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
