<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialMedia - Welcome <?= htmlspecialchars($user['name']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="landing-body">
    <div class="container">
        <header class="header">
            <div class="logo">
                <h1>📱 SocialMedia</h1>
            </div>
            <div class="user-info">
                <span>👋 Welcome, <?= htmlspecialchars($user['name']) ?>!</span>
            </div>
        </header>

        <main class="landing-content">
            <div class="welcome-card">
                <h2>🎉 Welcome back, <?= htmlspecialchars($user['name']) ?>!</h2>
                
                <div class="session-details">
                    <h3>📊 Session Details:</h3>
                    <p><strong>👤 Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
                    <p><strong>⏰ Login Time:</strong> <?= $user['login_time'] ?></p>
                    <p><strong>🔗 Session ID:</strong> <?= session_id() ?></p>
                </div>
                
                <div class="social-features">
                    <h3>✨ Social Features Available:</h3>
                    <div class="feature-grid">
                        <div class="feature-card">
                            <h4>📸 Posts</h4>
                            <p>Create & share moments</p>
                        </div>
                        <div class="feature-card">
                            <h4>👥 Friends</h4>
                            <p>Connect with friends</p>
                        </div>
                        <div class="feature-card">
                            <h4>💬 Messages</h4>
                            <p>Chat in real-time</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer">
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
        </footer>
    </div>
</body>
</html>
