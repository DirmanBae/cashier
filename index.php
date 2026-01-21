<?php 

include "koneksi.php";

 ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Toko Olahraga</title>

  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <!-- sweetAlert2 -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

  <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-box {
      width: 380px;
      padding: 35px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      animation: fadeIn 0.7s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .brand-logo {
      width: 70px;
      margin-bottom: 10px;
    }

    .btn-custom {
      background: #007bff;
      border: none;
      font-weight: bold;
      padding: 10px;
      border-radius: 25px;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background: #0056b3;
    }

    .footer-text {
      font-size: 13px;
      color: #666;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="login-box text-center">
  
  <!-- Logo -->
  <img src="https://cdn-icons-png.flaticon.com/512/69/69524.png" class="brand-logo">

  <h4 class="mb-4 font-weight-bold">Toko Olahraga</h4>

  <!-- Form Login -->
  <form method="post" autocomplete="off">

    <div class="form-group text-left">
      <label><i class="fas fa-user"></i> Username</label>
      <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
    </div>

    <div class="form-group text-left">
      <label><i class="fas fa-lock"></i> Password</label>
      <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
    </div>

    <button type="submit" name="login" class="btn btn-custom btn-block mt-3">
      <i class="fas fa-sign-in-alt"></i> Login
    </button>

    <?php 

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username' and password = '$password'");
        $cek = mysqli_num_rows($query);
        $data = mysqli_fetch_array($query);

        if ($cek < 1) {
            ?>
            <script type="text/javascript">
                alert("Username & Password Salah !!");
            </script>
            <?php
        }else if($data['level'] == "Admin"){
            header("Location:admin/");
        }else if($data['level'] == "Kasir"){
          header("Location:staff/");
        }
    }

     ?>

  </form>

  <div class="footer-text">
    © 2025 - Toko Olahraga
  </div>
</div>

</body>
</html>
