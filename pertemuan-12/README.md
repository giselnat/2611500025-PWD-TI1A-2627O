# pertemuan-12
1. Menyalin artefak pertemuan-11 sebagai baselane pertemuan-12
2. Memastikan layanan Apache dan MySQL berjalan, serta aplikasi P12 dapat diakses melalui http://localhost/pwd/2611500025 - PWD- TI1A - 2627O/pertemuan - 12/ . Dan memeriksa kembali kelengkapan dan tampilan halaman utama.
3. Memeriksa struktu tabel, data yang tersimpan.
Memastikan basis data db_pwd_nim dan tabel tbl_kontak_nim tersedia, memeriksa kesesuaian sembilan atribut tabel, primary key, dan AUTO_INCREMENT. Dan memeriksa juga bahwa data kontak dapat ditampilkan melalui tab Browse. 
4. Menambahkan pemeriksaan metode POST pada P12, dan memastikan halaman dapat ditampilkan tanpa menjalankan pemrosesan formulir.
5. ## Pengujian D.3 - Pengambilan dan Normalisasi Data Formulir

- **Skenario Uji:** Mengirim data formulir via metode POST dengan menambahkan spasi berlebih di awal dan akhir pada kolom `nama` (`"   Andi Pratama   "`), `email` (`"  andi@email.com  "`), dan `pesan` (`"   Halo, ini pesan uji coba.   "`).
- **Hasil yang Diharapkan:** Fungsi `is_string()` memvalidasi tipe data string dan `trim()` menghapus seluruh spasi di awal dan akhir teks.
- **Hasil Aktual:** Berhasil. Variabel `$nama`, `$email`, dan `$pesan` tersimpan dalam kondisi bersih tanpa spasi berlebih di awal maupun akhir kalimat.
6. D.4. Validasi Sisi Peladen (Server-Side Validation)

- **Uji Input Salah (Negatif):**
  - Nama `< 3` karakter (`"AB"`) → Muncul pesan error nama.
  - Email tanpa `@` (`"budi.com"`) → Muncul pesan error email.
  - Semester di luar 1–14 (`"15"`) → Muncul pesan error semester.
  - Tanggal tidak valid (`"2026-02-30"`) → Muncul pesan error tanggal.
  - Jenis pesan / Prodi di luar pilihan → Muncul pesan error pilihan tidak valid.
  - Pesan kosong / `> 300` karakter → Muncul pesan error pesan.
- **Uji Input Benar (Positif):**
  - Mengisi seluruh formulir sesuai aturan → Lolos validasi tanpa pesan error.
  7. ## D.5. Mengolah Pilihan Checkbox dan Menyiapkan Nilai Data
- **Uji Tanpa Pilihan:** Mengirim formulir tanpa mencentang *checkbox* → Ditolak, muncul pesan error *"Pilih minimal satu topik yang diminati."*
- **Uji Satu Pilihan:** Mencentang satu topik (`HTML`) → Lolos validasi, nilai `$minat` tersimpan sebagai `"HTML"`.
- **Uji Dua Pilihan:** Mencentang dua topik (`HTML` dan `CSS`) → Lolos validasi, fungsi `implode(", ", $minatValid)` menggabungkan keduanya menjadi `"HTML, CSS"`.
8. ## D.6. Menguji Validasi dan Normalisasi Data Formulir
- **Persiapan Uji:** Mengubah sementara atribut `data-validation="contact"` menjadi `data-validation="contact-test"` pada `<form>` agar validasi `script.js` dilewati dan pengiriman langsung diperiksa oleh PHP.
- **Uji Data Valid:**
  - Masukan: Nama `"  Giselle Anastasia  "`, Email `"giselle@kampus.ac.id"`, Semester `"1"`, Tanggal `"2026-12-03"`, Jenis `"pertanyaan"`, Minat `["HTML", "CSS"]`, Prodi `"TI"`, Pesan `"Halo, ini pengujian data valid."`.
  - Hasil: Spasi pada nama ternormalisasi (`trim`) dan seluruh data lolos validasi PHP tanpa pesan error.
- **Uji Data Tidak Valid:**
  - Masukan: Nama `"Gi"`, Email `"giselle-salah"`, Semester `"20"`, Tanggal kosong, tanpa pilihan jenis/minat/prodi, dan pesan kosong.
  - Hasil: PHP berhasil menangkap seluruh pelanggaran dan menampilkan daftar pesan kesalahan sesuai aturan.
- **Pasca Uji:** Atribut formulir dikembalikan ke `data-validation="contact"`.
9. ## E.1. Menentukan Kueri INSERT pada Tabel Kontak
- **Implementasi:** Menambahkan kueri `$sqlInsert` di dalam blok `if (empty($errors))` pada `index.php` untuk tabel `tbl_kontak_2611500025`.
- **Hasil Pemeriksaan:**
  - Nama tabel (`tbl_kontak_2611500025`) dan 8 nama kolom (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) sudah sesuai dengan struktur di phpMyAdmin.
  - Jumlah *placeholder* (`?`) berjumlah 8 buah, cocok dengan jumlah kolom yang diisi (kolom `id` dikecualikan karena `AUTO_INCREMENT`).
  10. # E.2. Menyiapkan Statement Menggunakan `mysqli_prepare()`
- **Implementasi:** Memanggil `mysqli_prepare($koneksi, $sqlInsert)` dan menyimpan hasilnya ke variabel `$stmt` di dalam blok `if (empty($errors))`.
- **Hasil Pemeriksaan:**
  - Parameter pertama menggunakan `$koneksi` dari `koneksi.php` dan parameter kedua menggunakan `$sqlInsert`.
  - Percabangan `if ($stmt)` berjalan normal saat struktur SQL dan nama tabel benar.
  - Percabangan `else` berhasil diuji (dengan simulasi nama tabel salah) dan menyimpan pesan `"Kueri penyimpanan data gagal disiapkan."` beserta `$oldInput` ke dalam `$_SESSION`.
  11. ## E.3. Mengikat Parameter Menggunakan `mysqli_stmt_bind_param()`
- **Implementasi:** Menambahkan fungsi `mysqli_stmt_bind_param()` di dalam percabangan `if ($stmt)` pada `index.php`.
- **Hasil Pemeriksaan:**
  - String format tipe data menggunakan `"ssisssss"` (8 karakter) yang sesuai dengan 8 *placeholder* (`?`) pada kueri `INSERT`.
  - Parameter ke-3 (`semester`) menggunakan tipe data integer (`i`) yang diikat dengan variabel `$semesterValid`, sedangkan 7 parameter lainnya menggunakan tipe string (`s`).
  - Urutan ke-8 variabel (`$nama`, `$email`, `$semesterValid`, `$tanggal`, `$jenisPesan`, `$minat`, `$prodi`, `$pesan`) sudah sesuai dengan urutan kolom pada tabel `tbl_kontak_2611500025`.
  12. ## E.4. Menjalankan Kueri Menggunakan `mysqli_stmt_execute()`
- **Implementasi:** Menambahkan pemanggilan `mysqli_stmt_execute($stmt)` setelah `mysqli_stmt_bind_param()` dan memeriksa hasilnya dengan percabangan `if-else`.
- **Hasil Pemeriksaan:**
  - Saat data valid dikirim, `mysqli_stmt_execute($stmt)` mengembalikan nilai `true`, menyimpan `"Data berhasil disimpan ke database."` ke `$_SESSION["status_validasi"]`, menghapus `form_errors` dan `old_input`, serta data langsung masuk ke tabel `tbl_kontak_2611500025` di phpMyAdmin.
  - Blok `else` telah diperiksa dan menangani kegagalan eksekusi dengan menyimpan pesan error serta mempertahankan `$oldInput` ke dalam `$_SESSION`.
  13. ## E.5. Memeriksa Hasil Eksekusi dan Menutup Statement
- **Implementasi:** Menambahkan fungsi `mysqli_stmt_close($stmt);` di dalam blok `if ($stmt)` tepat setelah percabangan pemeriksaan `mysqli_stmt_execute($stmt)`.
- **Hasil Pemeriksaan:**
  - Urutan alur *Prepared Statement* sudah lengkap dan sesuai: `mysqli_prepare()` → `mysqli_stmt_bind_param()` → `mysqli_stmt_execute()` → pemeriksaan hasil `if-else` → `mysqli_stmt_close($stmt)`.
  - Pengujian kirim formulir berjalan lancar dan data berhasil tersimpan ke database tanpa error.
  14. ## E.6. Menguji Penyimpanan Data dan Penanganan Kegagalan INSERT
- **Data Masukan Valid yang Diuji:**
  - Nama: `Giselle Anastasia`
  - Email: `giselle@kampus.ac.id`
  - Semester: `1`
  - Tanggal Kunjungan: `2026-12-03`
  - Jenis Pesan: `pertanyaan`
  - Topik yang Diminati: `HTML, CSS`
  - Program Studi: `TI`
  - Pesan: `Pengujian penyimpanan data valid Pertemuan 12.`
- **Hasil Aktual Pengujian Penyimpanan:**
  - Pengiriman formulir berhasil dan menampilkan pesan `"Data berhasil disimpan ke database."`.
  - Berdasarkan pemeriksaan pada phpMyAdmin (`db_pwd_2611500025` → `tbl_kontak_2611500025`), bertambah tepat 1 *record* baru dengan `id` otomatis (`AUTO_INCREMENT`) dan nilai setiap kolom sesuai dengan data yang dikirimkan.
- **Hasil Pemeriksaan Penanganan Kegagalan Eksekusi:**
  - Kondisi kegagalan eksekusi `mysqli_stmt_execute()` tidak direproduksi agar struktur tabel dan data praktikum tetap terjaga.
  - Berdasarkan pemeriksaan kode pada blok `else` di `pertemuan-12/index.php`, aplikasi telah menyiapkan penanganan kegagalan dengan menyimpan pesan `"Data gagal disimpan ke database."` ke `$_SESSION["form_errors"]`, menyimpan masukan sebelumnya ke `$_SESSION["old_input"]`, serta menghapus `$_SESSION["status_validasi"]`.
  15. ## F. Penerapan Post-Redirect-Get (PRG), Flash Message, dan Old Input Value

### 1. Penerapan Pengalihan POST ke GET Menggunakan PRG
- Menambahkan perintah `header("Location: index.php#contact"); exit;` pada bagian akhir blok pemrosesan `REQUEST_METHOD === "POST"` di `pertemuan-12/index.php` sebelum keluaran HTML dihasilkan.
- Pola PRG mengalihkan peramban kembali ke halaman dengan metode `GET` sehingga mencegah pengiriman ulang data formulir (*duplicate submission*) ketika pengguna memuat ulang (*refresh*) halaman.

### 2. Penggunaan Session untuk Menyimpan dan Menampilkan Flash Message
- Pesan keberhasilan disimpan ke `$_SESSION["status_validasi"]` apabila kueri `INSERT` berhasil dijalankan, sedangkan daftar pesan kesalahan disimpan ke `$_SESSION["form_errors"]` apabila validasi atau penyimpanan gagal.
- Setelah pengalihan `GET`, nilai `$_SESSION["form_errors"]` dan `$_SESSION["status_validasi"]` dibaca ke dalam variabel lokal lalu segera dihapus menggunakan `unset()` agar pesan bersifat sementara (*flash message*—hanya tampil satu kali).
- Tampilan pesan pada bagian `#contact` menggunakan elemen `.form-feedback-error` dan `.form-feedback-success` serta diamankan menggunakan fungsi `bersihkan()`.

### 3. Penerapan Old Input Value Ketika Validasi atau Penyimpanan Gagal
- Seluruh nilai masukan formulir disimpan ke dalam array `$oldInput` dan diteruskan ke `$_SESSION["old_input"]` setiap kali validasi PHP gagal maupun ketika proses `mysqli_prepare()` atau `mysqli_stmt_execute()` gagal.
- Setelah pengalihan `GET`, nilai `$oldInput` diambil kembali untuk mengisi atribut `value` pada input teks/email/angka/tanggal, teks di dalam `<textarea>`, status `checked` pada `radio` dan `checkbox`, serta status `selected` pada `<select>`.
- Seluruh nilai *old input* yang ditampilkan kembali ke elemen HTML diamankan menggunakan `htmlspecialchars(..., ENT_QUOTES, "UTF-8")` untuk mencegah injeksi karakter khusus maupun skrip XSS.

### 4. Hasil Pengujian PRG, Flash Message, dan Pemulihan Nilai Formulir (F.6)
- **Pengujian Keberhasilan PRG dan Flash Message:**
  - Pengiriman formulir dengan data valid berhasil menyimpan tepat satu *record* baru ke tabel `tbl_kontak_2611500025`, mengarahkan peramban kembali ke `index.php#contact`, dan menampilkan pesan `"Data berhasil disimpan ke database."`.
  - Ketika halaman dimuat ulang (*refresh*), peramban tidak mengirimkan ulang permintaan `POST` (tidak muncul duplikasi data di basis data) dan pesan *flash* otomatis hilang.
- **Pengujian Validasi PHP dan Old Input Value:**
  - Atribut formulir diubah sementara menjadi `data-validation="nonaktif"` untuk menonaktifkan validasi sisi klien (JavaScript), kemudian dikirimkan data tidak valid (format email tidak sesuai dan semester di luar rentang 1–14).
  - Peramban berhasil diarahkan kembali ke halaman formulir, menampilkan daftar pesan kesalahan validasi dari PHP, dan memulihkan seluruh nilai masukan sebelumnya pada setiap elemen formulir.
  - Atribut formulir telah dikembalikan ke nilai semula, yaitu `data-validation="contact"`.