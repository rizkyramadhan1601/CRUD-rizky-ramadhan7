<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "crud-php");

// Username yang mau di-reset
$username = 'admin';

// Password baru
$password_baru = 'admin123';

// Hash password baru
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

// Update ke database
$query = "UPDATE akun SET password = '$hash' WHERE username = '$username'";
$result = $koneksi->query($query);

if ($result) {
    echo "Password berhasil di-reset jadi: admin123";
} else {
    echo "Gagal reset: " . $koneksi->error;
}
?>
