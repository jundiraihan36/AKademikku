# AkademikKu — Sistem Manajemen Data Mata Kuliah

Aplikasi web PHP Native + OOP + PDO + MySQL dengan pola MVC sederhana.

## Cara menjalankan
1. Install dan jalankan Apache serta MySQL melalui XAMPP.
2. Salin folder `projek-mata-kuliah` ke `C:/xampp/htdocs/`.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql` (file ini membuat database `db_akademik` dan struktur tabel tanpa menambahkan data contoh).
5. Pastikan pengaturan di `config/Database.php` sesuai konfigurasi MySQL lokal. Default XAMPP: user `root`, password kosong.
6. Buka `http://localhost/projek-mata-kuliah/`.

## Fitur
- Dashboard responsif dengan ringkasan statistik, grafik semester dan status, serta daftar entri terbaru yang diambil dari database.
- Sidebar dengan tautan Dashboard, Data Mata Kuliah, Tambah Mata Kuliah, dan filter Mata Kuliah Aktif; sidebar dapat diciutkan pada layar lebar.
- CRUD mata kuliah dengan detail per item, dropdown Program Studi, dan radio button Status.
- Pencarian kode/nama, filter program studi/semester/status, pengurutan, dan pagination.
- Ekspor CSV sesuai filter aktif; file memakai UTF-8 BOM agar terbaca baik di Microsoft Excel.
- Validasi server dan browser, notifikasi sukses/gagal, serta peringatan jika meninggalkan formulir yang berubah.
- PDO Prepared Statements, `htmlspecialchars()` untuk output dinamis, token CSRF, dan penghapusan via POST.

## Struktur utama
- `config/Database.php`: koneksi PDO.
- `models/MataKuliah.php`: query CRUD, statistik, pencarian, filter, pengurutan, dan pagination.
- `controllers/MataKuliahController.php`: alur aplikasi, validasi, detail, dan ekspor CSV.
- `views/`: dashboard, tambah, edit, detail, halaman kesalahan, dan partial tampilan.
- `index.php`: front controller/router.
- `assets/style.css` dan `assets/app.js`: tampilan responsif dan interaksi formulir.
- `database.sql`: database dan struktur tabel.

## Menggunakan fitur
- Gunakan kolom pencarian dan filter di dashboard, lalu pilih **Filter**. **Reset** menghapus semua filter.
- Klik judul kolom Kode, Nama Mata Kuliah, atau Semester untuk mengubah urutan.
- Gunakan **Export CSV** untuk mengunduh semua hasil sesuai filter (tidak terbatas pada halaman tabel yang sedang dibuka).
- Ikon mata membuka detail; ikon pensil mengedit; ikon tempat sampah menghapus setelah konfirmasi.

Catatan: aplikasi berjalan di browser melalui localhost, bukan APK Android. Jalankan Apache dan MySQL melalui XAMPP sebelum membuka aplikasi.
