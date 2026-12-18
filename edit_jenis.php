<?php
include 'koneksi.php';

$id = intval($_GET['id'] ?? 0);

// Ambil data jenis pelanggan
$stmt = mysqli_prepare($koneksi,
    "SELECT * FROM jenis_pelanggan WHERE id_jenis = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Jenis pelanggan tidak ditemukan!");
}

// Proses update
if (isset($_POST['update'])) {
    $jenis = trim($_POST['jenis']);

    if ($jenis != '') {

        $cek = mysqli_prepare($koneksi,
            "SELECT id_jenis FROM jenis_pelanggan
             WHERE jenis = ? AND id_jenis != ?");

        mysqli_stmt_bind_param($cek, "si", $jenis, $id);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) == 0) {

            $update = mysqli_prepare($koneksi,
                "UPDATE jenis_pelanggan
                 SET jenis = ?
                 WHERE id_jenis = ?");

            mysqli_stmt_bind_param($update, "si", $jenis, $id);
            mysqli_stmt_execute($update);

            header("Location: jenis_pelanggan.php");
            exit;

        } else {
            $pesan = "Jenis pelanggan sudah tersedia!";
        }
    } else {
        $pesan = "Nama jenis pelanggan tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Jenis Pelanggan</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff0f6;
    color: #6d2847;
}

.container {
    max-width: 600px;
    margin: 70px auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(200, 50, 120, 0.15);
}

h1 {
    text-align: center;
    color: #b83280;
}

label {
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    margin: 12px 0 20px;
    border: 1px solid #e7a5c4;
    border-radius: 8px;
    box-sizing: border-box;
}

button {
    background: #d63384;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #ad2670;
}

.kembali {
    display: inline-block;
    margin-top: 20px;
    color: #b83280;
    text-decoration: none;
}

.pesan {
    background: #fce4ec;
    color: #b83280;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>💗 Edit Jenis Pelanggan</h1>

        <?php if (isset($pesan)) { ?>
            <div class="pesan">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Jenis Pelanggan</label>

            <input type="text"
                   name="jenis"
                   value="<?php echo htmlspecialchars($data['jenis']); ?>"
                   required>

            <button type="submit" name="update">
                💗 Update Jenis
            </button>

        </form>

        <a href="jenis_pelanggan.php" class="kembali">
            ⬅ Kembali
        </a>

    </div>
</div>

</body>
</html>