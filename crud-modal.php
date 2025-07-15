<?php 
    session_start();
    // membatasi halaman sebelum login
    if (!isset($_SESSION["login"])) {
      echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
            </script>";
        exit;
      }
    $title = 'Daftar Akun';

    include 'layout/header.php';

    $data_akun = select("SELECT * FROM akun");

    $id_akun = $_SESSION['id_akun'];
    $data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");
    
    // Tambah akun
        if (isset($_POST['tambah'])) {
        if (create_akun($_POST) > 0) {
            echo "<script>
                    alert('Data Akun Berhasil Ditambahkan');
                    document.location.href = 'crud-modal.php';
                </script>";
        } else {
            echo "<script>
                    alert('Data Akun Gagal Ditambahkan');
                    document.location.href = 'crud-modal.php';
                </script>";
        }
    }
        // Tambah akun
        if (isset($_POST['ubah'])) {
        if (update_akun($_POST) > 0) {
            echo "<script>
                    alert('Data Akun Berhasil Diubah');
                    document.location.href = 'crud-modal.php';
                </script>";
        } else {
            echo "<script>
                    alert('Data Akun Gagal Diubah');
                    document.location.href = 'crud-modal.php';
                </script>";
        }
    }
?>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard Data Akun</h1>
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
                <h3>150</h3>

                <p>New Orders</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>53<sup style="font-size: 20px">%</sup></h3>

                <p>Bounce Rate</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>44</h3>

                <p>User Registrations</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>65</h3>

                <p>Unique Visitors</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
         <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Akun</h3>
                  </div> 
                  <!-- /.card-header -->
                  <div class="card-body">
                        <?php if ($_SESSION['level'] == 1) : ?>
                        <button type="button" class="btn btn-primary bm-2 mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah</button>
                        <?php endif; ?>
                            <table class="table table-bordered table-striped" id="example2"> 
                                <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Username</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Password</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php if ($_SESSION['level'] == 1) : ?>
                                    <?php foreach ($data_akun as $akun):?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center"><?= $akun['nama'] ?></td>
                                        <td class="text-center"><?= $akun['username'] ?></td>
                                        <td class="text-center"><?= $akun['email'] ?></td>
                                        <td class="text-center">Password Ter-enkripsi</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                                            <button type="button" class="btn btn-danger mb-1" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $akun['id_akun']; ?>">Hapus</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <!-- tampil data berdasarkan user login -->
                                        <?php foreach ($data_bylogin as $akun):?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center"><?= $akun['nama'] ?></td>
                                        <td class="text-center"><?= $akun['username'] ?></td>
                                        <td class="text-center"><?= $akun['email'] ?></td>
                                        <td class="text-center">Password Ter-enkripsi</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">Ubah</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>


                            <!-- Modal Tambah -->
                            <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Akun</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="post">
                                        <div class="mb-3">
                                            <label for="nama">Nama</label>
                                            <input type="text" name="nama" id="nama" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="username">Username</label>
                                            <input type="text" name="username" id="username" class="form-control" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="Password">Password</label>
                                            <input type="password" name="password" id="password" class="form-control" required minlength="8">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="level">Level</label>
                                            <select name="level" id="level" class="form-control" required>
                                                <option value="">-- Pilih level --</option>
                                                <option value="1">Admin</option>
                                                <option value="2">Operator Barang</option>
                                                <option value="3">Operator Mahasiswa</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                                    </div>
                                    </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Hapus -->
                            <?php foreach ($data_akun as $akun): ?>
                            <div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Hapus Akun</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Yakin ingin menghapus akun: <strong><?= htmlspecialchars($akun['nama']); ?></strong>?</p>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
                                </div>
                                </div>
                            </div>
                            </div>
                            <?php endforeach; ?>

                            <!-- Modal ubah -->

                            <?php foreach ($data_akun as $akun) : ?>

                            <div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title" id="exampleModalLabel">Ubah Akun</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="post">
                                        <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

                                        <div class="mb-3">
                                            <label for="nama">Nama</label>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $akun['nama']; ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="username">Username</label>
                                            <input type="text" name="username" id="username" class="form-control" value="<?= $akun['username']; ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" class="form-control" value="<?= $akun['email']; ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="Password">Password <small>(Masukkan password baru/lama)</small></label>
                                            <input type="password" name="password" id="password" class="form-control" required minlength="8">
                                        </div>
                                        

                                        <?php if ($_SESSION['level'] == 1) : ?>
                                        <div class="mb-3">
                                            <label for="level">Level</label>
                                            <select name="level" id="level" class="form-control" required>
                                                <?php $level = $akun['level']; ?>
                                                <option value="1" <?= $level == '1' ? 'selected' : null ?>>Admin</option>
                                                <option value="2" <?= $level == '2' ? 'selected' : null ?>>Operator Barang</option>
                                                <option value="2" <?= $level == '3' ? 'selected' : null ?>>Operator Mahasiswa</option>
                                            </select>
                                        </div>
                                        <?php else: ?>
                                            <input type="hidden" name="level" value="<?= $akun['level']; ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                        <button type="submit" name="ubah" class="btn btn-primary">Ubah</button>
                                    </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                      <?php endforeach; ?>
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