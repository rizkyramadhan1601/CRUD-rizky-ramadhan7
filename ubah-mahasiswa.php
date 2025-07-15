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
$title = 'Ubah Mahasiswa';
include 'layout/header.php'; 


if(isset($_POST['ubah'])) {
    if(update_mahasiswa($_POST) > 0 ) {
        echo "<script>
        alert('Data Mahasiswa Berhasil Diubah');
        document.location.href = 'Mahasiswa.php';
        </script>";
    
} else {
    echo "<script>
        alert('Data Mahasiswa Gagal Diubah');
        document.location.href = 'Mahasiswa.php';
        </script>";
}
}

//ambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

//query ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <div class="container p-5">
    <h1>Ubah Data Mahasiswa</h1>
    <form class="pb-5" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa'];?>">
        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto'];?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required value="<?= $mahasiswa['nama'];?>">
        </div>

        <div class="row">
            <div class="mb-3 col-6">
                <label for="prodi" class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-control" required>
                    <?php $prodi = $mahasiswa['prodi']; ?>
                    <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : null?>>Teknik Informatika</option>
                    <option value="Teknik Mesin"><?= $prodi == 'Teknik Mesin' ? 'selected' : null?>Teknik Mesin</option>
                    <option value="Teknik Listrik"><?= $prodi == 'Teknik Mesin' ? 'selected' : null?>Teknik Listrik</option>
                </select>
            </div>
        </div>

        <div class="mb-3 col-6">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select name="jk" id="jk" class="form-control" required>
                <?php $jk = $mahasiswa['jk']; ?>
                <option value="Laki-Laki" <?= $jk == 'Laki-Laki' ? 'selected' : null ?>>Laki-Laki</option>
                <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon....." required value="<?= $mahasiswa['telepon'];?>">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat"><?= $mahasiswa['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="email....." required value="<?= $mahasiswa['email'];?>">
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" placeholder="foto mahasiswa.....">
            <p>
                <small>Gambar Sebelumnya</small>
            </p>
            <img src="assets/img/<?= $mahasiswa['foto'];?>" alt="foto" width="10%">
        </div>
        <a href="mahasiswa.php" class="btn btn-secondary mb-3" style="float:right; margin-left: 10px;">Kembali</a>
        <button type="submit" name="ubah"  class="btn btn-primary mb-3" style="float:right;">ubah</button>
    </form>
    </div>
  </div>
  <!-- /.content-wrapper -->
<?php include 'layout/footer.php'; ?>