<?php
require_once 'config.php';

$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $result = verifyLogin($username, $password, $users);
    
    if ($result['success']) {
        // Start Session & Store User Data
        $_SESSION['user'] = [
            'username' => $username,
            'name' => $result['name'],
            'login_time' => date('Y-m-d H:i:s')
        ];
        header('Location: landing.php');
        exit();
    } else {
        $error = '❌ Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialMedia - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="container">
        <div class="login-card">
            <div class="logo">
                <h1>📱 SocialMedia</h1>
            </div>
            
            <form method="POST" id="loginForm">
                <div class="input-group">
                    <label>👤 Username</label>
                    <input type="text" name="username" required 
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                
                <div class="input-group">
                    <label>🔒 Password</label>
                    <input type="password" name="password" required>
                </div>
                
                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
                
                <button type="submit" class="login-btn">🚀 Login</button>
            </form>
            
            <div class="demo-users">
                <p><strong>Demo Accounts:</strong></p>
                <p>admin / admin123</p>
                <p>john / john456</p>
                <p>jane / jane789</p>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]').value;
            const password = document.querySelector('input[name="password"]').value;
            
            if (username === '' || password === '') {
                e.preventDefault();
                alert('Please fill all fields!');
            }
        });
    </script>
</body>
</html>