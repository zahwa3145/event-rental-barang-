<?php
session_start();
if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') header("Location: admin/");
    elseif($_SESSION['role'] == 'petugas') header("Location: petugas/");
    else header("Location: peminjam/");
}

include 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        logActivity($user['id'], 'Login', 'User login ke sistem');
        
        if($user['role'] == 'admin') header("Location: admin/");
        elseif($user['role'] == 'petugas') header("Location: petugas/");
        else header("Location: peminjam/");
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Event Rental System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 5rem;">
        <div class="card">
            <h2 class="card-title" style="text-align: center;">✨ Event Rental System ✨</h2>
            <p style="text-align: center; margin-bottom: 2rem;">Sewa Perlengkapan Pesta Mewah</p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;">
                Belum punya akun? <a href="register.php">Daftar disini</a>
            </p>
            <hr style="margin: 1rem 0;">
            <p style="text-align: center; font-size: 0.8rem; color: #666;">
                Demo: admin/admin123 | petugas/petugas123 | john_doe/user123
            </p>
        </div>
    </div>
</body>
</html>