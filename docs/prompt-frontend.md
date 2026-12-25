Baca AGENTS.md dan docs/PRD.md.
Ikuti desain di folder design/ (file HTML besar karena berisi gambar base64, jangan baca blok base64-nya).

Kerjakan tahap 1 saja:
1. Layout Blade bersama (navbar dengan menu hamburger Alpine.js, footer) memakai Tailwind lewat Vite.
2. Migration, model, dan seeder untuk language_tests.
3. Halaman Jadwal Tes Bahasa sesuai desain jadwal-tes-desktop dan jadwal-tes-mobile, dengan filter jenis tes dan status.

Jangan buat fitur pendaftaran atau booking. Rapi di 360 px dan 1366 px.
Simpan juga prompt ini ke docs/prompt-frontend.md.
Setelah selesai, jelaskan file yang dibuat.

---

Lanjutkan tahap 2 sesuai AGENTS.md, docs/PRD.md, dan folder design/. Jangan baca .env maupun blok base64.
1. Beranda (/) menggantikan halaman welcome: hero, sambutan, visi-misi, jadwal tes terdekat dari database, berita, pengumuman, program studi, fasilitas.
2. Daftar dan detail berita/pengumuman.
3. Halaman Program dan Fasilitas.
4. Migration, model, seeder untuk posts, study_programs, facilities, profiles.
Semua tautan navbar dan footer harus berfungsi. Ganti tombol "Daftar Tes" menjadi "Lihat Detail". Tidak ada pendaftaran online.
Tambahkan prompt ini ke docs/prompt-frontend.md.

---

Lanjutkan tahap 3 sesuai AGENTS.md, docs/PRD.md, dan folder design/. Jangan baca .env maupun blok base64.
1. Login/logout admin dengan middleware auth, migrasi/validasi input, dan redirect ke dashboard.
2. Dashboard admin sesuai desain dashboard-admin-desktop dan dashboard-admin-mobile.
3. CRUD jadwal tes, berita & pengumuman, program studi, fasilitas, dan konten profil dengan validasi serta konfirmasi hapus. Dahulukan jadwal tes.
4. Seeder akun admin mengambil ADMIN_EMAIL dan ADMIN_PASSWORD lewat config; tambahkan kedua variabel (kosong) ke .env.example. Jangan menulis password atau API key di kode.
Tambahkan prompt ini ke docs/prompt-frontend.md. Jelaskan juga cara membuat akun admin.