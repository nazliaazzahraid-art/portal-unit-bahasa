# PRD: Portal Unit Bahasa

Project no. 27. Disusun oleh: Nazlia Azzahra (C030325132)

## 1. Tujuan
Portal resmi Unit Bahasa perguruan tinggi untuk menyampaikan informasi, terutama jadwal tes bahasa dan tarifnya. Admin dapat mengelola isinya sendiri tanpa mengubah kode.

## 2. Pengguna dan hak akses

| Fitur | Pengunjung (tanpa login) | Admin (login) |
|---|---|---|
| Melihat halaman publik | Ya | Ya |
| Dashboard ringkasan | Tidak | Ya |
| Jadwal tes, berita/pengumuman, program studi, fasilitas | Lihat saja | Tambah, lihat, ubah, hapus |
| Profil (hero, sambutan, visi-misi) | Lihat saja | Lihat, ubah |

Seluruh alamat `/admin` dilindungi autentikasi.

## 3. Fitur publik

| Halaman | Alamat | Isi |
|---|---|---|
| Beranda | `/` | Hero, sambutan kepala unit, visi-misi, jadwal terdekat, berita, pengumuman, program studi, fasilitas, footer |
| Jadwal tes (modul khusus) | `/jadwal-tes` | Jadwal, lokasi, tarif, kuota, batas pendaftaran, filter jenis tes dan status (Dibuka/Ditutup) |
| Berita dan pengumuman | `/berita`, `/berita/{slug}` | Daftar dan detail |
| Program studi | `/program` | Daftar program bahasa |
| Fasilitas | `/fasilitas` | Daftar fasilitas laboratorium |
| Login admin | `/login` | Form email dan kata sandi |

## 4. Fitur admin

| Menu | Alamat | Aksi |
|---|---|---|
| Dashboard | `/admin` | Total sesi, sesi dibuka, sisa kuota, jumlah berita, jadwal terdekat |
| Kelola jadwal tes | `/admin/jadwal-tes` | CRUD |
| Berita dan pengumuman | `/admin/berita` | CRUD |
| Program studi | `/admin/program-studi` | CRUD |
| Fasilitas | `/admin/fasilitas` | CRUD |
| Profil | `/admin/profil` | Ubah |

Admin keluar melalui tombol logout.

## 5. Data

| Tabel | Kolom |
|---|---|
| users | id, name, email, password |
| language_tests | id, name, type, test_date, start_time, end_time, location, fee, quota, registered_count, registration_deadline, status, description |
| posts | id, type, title, slug (unik), content, image, published_at |
| study_programs | id, name, degree, description, icon |
| facilities | id, name, description, image, icon |
| profiles | id, key (unik), content |

Semua tabel konten memiliki `created_at` dan `updated_at`. Jenis tes: TOEFL ITP, IELTS, TOAFL, UKBI.

## 6. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js
- PHP 8.4
- MySQL (lokal); PostgreSQL Supabase dan Vercel (online)
- Tampilan rapi pada lebar 360 px dan 1366 px
- Berkas `.env`, API key, dan password tidak diunggah ke GitHub

## 7. Kriteria selesai
- [ ] Semua halaman publik tampil dan rapi pada 360 px dan 1366 px
- [ ] Pengunjung dapat melihat dan memfilter jadwal tes beserta tarifnya
- [ ] Admin dapat login dan logout
- [ ] Admin dapat CRUD jadwal tes, berita, program studi, dan fasilitas, serta mengubah profil
- [ ] Perubahan admin langsung tampil di halaman publik
- [ ] Halaman admin tidak dapat dibuka tanpa login
- [ ] Input divalidasi (kolom wajib terisi, tarif dan kuota tidak negatif)
- [ ] Versi online dapat diakses tanpa login untuk halaman publik
