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
      // ========================
      // 2. Ambil Jumlah Data Tabel (Barang, Mahasiswa, Pegawai, Akun)
      // ========================

      $host = "localhost";
      $user = "root";
      $pass = "";
      $db   = "crud-php";

      $conn = new mysqli($host, $user, $pass, $db);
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

      // ambil data
      $jumlah_barang    = jumlahData($conn, 'barang');
      $jumlah_mahasiswa = jumlahData($conn, 'mahasiswa');
      $jumlah_pegawai   = jumlahData($conn, 'pegawai');
      $jumlah_users     = jumlahData($conn, 'akun');

      $data = ['label' => [], 'jumlah_barang' => [], 'rata_harga' => []];

      $sql = "SELECT nama, SUM(jumlah) AS jumlah_barang, AVG(harga) AS rata_harga
              FROM barang
              GROUP BY nama";

      $result = $conn->query($sql);

      while ($row = $result->fetch_assoc()) {
          $data['label'][] = $row['nama'];
          $data['jumlah_barang'][] = (int)$row['jumlah_barang'];
          $data['rata_harga'][] = (int)$row['rata_harga'];
      }

      // ========================
      // 3. Batasi akses berdasarkan level user
      // ========================
      if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
        echo "<script>
                alert('Anda tidak memiliki hak akses');
                document.location.href = 'crud-modal.php';
              </script>";
        exit;
      }

    //membatasi halaman sebelum login user
    if ($_SESSION["level"] != 1 and $_SESSION["level"] != 2) {
      echo "<script>
            alert('Anda tidak memiliki hak akses');
            document.location.href = 'crud-modal.php';
            </script>";
        exit;
      }
    $title = 'Daftar Barang';

    include 'layout/header.php'; 

    if (isset($_POST['filter'])) {
      $tgl_awal = strip_tags($_POST['tgl_awal'] . " 00:00:00");
      $tgl_akhir = strip_tags($_POST['tgl_akhir'] . " 23:59:59");

    // query filter data
      $data_barang = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
        // query tampil seluruh data
    }else{
      //query tampil data dengan pagination
      $jumlahDataPerhalaman = 10;
      $jumlahData = count(select("SELECT * FROM barang"));
      $jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
      $halamanAktif = (isset($_GET['halaman']) ? $_GET['halaman'] : 1);
      $awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;
      $data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
    }
    
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="nav-icon fas fa-box mr-2"></i>Dashboard Data Barang</h1>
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
                      <h3 class="card-title"><i class="fas fa-chart-line mr-3"></i>Grafik Rata Rata Harga Barang</h3>
                      </div>
                      <!-- /.card-header -->
                      <canvas id="grafikHarga" width="450" height="150"></canvas>

                      <script>
                        const ctx = document.getElementById('grafikHarga').getContext('2d');
                        const grafikHarga = new Chart(ctx, {
                          data: {
                            labels: <?= json_encode($data['label']) ?>,
                            datasets: [
                              {
                                label: 'Jumlah Barang',
                                type: 'bar',
                                data: <?= json_encode($data['jumlah_barang']) ?>,
                                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1,
                                yAxisID: 'y',
                                borderRadius: 10,
                              },
                              {
                                label: 'Harga Rata-rata (Rp)',
                                type: 'line',
                                data: <?= json_encode($data['rata_harga']) ?>,
                                borderColor: 'rgba(255, 99, 132, 1)',
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                tension: 0.3,
                                yAxisID: 'y1',
                                borderRadius: 10,
                              }
                            ]
                          },
                          options: {
                            responsive: true,
                            plugins: {
                              title: {
                                display: true,
                                text: 'Grafik Jumlah & Harga Rata-rata Barang'
                              },
                              tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                  label: function(context) {
                                    if (context.dataset.label === 'Harga Rata-rata (Rp)') {
                                      return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    } else {
                                      return context.dataset.label + ': ' + context.parsed.y;
                                    }
                                  }
                                }
                              }
                            },
                            interaction: {
                              mode: 'index',
                              intersect: false
                            },
                            scales: {
                              y: {
                                beginAtZero: true,
                                position: 'left',
                                title: {
                                  display: true,
                                  text: 'Jumlah Barang'
                                }
                              },
                              y1: {
                                beginAtZero: true,
                                position: 'right',
                                grid: {
                                  drawOnChartArea: false
                                },
                                title: {
                                  display: true,
                                  text: 'Harga (Rp)'
                                },
                                ticks: {
                                  callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                  }
                                }
                              }
                            }
                          }
                        });
                      </script>
                      <!-- grafik -->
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
                    <h3 class="card-title">Data Barang</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <a href="tambah-barang.php" class="btn btn-primary btn-sm bm-2 mb-2"><i class="fas fa-plus-circle mr-1"></i>Tambah Barang</a>
                    <button type="button" class="btn btn-success btn-sm mb-2" data-toggle="modal" data-target="#modalFilter">
                      <i class="fas fa-search">Filter Data</i>
                    </button>
                    <table class="table table-bordered table-striped">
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
                    <br>
                    <nav aria-label="Page navigation example">
                      <ul class="pagination">
                          <?php if ($halamanAktif > 1) : ?>
                              <li class="page-item">
                                  <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous">
                                      <span aria-hidden="true">&laquo;</span>
                                  </a>
                              </li>
                          <?php endif; ?>

                          <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                              <?php if ($i == $halamanAktif) : ?>
                                  <li class="page-item active"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
                              <?php else : ?>
                                  <li class="page-item"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
                              <?php endif; ?>
                          <?php endfor; ?>

                          <?php if ($halamanAktif < $jumlahHalaman) : ?>
                              <li class="page-item">
                                  <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Next">
                                      <span aria-hidden="true">&raquo;</span>
                                  </a>
                              </li>
                          <?php endif; ?>
                      </ul>
                    </nav>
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
  <?php include 'layout/footer.php'; ?>
    <!-- Modal Filter -->
    <div class="modal fade" id="modalFilter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="exampleModalLabel">Filter Data</h5>
            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
              <span arial-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" method="post">
                  <div class="form-group">
                      <label for="tgl_awal">Tanggal Awal</label>
                      <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                  </div>

                  <div class="form-group">
                      <label for="tgl_akhir">Tanggal Akhir</label>
                      <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-success btn-sm" name="filter">Submit</button>
                  </div>
              </form>
            </div>
        </div>
    </div>
  <!-- /.content-wrapper -->
