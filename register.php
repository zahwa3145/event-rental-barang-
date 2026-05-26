<?php
include 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $query = "INSERT INTO users (username, password, full_name, email, phone, role) 
              VALUES ('$username', '$password', '$full_name', '$email', '$phone', 'peminjam')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: login.php?registered=1");
    } else {
        $error = "Registrasi gagal: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Event Rental System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 3rem;">
        <div class="card">
            <h2 class="card-title" style="text-align: center;">Daftar Akun Baru</h2>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="phone">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;">
                Sudah punya akun? <a href="login.php">Login disini</a>
            </p>
        </div>
    </div>
</body>
</html>