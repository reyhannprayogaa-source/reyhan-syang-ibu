<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Smart Campus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-4">
            <div class="card shadow p-4">
                <h3 class="text-center mb-3">SMART CAMPUS</h3>

                <form method="post">
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                    <button class="btn btn-primary w-100">Login</button>
                </form>

                <?php
                if(isset($_POST['username'])) {

                    $username = $_POST['username'];
                    $password = $_POST['password'];

                    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
                    $cek = mysqli_num_rows($query);

                    if($cek > 0){
                        $_SESSION['login'] = true;
                        header("Location: dashboard.php");
                        exit;
                    } else {
                        echo "<div class='alert alert-danger mt-3'>Login Gagal</div>";
                    }
                }
                ?>

            </div>
        </div>
    </div>
</div>

</body>
</html>