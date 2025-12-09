<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chat Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        function loadMessages() {
            fetch('get_messages.php')
                .then(response => response.json())
                .then(data => {
                    const messagesDiv = document.getElementById('messages');
                    messagesDiv.innerHTML = '';
                    data.forEach(msg => {
                        const div = document.createElement('div');
                        div.className = 'message';
                        div.innerHTML = `<strong>${msg.username}:</strong> ${msg.message} <small>${msg.time}</small>`;
                        messagesDiv.appendChild(div);
                    });
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                });
        }
        
        function sendMessage() {
            const input = document.getElementById('message');
            const message = input.value.trim();
            
            if(message) {
                fetch('send_message.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'message=' + encodeURIComponent(message)
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        input.value = '';
                        loadMessages();
                    }
                });
            }
        }
        
        // Auto refresh messages
        setInterval(loadMessages, 2000);
        document.addEventListener('DOMContentLoaded', loadMessages);
        
        // Enter key to send
        document.getElementById('message').addEventListener('keypress', function(e) {
            if(e.key === 'Enter') sendMessage();
        });
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h1>💬 Chat Room</h1>
            <div class="user-info">
                Welcome, <strong><?php echo $_SESSION['username']; ?></strong> | 
                <a href="logout.php">Logout</a>
            </div>
        </header>
        
        <div class="chat-container">
            <div class="chat-header">
                <h2>Group Chat</h2>
                <div class="server-info">
                    Server: <code><?php echo $_SERVER['SERVER_ADDR'] ?? 'localhost'; ?></code>
                </div>
            </div>
            
            <div class="messages" id="messages">
                <!-- Messages load here -->
            </div>
            
            <div class="message-input">
                <input type="text" id="message" placeholder="Type message...">
                <button onclick="sendMessage()" class="btn btn-primary">Send</button>
            </div>
        </div>
        
        <div class="network-info">
            <h3>Network Analysis Points:</h3>
            <ul>
                <li>HTTP POST for login/registration</li>
                <li>HTTP GET for messages</li>
                <li>Plain text transmission visible</li>
                <li>TCP port 80 traffic</li>
            </ul>
        </div>
    </div>
</body>
</html>