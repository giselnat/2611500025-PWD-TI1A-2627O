# pertemuan 15
# PWD Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan
Mata kuliah: Pemrograman Web Dasar
Pertemuan: 15
Topik: CRUD - DELETE melalui POST dan Persiapan UAS
Direktori pengembangan: `pertemuan-15/`
Baseline: Kode final P14

## Ruang Lingkup P15
Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel `tbl_kontak_nim` serta mengintegrasikan operasi CRUD.

Ruang lingkup pengembangan meliputi:
1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key*.
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan *primary key*.
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu tabel tidak termasuk dalam pembahasan P15.

## Catatan Tahapan Pengembangan

### Tahap A Pendahuluan
Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan CRUD.
Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
Status: Ruang lingkup pengembangan telah dipahami.
Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P14
Direktori sumber: `pertemuan-14/`
Status aplikasi: Dapat dijalankan
Fitur READ: Data berhasil ditampilkan
Fitur CREATE: Berhasil
Fitur UPDATE: Berhasil
Fitur DELETE: Belum tersedia pada baseline P14.
**Catatan hasil pemeriksaan:**
Aplikasi P14 dapat diakses melalui browser dengan layanan Apache dan MySQL aktif di Laragon. Tampilan profil, navigasi, formulir kontak, serta daftar data kontak (READ) berjalan dengan baik. Pengujian tambah data (CREATE) dan edit data (UPDATE) berhasil disimpan ke basis data tanpa error.
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C:\laragon\www\pwd\[direktori-proyek]\pertemuan-15\`
**Hasil pemeriksaan struktur direktori:**
`index.php`: Tersedia
`fungsi.php`: Tersedia
`koneksi.php`: Tersedia
`script.js`: Tersedia
`style.css`: Tersedia
`README.md`: Tersedia
`db-p14-db_pwd_2611500025.sql`: Tidak disalin ke `pertemuan-15/` (tetap berada di `pertemuan-14/` sebagai cadangan baseline).
Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia
**Hasil pemeriksaan layanan:**
Apache: Berjalan
MySQL: Berjalan
**Alamat aplikasi P15:**
`http://localhost/pwd/[direktori-proyek]/pertemuan-15/`
**Hasil pengujian aplikasi:**
Halaman utama: Dapat diakses
Tampilan profil dan navigasi: Sesuai
Penyajian data kontak: Data berhasil ditampilkan
**Catatan hasil pemeriksaan:**
Seluruh berkas pendukung dari `pertemuan-14/` (kecuali `README.md` dan berkas `.sql`) telah disalin ke `pertemuan-15/`. Layanan Apache dan MySQL aktif, halaman utama dapat dibuka, dan data kontak dari basis data berhasil ditampilkan.
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada.