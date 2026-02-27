<?php
//koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "bioskop");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// FUNGSI UPLOAD GAMBAR
function upload() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    
    // cek apakah tidak ada gambar yang diupload
    if($error === 4) {
        return 'default.jpg';
    }
    
    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    
    if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
              </script>";
        return false;
    }
    
    // cek ukuran gambar (max 2MB)
    if($ukuranFile > 2000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar! Maksimal 2MB.');
              </script>";
        return false;
    }
    
    // generate nama gambar baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;
    
    // pindahkan gambar ke folder img
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);
    
    return $namaFileBaru;
}

function tambah($data) {
    global $conn;

    $moviename = htmlspecialchars($data["moviename"]);
    $jadwal = htmlspecialchars($data["jadwal"]);
    $jam = htmlspecialchars($data["jam"]);
    $room = htmlspecialchars($data["room"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    
    // upload gambar
    $gambar = upload();
    if(!$gambar) {
        return false;
    }
    
    $query = "INSERT INTO movie VALUES
                ('', '$moviename', '$jadwal', '$jam', '$room', '$harga', '$stok', '$gambar')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;
    
    // ambil nama gambar sebelum hapus data
    $result = mysqli_query($conn, "SELECT gambar FROM movie WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    $gambar = $row['gambar'];
    
    // hapus file gambar jika bukan default
    if($gambar != 'default.jpg') {
        unlink("img/$gambar");
    }
    
    mysqli_query($conn, "DELETE FROM movie WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function submit($data) {
    global $conn;

    $id = $data["id"];
    $moviename = htmlspecialchars($data["moviename"]);
    $jadwal = htmlspecialchars($data["jadwal"]);
    $jam = htmlspecialchars($data["jam"]);
    $room = htmlspecialchars($data["room"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $gambarLama = htmlspecialchars($data["gambarLama"]);
    
    // cek apakah user upload gambar baru
    if($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
        if(!$gambar) {
            return false;
        }
        // hapus gambar lama jika bukan default
        if($gambarLama != 'default.jpg') {
            unlink("img/$gambarLama");
        }
    }

    $query = "UPDATE movie SET
                moviename = '$moviename',
                jadwal = '$jadwal',
                jam = '$jam',
                room = '$room',
                harga = '$harga',
                stok = '$stok',
                gambar = '$gambar'
              WHERE id = $id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}
?>