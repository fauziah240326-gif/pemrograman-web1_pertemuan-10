
<?php
include 'koneksi.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO users (username, password) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin berhasil dibuat!";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>
