<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nomor_meja = $_POST['nomor_meja'];
    $kapasitas  = $_POST['kapasitas'];
    $lokasi     = $_POST['lokasi'];
    $status     = $_POST['status'];

    $query  = "INSERT INTO meja (nomor_meja, kapasitas, lokasi, status) VALUES ('$nomor_meja', '$kapasitas', '$lokasi', '$status')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: Master meja area.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Meja</title>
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

    <h1>Tambah Meja</h1>
    <hr>

    <div class="form-container">
        <form action="" method="POST">
            <div class="form-group">
                <label>Nomor Meja:</label>
                <input type="text" name="nomor_meja" placeholder="Contoh: M-01" required>
            </div>

            <div class="form-group">
                <label>Kapasitas Kursi:</label>
                <select name="kapasitas" required>
                    <option value="2">2 Kursi</option>
                    <option value="4">4 Kursi</option>
                    <option value="8">8 Kursi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Zonasi:</label>
                <select name="lokasi" required>
                    <option value="Indoor">Indoor</option>
                    <option value="VIP">VIP</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status:</label>
                <select name="status" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                    <option value="Reservasi">Reservasi</option>
                </select>
            </div>

            <input type="submit" name="submit" value="Simpan Meja" class="btn btn-tambah">
        </form>
    </div>

    <a href="Master meja area.php" class="btn btn-sort">&larr; Kembali</a>

</body>
</html>