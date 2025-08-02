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
$title = 'Ubah Barang';

include 'layout/header.php'; 

//mengambil id_barang dari url
$id_barang = (int)$_GET['id_barang'];

$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

//cek tombol tambah apakah sudah ditekan atau belum
if(isset($_POST['ubah'])) {
    if(update_barang($_POST) > 0 ) {
        echo "<script>
        alert('Data Barang Berhasil Diubah');
        document.location.href = 'index.php';
        </script>";
    
} else {
    echo "<script>
        alert('Data Barang Gagal Diubah');
        document.location.href = 'index.php';
        </script>";
}
}
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper p-5">
    <div class="container p-5">
    <h1>Ubah Data Barang</h1>
    <form action="" method="post">
        <input type="hidden" name="id_barang" value="<?= $barang['id_barang'];?>">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= $barang['nama'];?>" placeholder="Nama Barang..." required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Barang</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= $barang['jumlah']; ?>" placeholder="Jumlah Barang..." required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga Barang</label>
            <input type="number" class="form-control" id="harga" name="harga" value="<?= $barang['harga'];?>" placeholder="Harga Barang..." required>
        </div>
        <button name="ubah" type="submit" class="btn btn-primary" style="float:right; margin-left: 10px;">Ubah</button>
        <a href="index.php" type="button" class="btn btn-secondary mb-3" style="float:right;">Kembali</a>
        </form>
    </div>
  </div>
  <!-- /.content-wrapper -->
<?php include 'layout/footer.php'; ?>