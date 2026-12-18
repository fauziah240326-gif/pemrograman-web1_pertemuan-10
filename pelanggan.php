<?php
include 'koneksi.php';

$error = '';
$pesan = '';

// FUNGSI UNTUK MENGAMANAKAN TEKS
function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

// TAMBAH PELANGGAN
if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_handphone']);
    $id_jenis = (int) $_POST['id_jenis'];

    $query = mysqli_prepare($koneksi, "
        INSERT INTO pelanggan
        (id_jenis, nama_pelanggan, alamat, no_handphone)
        VALUES (?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $query,
        "isss",
        $id_jenis,
        $nama,
        $alamat,
        $no_hp
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $error = "Gagal menambahkan pelanggan!";
    }
}

// UPDATE PELANGGAN
if (isset($_POST['update'])) {

    $id = (int) $_POST['id_pelanggan'];
    $nama = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_handphone']);
    $id_jenis = (int) $_POST['id_jenis'];

    $query = mysqli_prepare($koneksi, "
        UPDATE pelanggan SET
        id_jenis = ?,
        nama_pelanggan = ?,
        alamat = ?,
        no_handphone = ?
        WHERE id_pelanggan = ?
    ");

    mysqli_stmt_bind_param(
        $query,
        "isssi",
        $id_jenis,
        $nama,
        $alamat,
        $no_hp,
        $id
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $error = "Gagal mengubah data pelanggan!";
    }
}

// HAPUS PELANGGAN
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id_pelanggan'];

    $query = mysqli_prepare($koneksi, "
        DELETE FROM pelanggan WHERE id_pelanggan = ?
    ");

    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $error = "Data gagal dihapus!";
    }
}

// AMBIL DATA UNTUK EDIT
$data_edit = null;

if (isset($_GET['edit'])) {

    $id_edit = (int) $_GET['edit'];

    $query_edit = mysqli_prepare($koneksi, "
        SELECT * FROM pelanggan
        WHERE id_pelanggan = ?
    ");

    mysqli_stmt_bind_param($query_edit, "i", $id_edit);
    mysqli_stmt_execute($query_edit);

    $hasil_edit = mysqli_stmt_get_result($query_edit);
    $data_edit = mysqli_fetch_assoc($hasil_edit);
}

// AMBIL DATA JENIS PELANGGAN
$query_jenis = mysqli_query($koneksi, "
    SELECT * FROM jenis_pelanggan
    ORDER BY id_jenis ASC
");

// AMBIL DATA PELANGGAN
$query_pelanggan = mysqli_query($koneksi, "
    SELECT pelanggan.*, jenis_pelanggan.jenis
    FROM pelanggan
    LEFT JOIN jenis_pelanggan
    ON pelanggan.id_jenis = jenis_pelanggan.id_jenis
    ORDER BY pelanggan.id_pelanggan DESC
");

// HITUNG TOTAL PELANGGAN
$total = mysqli_query($koneksi, "
    SELECT COUNT(*) AS jumlah FROM pelanggan
");

$total_pelanggan = mysqli_fetch_assoc($total)['jumlah'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Pelanggan</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #fff4f8;
    color: #633b50;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #e879a7, #c94d83);
    padding: 25px 18px;
    color: white;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    font-size: 12px;
    margin-bottom: 35px;
    letter-spacing: 2px;
}

.sidebar a {
    display: block;
    padding: 14px;
    margin-bottom: 10px;
    color: white;
    text-decoration: none;
    border-radius: 10px;
}

.sidebar a:hover,
.sidebar a.active {
    background: white;
    color: #c94d83;
}

/* MAIN */
.main {
    margin-left: 230px;
    padding: 30px;
}

h1 {
    color: #c94d83;
    margin-bottom: 8px;
}

.deskripsi {
    color: #a17a8d;
    margin-bottom: 25px;
}

/* CARD */
.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 12px #f0c9da;
    margin-bottom: 25px;
}

.card h2 {
    color: #c94d83;
    margin-top: 0;
}

/* FORM */
.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #92556f;
}

input,
textarea,
select {
    width: 100%;
    padding: 11px;
    border: 1px solid #e8b4ca;
    border-radius: 8px;
    background: #fff9fc;
}

textarea {
    height: 85px;
    resize: vertical;
}

input:focus,
textarea:focus,
select:focus {
    outline: none;
    border-color: #d34d87;
}

/* BUTTON */
button,
.btn {
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-pink {
    background: #d34d87;
}

.btn-pink:hover {
    background: #b63870;
}

.btn-edit {
    background: #e6a14b;
}

.btn-hapus {
    background: #df6680;
}

.btn-kembali {
    background: #b28ba0;
}

/* TABLE */
.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #d34d87;
    color: white;
    padding: 13px;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #f1d5e1;
}

tr:hover {
    background: #fff4f8;
}

.aksi {
    display: flex;
    gap: 6px;
    justify-content: center;
}

.total {
    background: #fce1ed;
    color: #b63870;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: bold;
}

.error {
    padding: 12px;
    background: #ffe0e8;
    color: #a52d58;
    border-radius: 8px;
    margin-bottom: 15px;
}

.member {
    background: #fce1ed;
    color: #c94d83;
    padding: 6px 10px;
    border-radius: 20px;
}

.biasa {
    background: #eee3f5;
    color: #80579a;
    padding: 6px 10px;
    border-radius: 20px;
}

@media(max-width: 800px) {
    .sidebar {
        width: 170px;
    }

    .main {
        margin-left: 170px;
        padding: 15px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>🌸 Pink Store</h2>
    <p class="subtitle">ADMIN PANEL</p>

    <a href="index.php">🏠 Dashboard</a>
    <a href="produk.php">📦 Daftar Produk</a>
    <a href="tambah.php">➕ Tambah Produk</a>
    <a href="pelanggan.php" class="active">👥 Data Pelanggan</a>
    <a href="kategori.php">🌷 Kategori Produk</a>
    <a href="jenis_pelanggan.php">💗 Jenis Pelanggan</a>

</div>

<!-- MAIN -->
<div class="main">

    <h1>🌸 Data Pelanggan</h1>
    <p class="deskripsi">Kelola data pelanggan Member dan Biasa.</p>

    <?php if ($error != '') { ?>
        <div class="error">
            <?= aman($error); ?>
        </div>
    <?php } ?>

    <!-- TOTAL -->
    <div class="total">
        👥 Total Pelanggan:
        <?= $total_pelanggan; ?> orang
    </div>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card">

        <?php if ($data_edit) { ?>

            <h2>✏️ Edit Pelanggan</h2>

        <?php } else { ?>

            <h2>➕ Tambah Pelanggan Baru</h2>

        <?php } ?>

        <form method="POST">

            <?php if ($data_edit) { ?>

                <input type="hidden"
                       name="id_pelanggan"
                       value="<?= $data_edit['id_pelanggan']; ?>">

            <?php } ?>

            <div class="form-group">
                <label>Nama Pelanggan</label>

                <input type="text"
                       name="nama_pelanggan"
                       value="<?= aman($data_edit['nama_pelanggan'] ?? ''); ?>"
                       placeholder="Masukkan nama pelanggan"
                       required>
            </div>

            <div class="form-group">
                <label>Alamat</label>

                <textarea name="alamat"
                          placeholder="Masukkan alamat pelanggan"
                          required><?= aman($data_edit['alamat'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Nomor Handphone</label>

                <input type="text"
                       name="no_handphone"
                       value="<?= aman($data_edit['no_handphone'] ?? ''); ?>"
                       placeholder="Contoh: 081234567890"
                       required>
            </div>

            <div class="form-group">
                <label>Jenis Pelanggan</label>

                <select name="id_jenis" required>

                    <option value="">-- Pilih Jenis --</option>

                    <?php
                    mysqli_data_seek($query_jenis, 0);

                    while ($jenis = mysqli_fetch_assoc($query_jenis)) {
                    ?>

                        <option value="<?= $jenis['id_jenis']; ?>"
                            <?= (isset($data_edit['id_jenis']) &&
                            $data_edit['id_jenis'] == $jenis['id_jenis'])
                            ? 'selected' : ''; ?>>

                            <?= aman($jenis['jenis']); ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <?php if ($data_edit) { ?>

                <button type="submit" name="update" class="btn-pink">
                    💗 Update Pelanggan
                </button>

                <a href="pelanggan.php" class="btn btn-kembali">
                    Batal
                </a>

            <?php } else { ?>

                <button type="submit" name="tambah" class="btn-pink">
                    💗 Simpan Pelanggan
                </button>

            <?php } ?>

        </form>

    </div>

    <!-- TABEL PELANGGAN -->
    <div class="card">

        <h2>📋 Daftar Pelanggan</h2>

        <div class="table-container">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>No. Handphone</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($query_pelanggan)) { ?>

                <tr>

                    <td><?= $row['id_pelanggan']; ?></td>

                    <td><?= aman($row['nama_pelanggan']); ?></td>

                    <td><?= aman($row['alamat']); ?></td>

                    <td><?= aman($row['no_handphone']); ?></td>

                    <td>
                        <?php if ($row['jenis'] == 'Member') { ?>

                            <span class="member">
                                💗 Member
                            </span>

                        <?php } else { ?>

                            <span class="biasa">
                                Biasa
                            </span>

                        <?php } ?>
                    </td>

                    <td>
                        <div class="aksi">

                            <a href="pelanggan.php?edit=<?= $row['id_pelanggan']; ?>"
                               class="btn btn-edit">
                                ✏️ Edit
                            </a>

                            <form method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                <input type="hidden"
                                       name="id_pelanggan"
                                       value="<?= $row['id_pelanggan']; ?>">

                                <button type="submit"
                                        name="hapus"
                                        class="btn-hapus">
                                    🗑️ Hapus
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>