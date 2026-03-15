<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { background: #121212; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
        .login-box { border: 2px solid #D4AF37; padding: 30px 20px; width: 80%; max-width: 300px; background: #1a1a1a; border-radius: 15px; text-align: center; }
        input { padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #D4AF37; background: #222; color: white; width: 100%; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #D4AF37; border: none; font-weight: bold; border-radius: 8px; cursor: pointer; color: black; }
        h2 { color: #D4AF37; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>LOGIN</h2>
        <form action="proses_login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">MASUK</button>
        </form>
    </div>
</body>
</html>