<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

$query = "SELECT u.username, m.message, m.created_at 
          FROM messages m 
          JOIN users u ON m.user_id = u.id 
          ORDER BY m.created_at ASC 
          LIMIT 50";
$stmt = $db->prepare($query);
$stmt->execute();

$messages = [];
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $messages[] = [
        'username' => $row['username'],
        'message' => $row['message'],
        'time' => date('H:i:s', strtotime($row['created_at']))
    ];
}

echo json_encode($messages);
?>