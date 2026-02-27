<?php 
require 'functions.php';
$bioskop = query("SELECT * FROM movie ORDER BY id DESC "); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bioskop - Daftar Film</title>
    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

body {
    background: #f5f7fa;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* ===== CONTAINER UTAMA ===== */
.main-container {
    width: 100%;
    max-width: 1400px;
    background: #ffffff;
    border-radius: 28px;
    box-shadow: 0 20px 40px -12px rgba(0, 20, 30, 0.15);
    overflow: hidden;
    transition: all 0.2s ease;
}

/* ===== HEADER ===== */
.header {
    background: linear-gradient(138deg, #ffffff 0%, #f9fcff 100%);
    border-bottom: 1px solid #e9edf4;
    padding: 36px 32px 28px;
    text-align: center;
}

.header h1 {
    font-size: 2.4rem;
    font-weight: 600;
    color: #0b2539;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
}

.header h3 {
    font-size: 1rem;
    font-weight: 400;
    color: #5f7d9c;
    letter-spacing: 0.02em;
}

/* ===== BODY TABEL ===== */
.body {
    padding: 32px 28px;
}

.table-container {
    border-radius: 20px;
    border: 1px solid #eef2f6;
    overflow-x: auto;
    background: #ffffff;
}

/* ===== TABEL MODERN ===== */
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
    font-size: 0.95rem;
}

/* Header tabel */
th {
    background: #f8fbfe;
    color: #23456b;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 20px 16px;
    border-bottom: 2px solid #dde5ed;
    white-space: nowrap;
}

/* Sel biasa */
td {
    padding: 20px 16px;
    border-bottom: 1px solid #eef2f7;
    color: #1c3a5c;
    vertical-align: middle;
}

/* Baris terakhir tanpa border */
tr:last-child td {
    border-bottom: none;
}

/* Efek hover baris */
tr:hover td {
    background-color: #f6faff;
    transition: background 0.15s;
}

/* Zebra stripping lembut (opsional) */
tr:nth-child(even) td {
    background-color: #fafcff;
}

/* ===== POSTER ===== */
td img {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 30, 50, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    object-fit: cover;
    width: 70px;
    height: 90px;
}

td img:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0, 60, 100, 0.15);
}

/* ===== TOMBOL AKSI ===== */
.ubah-btn, .hapus-btn {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 40px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.15s ease;
    margin: 0 4px;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
}

.ubah-btn {
    background: #eef2fa;
    color: #2d5a9a;
}

.ubah-btn:hover {
    background: #e1e9f5;
    color: #1d3d6b;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 70, 150, 0.1);
}

.hapus-btn {
    background: #fef0f0;
    color: #b13e3e;
}

.hapus-btn:hover {
    background: #fde0e0;
    color: #8b2c2c;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(180, 40, 40, 0.08);
}

/* ===== TOMBOL TAMBAH DATA ===== */
.kontener {
    background: #ffffff;
    border-top: 1px solid #eef2f6;
    padding: 28px 24px 36px;
    text-align: center;
}

.tambah-btn {
    display: inline-block;
    background: #1b4e7a;
    color: white;
    text-decoration: none;
    padding: 14px 38px;
    border-radius: 60px;
    font-size: 0.95rem;
    font-weight: 500;
    letter-spacing: 0.01em;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 8px 18px -6px rgba(20, 80, 140, 0.3);
    border: none;
    cursor: pointer;
}

.tambah-btn:hover {
    background: #113a5c;
    transform: translateY(-3px);
    box-shadow: 0 14px 26px -8px rgba(20, 70, 130, 0.4);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1000px) {
    .main-container {
        max-width: 95%;
    }
    .header h1 {
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    body {
        padding: 12px;
    }
    .header {
        padding: 28px 20px;
    }
    .header h1 {
        font-size: 1.8rem;
    }
    .body {
        padding: 24px 16px;
    }
    th, td {
        padding: 14px 10px;
        font-size: 0.85rem;
    }
    .tambah-btn {
        padding: 12px 30px;
        font-size: 0.9rem;
    }
    .ubah-btn, .hapus-btn {
        padding: 6px 14px;
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .main-container {
        border-radius: 20px;
    }
    .header h1 {
        font-size: 1.5rem;
    }
    .header h3 {
        font-size: 0.85rem;
    }
    .tambah-btn {
        width: 100%;
        max-width: 280px;
    }
}

/* ===== ANIMASI HALUS UNTUK ROW ===== */
@keyframes fadeRow {
    from {
        opacity: 0;
        transform: translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

tr {
    animation: fadeRow 0.2s ease-out forwards;
    animation-delay: calc(var(--row-index) * 0.02s);
}
</style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <h1> Daftar Film Bioskop</h1>
            <h3>Selamat Bergabung di Sistem Admin</h3>
        </div>

        <div class="body">
            <div class="table-container">
                <table>
                    <tr>
                        <th>Id</th>                                        
                        <th>Poster</th>
                        <th>Nama Film</th>
                        <th>Jadwal/Jam</th>
                        <th>Ruangan</th>
                        <th>Harga Tiket</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                   
                    <?php $i = 1; ?>
                    <?php foreach ($bioskop as $row) : ?>
                        <tr style="--row-index: <?= $i ?>">
                            <td><?= $i; ?></td>
                            <td>
                                <img src="img/<?= $row['gambar']; ?>" 
                                     alt="<?= $row['moviename']; ?>" 
                                     width="80" height="100" 
                                     style="border-radius: 5px; object-fit: cover;">
                            </td>
                            <td><?= $row["moviename"] ?></td>
                            <td><?= $row["jadwal"] ?> /
                                <?= $row["jam"] ?></td>
                            <td><?= $row["room"] ?></td>
                            <td><?= isset($row["harga"]) ? 'Rp ' . number_format($row["harga"], 0, ',', '.') : '-' ?></td>
                            <td><?= $row["stok"] ?></td>
                            <td>
                                <a href="ubah.php?id=<?= $row["id"] ?>" class="ubah-btn">Ubah</a>
                                <a href="hapus.php?id=<?= $row["id"] ?>"
                                onclick="return confirm('Yakin ingin menghapus film ini?');"
                                class="hapus-btn">Hapus</a>
                            </td>
                        </tr>
                        <?php $i++; ?>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="kontener">
            <a href="tambah.php" class="tambah-btn">Tambah Data Film</a>
        </div>
    </div>
</body>
</html>