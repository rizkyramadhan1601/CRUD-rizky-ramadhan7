<?php
session_start();

include 'config/app.php';

//cek apakah tombol login ditekan
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $password = mysqli_real_escape_string($db, $_POST['password']);

  // Cek apakah token reCAPTCHA dikirim
  if (empty($_POST['g-recaptcha-response'])) {
    $errorRecaptcha = true;
  } else {
    // Verifikasi token ke Google
    $secret_key = "6LcP24UrAAAAAMUcXj9CTPl47pUqF_xLE9Gymp4T";
    $verify = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret_key . '&response=' . $_POST['g-recaptcha-response']);
    $response = json_decode($verify);

    if ($response->success) {
      // Cek apakah username ditemukan
      $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");
      if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
          // Login sukses
          $_SESSION['login'] = true;
          $_SESSION['id_akun'] = $user['id_akun'];
          $_SESSION['nama'] = $user['nama'];
          $_SESSION['username'] = $user['username'];
          $_SESSION['email'] = $user['email'];
          $_SESSION['level'] = $user['level'];
          header("Location: index.php");
          exit;
        } else {
          // Password salah
          $errorPassword = true;
        }
      } else {
        // Username tidak ditemukan
        $errorPassword = true;
      }
    } else {
      // reCAPTCHA tidak valid
      $errorRecaptcha = true;
    }
  }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Login</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sign-in/">
    <!-- Bootstrap core CSS -->
    <link href="/docs/5.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" href="/docs/5.0/assets/img/favicons/favicon.ico">
    <meta name="theme-color" content="#7952b3">


    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">    
    <link rel="stylesheet" href="assets/css/signin.css">

    
    <!-- Custom styles for this template -->
    <link href="signin.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  </head>
  <body class="text-center">
    
<main class="form-signin">
  <form action="" method="POST">
    <img class="mb-4" src="assets/img/main.png" alt="" width="90" height="90">
    <h1 class="h3 mb-3 fw-normal">Admin Login</h1>
    
<?php if(isset($errorPassword)) : ?>
  <div class="alert alert-danger"><b>Username atau Password salah</b></div>
<?php endif; ?>

<?php if(isset($errorRecaptcha)) : ?>
  <div class="alert alert-danger"><b>Recaptcha Tidak Valid</b></div>
<?php endif; ?>


    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="username..." name="username" required>
      <label for="floatingInput">Username</label>
    </div>

    <div class="form-floating">
      <input type="password" class="form-control" id="floatingPassword" placeholder="Masukkan password" name="password" required>
      <label for="floatingPassword">Password</label>
    </div>
    <div class="mb-3">
      <div class="g-recaptcha" data-sitekey="6LcP24UrAAAAAEchU7NcgtNJdd1qyqxAkVTH-vrV"></div>
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">Login</button>
    <p class="mt-5 mb-3 text-muted">Developer &copy; Rizky Ramadhan <?= date('Y') ?></p>
  </form>
</main>

<!-- jQuery -->
<script src="assets-template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="assets-template/dist/js/adminlte.min.js"></script>
</body>
</html>
