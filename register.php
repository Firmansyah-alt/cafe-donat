<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // cek username sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO user (username, password) VALUES ('$username', '$password')");
        echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            height: 100vh;
        }
        .card {
            border-radius: 15px;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card p-4 shadow">

                <div class="text-center mb-3">
                    <i class="fas fa-user-plus fa-3x text-success"></i>
                    <h4 class="mt-2">Register</h4>
                    <p class="text-muted">Buat akun baru</p>
                </div>

                <form method="POST">

                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button type="submit" name="register" class="btn btn-success btn-block">
                        <i class="fas fa-user-plus"></i> Daftar
                    </button>

                </form>

                <hr>

                <div class="text-center">
                    <a href="login.php">Sudah punya akun? Login</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>