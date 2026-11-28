# pertemuan-11
1. Memindahkan artefak pertemuan - 10 ke pertemuan - 11 sebagai baseline
2. Menyiapkan direktori dan lingkungan pengembangan pertemuan - 11
3. Memeriksa kesiapan basis data dan tabel kontak P11
4. Menambahkan konfigurasi koneksi database pada koneksi.php
5. Mencoba menentukan parameter koneksi basis data P11
6. Memeriksa hasil pemanggilan fungsi koneksi dan menangani kondisi kegagalan menggunakan percabangan
if .
7. **Berkas:** `koneksi.php`
   **Status Koneksi:** Berhasil (halaman tampil kosong tanpa pesan error saat diakses melalui browser).
   **Keterangan:** Parameter `$host`, `$user`, `$password`, dan `$database` (`db_pwd_nim`) sesuai dengan konfigurasi MySQL lokal, serta urutan `mysqli_report(MYSQLI_REPORT_OFF)` dan `mysqli_connect()` telah diverifikasi.
8. **Berkas Pengujian:** `uji_koneksi.php` (berkas sementara)
   **Hasil Aktual:** Peramban menampilkan pesan `"Koneksi ke basis data berhasil."` tanpa error.
   **Status Akhir:** Berkas sementara `uji_koneksi.php` telah dihapus setelah pengujian selesai.
9. Memastikan parameter $database telah dikembalikan ke nama basis data yang benar. Akses kembali koneksi.php untuk memeriksa bahwa pesan kegagalan tidak lagi muncul. Catat hasil pengujian kegagalan dan pemulihan koneksi pada pertemuan - 11 \ README.md.
10. Mencatat proses pembuatan berkas koneksi, parameter yang
digunakan, implementasi MySQLi, serta hasil pengujian keberhasilan dan kegagalan koneksi.
## Tahap E.1 - Persiapan Pemuatan Berkas Koneksi
- Berkas `koneksi.php` telah dipastikan berada pada direktori yang sama dengan `index.php` (`pertemuan-11/`).
- Sintaks `require_once("koneksi.php");` siap digunakan untuk memuat koneksi tanpa pemuatan ganda.