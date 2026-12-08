# pertemuan-13
## B.1 Pemeriksaan Artefak Baseline P12

- **Direktori sumber:** `pertemuan-12/`
- **Status aplikasi:** Dapat dijalankan
- **Tampilan profil dan navigasi:** Berfungsi
- **Formulir Kontak:** Dapat ditampilkan
- **Fitur READ:** Data kontak berhasil ditampilkan
- **Fitur CREATE:** Data kontak baru berhasil disimpan

**Catatan hasil pemeriksaan:**  
Aplikasi P12 dapat dijalankan melalui localhost (`http://localhost/pwd/2611500025-PWD-TI1A-2627O/pertemuan-12/`). Data kontak dari tabel `tbl_kontak_2611500025` berhasil ditampilkan ke halaman. Formulir tambah kontak juga dapat digunakan untuk memvalidasi input dan menyimpan data kontak baru menggunakan MySQLi Prepared Statement.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**  
Sempat terjadi *parse error* dan *redirect loop* akibat penempatan kurung kurawal tutup (`}`) pada blok validasi `POST` dan `header("Location: ...")` di `index.php`, namun sudah diperbaiki sehingga aplikasi berjalan normal sebelum disalin menjadi baseline P13.

---

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**  
`C:\laragon\www\pwd\2611500025-PWD-TI1A-2627O\pertemuan-13\`

**Hasil pemeriksaan struktur direktori:**
- `index.php`: Sesuai
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2611500025.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**
- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P13:**  
`http://localhost/pwd/2611500025-PWD-TI1A-2627O/pertemuan-13/`

**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Formulir Kontak: Dapat ditampilkan
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**  
Aplikasi P13 dapat diakses dengan baik melalui localhost setelah seluruh berkas baseline P12 disalin ke dalam direktori `pertemuan-13/`. Layanan Apache dan MySQL berjalan normal, tampilan profil serta navigasi sesuai, dan data kontak dari tabel `tbl_kontak_2611500025` berhasil ditampilkan.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**  
Tidak ada.
---

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- **Nama basis data:** `db_pwd_2611500025`
- **Nama tabel:** `tbl_kontak_2611500025`
- **Atribut primary key:** `id`
- **Tipe data id:** `INT`
- **AUTO_INCREMENT:** Ya
- **Jumlah record saat pemeriksaan:** [isi jumlah aktual, misal: 4]
- **Record yang tersedia untuk pengujian: [ ID 1, ID 2 ]

**Hasil pemeriksaan:**
- **Basis data tersedia:** Ya
- **Tabel kontak tersedia:** Ya
- **Primary key dan AUTO_INCREMENT sesuai:** Ya
- **Record kontak tersedia:** Ya

**Catatan:**  
Tidak ada kendala. Basis data `db_pwd_2611500025` beserta tabel `tbl_kontak_2611500025` tersedia dengan struktur atribut yang lengkap dan memiliki record aktif yang siap digunakan untuk pengujian fitur Edit pada P13.
---

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key

**Hasil pemeriksaan tautan Edit:**
| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 1 | Dipilih | `id=1` | Sesuai |
| 2 | Dipilih | `id=2` | Sesuai |

**Contoh URL yang dihasilkan:**
- Record ID 1: `index.php?id=1#contact`
- Record ID 2: `index.php?id=2#contact`

**Catatan hasil pengujian:**  
Setiap record kontak yang ditampilkan pada halaman telah memiliki tautan Edit. Ketika tautan Edit dipilih, nilai parameter `id` pada bilah alamat URL berubah sesuai dengan primary key record yang diklik dan tampilan browser otomatis diarahkan ke bagian formulir Kontak (`#contact`).

**Status pengujian:** Berhasil

**Catatan kendala:**  
Tidak ada.
---

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

**Hasil pengujian:**
| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| ------------ | ------------------------ | ------------------------ |
| `1` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |

**Contoh URL yang diuji:**
- ID valid: `index.php?id=1#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**  
Parameter `id` yang dikirimkan melalui URL berhasil diterima menggunakan superglobal `$_GET` dan divalidasi dengan `FILTER_VALIDATE_INT` (`min_range => 1`). Pengujian menggunakan ID valid (`1`) lolos validasi tanpa memunculkan pesan kesalahan, sedangkan input tidak valid berupa teks (`abc`) dan bilangan di bawah batas minimal (`0`) ditolak serta menampilkan pesan `ID data tidak valid.` di bawah formulir kontak.

**Status pengujian:** Berhasil

**Catatan kendala:**  
Tidak ada.

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement
### 1. Kueri SELECT
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_nim WHERE id = ?
```
### 2. Penggunaan MySQLi Prepared Statement
- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.
### 3. Penanganan Kondisi
| Kondisi | Pesan aplikasi |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan. |
| Eksekusi kueri gagal | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca | Hasil pengambilan data gagal dibaca. |
| Record tidak ditemukan | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan | Data berhasil ditemukan. |
### 4. Hasil Pengujian
1	Record tersedia	Data berhasil ditemukan.	
122	Record tidak tersedia. Data dengan ID tersebut tidak ditemukan.
### 5. Catatan Hasil Pengujian
Aplikasi berhasil mengambil satu record berdasarkan ID yang divalidasi dan menampilkan pesan "Data berhasil ditemukan." saat record tersedia pada basis data. Ketika diuji menggunakan bilangan bulat positif yang tidak terdapat pada tabel, aplikasi juga berhasil menangani kondisi tersebut dengan menampilkan pesan "Data dengan ID tersebut tidak ditemukan.".

Status pengujian: Berhasil

Catatan kendala:
Tidak ada.
## G.1 Penentuan Sumber Nilai Formulir
**Variabel yang digunakan:**
| Variabel | Fungsi |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |

**Hasil pemeriksaan kode:**
- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:**
Variabel `$modeEdit`, `$recordDitemukan`, dan `$nilaiForm` telah ditempatkan tepat setelah pengambilan dan penghapusan session `old_input`, sementara `$oldInput` tetap dipertahankan. Sumber nilai formulir sudah berhasil dibedakan antara `$dataEdit` (untuk mode edit saat record ditemukan) dan `$oldInput` (untuk mode tambah).

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.
## G.2 Pengolahan Data Minat untuk Checkbox
**Kode pengolahan:**
```php
$minatForm =$recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);
    Hasil pemeriksaan kode:

Sumber data mode edit: $dataEdit["minat"]

Pemisah data: koma (,)

Fungsi pemisah teks: explode()

Fungsi penghapus spasi: array_map("trim", ...)

Sumber data mode tambah: $oldInput["minat"]

Contoh perubahan data:
Data teks: HTML, CSS
Hasil larik: ["HTML", "CSS"]

Catatan hasil pemeriksaan:
Deklarasi $minatForm telah ditempatkan tepat setelah $nilaiForm. Saat record ditemukan, teks minat dari $dataEdit["minat"] berhasil dipecah menggunakan explode() dan dibersihkan spasinya menggunakan array_map("trim", ...). Saat record tidak ditemukan, sistem tetap mengambil data dari $oldInput["minat"] atau larik kosong [].

Status pemeriksaan: Sesuai

Catatan kendala:
Tidak ada.

## G.3 Penerapan Nilai Awal pada Input dan Textarea
**Elemen formulir yang diperbarui:**
| Elemen | Sumber nilai | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$ nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |
**Hasil pemeriksaan kode:**
- Input nama: [Sesuai]
- Input email: [Sesuai]
- Input semester: [Sesuai]
- Input tanggal: [Sesuai]
- Textarea pesan: [Sesuai]
**Catatan hasil pemeriksaan:**
Hasil pemeriksaan kode:
Input nama: Sesuai
Input email: Sesuai
Input semester: Sesuai
Input tanggal: Sesuai
Textarea pesan: Sesuai

Catatan hasil pemeriksaan:
Seluruh elemen input (nama, email, semester, tanggal) telah mengisi atribut value dan elemen textarea (pesan) telah mengisi konten di antara tag pembuka serta penutup menggunakan variabel $nilaiForm disertai operator null coalescing (?? ""). Setiap keluaran nilai awal juga telah diamankan dengan fungsi bersihkan() untuk mencegah celah keamanan XSS saat data ditampilkan kembali pada mode edit maupun saat terjadi gagal validasi.

Status pemeriksaan: Sesuai

Catatan kendala:
Tidak ada

## G.4 Pengujian Prefill Radio, Checkbox, dan Select
**Data pilihan pada record yang diuji:**
- ID record: [1]
- Jenis pesan: [Pertanyaan]
- Minat: [HTML, CSS]
- Program studi: [Teknik Informatika]
**Hasil pemeriksaan formulir edit:
Hasil pemeriksaan formulir edit:
**Hasil pemeriksaan formulir edit:**
| Elemen | Data pada record | Hasil tampilan |
| -------------------- | ----------------------- | --------------------- |
| Radio jenis pesan | [Pertanyaan] | [ Sesuai] |
| Checkbox HTML | [Dipilih] | [Sesuai] |
| Checkbox CSS | [Dipilih] | [Sesuai] |
| Select program studi | [TI] | [Sesuai] |
**Pemeriksaan formulir tambah:**
- Radio jenis pesan: [Sesuai]
- Checkbox minat: [Sesuai]
- Select program studi: [Sesuai]

**Catatan hasil pengujian:**
Saat tombol Edit diklik pada salah satu record (misalnya index.php?id=1#contact), seluruh elemen pilihan pada formulir edit otomatis terisi (prefill) sesuai dengan data di basis data: radio button Pertanyaan terpilih, kedua checkbox (HTML dan CSS) tercentang karena string "HTML, CSS" berhasil dipecah menjadi array melalui explode(",", $dataEdit["minat"]) dan array_map("trim", ...), serta opsi Teknik Informatika (TI) terpilih pada dropdown select. Selain itu, pengujian pada formulir mode tambah (saat submit dengan input tidak valid) menunjukkan bahwa mekanisme old input dari $_SESSION["old_input"] tetap berfungsi normal untuk mempertahankan pilihan radio, checkbox, dan select sebelumnya.

Status pengujian: Berhasil

Catatan kendala:
Tidak ada.

## G.5 Pengujian Mode Formulir Tambah dan Edit
### 1. Mode Tambah
- Tombol Kirim: [Ditampilkan]
- Tombol Batal: [Ditampilkan]
- Validasi JavaScript: [Berfungsi]
### 2. Mode Edit
- Data awal formulir: [Sesuai]
- Tombol Kirim: [Ditampilkan]
- Tombol Batal: [Ditampilkan]
- Keterangan penyimpanan perubahan P14: [Ditampilkan]
- Pengiriman formulir edit: [Dicegah]
**Catatan hasil pengujian:**
Pada akses normal (index.php), formulir tampil dalam mode tambah dengan kelas form-tambah, atribut data-validation="contact" aktif, serta tombol Kirim dan Batal yang berfungsi penuh. Ketika tautan Edit pada salah satu record diklik (index.php?id=...#contact), formulir otomatis berubah ke mode edit dengan kelas form-edit, tombol Kirim dan Batal digantikan oleh pesan keterangan "Formulir edit sedang dalam tahap penyajian data. Penyimpanan perubahan akan diterapkan pada P14.", serta pengiriman form tertahan sehingga tidak memicu penyimpanan data baru secara tidak sengaja.

Status pengujian: Berhasil

Catatan kendala:
Tidak ada.