<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM meja WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nomor_meja = $_POST['nomor_meja'];
    $kapasitas  = $_POST['kapasitas'];
    $lokasi     = $_POST['lokasi'];
    $status     = $_POST['status'];

    $update_query = "UPDATE meja SET nomor_meja='$nomor_meja', kapasitas='$kapasitas', lokasi='$lokasi', status='$status' WHERE id='$id'";
    
    if (mysqli_query($koneksi, $update_query)) {
        header("Location: Master meja area.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Meja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: bold;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ccc;
            margin-bottom: 20px;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
        }

        .form-container {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-tambah {
            background-color: #27ae60;
            width: 100%;
            font-size: 16px;
        }

        .btn-tambah:hover {
            background-color: #219150;
        }

        .btn-sort {
            background-color: #2c3e50;
            color: white !important;
            padding: 8px 15px;
        }

        .btn-sort:hover {
            background-color: #34495e;
        }
    </style>
</head>
<body>

    <h1>Edit Data Meja</h1>
    <hr>

    <div class="form-container">
        <form action="" method="POST">
            <div class="form-group">
                <label>Nomor Meja:</label>
                <input type="text" name="nomor_meja" value="<?= htmlspecialchars($data['nomor_meja']); ?>" required>
            </div>

            <div class="form-group">
                <label>Kapasitas Kursi:</label>
                <select name="kapasitas" required>
                    <option value="2" <?= ($data['kapasitas'] == 2) ? 'selected' : ''; ?>>2 Kursi</option>
                    <option value="4" <?= ($data['kapasitas'] == 4) ? 'selected' : ''; ?>>4 Kursi</option>
                    <option value="8" <?= ($data['kapasitas'] == 8) ? 'selected' : ''; ?>>8 Kursi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Zonasi:</label>
                <select name="lokasi" required>
                    <option value="Indoor" <?= ($data['lokasi'] == 'Indoor') ? 'selected' : ''; ?>>Indoor</option>
                    <option value="VIP" <?= ($data['lokasi'] == 'VIP') ? 'selected' : ''; ?>>VIP</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status:</label>
                <select name="status" required>
                    <option value="Tersedia" <?= ($data['status'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="Terisi" <?= ($data['status'] == 'Terisi') ? 'selected' : ''; ?>>Terisi</option>
                    <option value="Reservasi" <?= ($data['status'] == 'Reservasi') ? 'selected' : ''; ?>>Reservasi</option>
                </select>
            </div>

            <input type="submit" name="update" value="Update Data" class="btn btn-tambah">
        </form>
    </div>

    <a href="Master meja area.php" class="btn btn-sort">&larr; Batal</a>

</body>
</html>