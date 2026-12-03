<?php
// Menampilkan notifikasi setelah proses penyimpanan
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Anggota Perpustakaan</title>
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
    <h2>Form Pendaftaran Anggota Perpustakaan Kampus</h2>
    <a href="data.php">
        <button>Lihat Data Anggota</button>
    </a>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Pendaftaran anggota berhasil disimpan.</p>
    <?php } ?>

    <form action="proses_anggota.php" method="POST">
        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota"
            maxlength="15" required>
        <p class="catatan">Hanya angka, maksimal 15 digit.</p>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap"
            maxlength="100" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
            maxlength="100" required>

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp"
            maxlength="13" required>
        <p class="catatan">Hanya angka, 10 sampai 13 digit.</p>

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota" required>
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4" required></textarea>

        <button type="submit">Daftar Anggota</button>
    </form>
</div>
</body>
</html>
