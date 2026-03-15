<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 
    
    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil Daftar! Silakan Login'); window.location='login.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Denia</title>
    <style>
        body { background: #121212; color: #D4AF37; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { border: 2px solid #D4AF37; padding: 25px; width: 85%; max-width: 320px; background: #1a1a1a; border-radius: 15px; text-align: center; }
        input { padding: 12px; margin: 8px 0; border-radius: 8px; border: 1px solid #D4AF37; background: #222; color: white; width: 100%; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #D4AF37; border: none; font-weight: bold; border-radius: 8px; cursor: pointer; color: black; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Daftar Akun</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Buat Username" required>
            <input type="password" name="password" placeholder="Buat Password" required>
            <button type="submit" name="register">DAFTAR</button>
        </form>
        <br><a href="login.php" style="color: white; font-size: 12px;">Kembali ke Login</a>
    </div>
</body>
</html>