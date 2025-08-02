<?php 
    session_start();
    //membatasi halaman sebelum login
    if (!isset($_SESSION["login"])) {
      echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
            </script>";
        exit;
      }
$title = 'Kirim Email';
include 'layout/header.php'; // pastikan ini sudah include app.php dan database.php

// Gunakan koneksi dari database.php
$conn = $db;
      if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
      }


// if(isset($_POST['kirim'])) {
//     if(create_barang($_POST) > 0 ) {
//         echo "<script>
//         alert('Data Barang Berhasil Ditambahkan');
//         document.location.href = 'index.php';
//         </script>";
    
// } else {
//     echo "<script>
//         alert('Data Barang Gagal Ditambahkan');
//         document.location.href = 'index.php';
//         </script>";
// }
// }
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper p-5">
    <h1><i class="fas fa-envelope-open-text mr-2"></i>Kirim Email</h1>
    <form action="email-proses.php" method="post">
        <div class="mb-3">
            <label for="nama" class="form-label">Email Penerima</label>
            <input type="email" class="form-control" id="email penerima" name="email_penerima" placeholder="Email Penerima..." required>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject..." required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Pesan</label>
            <textarea name="pesan" id="pesan" cols="30" rows="10" class="form-control"></textarea>
        </div>

        <button name="kirim" type="submit" class="btn btn-primary mb-3" style="float:right; margin-left: 10px;">Kirim</button>
        <a href="index.php" type="button" class="btn btn-secondary mb-3" style="float:right;">Kembali</a>
        </form>
  </div>
  <!-- /.content-wrapper -->
<?php include 'layout/footer.php'; ?>