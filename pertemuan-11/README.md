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
   **Keterangan:** Parameter `$host`, `$user`, `$password`, dan `$database` (`db_pwd_2611500025`) disesuaikan dengan konfigurasi MySQL lokal, serta urutan `mysqli_report(MYSQLI_REPORT_OFF)` dan `mysqli_connect()` telah diverifikasi.
8. **Berkas Pengujian:** `uji_koneksi.php` (berkas sementara)
   **Hasil Aktual:** Peramban menampilkan pesan `"Koneksi ke basis data berhasil."` tanpa error.
   **Status Akhir:** Berkas sementara `uji_koneksi.php` telah dihapus setelah pengujian selesai.
9. Memastikan parameter $database telah dikembalikan ke nama basis data yang benar. Akses kembali koneksi.php untuk memeriksa bahwa pesan kegagalan tidak lagi muncul. Catat hasil pengujian kegagalan dan pemulihan koneksi pada pertemuan - 11 \ README.md.
10. Mencatat proses pembuatan berkas koneksi, parameter yang
digunakan, implementasi MySQLi, serta hasil pengujian keberhasilan dan kegagalan koneksi.
11. ## Tahap E.1 - Persiapan Pemuatan Berkas Koneksi
- Berkas `koneksi.php` telah dipastikan berada pada direktori yang sama dengan `index.php` (`pertemuan-11/`).
- Sintaks `require_once("koneksi.php");` siap digunakan untuk memuat koneksi tanpa pemuatan ganda.
12. ## Tahap E.2 - Integrasi Koneksi pada index.php
- Bagian awal `pertemuan-11/index.php` telah diperbarui dengan menambahkan `require_once("koneksi.php");` setelah pemanggilan `require_once("fungsi.php");`.
- `session_start();` dinonaktifkan dengan tanda komentar `#` sesuai instruksi P11, sementara kode lainnya dipertahankan sesuai baseline.
13. ## Tahap E.3 - Pemeriksaan Alur Ketersediaan Koneksi
- Alur eksekusi telah diverifikasi: `index.php` memuat `koneksi.php` di awal skrip sehingga variabel `$koneksi` tersedia untuk operasi basis data berikutnya.
- Penanganan kegagalan koneksi (`if (!$koneksi)`) tetap terpusat di dalam `koneksi.php` sehingga tidak terjadi duplikasi pengecekan pada `index.php`.
14. ## Tahap E.4 - Pengujian Integrasi PHP dengan MySQL
- **URL Pengujian:** `http://localhost/pwd/2627/ti1a/2611500025-PWD-TI1A-2627O/pertemuan-11/`
- **Hasil Aktual:** Halaman utama (`index.php`) berhasil ditampilkan dengan normal tanpa pesan `"Koneksi ke basis data gagal."`.
- **Galat & Perbaikan:** Tidak ditemukan galat selama pengujian integrasi.
15. ## Tahap E.5 - Ringkasan Hasil Integrasi P11
- **Alur Pemuatan:** `index.php` memanggil `fungsi.php` lalu `koneksi.php` menggunakan `require_once()`. Berkas `koneksi.php` menginisialisasi koneksi ke basis data `db_pwd_2611500025` ke dalam variabel `$koneksi` dan menghentikan eksekusi dengan pesan jika koneksi gagal.
- **Status Akhir:** Seluruh tahapan integrasi dan pengujian berjalan sukses, halaman utama dapat diakses, dan seluruh riwayat perubahan telah direkam ke repositori GitHub.
16. ## Tahap F.2 - Menentukan Kueri SELECT
- Kueri `$sql = "SELECT * FROM tbl_kontak_2611500025";` telah ditambahkan pada `index.php` setelah pemanggilan `koneksi.php`.
- Ketersediaan tabel `tbl_kontak_2611500025` di dalam basis data `db_pwd_2611500025` telah diverifikasi melalui phpMyAdmin.
17. ### F.2. Menentukan Kueri SELECT pada Tabel Kontak
- Menambahkan kueri `$sql = "SELECT * FROM tbl_kontak_2611500025";` pada berkas `index.php` untuk mengambil seluruh data kontak dari tabel `tbl_kontak_2611500025` pada basis data `db_pwd_2611500025`.
18. ### F.3. Menjalankan Kueri Menggunakan mysqli_query()
- Menjalankan kueri menggunakan fungsi `mysqli_query($koneksi, $sql)` dan menampung hasilnya pada variabel `$hasil`.
19. ### F.4. Memeriksa dan Menguji Keberhasilan Kueri SELECT
- Menambahkan pemeriksaan `if (!$hasil)` dengan `die("Kueri SELECT gagal dijalankan.");`.
- Hasil pengujian gagal (nama tabel diubah ke `tbl_tabel_tidak_tersedia`): pesan kesalahan tampil dan proses berhenti.
- Hasil pengujian berhasil (nama tabel dikembalikan ke `tbl_kontak_2611500025`): tidak ada pesan kesalahan.
20. ### F.5. Mengambil Hasil Kueri Menggunakan mysqli_fetch_assoc()
- Mengambil seluruh baris hasil kueri secara bertahap menggunakan perulangan `while` dan `mysqli_fetch_assoc($hasil)` ke dalam larik asosiatif `$dataKontak`.
21. ### F.6. Memeriksa Hasil Pengambilan Data
- Pengujian menggunakan `var_dump($dataKontak)` berhasil menampilkan data kontak sebanyak ... baris.
- Struktur larik memiliki indeks asosiatif sesuai kolom tabel (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`).
- Kode `var_dump()` telah dinonaktifkan kembali setelah pemeriksaan selesai.
22. ### G. Menampilkan Data Kontak dari Basis Data
- Mengganti penyajian data kontak pada `<article id="hasilKontak">` dengan data dari larik `$dataKontak`; data formulir sementara tetap ditampilkan terpisah dari session.
- Menggunakan percabangan `if (count($dataKontak) > 0)` dan perulangan `foreach` untuk menampilkan seluruh atribut data (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) yang diamankan dengan `bersihkan()` serta `nl2br()` untuk kolom `pesan`.
- **Hasil Pengujian:**
  1. Saat tabel `tbl_kontak_2611500025` berisi data: Seluruh data kontak berhasil tampil sesuai urutan dan format baris baru pada pesan berfungsi dengan baik.
  2. Saat tabel `tbl_kontak_2611500025` dikosongkan (`TRUNCATE`): Halaman menampilkan pesan `"Belum ada data kontak yang tersimpan."`.
  3. Data awal telah dimasukkan kembali ke tabel `tbl_kontak_2611500025`.
  23. ### H. Ekspor Basis Data Praktikum
- Melakukan ekspor basis data `db_pwd_2611500025` melalui phpMyAdmin menggunakan metode **Quick** dengan format **SQL**.
- Menyimpan berkas hasil ekspor di direktori `pertemuan-11/`.
- **Hasil Pengujian:** Berkas SQL memuat struktur dan data tabel `tbl_kontak_2611500025`.

### Perbaikan error localhost
- Menyamakan nama basis data dan tabel pada konfigurasi, kueri `SELECT`, serta berkas SQL: `db_pwd_2611500025` dan `tbl_kontak_2611500025`.
- Memuat `fungsi.php`, memulai session sebelum keluaran, dan menjaga blok pemrosesan PHP tetap berada di dalam tag PHP.
- Memperbaiki penutup elemen hasil kontak dan menampilkan detail error koneksi/kueri saat terjadi kegagalan.