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