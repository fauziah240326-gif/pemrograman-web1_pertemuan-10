<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT produk.*, kategori.nama_kategori AS kategori
    FROM produk
    LEFT JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
    ORDER BY produk.id_produk DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Produk Pink Store</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff0f6;
    color: #633b50;
}

.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(#d65c91, #f0a6c6);
    padding: 20px;
    box-sizing: border-box;
}

.sidebar h2 {
    color: white;
    text-align: center;
}

.sidebar p {
    color: white;
    text-align: center;
}

.sidebar a {
    display: block;
    padding: 13px;
    margin: 8px 0;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.sidebar a:hover {
    background: #bd477a;
}

.main {
    margin-left: 230px;
    padding: 30px;
}

h1 {
    color: #c94e83;
}

.tambah {
    display: inline-block;
    margin-bottom: 20px;
    padding: 12px 18px;
    background: #e77eaa;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.tambah:hover {
    background: #c94e83;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 12px #f0c9da;
}

th {
    background: #e77eaa;
    color: white;
    padding: 15px;
}

td {
    padding: 13px;
    text-align: center;
    border: 1px solid #f3d5e2;
}

tr:hover {
    background: #fff5f9;
}

.edit {
    background: #f4b5d0;
    color: #813b5c;
    padding: 7px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.hapus {
    background: #d85d89;
    color: white;
    padding: 7px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.kosong {
    padding: 20px;
    text-align: center;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>🌸 Pink Store</h2>
    <p>ADMIN PANEL</p>

    <a href="index.php">🏠 Dashboard</a>
    <a href="produk.php">📦 Daftar Produk</a>
    <a href="tambah.php">➕ Tambah Produk</a>
    <a href="pelanggan.php">👥 Data Pelanggan</a>
    <a href="kategori.php">🌷 Kategori Produk</a>
    <a href="jenis_pelanggan.php">💗 Jenis Pelanggan</a>
</div>

<div class="main">

<h1>🌸 Daftar Produk</h1>

<a href="tambah.php" class="tambah">
    ➕ Tambah Produk Baru
</a>

<table>

<tr>
    <th>Nama Produk</th>
    <th>Merek</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($query) > 0) { ?>

    <?php while ($row = mysqli_fetch_assoc($query)) { ?>

    <tr>
        <td><?= htmlspecialchars($row['nama_produk']); ?></td>

        <td><?= htmlspecialchars($row['merek']); ?></td>

        <td><?= htmlspecialchars($row['kategori'] ?? '-'); ?></td>

        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>

        <td><?= htmlspecialchars($row['stok']); ?></td>

        <td>
            <a href="edit.php?id=<?= $row['id_produk']; ?>" class="edit">
                ✏️ Edit
            </a>

            <a href="hapus.php?id=<?= $row['id_produk']; ?>"
               class="hapus"
               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                🗑 Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

<?php } else { ?>

    <tr>
        <td colspan="6" class="kosong">
            Belum ada produk. Silakan tambah produk terlebih dahulu.
        </td>
    </tr>

<?php } ?>

</table>

</div>

</body>
</html>