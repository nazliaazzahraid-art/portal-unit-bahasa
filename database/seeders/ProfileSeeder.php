<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            'hero_judul' => 'Sertifikasi Kemahiran & Pengembangan Bahasa Akademik',
            'hero_deskripsi' => 'Layanan tes TOEFL ITP®, IELTS, TOAFL, serta pelatihan bahasa terstruktur untuk mendukung studi lanjut, publikasi ilmiah, dan kesiapan karier global sivitas akademika.',
            'sambutan_nama' => 'Dr. Ratna Kusumawardhani, M.Hum.',
            'sambutan_jabatan' => 'Kepala UPT Bahasa Universitas Nusantara',
            'sambutan_pesan' => 'Penguasaan bahasa adalah jembatan utama menuju kolaborasi riset internasional dan daya saing lulusan. Kami berkomitmen menghadirkan layanan pengujian yang akurat serta pendampingan belajar yang inklusif bagi seluruh mahasiswa dan masyarakat.',
            'visi' => 'Menjadi pusat unggulan layanan sertifikasi dan pengembangan kompetensi bahasa berstandar internasional yang mendukung terwujudnya universitas riset bereputasi global pada tahun 2030.',
            'misi' => "Menyelenggarakan tes kemahiran bahasa yang kredibel, transparan, dan terakreditasi nasional maupun internasional.\nMengembangkan kurikulum pelatihan bahasa akademik dan profesi yang adaptif terhadap kebutuhan program studi.\nMenyediakan layanan penerjemahan dokumen akademik dan pendampingan publikasi ilmiah berbahasa asing.",
        ];

        foreach ($profiles as $key => $content) {
            Profile::updateOrCreate(['key' => $key], ['content' => $content]);
        }
    }
}
