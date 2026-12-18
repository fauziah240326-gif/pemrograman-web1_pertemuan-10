<?php
include 'koneksi.php';

// Tambah jenis pelanggan
if (isset($_POST['simpan'])) {
    $jenis = trim($_POST['jenis']);

    if ($jenis != '') {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO jenis_pelanggan (jenis) VALUES (?)");

        mysqli_stmt_bind_param($stmt, "s", $jenis);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: jenis_pelanggan.php");
            exit;
        } else {
            $pesan = "Jenis pelanggan sudah tersedia!";
        }
    }
}

// Hapus jenis pelanggan
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $stmt = mysqli_prepare($koneksi,
        "DELETE FROM jenis_pelanggan WHERE id_jenis = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: jenis_pelanggan.php");
    exit;
}

// Ambil data jenis pelanggan
$data = mysqli_query($koneksi,
    "SELECT * FROM jenis_pelanggan ORDER BY id_jenis DESC");

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jenis Pelanggan - Pink Store</title>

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
}

.btn-hapus {
    background: #dc3545;
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
}

.pesan {
    background: #fce4ec;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    color: #b83280;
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
    <a href="kategori.php">🌷 Kategori Produk</a>
    <a href="jenis_pelanggan.php" class="active">💗 Jenis Pelanggan</a>
</div>

<div class="content">

<h1>💗 Jenis Pelanggan</h1>
<p>Kelola jenis pelanggan Member dan Biasa di Pink Store</p>

<div class="info">
    💗 Total Jenis Pelanggan:
    <b><?php echo $total; ?> jenis</b>
</div>

<div class="card">
    <h2>➕ Tambah Jenis Pelanggan</h2>

    <?php if (isset($pesan)) { ?>
        <div class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST">
        <label>Nama Jenis Pelanggan</label>

        <input type="text"
               name="jenis"
               placeholder="Contoh: Member atau Biasa"
               required>

        <button type="submit" name="simpan">
            💗 Simpan Jenis
        </button>
    </form>
</div>

<div class="card">
    <h2>📋 Daftar Jenis Pelanggan</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Jenis Pelanggan</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?php echo $row['id_jenis']; ?></td>

            <td>
                <?php echo htmlspecialchars($row['jenis']); ?>
            </td>

            <td>
                <a class="btn-edit"
                   href="edit_jenis.php?id=<?php echo $row['id_jenis']; ?>">
                   ✏️ Edit
                </a>

                <a class="btn-hapus"
                   href="jenis_pelanggan.php?hapus=<?php echo $row['id_jenis']; ?>"
                   onclick="return confirm('Yakin ingin menghapus jenis pelanggan ini?')">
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