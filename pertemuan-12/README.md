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