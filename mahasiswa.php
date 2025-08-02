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
            document.location.href = 'mahasiswa.php';
            </script>";
        exit;
    }
$title = 'Daftar Mahasiswa';

include 'layout/header.php'; // pastikan ini sudah include app.php dan database.php

// Gunakan koneksi dari database.php
$conn = $db;
      if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
      }


$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
      // ========================
      // 2. Ambil Jumlah Data Tabel (Barang, Mahasiswa, Pegawai, Akun)
      // ========================


      // fungsi aman ambil jumlah data
      function jumlahData($conn, $tabel) {
        $result = $conn->query("SELECT COUNT(*) AS total FROM $tabel");
        if ($result && $row = $result->fetch_assoc()) {
          return $row['total'];
        } else {
          return 0;
        }
      }
      // ambil jumlah dari tiap tabel
      $jumlah_barang    = jumlahData($conn, 'barang');
      $jumlah_mahasiswa = jumlahData($conn, 'mahasiswa');
      $jumlah_pegawai   = jumlahData($conn, 'pegawai');
      $jumlah_users     = jumlahData($conn, 'akun');
      // Query data prodi
      // Query data prodi
      $prodiQuery = $conn->query("SELECT prodi, COUNT(*) as jumlah FROM mahasiswa GROUP BY prodi");
      $labelProdi = [];
      $dataProdi = [];
      while ($row = $prodiQuery->fetch_assoc()) {
          $labelProdi[] = $row['prodi'];
          $dataProdi[] = $row['jumlah'];
      }

      // Query data jenis kelamin
      $jkQuery = $conn->query("SELECT jk, COUNT(*) as jumlah FROM mahasiswa GROUP BY jk");
      $labelJK = [];
      $dataJK = [];
      while ($row = $jkQuery->fetch_assoc()) {
          $labelJK[] = $row['jk'];
          $dataJK[] = $row['jumlah'];
      }
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="nav-icon fas fa-user-graduate mr-2"></i>Dashboard Data Mahasiswa</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">CRUD | R</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $jumlah_barang ?></h3>

                <p>Total Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $jumlah_pegawai ?></h3>

                <p>Total Pegawai</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-tie"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $jumlah_mahasiswa ?></h3>

                <p>Total Mahasiwa</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-graduate"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?= $jumlah_users ?></h3>

                <p>User Yang Terdaftar</p>
              </div>
              <div class="icon">
                <i class="fas fa-user"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- grafik -->
        <section class="content">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                      <h3 class="card-title"><i class="fas fa-chart-line  mr-3"></i>Grafik Data Mahasiswa</h3>
                      </div>

                      <style>
                        .chart-container {
                          position: relative;
                          width: 100%;
                          height: auto;
                        }

                        .chart-container canvas {
                          width: 100% !important;
                          height: auto !important;
                        }
                      </style>
                      <!-- /.card-header -->
                       <div class="container">
                            <!-- Grafik per Prodi -->
                            <div class="chart-box">
                              <h3 class="name-grafik-mahasiswa text-center">Jumlah Mahasiswa per Prodi</h3>
                              <div class="chart-container">
                                <canvas id="grafikProdi"></canvas>
                              </div>
                            </div>

                            <!-- Grafik per Jenis Kelamin -->
                            <div class="chart-box mt-4">
                              <h3 class="name-grafik-mahasiswa text-center">Jumlah Mahasiswa per Jenis Kelamin</h3>
                              <div class="chart-container">
                                <canvas id="grafikJK"></canvas>
                              </div>
                            </div>
                          </div>
                        <script>
                          // Data Prodi
                          const labelProdi = <?= json_encode($labelProdi); ?>;
                          const dataProdi = <?= json_encode($dataProdi); ?>;

                          // Data Jenis Kelamin
                          const labelJK = <?= json_encode($labelJK); ?>;
                          const dataJK = <?= json_encode($dataJK); ?>;

                          // Chart Prodi
                          new Chart(document.getElementById('grafikProdi'), {
                            type: 'bar',
                            data: {
                              labels: labelProdi,
                              datasets: [{
                                label: 'Jumlah Mahasiswa',
                                data: dataProdi,
                                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                              }]
                            },
                            options: {
                              responsive: true,
                              scales: {
                                y: {
                                  beginAtZero: true,
                                  ticks: {
                                    stepSize: 1,
                                    callback: function(value) {
                                      return value.toFixed(0); // Format angka sesuai kebutuhan
                                    }
                                  }
                                }
                              }
                            }
                          });

                          // Chart Jenis Kelamin
                          new Chart(document.getElementById('grafikJK'), {
                            type: 'bar',
                            data: {
                              labels: labelJK,
                              datasets: [{
                                label: 'Jumlah Mahasiswa',
                                data: dataJK,
                                backgroundColor: 'rgba(255, 159, 64, 0.6)',
                                borderColor: 'rgba(255, 159, 64, 1)',
                                borderWidth: 1
                              }]
                            },
                            options: {
                              responsive: true,
                              scales: {
                                y: {
                                  beginAtZero: true,
                                  ticks: {
                                    stepSize: 1,
                                    callback: function(value) {
                                      return value.toFixed(0); // Format angka sesuai kebutuhan
                                    }
                                  }
                                }
                              }
                            }
                          });
                        </script>
                      <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              <!-- /.container-fluid -->
            </section>
        <!-- grafik -->
         <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Mahasiswa</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3"><i class="fas fa-plus-circle me-2 pr-2"></i>Tambah</a>
                    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3"><i class="fas fa-file-excel pr-2"></i> Download Excel</a>
                    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3"><i class="fas fa-file-pdf pr-2"></i> Download Pdf</a>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="serverside"> 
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
                  </div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include 'layout/footer.php'; ?>