<?php
include 'koneksi.php';

// Tambah kategori
if (isset($_POST['simpan'])) {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori != '') {
        // Cek apakah kategori sudah ada
        $cek = mysqli_prepare($koneksi,
            "SELECT * FROM kategori WHERE nama_kategori = ?");

        mysqli_stmt_bind_param($cek, "s", $nama_kategori);
        mysqli_stmt_execute($cek);
        $hasil_cek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil_cek) == 0) {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO kategori (nama_kategori) VALUES (?)");

            mysqli_stmt_bind_param($stmt, "s", $nama_kategori);
            mysqli_stmt_execute($stmt);
        }
    }

    header("Location: kategori.php");
    exit;
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $stmt = mysqli_prepare($koneksi,
        "DELETE FROM kategori WHERE id_kategori = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: kategori.php");
    exit;
}

// Ambil data kategori
$data = mysqli_query($koneksi,
    "SELECT * FROM kategori ORDER BY id_kategori DESC");

// Hitung jumlah kategori
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kategori Produk - Pink Store</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff0f6;
    color: #6d2847;
}

.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #e84393, #b83280);
    color: white;
    padding: 20px;
    box-sizing: border-box;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 5px;
}

.sidebar p {
    text-align: center;
    font-size: 12px;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin: 8px 0;
    border-radius: 10px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #ffe4ef;
    color: #b83280;
}

.content {
    margin-left: 230px;
    padding: 30px;
}

h1 {
    color: #b83280;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 4px 12px rgba(200, 50, 120, 0.1);
}

.info {
    background: #fce4ec;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0 15px;
    border: 1px solid #e7a5c4;
    border-radius: 8px;
    box-sizing: border-box;
}

button {
    background: #d63384;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #ad2670;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th {
    background: #d63384;
    color: white;
    padding: 14px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #f5c6dc;
    text-align: center;
}

.btn-edit {
    background: #f0ad4e;
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    display: inline-block;
    margin: 3px;
}

.btn-edit:hover {
    background: #d99532;
}

.btn-hapus {
    background: #dc3545;
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    display: inline-block;
    margin: 3px;
}

.btn-hapus:hover {
    background: #b52a37;
}

@media(max-width: 700px) {
    .sidebar {
        width: 170px;
    }

    .content {
        margin-left: 170px;
        padding: 15px;
    }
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
    <a href="kategori.php" class="active">🌷 Kategori Produk</a>
</div>

<div class="content">

<h1>🌸 Kategori Produk</h1>
<p>Kelola kategori produk Pink Store</p>

<div class="info">
    🌷 Total Kategori:
    <b><?php echo $total; ?> kategori</b>
</div>

<div class="card">
    <h2>➕ Tambah Kategori Baru</h2>

    <form method="POST">
        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               placeholder="Masukkan nama kategori"
               required>

        <button type="submit" name="simpan">
            💗 Simpan Kategori
        </button>
    </form>
</div>

<div class="card">
    <h2>📋 Daftar Kategori</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?php echo $row['id_kategori']; ?></td>

            <td>
                <?php echo htmlspecialchars($row['nama_kategori']); ?>
            </td>

            <td>
                <a class="btn-edit"
                   href="edit_kategori.php?id=<?php echo $row['id_kategori']; ?>">
                   ✏️ Edit
                </a>

                <a class="btn-hapus"
                   href="kategori.php?hapus=<?php echo $row['id_kategori']; ?>"
                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                   🗑 Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</div>
</body>
</html>