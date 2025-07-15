<?php 
    session_start();
    //membatasi halaman sebelum login
    if (!isset($_SESSION['login'])) {
      echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
            </script>";
        exit;
      }

    //membatasi halaman sebelum login user
    if ($_SESSION["level"] != 1 and $_SESSION['level'] != 2) {
      echo "<script>
            alert('Anda tidak memiliki hak akses');
            document.location.href = 'crud-modal.php';
            </script>";
        exit;
      }
    $title = 'Daftar Barang';

    include 'layout/header.php'; 

    $data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC");
?>

    <div class="container mt-5">
    <h1>Data Barang</h1>
    <hr>
    <a href="tambah-barang.php" type="button" class="btn btn-primary mb-1"><i class="fas fa-plus-circle me-2"></i>Tambah</a>
        <table class="table table-bordered table-striped" id="example"> 
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Jumlah</th>
                <th class="text-center">Harga</th>
                <th class="text-center">Barcode</th>
                <th class="text-center">Tanggal</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($data_barang as $barang) : ?>
              <tr class="text-center">
                <td class="text-center"><?= $no++; ?></td>

                <td><?= $barang['nama']; ?></td>

                <td class="text-center"><?= $barang['jumlah']; ?></td>

                <td>Rp. <?= number_format($barang['harga'], 0, '.','.'); ?></td>

                <td class="text-center">
                  <img src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>& print=true" alt="barcode"/>
                </td>

                <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
                
                <td width="15%" class="text-center">
                  <a href="ubah-barang.php?id_barang=<?= $barang['id_barang'];?>" type="button" class="btn btn-success">Ubah</a>
                  <a href="hapus-barang.php?id_barang=<?= $barang['id_barang'];?>" type="button" class="btn btn-danger" onclick="return confirm('Yakin Data Barang Akan Dihapus.');">Hapus</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php include 'layout/footer.php'; ?>