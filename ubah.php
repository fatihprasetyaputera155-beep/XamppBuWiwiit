<?php
require 'functions.php';

// Ambil ID dari URL
$id = $_GET["id"];
// Query data film berdasarkan ID
$sis = query("SELECT * FROM movie WHERE id = $id")[0];

if (isset($_POST["submit"])) {
    if (submit($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Cinema</title>
    <link rel="stylesheet" href="form.css">
   
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h1>Ubah Data Cinema</h1>

            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $sis['id']; ?>">
                <input type="hidden" name="gambarLama" value="<?= $sis['gambar']; ?>">
                <ul>
                    <li>
                        <label for="moviename">Movie Name :</label>
                        <input type="text" name="moviename" id="moviename"  required>
                    </li>
                    <li>
                        <label for="jadwal">Jadwal :</label>
                        <input type="date" name="jadwal" id="jadwal"  required>
                    </li>
                    <li>
                         <label for="Waktu">Waktu :</label>
                        <input type="time" name="jam" id="jam" required>
                    </li>
                    <li>
                        <label for="room">Room :</label>
                        <input type="text" name="room" id="room"  required>
                    </li>
                    <li>
                        <label for="harga">Harga Tiket :</label>
                        <input type="number" name="harga" id="harga"  required>
                    </li>
                    <li>
                        <label for="stok">Stok :</label>
                        <input type="number" name="stok" id="stok"  required>
                    </li>
                    <li>
                        <label for="gambar">Poster Film :</label><br>
                        <img src="img/<?= $sis['gambar']; ?>" width="100" style="margin-bottom: 10px;"><br>
                        <input type="file" name="gambar" id="gambar">
                    </li>
                    <li>
                        <button type="submit" name="submit">Ubah Data</button>
                    </li>
                </ul>
            </form>
        </div>

        <div class="back-link">
            <a href="index.php">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>