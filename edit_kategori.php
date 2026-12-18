<?php
include 'koneksi.php';

// Ambil ID kategori
$id = intval($_GET['id'] ?? 0);

// Ambil data kategori yang akan diedit
$stmt = mysqli_prepare($koneksi,
    "SELECT * FROM kategori WHERE id_kategori = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kategori = mysqli_fetch_assoc($result);

// Jika kategori tidak ditemukan
if (!$kategori) {
    echo "Kategori tidak ditemukan!";
    exit;
}

// Proses update kategori
if (isset($_POST['update'])) {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori != '') {

        // Cek nama kategori yang sama
        $cek = mysqli_prepare($koneksi,
            "SELECT id_kategori FROM kategori
             WHERE nama_kategori = ? AND id_kategori != ?");

        mysqli_stmt_bind_param($cek, "si", $nama_kategori, $id);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) == 0) {

            // Update data
            $update = mysqli_prepare($koneksi,
                "UPDATE kategori
                 SET nama_kategori = ?
                 WHERE id_kategori = ?");

            mysqli_stmt_bind_param($update, "si",
                $nama_kategori, $id);

            mysqli_stmt_execute($update);

            header("Location: kategori.php");
            exit;

        } else {
            $pesan = "Nama kategori tersebut sudah tersedia!";
        }

    } else {
        $pesan = "Nama kategori tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kategori - Pink Store</title>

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

        <h1>🌸 Edit Kategori</h1>

        <?php if (isset($pesan)) { ?>
            <div class="pesan">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>"
                   required>

            <button type="submit" name="update">
                💗 Update Kategori
            </button>

        </form>

        <a href="kategori.php" class="kembali">
            ⬅ Kembali ke Daftar Kategori
        </a>

    </div>
</div>

</body>
</html>