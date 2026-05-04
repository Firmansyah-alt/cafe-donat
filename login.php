<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Donat</title>

    <!-- SB Admin CSS -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
            height: 100vh;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .login-icon {
            font-size: 50px;
            color: #4e73df;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card login-card p-4">

                <!-- ICON -->
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle login-icon"></i>
                    <h4 class="mt-2">Login Halaman Utama</h4>
                    <p class="text-muted">Masuk ke sistem penjualan donat</p>
                </div>
<div class="text-center mt-3">
    <a href="register.php">Belum punya akun? Daftar</a>
</div>
                <!-- FORM -->
                <form method="POST">

                    <div class="form-group">
                        <input type="text" name="username" class="form-control form-control-user"
                            placeholder="Masukkan Username" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" class="form-control form-control-user"
                            placeholder="Masukkan Password" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary btn-user btn-block">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>

                </form>

                <hr>

                <!-- FOOTER -->
                <div class="text-center">
                    <small class="text-muted">© 2026 Donat App</small>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>