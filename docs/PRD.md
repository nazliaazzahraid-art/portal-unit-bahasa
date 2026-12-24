# PRD: Portal Unit Bahasa

Project no. 27. Disusun oleh: Nazlia Azzahra (C030325132)

## 1. Tujuan
Portal resmi Unit Bahasa perguruan tinggi untuk menyampaikan informasi, terutama jadwal tes bahasa dan tarifnya. Admin dapat mengelola isinya sendiri.

## 2. Pengguna dan hak akses
| Peran | Akses |
|---|---|
| Pengunjung (tanpa login) | Melihat semua halaman publik |
| Admin (login) | Tambah, lihat, ubah, hapus semua konten |

## 3. Fitur publik
- Hero, sambutan kepala unit, visi-misi
- Berita dan pengumuman (daftar dan detail)
- Program studi dan fasilitas
- **Jadwal tes bahasa dan info tarif**: daftar jadwal, filter jenis tes, status pendaftaran (dibuka/ditutup)
- Footer: alamat, kontak, tautan

## 4. Fitur admin
- Login dan logout
- Dashboard ringkasan
- CRUD berita, pengumuman, program studi, fasilitas, halaman profil (sambutan, visi-misi)
- CRUD jadwal tes bahasa

## 5. Data
| Tabel | Kolom |
|---|---|
| users | id, name, email, password |
| posts | id, type (berita/pengumuman), title, slug, content, image, published_at |
| study_programs | id, name, degree, description |
| facilities | id, name, description, image |
| profiles | id, key, content |
| **language_tests** | id, name, type (TOEFL Prediction, TOEIC, dll.), test_date, start_time, location, fee, quota, registration_deadline, status, description |

## 6. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js
- MySQL (lokal), PostgreSQL Supabase dan Vercel (online)
- Tampilan rapi pada lebar 360 px dan 1366 px
- File .env, API key, dan password tidak diunggah ke GitHub

## 7. Kriteria selesai
- [ ] Semua halaman publik tampil dan responsif
- [ ] Pengunjung dapat melihat dan memfilter jadwal tes beserta tarifnya
- [ ] Admin dapat login dan CRUD semua konten, termasuk jadwal tes
- [ ] Halaman admin tidak bisa dibuka tanpa login
- [ ] Input divalidasi (tarif dan kuota tidak boleh negatif)
- [ ] Versi online dapat diakses
