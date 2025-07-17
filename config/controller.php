<?php
// fungsi read
function select ($query)
{
  global $db;

  $result = mysqli_query($db, $query);
  $rows = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
  }
  return $rows;
}

$data_barang = select("SELECT * FROM barang");  

//Menambahkan data barang
function create_barang($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $jumlah = strip_tags($post['jumlah']);
    $harga = strip_tags($post['harga']);
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang VALUE (null, '$nama', '$jumlah', '$harga','$barcode', CURRENT_TIMESTAMP())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi mengubah data barang
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama      = $post['nama'];
    $jumlah    = $post['jumlah'];
    $harga     = $post['harga'];

    // query ubah data
    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}   

    //Menghapus data barang
    function delete_barang($id_barang)
    {
      global $db;

      // query hapus data
      $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

      return mysqli_affected_rows($db);
    }


//Menambahkan data mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = $post['alamat'];
    $email = strip_tags($post['email']);
    $foto = upload_file();
    //cek upload foto
    if (!$foto){
        return false;
    }

    $query = "INSERT INTO mahasiswa VALUE (null, '$nama', '$prodi', '$jk','$telepon','$alamat', '$email','$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi mengupload foto
function upload_file()
{
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // check file yang diupload
    $extensifileValid = ['jpg', 'jpeg', 'png'];
    $extensifile      = explode('.', $namaFile);
    $extensifile      = strtolower(end($extensifile));
    // check format/ekstensi foto
    if (!in_array($extensifile, $extensifileValid)) {
        // pesan gagal
        echo "<script>
            alert('Format File Tidak Valid');
            document.location.href = 'tambah-mahasiswa.php';
        </script>";
        die();
    }

    // check ukuran foto 2 MB
    // Cek apakah file foto ada dan berhasil di-upload
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $ukuranFile = $_FILES['foto']['size'];

    // check ukuran foto maksimal 5 MB
    if ($ukuranFile > 5242880) { // 5MB = 5 * 1024 * 1024
        echo "<script>
                alert('Ukuran File Terlalu Besar (max 5MB)');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();
    }

    // lanjut ke proses upload foto di sini

} else {
    echo "<script>
            alert('Gagal Upload Foto!');
            document.location.href = 'tambah-mahasiswa.php';
          </script>";
    die();
}

    // generate nama foto baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $extensifile;

    // pindahkan ke folder local
    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
    return $namaFileBaru;
}

//Hapus Mahasiswa
function delete_mahasiswa($id_mahasiswa)
    {
      global $db;

      //ambil foto sesuai data yang dipilih
      $foto = select("SELECT foto FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
      unlink("assets/img/" . $foto['foto']);

      // query hapus data
      $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

      return mysqli_affected_rows($db);
    }

//edit data mahasiswa
function update_mahasiswa($post)
{
    global $db;
    $id_mahasiswa = strip_tags($post['id_mahasiswa']);
    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = $post['alamat'];
    $email = strip_tags($post['email']);
    $fotoLama = strip_tags($post['fotoLama']);

    // cek apakah user pilih foto baru atau tidak
    if ($_FILES['foto']['error']){
      $foto = $fotoLama;
    }else{
      $foto = upload_file();
    }

    // query ubah data
    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', alamat = '$alamat', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";


    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi tambah akun
function create_akun($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
    // query tambah data
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


//Hapus akun
function delete_akun($id_akun)
    {
      global $db;
      // query hapus data Akun
      $query = "DELETE FROM akun WHERE id_akun = $id_akun";

       mysqli_query($db, $query);

      return mysqli_affected_rows($db);
    }


    // fungsi tambah akun
    function update_akun($post)
    {
        global $db;

        $id_akun = strip_tags($post['id_akun']);
        $nama = strip_tags($post['nama']);
        $username = strip_tags($post['username']);
        $email = strip_tags($post['email']);
        $password = strip_tags($post['password']);
        $level = strip_tags($post['level']);

        // enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);
        // query tambah data
        // query ubah data
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";

        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }

    /**
 * Font Awesome Kit Setup
 *
 * This will add your Font Awesome Kit to the front-end, the admin back-end,
 * and the login screen area.
 */
if (! function_exists('fa_custom_setup_kit') ) {
  function fa_custom_setup_kit($kit_url = 'https://kit.fontawesome.com/42deadbeef.js') {
    foreach ( [ 'wp_enqueue_scripts', 'admin_enqueue_scripts', 'login_enqueue_scripts' ] as $action ) {
      add_action(
        $action,
        function () use ( $kit_url ) {
          wp_enqueue_script( 'font-awesome-kit', $kit_url, [], null );
        }
      );
    }
  }
}
