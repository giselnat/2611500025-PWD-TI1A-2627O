<?php
session_start(); // P12
require_once("fungsi.php");
require_once("koneksi.php"); // P11

// P14 ## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
UPDATE tbl_kontak_2611500025
SET nama = ?, email = ?, semester = ?, tanggal = ?,
jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?

// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
	// Memastikan parameter ID berupa teks.
	$idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

	// Memvalidasi ID sebagai bilangan bulat positif.
	$idValid = filter_var(
		$idInput,
		FILTER_VALIDATE_INT,
		["options" => ["min_range" => 1]]
	);

	if ($idValid === false) {
		$pesanEdit = "ID data tidak valid.";
	} else {
		// P13: F.1 Mengambil satu record berdasarkan ID.
		$sqlEdit = "SELECT * FROM tbl_kontak_2611500025 WHERE id = ?";

		// F.2: Menyiapkan statement.
		$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

		if (!$stmtEdit) {
			$pesanEdit = "Kueri pengambilan data gagal disiapkan.";
		} else {
			// F.3: Mengikat parameter ID (integer).
			mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

			// F.4: Menjalankan kueri dan mengambil hasil record.
			if (!mysqli_stmt_execute($stmtEdit)) {
				$pesanEdit = "Kueri pengambilan data gagal dijalankan.";
			} else {
				$hasilEdit = mysqli_stmt_get_result($stmtEdit);

				// F.5: Memeriksa hasil kueri dan mengambil record.
				if ($hasilEdit === false) {
					$pesanEdit = "Hasil pengambilan data gagal dibaca.";
				} else {
					$dataEdit = mysqli_fetch_assoc($hasilEdit);

					if ($dataEdit === null) {
						$pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
					} else {
						$pesanEdit = "Data berhasil ditemukan.";
					}

					mysqli_free_result($hasilEdit);
				}
			}

			// F.6: Menutup statement setelah seluruh proses selesai.
			mysqli_stmt_close($stmtEdit);
		}
	}
}

// P12: Mengambil dan memvalidasi data formulir.
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
...
if (count($errors) > 0) {
...
} elseif ($aksiForm === "update") {
...
} else {
...
}
// P14: PRG; pertahankan konteks edit jika proses UPDATE gagal.
$updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
$tujuan = $updateGagal
? "index.php?id=" . $idUpdate . "#contact"
: "index.php#contact";
header("Location: " . $tujuan);
exit;
}

// P14
$aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";
$idUpdate = null;
// P14: Memastikan aksi formulir sesuai dengan operasi yang diizinkan.
if (!in_array($aksiForm, ["tambah", "update"], true)) {
$_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
$_SESSION["blokir_form"] = true;
header("Location: index.php#contact");
exit;
}

// P14: Memvalidasi primary key sebelum proses UPDATE.
if ($aksiForm === "update") {
$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
$idUpdate = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($idUpdate === false) {
$_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
$_SESSION["old_input"] = $oldInput;
$_SESSION["blokir_form"] = true;
header("Location: index.php#contact");
exit;
}
}

	// D3: Mengambil data teks dari formulir.
	$nama = is_string($_POST["nama"] ?? null)
		? trim($_POST["nama"])
		: "";
	$email = is_string($_POST["email"] ?? null)
		? trim($_POST["email"])
		: "";
	$semesterForm = is_string($_POST["semester"] ?? null)
		? trim($_POST["semester"])
		: "";
	$tanggal = is_string($_POST["tanggal"] ?? null)
		? trim($_POST["tanggal"])
		: "";
	$jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
		? trim($_POST["jenis_pesan"])
		: "";
	$prodi = is_string($_POST["prodi"] ?? null)
		? trim($_POST["prodi"])
		: "";
	$pesan = is_string($_POST["pesan"] ?? null)
		? trim($_POST["pesan"])
		: "";


	// D4: Validasi sisi peladen
	// 1. Validasi nama.
	if (strlen($nama) < 3 || strlen($nama) > 50) {
		$errors[] = "Nama harus diisi 3 sampai 50 karakter.";
	}

	// 2. Validasi email.
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors[] = "Alamat email tidak valid.";
	}

	// 3. Validasi semester.
	$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
	if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
		$errors[] = "Semester harus berupa angka 1 sampai 14.";
	}

	// 4. Validasi tanggal.
	$tanggalValid = false;
	if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
		$bagianTanggal = explode("-", $tanggal);
		$tanggalValid = checkdate(
			(int) $bagianTanggal[1],
			(int) $bagianTanggal[2],
			(int) $bagianTanggal[0]
		);
	}
	if (!$tanggalValid) {
		$errors[] = "Tanggal kunjungan tidak valid.";
	}

	// 5. Validasi jenis pesan.
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$errors[] = "Jenis pesan tidak valid.";
	}

	// 6. Validasi program studi.
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$errors[] = "Program studi tidak valid.";
	}

	// 7. Validasi pesan.
	if ($pesan === "" || strlen($pesan) > 300) {
		$errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
	}

	// F1 Mengambil data teks dari formulir tambah maupun edit
$nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
$email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
$semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
$tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
$jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
$prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
$pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";
$minatValid = array_values(array_unique($minatValid));

// Validasi sisi peladen (diperbarui di P14).
if (strlen($nama) < 3 || strlen($nama) > 50) $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Alamat email tidak valid.";
$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) $errors[] = "Semester harus berupa angka 1 sampai 14.";
$tanggalValid = false;
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $bagianTanggal = explode("-", $tanggal);
    $tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
}
if (!$tanggalValid) $errors[] = "Tanggal kunjungan tidak valid.";
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) $errors[] = "Jenis pesan tidak valid.";
if (count($minatValid) === 0) $errors[] = "Pilih minimal satu topik yang diminati.";
if (!in_array($prodi, ["SI", "TI"], true)) $errors[] = "Program studi tidak valid.";
if ($pesan === "" || strlen($pesan) > 300) $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";

	// D5: Mengambil dan memvalidasi data checkbox.
	$minatInput = $_POST["minat"] ?? [];
	$minatValid = [];
	if (is_array($minatInput)) {
		foreach ($minatInput as $pilihan) {
			if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
				$minatValid[] = $pilihan;
			}
		}
	}

	if (count($minatValid) === 0) {
		$errors[] = "Pilih minimal satu topik yang diminati.";
	}

	// Menggabungkan pilihan minat menjadi satu teks.
	$minat = implode(", ", $minatValid);

	// Menyiapkan data input lama untuk session jika terjadi kegagalan.
	$oldInput = [
		"nama"        => $nama,
		"email"       => $email,
		"semester"    => $semesterForm,
		"tanggal"     => $tanggal,
		"jenis_pesan" => $jenisPesan,
		"minat"       => $minatValid,
		"prodi"       => $prodi,
		"pesan"       => $pesan,
	];

if (count($errors) > 0) {
// Menyimpan pesan kesalahan dan input lama ke session.
$_SESSION["form_errors"] = $errors;
$_SESSION["old_input"] = $oldInput;
unset($_SESSION["status_validasi"]);
} elseif ($aksiForm === "update") {
// Proses UPDATE dikembangkan pada bagian G.
} else {
// Proses CREATE tetap dipertahankan
}

// Memastikan primary key valid benar-benar menunjuk record yang ada.
$sqlCek = "SELECT id FROM tbl_kontak_2611500025 WHERE id = ?";
$stmtCek = mysqli_prepare($koneksi, $sqlCek);
$recordAda = false;
if ($stmtCek) {
mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
if (mysqli_stmt_execute($stmtCek)) {
$hasilCek = mysqli_stmt_get_result($stmtCek);
$recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
if ($hasilCek) mysqli_free_result($hasilCek);
}
mysqli_stmt_close($stmtCek);
}
...
if (!$recordAda) {
...
} else {
$minat = implode(", ", $minatValid);
$sqlUpdate = "UPDATE tbl_kontak_2611500025 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan =
?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";
$stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
if ($stmtUpdate) {
mysqli_stmt_bind_param(
$stmtUpdate,
"ssisssssi",
$nama,
$email,
$semesterValid,
$tanggal,
$jenisPesan,
$minat,
$prodi,
$pesan,
$idUpdate
);
if (mysqli_stmt_execute($stmtUpdate)) {
$_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
unset($_SESSION["form_errors"], $_SESSION["old_input"]);
} else {
$_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
$_SESSION["old_input"] = $oldInput;
}
mysqli_stmt_close($stmtUpdate);
} else {
$_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
$_SESSION["old_input"] = $oldInput;
}
}
} else {
// Proses CREATE tetap dipertahankan.
// Kode INSERT dari baseline P14 tetap berada di sini.
}

...

	// Tahap E: Penyimpanan data ke database jika tidak ada error validasi.
	if (empty($errors)) {
		// E1: Menyiapkan kueri INSERT.
		$sqlInsert = "INSERT INTO tbl_kontak_2611500025
		              (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
		              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		// E2: Menyiapkan statement menggunakan mysqli_prepare().
		$stmt = mysqli_prepare($koneksi, $sqlInsert);

		if ($stmt) {
			// E3: Mengikat nilai ke parameter kueri.
			mysqli_stmt_bind_param(
				$stmt,
				"ssisssss",
				$nama,
				$email,
				$semesterValid,
				$tanggal,
				$jenisPesan,
				$minat,
				$prodi,
				$pesan
			);

			// E4: Menjalankan kueri INSERT.
			if (mysqli_stmt_execute($stmt)) {
				$_SESSION["status_validasi"] = "Data berhasil disimpan ke database.";
				unset($_SESSION["form_errors"]);
				unset($_SESSION["old_input"]);
			} else {
				$_SESSION["form_errors"] = [
					"Data gagal disimpan ke database."
				];
				$_SESSION["old_input"] = $oldInput;
				unset($_SESSION["status_validasi"]);
			}

			// E5: Menutup statement setelah proses eksekusi & pemeriksaan selesai.
			mysqli_stmt_close($stmt);
		} else {
			$_SESSION["form_errors"] = [
				"Kueri penyimpanan data gagal disiapkan: " . mysqli_error($koneksi)
			];
			$_SESSION["old_input"] = $oldInput;
			unset($_SESSION["status_validasi"]);
		}
	} else {
		// F.3 & F.4: Jika validasi gagal, simpan errors dan oldInput ke session.
		$_SESSION["form_errors"] = $errors;
		$_SESSION["old_input"] = $oldInput;
		unset($_SESSION["status_validasi"]);
	}

	// F2 Mengarahkan kembali browser ke halaman GET.
	header("Location: index.php#contact");
	exit;
}

// F.3 & F.4: Mengambil flash message dan old input dari session setelah redirect GET.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]);
// P14
$blokirForm = $_SESSION["blokir_form"] ?? false;
// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
// P14
unset($_SESSION["blokir_form"]);
unset($_SESSION["form_errors"], $_SESSION["status_validasi"], $_SESSION["old_input"]);

// P13 G.1: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// P14: Modif penentuan sumber nilai awal formulir.
$nilaiForm = ($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;

// P14: Modif mengubah data minat dari database menjadi larik.
$minatForm = ($recordDitemukan && !$hasOldInput)
? array_map("trim", explode(",", $dataEdit["minat"]))
: ($oldInput["minat"] ?? []);

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2611500025";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
	die("Kueri SELECT gagal dijalankan: " . mysqli_error($koneksi));
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
	$dataKontak[] = $baris;
}

// P6: PHP dasar dan pemrograman sisi peladen
$nim = "2611500025";
$namaMahasiswa = "Giselle Anastasia";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 0.00;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValidProfil = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValidProfil && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}

$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
				<p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
				<p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
				<p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
				<p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
				<p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Teknologi Web yang Dipelajari</h3>
				<p>
					Teknologi pertama yang dipelajari:
					<?= bersihkan($teknologiWeb[0]); ?>
				</p>

				<p>Daftar teknologi yang dipelajari:</p>
				<ul>
					<?php foreach ($teknologiWeb as $teknologi): ?>
						<li><?= bersihkan($teknologi); ?></li>
					<?php endforeach; ?>
				</ul>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
			</p>

			<!-- F.3 & F.5: Menampilkan flash message dari session -->
			<?php if (count($errors) > 0): ?>
				<ul class="form-feedback-error">
					<?php foreach ($errors as $error): ?>
						<li><?= bersihkan($error); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ($statusValidasi !== ""): ?>
				<p class="form-feedback-success">
					<?= bersihkan($statusValidasi); ?>
				</p>
			<?php endif; ?>

			<!-- P13 G.5: Form mode tambah dan mode edit -->
			<form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
<?= !$modeEdit ? 'data-validation="contact"' : '' ?>
action="index.php" method="post" novalidate>
				<?= $modeEdit ? 'onsubmit="return false;"' : '' ?>>

				<!-- P13 G.3: Nilai awal pada input teks -->
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required
						value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>" />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required
						value="<?= bersihkan($nilaiForm["email"] ?? "") ?>" />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required
						value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" required
						value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" />
				</div>

				<!-- P13 G.4: Pilihan radio, checkbox, dan select -->
				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required
						<?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran"
						<?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML"
						<?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS"
						<?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
						<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
					</select>
				</div>

				<!-- P13 G.3: Nilai awal pada textarea -->
				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea>
				</div>

				<!-- P13 G.5: Tombol berdasarkan mode -->
				<?php if ($modeEdit && $recordDitemukan): ?>
    			<button type="submit">Simpan Perubahan</button>
    			<a href="index.php#contact">Batal</a>
				<?php elseif (!$modeEdit): ?>
    			<button type="submit">Kirim</button>
    			<button type="reset">Batal</button>
				<?php endif; ?>
				<form id="contactForm" class="js-contact-form ..."
				<?php if ($modeEdit && $recordDitemukan): ?>
				<input type="hidden" name="aksi" value="update" />
				<input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
				<?php elseif (!$modeEdit): ?>
				<input type="hidden" name="aksi" value="tambah" />
				<?php endif; ?>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
				<?php if (!$blokirForm): ?>1qa
			</form>
				<?php endif; ?>

			<?php if (isset($_GET["id"])): ?>
				<p><?= bersihkan($pesanEdit); ?></p>
			<?php endif; ?>

			<article id="hasilKontak" class="submission-result" aria-live="polite">
				<h3>Data Kontak dari Basis Data</h3>
				<?php if (count($dataKontak) > 0): ?>
					<?php foreach ($dataKontak as $data): ?>
						<section>
							<p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
							<!-- P13 -->
							<p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
							<p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
							<p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
							<p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
							<p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
							<p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
							<p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
							<p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
							<p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>
						</section>
					<?php endforeach; ?>
				<?php else: ?>
					<p>Belum ada data kontak yang tersimpan.</p>
				<?php endif; ?>
			</article>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>