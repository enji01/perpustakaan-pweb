<?php
require_once "koneksi.php";

$id = $_GET['id'];

$query =  "SELECT * FROM anggota WHERE id=?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        h2 { color: #1f3864; margin-top: 0; }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #bbb;
            border-radius: 4px;
        }
        button {
            margin-top: 20px;
            padding: 11px 18px;
            border: 0;
            border-radius: 4px;
            background: #1f3864;
            color: white;
            cursor: pointer;
        }
        .sukses {
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            padding: 12px;
            margin-bottom: 18px;
        }
        .catatan { color: #555; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Anggota Perpustakaan Kampus</h2>

    <form action="proses_edit.php" method="POST">
        
        <input type="hidden" name="id" value="<?= $row['id']?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?= htmlspecialchars($row['no_anggota']); ?>"
            maxlength="15" required>
        <p class="catatan">Hanya angka, maksimal 15 digit.</p>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']); ?>"
            maxlength="100" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($row['email']); ?>"
            maxlength="100" required>

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($row['no_hp']); ?>"
            maxlength="13" required>
        <p class="catatan">Hanya angka, 10 sampai 13 digit.</p>

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota" required>
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?= $row['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>Mahasiswa</option>
            <option value="Dosen" <?= $row['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?= $row['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" required><?= htmlspecialchars($row['alamat']); ?></textarea>

        <button type="submit">Edit Anggota</button>
    </form>
</div>
</body>
</html>