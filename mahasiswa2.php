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
      //membatasi halaman sesuai user login
    if ($_SESSION["level"] != 1 and $_SESSION["level"] != 3) {
        echo "<script>
            alert('Anda tidak memiliki hak akses');
            document.location.href = 'crud-modal.php';
            </script>";
        exit;
    }
$title = 'Daftar Mahasiswa';

include 'layout/header.php';

$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>
<div class="container mt-5">
    <h1>Data Mahasiswa</h1>
    <hr>
    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-1"><i class="fas fa-plus-circle me-2"></i>Tambah</a>
    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-1"><i class="fas fa-file-excel"></i> Download Excel</a>
    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-1"><i class="fas fa-file-pdf"></i> Download Pdf</a>
        <table class="table table-bordered table-striped" id="example" > 
            <thead>
              <tr class="text-center">
                <th class="text-center">No</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Prodi</th>
                <th class="text-center">Jenis Kelamin</th>
                <th class="text-center">Telepon</th>
                <th class="text-center">Email</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center"><?= $mahasiswa['nama']; ?></td>
                    <td class="text-center"><?= $mahasiswa['prodi']; ?></td>
                    <td class="text-center"><?= $mahasiswa['jk']; ?></td>
                    <td class="text-center"><?= $mahasiswa['telepon']; ?></td>
                    <td class="text-center"><?= $mahasiswa['email']; ?></td>
                    <td class="text-center" width="15%">
                        <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa'];?>" class="btn btn-success btn-sm">Detail</a>
                        <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa'];?>" class="btn btn-warning btn-sm">Ubah</a>
                        <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa'];?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php include 'layout/footer.php';