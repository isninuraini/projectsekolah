<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($kon, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f1f1; /* Soft pinkish background */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      margin-top: 80px;
      padding: 30px;
      border-radius: 15px;
      background-color: #ffffff;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
    }
    .btn-login {
      background-color: #e74c3c;
      color: white;
      border: none;
    }
    .btn-login:hover {
      background-color: #c0392b;
    }
    h3 {
      color: #c0392b;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4 login-container">
        <h3 class="text-center mb-4">Login Admin</h3>
        <form method="post">
          <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
          <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
          <button name="login" class="btn btn-login w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
