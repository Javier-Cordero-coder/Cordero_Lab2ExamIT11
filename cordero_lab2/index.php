<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAN Chat - Network Lab Exam</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🔐 LAN Chat Application</h1>
            <p class="subtitle">Network Security Lab Exam - Cordero</p>
        </header>
        
        <div class="main-content">
            <div class="card">
                <h2>Welcome to Chat System</h2>
                <p>This is for Network Security Lab Examination.</p>
                
                <div class="button-group">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                        <a href="logout.php" class="btn btn-secondary">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Login</a>
                        <a href="register.php" class="btn btn-secondary">Register</a>
                    <?php endif; ?>
                </div>
                
                <div class="info-box">
                    <h3>For Wireshark Analysis:</h3>
                    <ul>
                        <li>Server IP: <code><?php echo $_SERVER['SERVER_ADDR'] ?? '127.0.0.1'; ?></code></li>
                        <li>Port: <code>80</code> (HTTP)</li>
                        <li>Protocol: HTTP/TCP</li>
                        <li>Access via: <code>http://localhost/cordero_lab2/</code></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <footer>
            <p>Network Security Lab Exam | Capture packets during login/registration</p>
        </footer>
    </div>
</body>
</html>