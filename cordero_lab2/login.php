<?php
session_start();
require_once 'config/database.php';

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if(empty($username) || empty($password)) {
        $error = "Please fill all fields";
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Plain text password check
        $query = "SELECT id, username FROM users WHERE username = ? AND password = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $password]);
        
        if($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - LAN Chat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h2>Login to Chat</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                    <small class="warning">⚠️ Credentials transmitted in plain text</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="register.php" class="btn-link">Don't have account? Register</a>
            </form>
            
            <div class="capture-note">
                <h4>For Wireshark:</h4>
                <p>Capture on port 80 to see plain text credentials</p>
            </div>
        </div>
    </div>
</body>
</html>