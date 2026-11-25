<?php
// Memproses dan memvalidasi data pendaftaran anggota
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_anggota.php");
    exit;
}

// 1. Mengambil data dari form dan membersihkan spasi
$no_anggota = trim($_POST["no_anggota"] ?? "");
$nama_lengkap = trim($_POST["nama_lengkap"] ?? "");
$email = trim($_POST["email"] ?? "");
$no_hp = trim($_POST["no_hp"] ?? "");
$jenis_anggota = trim($_POST["jenis_anggota"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");

// 2. Menyiapkan daftar jenis anggota yang diperbolehkan
$daftar_jenis = array(
    "Mahasiswa",
    "Dosen",
    "Tenaga Kependidikan"
);

$errors = array();

// 3. Memvalidasi seluruh data
if (empty($no_anggota)) {
    $errors[] = "Nomor anggota wajib diisi.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap wajib diisi.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if (empty($email)) {
    $errors[] = "Email wajib diisi.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if (empty($no_hp)) {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
}

if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

if (empty($alamat)) {
    $errors[] = "Alamat wajib diisi.";
}

// 4. Menyimpan data menggunakan prepared statement
$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $sql = "INSERT INTO anggota
            (no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $no_anggota,
            $nama_lengkap,
            $email,
            $no_hp,
            $jenis_anggota,
            $alamat
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: form_anggota.php?status=sukses");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #1f3864; }
        .gagal {
            background: #fdecea;
            border-left: 5px solid #c0392b;
            padding: 10px;
        }
    </style>
</head>
<body>
    <?php if (!empty($errors)) { ?>
        <h2>Data Tidak Valid</h2>
        <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan berikut:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <h2>Data Gagal Disimpan</h2>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL:
            <?php echo htmlspecialchars($pesan_db); ?>
        </p>
    <?php } ?>

    <p><a href="form_anggota.php">Kembali ke form pendaftaran</a></p>
</body>
</html>
