<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if(empty($username) || empty($password)) {
        $error = "Please fill all fields";
    } elseif($password !== $confirm_password) {
        $error = "Passwords don't match";
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Check if username exists
        $check = $db->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        
        if($check->rowCount() > 0) {
            $error = "Username already taken";
        } else {
            // Store plain text password
            $query = "INSERT INTO users (username, password) VALUES (?, ?)";
            $stmt = $db->prepare($query);
            
            if($stmt->execute([$username, $password])) {
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "Registration failed";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - LAN Chat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <h2>Create Account</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                    <small class="warning">⚠️ Password stored in PLAIN TEXT</small>
                </div>
                
                <div class="form-group">
                    <label>Confirm Password:</label>
                    <input type="password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="login.php" class="btn-link">Already have account? Login</a>
            </form>
        </div>
    </div>
</body>
</html>