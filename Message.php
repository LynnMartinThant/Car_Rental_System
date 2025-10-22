<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'travel_solution';

// Connect to database
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Fetch messages from database
function getMessages($email = null) {
    global $pdo;
    try {
        if ($email) {
            $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE email = ? ORDER BY created_at ASC");
            $stmt->execute([$email]);
        } else {
            $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at ASC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

$messages = getMessages();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Center</title>
    <style>
        .message-header {
            font-size: 0.8em;
            margin-bottom: 4px;
            opacity: 0.7;
        }
    
        .message-footer {
            font-size: 0.7em;
            margin-top: 4px;
            opacity: 0.6;
            text-align: right;
        }
    
        .message-content {
            word-break: break-word;
        }
    
        .message.sent .message-header,
        .message.sent .message-footer {
            color: rgba(255, 255, 255, 0.8);
        }
    
        .message.received .message-header,
        .message.received .message-footer {
            color: rgba(0, 0, 0, 0.6);
        }
    </style>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Messenger Clone</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: Arial, sans-serif;
            }
    
            .container {
                display: flex;
                height: 100vh;
            }
    
            .sidebar {
                width: 300px;
                background: #f0f2f5;
                border-right: 1px solid #ddd;
                padding: 20px;
            }
    
            .chat-list {
                margin-top: 20px;
            }
    
            .chat-item {
                padding: 10px;
                cursor: pointer;
                border-radius: 8px;
            }
    
            .chat-item:hover {
                background: #e4e6eb;
            }
    
            .chat-area {
                flex: 1;
                display: flex;
                flex-direction: column;
            }
    
            .chat-header {
                padding: 15px;
                background: #fff;
                border-bottom: 1px solid #ddd;
            }
    
            .messages {
                flex: 1;
                padding: 20px;
                overflow-y: auto;
                background: #fff;
            }
    
            .message {
                margin: 10px 0;
                padding: 10px 15px;
                border-radius: 20px;
                max-width: 60%;
                word-wrap: break-word;
            }
    
            .message.sent {
                background: #0084ff;
                color: white;
                margin-left: auto;
            }
    
            .message.received {
                background: #e4e6eb;
                margin-right: auto;
            }
    
            .input-area {
                padding: 20px;
                background: #fff;
                border-top: 1px solid #ddd;
                display: flex;
                gap: 10px;
            }
    
            #message-input {
                flex: 1;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 20px;
                outline: none;
            }
    
            #send-button {
                padding: 10px 20px;
                background: #0084ff;
                color: white;
                border: none;
                border-radius: 20px;
                cursor: pointer;
            }
    
            #send-button:hover {
                background: #0073e6;
            }
        </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>Conversations</h2>
            <div class="chat-list">
                <?php
                try {
                    $stmt = $pdo->query("SELECT DISTINCT name, email FROM contact_messages ORDER BY created_at DESC");
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach($users as $user) {
                        echo '<div class="chat-item" data-email="' . htmlspecialchars($user['email']) . '">';
                        echo htmlspecialchars($user['name']);
                        echo '</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="chat-item">Error loading chats</div>';
                }
                ?>
            </div>
        </div>
        <div class="chat-area">
            <div class="chat-header">
                <h3>Select a conversation</h3>
            </div>
            <div class="messages" id="messages">
                <?php foreach($messages as $message): ?>
                    <div class="message <?php echo ($message['email'] === 'admin@example.com') ? 'sent' : 'received'; ?>">
                        <div class="message-header">
                            <small><?php echo htmlspecialchars($message['name']); ?></small>
                        </div>
                        <div class="message-content">
                            <?php echo htmlspecialchars($message['message']); ?>
                        </div>
                        <div class="message-footer">
                            <small><?php echo date('M d, H:i', strtotime($message['created_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="input-area">
                <input type="text" id="message-input" placeholder="Type a message...">
                <button id="send-button">Send</button>
            </div>
        </div>
    </div>

    <script>
        const messageInput = document.getElementById('message-input');
        const sendButton = document.getElementById('send-button');
        const messagesContainer = document.getElementById('messages');
        const chatItems = document.querySelectorAll('.chat-item');
        let currentChatEmail = null;

        // Add click handlers for chat items
        chatItems.forEach(item => {
            item.addEventListener('click', async () => {
                // Update active chat
                chatItems.forEach(chat => chat.classList.remove('active'));
                item.classList.add('active');
                
                // Update chat header
                document.querySelector('.chat-header h3').textContent = 
                    `Chat with ${item.textContent}`;
                
                // Store current chat email
                currentChatEmail = item.dataset.email;
                
                // Fetch and display messages for selected user
                try {
                    const response = await fetch(`?email=${currentChatEmail}`);
                    const messages = await response.json();
                    displayMessages(messages);
                } catch (error) {
                    console.error('Error:', error);
                }
            });
        });

        // Function to display messages
        function displayMessages(messages) {
            messagesContainer.innerHTML = '';
            messages.forEach(message => {
                const messageElement = document.createElement('div');
                messageElement.classList.add('message', 
                    message.email === 'admin@example.com' ? 'sent' : 'received');
                
                messageElement.innerHTML = `
                    <div class="message-header">
                        <small>${message.name}</small>
                    </div>
                    <div class="message-content">
                        ${message.message}
                    </div>
                    <div class="message-footer">
                        <small>${new Date(message.created_at).toLocaleString()}</small>
                    </div>
                `;
                
                messagesContainer.appendChild(messageElement);
            });
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Send message function
        async function sendMessage(text) {
            if (!currentChatEmail) {
                alert('Please select a conversation first');
                return;
            }

            try {
                const formData = new FormData();
                formData.append('action', 'send_message');
                formData.append('message', text);
                formData.append('email', currentChatEmail);

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();
                
                if (result.success) {
                    messageInput.value = '';
                    // Refresh messages
                    const messages = await fetch(`?email=${currentChatEmail}`).then(r => r.json());
                    displayMessages(messages);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Event listeners
        sendButton.addEventListener('click', () => {
            const text = messageInput.value.trim();
            if (text) {
                sendMessage(text);
            }
        });

        messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                const text = messageInput.value.trim();
                if (text) {
                    sendMessage(text);
                }
            }
        });

        // Auto-refresh messages every 30 seconds
        setInterval(async () => {
            if (currentChatEmail) {
                const messages = await fetch(`?email=${currentChatEmail}`).then(r => r.json());
                displayMessages(messages);
            }
        }, 30000);
    </script>
</body>
</html>