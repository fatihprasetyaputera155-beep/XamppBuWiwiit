<?php
require 'functions.php';

if (isset($_POST["tambah"])) {
    if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Cinema</title>
    <link rel="stylesheet" href="form.css">
    
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h1>Tambah Data Cinema</h1>
            
            <form action="" method="post" enctype="multipart/form-data">
                <ul>
                    <li>
                        <label for="moviename">Movie Name :</label>
                        <input type="text" name="moviename" id="moviename" required>
                    </li>
                    <li>
                        <label for="jadwal">Jadwal :</label>
                        <input type="date" name="jadwal" id="jadwal" required>
                    </li>
                    <li>
                        <label for="jam">Jam :</label>
                        <input type="time" name="jam" id="jam" required>
                    </li>
                    <li>
                        <label for="room">Room :</label>
                        <input type="text" name="room" id="room" required>
                    </li>
                    <li>
                        <label for="harga">Harga Tiket :</label>
                        <input type="number" name="harga" id="harga" required>
                    </li>
                     <li>
                        <label for="harga">Stok :</label>
                        <input type="number" name="stok" id="stok" required>
                    </li>
                    <li>
                        <label for="gambar">Poster Film :</label>
                        <input type="file" name="gambar" id="gambar">
                    </li>
                    <li>
                        <button type="submit" name="tambah">Tambah Data</button>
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