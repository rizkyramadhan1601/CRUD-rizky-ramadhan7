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
$title = 'Daftar Pegawai';

include 'layout/header.php'; // pastikan ini sudah include app.php dan database.php

// Gunakan koneksi dari database.php
$conn = $db;
      if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
      }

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

      $data_jabatan = [];
      $sql = "SELECT jabatan, COUNT(*) as jumlah FROM pegawai GROUP BY jabatan";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()) {
      $data_jabatan['label'][] = $row['jabatan'];
      $data_jabatan['jumlah'][] = $row['jumlah'];
}
?>
 <style>
  .chart-container {
    width: 100%;
    max-width: 600px;   /* bisa disesuaikan */
    height: 300px;       /* tinggi tetap agar proporsional */
    margin: 0 auto;
    position: relative;
  }

  @media (max-width: 576px) {
    .chart-container {
      height: 250px; /* lebih kecil di HP */
    }
  }
</style>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="nav-icon fas fa-user-graduate mr-2"></i>Dashboard Data Pegawai</h1>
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
                      <h3 class="card-title"><i class="fas fa-chart-line  mr-3"></i>Grafik Data Jabatan</h3>
                      </div>
                      <!-- /.card-header -->
                       <div class="chart-container" style="position: relative; width: 100%; max-width: 500px; height: auto; margin: auto;">
                          <canvas id="grafikJabatan"></canvas>
                        </div>
                      <script>
                        const ctxJabatan = document.getElementById('grafikJabatan').getContext('2d');
                        const grafikJabatan = new Chart(ctxJabatan, {
                          type: 'pie',
                          data: {
                            labels: <?= json_encode($data_jabatan['label']) ?>,
                            datasets: [{
                              label: 'Jumlah Pegawai',
                              data: <?= json_encode($data_jabatan['jumlah']) ?>,
                              backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                                'rgba(255, 159, 64, 0.7)'
                              ],
                              borderColor: '#fff',
                              borderWidth: 2
                            }]
                          },
                          options: {
                            responsive: true,
                            maintainAspectRatio: false  ,
                            plugins: {
                              title: {
                                display: true,
                                text: 'Distribusi Jabatan Pegawai'
                              },
                              legend: {
                                position: 'bottom'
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
         <br>
         <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Pegawai</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped"> 
                            <thead>
                            <tr class="text-center">
                                <th class="text-center">No</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Jabatan</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Telepon</th>
                                <th class="text-center">Alamat</th>
                            </tr>
                            </thead>
                            <tbody id="live_data">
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

<script>
$(document).ready(function() {
    setInterval(function() {
        getPegawai()
    }, 200); // request per 2 detik
});

function getPegawai() {
    $.ajax({
        url: "realtime-pegawai.php",
        type: "GET",
        success: function(response) {
            $('#live_data').html(response);
        }
    });
}
</script>

<?php include 'layout/footer.php'; ?>
