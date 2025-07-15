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
$title = 'Detail Mahasiswa';

include 'layout/header.php';
//mengambil data mahasiswa dari url
$id_mahasiswa = $_GET['id_mahasiswa'];

//Menampilkan data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");     
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper p-5">
    <table class="table table-bordered table-striped" id="table mt-3" > 
        <tr>
            <td>Nama</td>
            <td>: <?= $mahasiswa['nama']; ?></td>
        </tr>
        
        <tr>
            <td>Prodi</td>
            <td>: <?= $mahasiswa['prodi']; ?></td>
        </tr>

        <tr>
            <td>Jenis Kelamin</td>
            <td>: <?= $mahasiswa['jk']; ?></td>
        </tr>

        <tr>
            <td>Telepon</td>
            <td>: <?= $mahasiswa['telepon']; ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>: <?= $mahasiswa['alamat']; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td>: <?= $mahasiswa['email']; ?></td>
        </tr> 

        <tr>
            <td width="50%">Foto</td>
            <td>
                <a href="assets/img/<?= $mahasiswa['foto']?>">
                    <img src="assets/img/<?= $mahasiswa['foto']?>" alt="foto" width="50%">
                </a>
             </td>
        </tr> 
    </table>
    <a href="mahasiswa.php" class="btn btn-secondary btn-sm mb-3" style="float: right;">Kembali</a>
    </div>
  </div>
  <!-- /.content-wrapper -->
<?php include 'layout/footer.php'; ?>