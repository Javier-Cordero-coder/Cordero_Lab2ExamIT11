<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    
    if(!empty($message)) {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO messages (user_id, message) VALUES (?, ?)";
        $stmt = $db->prepare($query);
        
        if($stmt->execute([$_SESSION['user_id'], $message])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Send failed']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Empty message']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>