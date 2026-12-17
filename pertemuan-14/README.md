# pertemuan-14
# PWD – Pertemuan 14 (UPDATE II)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan - 14/`
- Baseline: Kode final P13
## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2611500025`.
Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.
## Catatan Tahapan Pengembangan
**Tahap A – Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan - 13/`
- Status aplikasi: [Dapat dijalankan]
- Tampilan profil dan navigasi: [Berfungsi]
- Fitur READ: [Data berhasil ditampilkan]
- Formulir edit: [Data record berhasil ditampilkan]
- Fitur CREATE: [Berhasil]
**Catatan hasil pemeriksaan:**
[Semuanya berfungsi dengan baik, mulai dari tampilan profile dan navigasi, fitur READ, formuli edit dan fitur CREATE.]
**Status pemeriksaan:** [Berhasil]
**Catatan kendala:**
[Tidak ada]

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ [direktori - proyek] \ pertemuan - 14 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: [Tersedia
- `fungsi.php`: [Tersedia]
- `koneksi.php`: [Tersedia]
- `script.js`: [Tersedia]
- `style.css`: [Tersedia]
- `README.md`: [Tersedia]
- `database p13.sql`: [Tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia]
**Hasil pemeriksaan layanan:**
- Apache: [Berjalan]
- MySQL: [Berjalan]
**Alamat aplikasi P14:**
`http://localhost/pwd/[direktori - proyek]/pertemuan - 14/`
**Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses/Tidak dapat diakses]
- Tampilan profil dan navigasi: [Sesuai/Tidak sesuai]
- Penyajian data kontak: [Data berhasil ditampilkan/Data tidak berhasil ditampilkan]
**Catatan hasil pemeriksaan:**
[Seluruh berkas dan direktori dari `pertemuan-13` (kecuali `README.md` dan `database p13.sql`) telah berhasil disalin ke direktori baru `pertemuan-14`, sementara artefak pada `pertemuan-13` tetap utuh sebagai acuan. Layanan Apache dan MySQL di Laragon berjalan dengan normal. Aplikasi `pertemuan-14` dapat dibuka melalui peramban, tampilan profil serta navigasi berfungsi baik, dan daftar data kontak dari basis data berhasil dimuat tanpa galat.]
**Status pemeriksaan:** [Berhasil]
**Catatan kendala:**
[Tidak ada]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2611500025`
- Nama tabel: `tbl_kontak_2611500025`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: [Ya]
- Jumlah record saat pemeriksaan: [4]
- Record yang tersedia untuk pengujian: [ID 1, 2, 3, 4]
**Hasil pemeriksaan:**
- Basis data tersedia: [Ya]
- Tabel kontak tersedia: [Ya]
- Struktur atribut sesuai: [Ya]
- Primary key dan `AUTO_INCREMENT` sesuai: [Ya
- Record kontak tersedia : [Ya]
**Catatan hasil pemeriksaan:**
[Basis data `db_pwd_2611500025` dan tabel `tbl_kontak_2611500025` berhasil ditemukan dan dapat diakses melalui phpMyAdmin/MySQL. Seluruh struktur kolom dan tipe data pada tabel kontak telah sesuai dengan rancangan pada pertemuan sebelumnya, termasuk kolom `id` bertipe `INT` yang sudah diatur sebagai `PRIMARY KEY` dengan atribut `AUTO_INCREMENT`. Di dalam tabel sudah tersedia data (record) kontak aktif yang siap digunakan untuk menguji proses pemilihan data dan pembaruan (`UPDATE`) pada Pertemuan 14.]
**Status pemeriksaan:** [Berhasil]
**Catatan kendala:**
[Tidak ada]

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.
**Hasil pemahaman:**
[Pada P14, proses UPDATE dilanjutkan dari pemilihan data dan penyajian formulir edit pada P13 menuju pengiriman perubahan melalui metode POST dengan menyertakan aksi `update` dan primary key `id`. Di sisi peladen, aplikasi memeriksa metode permintaan dan aksi, memvalidasi `id` serta seluruh data masukan setelah normalisasi (`trim()` dan penyaringan checkbox), mengecek keberadaan record, lalu mengeksekusi kueri `UPDATE` pada `tbl_kontak_2611500025` menggunakan MySQLi Prepared Statement. Setelah pemrosesan, pola Post-Redirect-Get (PRG) mengarahkan ulang peramban menggunakan flash message berbasis session, mempertahankan input lama (`$_SESSION["old_input"]`) saat gagal, dan memverifikasi hasil perubahan melalui operasi READ.]
**Status pembelajaran:** [Selesai]
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.

## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: [Ditemukan]
- Data lama pada formulir edit: [Ditampilkan]
- Tombol formulir tambah: [Tersedia]
**Hasil pemeriksaan aktual:**
[Pada mode edit (`?id=1`), formulir berhasil menampilkan data lama dari database, namun pengiriman dicegah oleh atribut `onsubmit="return false;"` dan belum memiliki tombol submit. Pada mode tambah, tombol Kirim dan Batal tersedia dengan normal.]
**Status pemeriksaan:** [Selesai]

## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus
**Hasil pemeriksaan aktual:**
Atribut `onsubmit="return false;"` pada tag pembuka `#contactForm` telah dihapus. Pemisahan class `form-edit` dan `form-tambah` serta atribut `data-validation="contact"` untuk mode tambah tetap dipertahankan.
**Status:** Selesai
**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key
- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form-feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: update
- Nilai `id`: 1
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: tambah
**Status:** Selesai
**Catatan kendala:**
Tidak ada.

## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai
**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: Tidak ditampilkan
**Catatan hasil pengujian:**
Pada mode tambah, tombol Kirim dan Batal tampil normal. Pada mode edit dengan ID yang valid, muncul tombol Simpan Perubahan dan tautan Batal yang mengarah kembali ke `index.php#contact`. Ketika diuji dengan ID yang tidak terdaftar di database, tombol pengiriman tidak ditampilkan.
**Status:** Selesai
**Catatan kendala:**
Tidak ada.

## E.1 Pemeriksaan Metode Permintaan
- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: Tetap tersedia
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.
**Hasil pemeriksaan aktual:**
Pemeriksaan $_SERVER["REQUEST_METHOD"] === "POST" sudah tersedia pada index.php dan berada sebelum kode pengambilan serta pemrosesan data formulir.
**Status:** Selesai

## E.2 Pemeriksaan Aksi Formulir
- Berkas: `index.php`
- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:**
Kode pemeriksaan $aksiForm menggunakan in_array() sudah ditempatkan di dalam blok POST sebelum pengambilan data formulir, dan nilai "tambah" serta "update" sesuai dengan hidden input pada formulir.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## E.3 Validasi Primary Key
- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:**
Validasi primary key menggunakan FILTER_VALIDATE_INT dengan batas minimum 1 sudah ditambahkan khusus untuk aksi "update" setelah pemeriksaan aksi dan sebelum pemrosesan data formulir.
**Status:** Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
**Hasil pemeriksaan kode:**
- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai
**Catatan hasil pemeriksaan:**
Urutan blok POST, nama variabel ($aksiForm, $idInput, $idUpdate), kondisi validasi, pesan kesalahan session, redirect ke index.php#contact, dan pernyataan exit sudah sesuai dan berada sebelum pengambilan data formulir.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`
**Hasil pemeriksaan aktual:**
Seluruh masukan teks dan checkbox minat sudah diambil melalui $_POST dengan pemeriksaan is_string() dan is_array(), pembatasan pilihan pada HTML dan CSS, serta penghapusan duplikasi menggunakan array_unique().
**Status:** Selesai
**Catatan kendala:**sss
Tidak ada

## F.2 Normalisasi Data Masukan
- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`
**Hasil pemeriksaan aktual:**
Normalisasi data teks menggunakan trim() dan pengolahan checkbox menggunakan in_array(), array_unique(), serta array_values() sudah berada di dalam blok POST setelah perulangan foreach.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## F.4 Penyusunan Nilai Masukan
- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
Larik $oldInput sudah memuat seluruh 8 elemen formulir dengan nama kunci yang sesuai serta menggunakan $semesterForm dan $minatValid.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## F.5 Penanganan Kesalahan Validasi
- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.
**Hasil pemeriksaan aktual:**
Percabangan if (count($errors) > 0) ... elseif ($aksiForm === "update") ... else ... sudah sesuai dan menyimpan pesan kesalahan serta nilai masukan ke session tanpa menjalankan penyimpanan saat ada error.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## G.1 Pemeriksaan Keberadaan Record
- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_nim`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`
**Hasil pemeriksaan aktual:**
Kueri SELECT menggunakan placeholder id = ? dengan pengikatan parameter $idUpdate bertipe "i" serta penutupan statement sudah ditambahkan di cabang elseif ($aksiForm === "update").
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## G.2 Penyusunan Kueri UPDATE
- Nama tabel: `tbl_kontak_2611500025`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`
**Hasil pemeriksaan aktual:**
Kueri $sqlUpdate memperbarui 8 atribut pada tabel kontak dengan kondisi WHERE id = ?, dan nilai $minat dibentuk melalui implode(", ", $minatValid) di dalam blok else saat $recordAda bernilai true.
Status: Selesai

## G.3 Persiapan Kueri UPDATE
- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`
**Hasil pemeriksaan aktual:**
Pemanggilan mysqli_prepare($koneksi, $sqlUpdate) sudah ditambahkan dan disimpan ke variabel $stmtUpdate.
Status: Selesai

## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`
**Hasil pemeriksaan aktual:**
Seluruh 9 parameter telah diikat menggunakan mysqli_stmt_bind_param() dengan tipe "ssisssssi" sesuai urutan placeholder pada $sqlUpdate.
Status:Selesai

## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`
**Hasil pemeriksaan aktual:**
Eksekusi mysqli_stmt_execute() sudah ditempatkan setelah pengikatan parameter dengan penanganan keberhasilan/kegagalan session dan penutupan statement menggunakan mysqli_stmt_close().
*Status:Selesai

## G.6 Penanganan Hasil dan Kegagalan UPDATE
**Hasil pemeriksaan kode:**
- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya
**Catatan hasil pemeriksaan:**
Seluruh alur pemeriksaan record, penyusunan kueri UPDATE, persiapan statement, pengikatan 9 parameter, eksekusi, serta penanganan kegagalan prepare dan execute sudah tersusun sesuai modul dengan kode CREATE tetap dipertahankan.
**Status:** Selesai
Catatan kendala:
Tidak ada

## H.1 Memahami Pola PRG
- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session
**Hasil pemeriksaan aktual:**
Formulir menggunakan metode POST, pemrosesan POST berada sebelum keluaran HTML, dan alur redirect serta pengambilan ulang halaman menggunakan metode GET berbasis session.
**Status:** Selesai

## H.2 Penentuan Tujuan Redirect
- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
**Hasil pemeriksaan aktual:**
Variabel $updateGagal menentukan tujuan ke index.php?id={id}#contact saat UPDATE gagal dan ke index.php#contact saat UPDATE berhasil atau proses CREATE, diakhiri header() dan exit di akhir blok POST.
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## H.3 Pemertahanan Konteks Edit
**Hasil pemeriksaan kode:**
- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`
**Catatan hasil pemeriksaan:**
Kondisi $updateGagal memeriksa aksi "update" dan isi $_SESSION["form_errors"] sehingga mengarahkan kembali ke index.php?id={id}#contact saat gagal dan ke index.php#contact saat berhasil.
**Status:** Selesai

## H.4 Penampilan Flash Message
- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form - feedback - error`
- Tampilan pesan keberhasilan: `form - feedback - success`
- Fungsi penanganan keluaran: `bersihkan()`
**Hasil pemeriksaan aktual:**
- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir
**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session
**Hasil pemeriksaan aktual:**
- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai
**Status:** Selesai
**Catatan kendala:**
Tidak ada

## I.1 Penyimpanan Nilai Masukan ke Session
**Hasil pemeriksaan kode:**
- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia
**Catatan hasil pemeriksaan:**
Penyimpanan $_SESSION["old_input"] = $oldInput sudah tersedia pada keempat kondisi kegagalan di dalam blok pemrosesan POST tanpa duplikasi di luar kondisi kegagalan.
**Status pemeriksaan:** Sesuai
**Catatan kendala:**
Tidak ada

## I.2 Pengambilan Nilai Masukan dari Session
**Hasil pemeriksaan kode:**
- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai
**Catatan hasil pemeriksaan:**
Variabel $oldInput diambil dari $_SESSION, diikuti deklarasi $hasOldInput = isset($_SESSION["old_input"]) dan penghapusan $_SESSION["old_input"] setelah diambil, semuanya berada sebelum penentuan sumber nilai formulir.
**Status pemeriksaan:** Sesuai
**Catatan kendala:**
Tidak ada

## I.3 Penentuan Sumber Nilai Formulir
**Hasil pemeriksaan kode:**
- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input: Sesuai
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: Sesuai
- `$minatForm` menggunakan sumber nilai yang sesuai: Sesuai
**Catatan hasil pemeriksaan:**
Penentuan $nilaiForm dan $minatForm sudah menggunakan kondisi ($recordDitemukan && !$hasOldInput) setelah pengambilan session sehingga old input diprioritaskan saat tersedia.
**Status pemeriksaan:** Sesuai
**Catatan kendala:**
Tidak ada

## I.4 Pengujian Pemertahanan Nilai Formulir
**Data record yang diuji:**
- ID record: [Isi ID record]
- Nama: [Isi nama record]
**Hasil pengujian:**
| Elemen formulir | Hasil tampilan |
| -------------------- | --------------------- |
| Nama | Sesuai |
| Email | Sesuai |
| Semester | Sesuai |
| Tanggal | Sesuai |
| Radio jenis pesan | Sesuai |
| Checkbox minat | Sesuai |
| Select program studi | Sesuai |
| Pesan | Sesuai |
**Catatan hasil pengujian:**
Saat pengujian UPDATE dengan nilai semester 0, validasi gagal dan formulir edit menampilkan kembali seluruh nilai masukan terakhir yang dikirimkan pengguna pada elemen input, radio, checkbox, dan select.
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak ada

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan
**Hasil pengujian primary key tidak valid:**
- ID yang diuji: [Isi nilai ID]
- Pesan kesalahan: Ditampilkan
- Formulir: Diblokir
**Hasil pengujian record tidak ditemukan:**
- ID yang diuji: [Isi ID positif yang tidak memiliki record]
- Pesan kesalahan: Ditampilkan
- Formulir edit: [Ditampilkan/Tidak ditampilkan sesuai hasil uji]
- Tombol Simpan Perubahan: Tidak ditampilkan
**Catatan hasil pengujian:**
Primary key tidak valid menampilkan pesan kesalahan dan memblokir formulir melalui $blokirForm, sedangkan ID positif yang tidak ada pada basis data menampilkan pesan data tidak ditemukan tanpa tombol Simpan Perubahan.
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak ada

## J.1 Memastikan Pemisahan Aksi Formulir
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: tambah
- Primary key: Tidak dikirimkan
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: update
- Primary key: [Isi ID record yang diperiksa]
**Hasil pemeriksaan record tidak ditemukan:**
- Aksi UPDATE: Tidak dikirimkan
- Primary key UPDATE: Tidak dikirimkan
**Catatan hasil pemeriksaan:**
Pemisahan hidden input aksi ("tambah" dan "update") serta primary key id pada formulir Kontak sudah sesuai dengan kondisi $modeEdit dan $recordDitemukan.
**Status:** Selesai

## J.2 Memastikan Formulir Edit Berdasarkan Record
**Hasil pemeriksaan record ditemukan:**
- Data awal formulir: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
**Hasil pemeriksaan record tidak ditemukan:**
- Pesan data tidak ditemukan: Ditampilkan
- Tombol pengiriman formulir: Tidak ditampilkan
**Hasil pemeriksaan mode tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
**Catatan hasil pemeriksaan:**
Tombol Simpan Perubahan dan tautan Batal hanya muncul ketika $modeEdit && $recordDitemukan terpenuhi, sedangkan ID yang tidak ditemukan menyembunyikan tombol kirim dan menampilkan pesan kondisi record.
**Status:** Selesai

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir
- Kondisi penampilan: `if (!$blokirForm)`
- Pengujian kondisi normal: Formulir ditampilkan
- Pengujian sementara `$blokirForm = true`: Formulir disembunyikan
- Setelah perintah sementara dihapus: Formulir ditampilkan
- Perintah pengujian sementara: Sudah dihapus
**Catatan hasil pemeriksaan:**
Kondisi if (!$blokirForm) berhasil menyembunyikan formulir saat pengujian sementara $blokirForm = true dan menampilkannya kembali setelah baris sementara tersebut dihapus.
**Status:** Selesai

## J.4 Memverifikasi Hasil UPDATE melalui READ
**Data record yang diuji:**
- ID record: [Isi ID record]
- Nama sebelum UPDATE: [Isi nama awal]
- Nama setelah UPDATE: [Isi nama hasil perubahan]
**Hasil pengujian:**
- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data hasil READ: Sesuai
**Catatan hasil pengujian:**
Perubahan data tersimpan ke basis data, redirect PRG mengarahkan ke halaman utama dengan pesan keberhasilan, dan tampilan READ memperlihatkan data terbaru sesuai perubahan.
**Status:** Berhasil
**Catatan kendala:**
Tidak ada