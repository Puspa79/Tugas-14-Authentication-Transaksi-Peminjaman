# Pertemuan 13 - Auto-Generate Code, Advanced Search & Excel Export

**Nama:** Puspa Dwi Setyorini  
**NIM:** 60324003  
**Prodi:** Informatika  
**Semester:** 4  
**Mata Kuliah:** Pemrograman Web II  
**Repository:** [Link GitHub](https://github.com/Puspa79/Tugas-Pertemuan-13-CRUD-Anggota-Dengan-Laravel.git)

## Perintah & Fitur Baru yang Dijalankan:
* `Route::get('anggota/search', [AnggotaController::class, 'search'])`
* `Route::get('anggota/export', [AnggotaController::class, 'export'])`
* `composer require maatwebsite/excel --ignore-platform-reqs`
* `php artisan make:export AnggotaExport --model=Anggota`

---

## TUGAS 1 - Auto-Generate Kode Anggota (30%)
### 1. Deskripsi Fitur
Implementasi standarisasi pengkodean internal sistem perpustakaan melalui fungsi pembuatan kode anggota secara otomatis (*Auto-Generate*). Sistem secara cerdas menyusun kode unik baru setiap kali form pendaftaran dibuka dengan format baku: `AGT-[TAHUN_BERJALAN]-[NOMOR_URUT_PAD]` (Contoh: `AGT-2026-001`). Atribut input pada sisi antarmuka dikunci menggunakan properti `readonly` untuk menjaga integritas data agar tidak dapat dimanipulasi secara manual oleh pengguna.

### 2. Hasil Implementasi Kode Otomatis
Tampilan komponen form tambah/edit anggota di mana kolom **Kode Anggota** langsung terisi nilai default hasil kalkulasi database dan dikunci dari modifikasi manual.
![Tampilan Auto-Generate Kode Anggota](screenshoot/kode_anggota.png)

---

## TUGAS 2 - Export Anggota ke Excel via Maatwebsite (40%)
### 1. Deskripsi Fitur
Penyediaan fungsi ekspor data laporan eksternal berformat spreadsheet `.xlsx` menggunakan library industri standar **Laravel Excel (Maatwebsite)**. Integrasi dilakukan secara penuh mulai dari penataan baris data melalui metode query collection yang spesifik, hingga pembuatan baris judul (*Heading*) kolom baris pertama yang presisi agar data konsumsi admin siap pakai di Microsoft Excel atau Google Sheets.

### 2. Hasil Implementasi Fitur Export Excel
* **Penempatan Tombol Aksi:** Tombol utilitas **Export Excel** bernuansa hijau khas spreadsheet ditempatkan secara simetris di atas tabel data, berdampingan dengan tombol Tambah Anggota.
![Tombol Export Excel](screenshoot/tombol_export.png)

* **Hasil Berkas Laporan Excel:** Struktur baris dan kolom dokumen `.xlsx` yang sukses diunduh browser, menyajikan visualisasi data yang rapi dan terstruktur sesuai properti data anggota.
![Isi Spreadsheet Excel](screenshoot/isi_excel.png)

---

## TUGAS 3 - Advanced Search & Filter (30%)
### 1. Deskripsi Fitur
Pengembangan modul filter multi-parameter tingkat lanjut (*Advanced Search*) untuk mempermudah admin menyaring basis data anggota yang besar. Pencarian bersifat fleksibel karena menggabungkan metode pencarian teks bebas (*fuzzy matching* `LIKE` pada Nama, Email, dan Telepon) dengan parameter opsi berbasis pilihan (*Drop-down select* untuk Jenis Kelamin, Status Keaktifan, serta Jenis Pekerjaan). Query builder dirancang secara kondisional sehingga kartu statistik total data di atas tabel ikut memotong angkanya secara real-time mengikuti hasil pencarian.

### 2. Hasil Implementasi Fitur Pencarian Tingkat Lanjut
Form pencarian multi-input terintegrasi di atas tabel yang menyaring data secara presisi serta otomatis memperbarui ringkasan data pada kartu statistik di atasnya.
![Hasil Filter Pencarian](screenshoot/hasil_search.png)