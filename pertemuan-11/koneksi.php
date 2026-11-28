<?php
// Empat parameter utama koneksi basis data
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_pwd_2611500025"; // Ganti dengan NIM Anda masing-masing

// Membuat koneksi ke MySQL menggunakan mysqli_connect()
$conn = mysqli_connect($host, $username, $password, $database);

// Memeriksa keberhasilan koneksi
if (!$conn) {
    die("Koneksi basis data gagal: " . mysqli_connect_error());
}

// Opsional: Hapus atau beri komentar baris di bawah ini jika file sudah dipanggil ke index.php
echo "Koneksi ke basis data berhasil!";
?>