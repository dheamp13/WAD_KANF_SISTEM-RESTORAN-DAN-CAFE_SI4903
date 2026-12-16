<?php
include 'koneksi.php';

// Fitur Hapus/Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM meja WHERE id = $id");
    header("Location: Master meja area.php");
    exit();
}

// Ambil semua data dari tabel meja
$query = "SELECT * FROM meja ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Meja & Area</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 2000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }
            
        p {
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: bold;
            margin-right: 5px;
        }

        a:hover {
            color: #3498db;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ccc;
            margin-bottom: 20px;
        }

        h1, h2 {
            color: #2c3e50;
            text-align: center;
        }

        img {
            width: 1000px;
            height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        /* Class khusus untuk thumbnail gambar di tabel */
        .thumb-img {
            width: 50px !important;
            height: 50px !important;
            object-fit: cover;
            border-radius: 4px;
            margin: 0 auto !important;
            display: block;
        }

        .form-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            display: inline-block;
            text-align: center;
        }

        .btn-tambah {
            background-color: #27ae60;
            color: white !important;
        }

        .btn-tambah:hover {
            background-color: #219150;
        }

        .btn-sort {
            background-color: #2c3e50;
            margin-right: 5px;
            color: white !important;
        }

        .btn-sort:hover {
            background-color: #34495e;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .tabel-staff th, .tabel-shift th {
            background-color: #2c3e50;
            color: white;
        }

        .btn-detail {
            background-color: #2980b9;
            color: white !important;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.85em;
        }

        .btn-detail:hover {
            background-color: #2471a3;
        }

        .btn-hapus {
            background-color: #c0392b;
            color: white !important;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.85em;
            cursor: pointer;
        }

        .btn-hapus:hover {
            background-color: #a93226;
        }

        .btn-edit {
            background-color: #f39c12;
            color: white !important;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 0.85em;
        }

        .btn-edit:hover {
            background-color: #d68910;
        }
    </style>
</head>
<body>

    <h1>Master Meja & Area</h1>
    <hr>

    <div class="action-bar">
        <p><strong>Data Meja Restoran</strong></p>
        <a href="Tambah meja.php" class="btn btn-tambah" style="width: auto;">+ Tambah Meja</a>
    </div>

    <table class="tabel-staff">
        <thead>
            <tr>
                <th style="text-align: center;">No</th>
                <th>Nomor Meja</th>
                <th style="text-align: center;">Kapasitas</th>
                <th style="text-align: center;">Zona</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Gambar</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $nomor_meja = isset($row['nomor_meja']) ? $row['nomor_meja'] : (isset($row['nama_meja']) ? $row['nama_meja'] : '');
                    $zona       = isset($row['lokasi']) ? $row['lokasi'] : (isset($row['area']) ? $row['area'] : '');
            ?>
                <tr>
                    <td align="center"><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($nomor_meja); ?></strong></td>
                    <td align="center"><?= htmlspecialchars($row['kapasitas']); ?> Kursi</td>
                    <td align="center"><?= htmlspecialchars($zona); ?></td>
                    <td align="center"><?= htmlspecialchars($row['status']); ?></td>
                    <td align="center">
                        <?php if (!empty($row['gambar']) && file_exists($row['gambar'])) : ?>
                            <img src="<?= $row['gambar']; ?>" class="thumb-img" alt="Gambar Meja">
                        <?php else : ?>
                            <img src="OIP.jpeg" class="thumb-img" alt="Gambar Default">
                        <?php endif; ?>
                    </td>
                    <td align="center">
                        <a href="Edit meja.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="Master meja area.php?hapus=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="7" align="center">Belum ada data meja.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>