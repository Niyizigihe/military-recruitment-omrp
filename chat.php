<?php
session_start();
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = uniqid();
}
$session_id = $_SESSION['session_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- <title>Customer Support Chat</title> -->
    <link rel="stylesheet" href="path/to/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
          .chat-popup {
            font-family: sans-serif;
            display: none;
            position: fixed;
            bottom: 15px;
            right: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 350px;
            height: 500px;
            z-index: 9;
            background: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #007bff;
            color: white;
            border-bottom: 1px solid #ccc;
        }
        .chat-header span {
            cursor: pointer;
        }
        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
        }
        .message {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 10px;
            max-width: 80%;
            word-wrap: break-word;
        }
        .message.user {
            align-self: flex-end;
            background-color: #007bff;
            color: white;
            border-bottom-right-radius: 0;
        }
        .message.admin {
            align-self: flex-start;
            background-color: #e5e5ea;
            color: black;
            border-bottom-left-radius: 0;
        }
        .message-input {
            display: flex;
            padding: 10px;
            background: #f1f1f1;
            border-top: 1px solid #ccc;
            position: relative;
        }
        .message-input textarea {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            resize: none;
            height: 45px;
        }
        .message-input button {
            margin-left: 10px;
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .chat-button {
            position: fixed;
            bottom: 15px;
            right: 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<!-- Chat Icon -->
<button class="chat-button" onclick="openChat()">
    <i class="fas fa-comments"></i>
</button>

<!-- Chat Popup -->
<div class="chat-popup" id="chatPopup" style="display: none;">
    <div class="chat-header">
        <h5>Support Chat</h5>
        <span onclick="closeChat()">X</span>
    </div>
    <div style="background-image: url(bg1.png);" class="container chat-container">
        <div style="background-image: url(bg1.png); background-size: cover; " class="messages" id="messages"></div>
        <div class="message-input">
            <textarea id="messageInput" placeholder="Type your message here..."></textarea>
            <button id="sendMessageBtn">Send</button>
        </div>
    </div>
</div>

<script>
    function openChat() {
        document.getElementById("chatPopup").style.display = "flex";
    }

    function closeChat() {
        document.getElementById("chatPopup").style.display = "none";
    }

    function loadMessages() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'fetchMessages.php', true);
        xhr.onload = function () {
            if (this.status === 200) {
                const messages = JSON.parse(this.responseText).messages;
                const messagesContainer = document.getElementById('messages');
                messagesContainer.innerHTML = '';
                messages.forEach(message => {
                    const messageElement = document.createElement('div');
                    messageElement.textContent = `${message.message}`;
                    messageElement.className = `message ${message.sender === 'user' ? 'user' : 'admin'}`;
                    messagesContainer.appendChild(messageElement);
                });
                // messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }
        xhr.send();
    }

    function sendMessage() {
        const messageInput = document.getElementById('messageInput');
        const message = messageInput.value;
        if (message.trim() === '') return;

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'sendMessage.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            if (this.status === 200) {
                messageInput.value = '';
                loadMessages();
            }
        }
        xhr.send(`message=${encodeURIComponent(message)}`);
    }

    document.getElementById('sendMessageBtn').addEventListener('click', sendMessage);

    setInterval(loadMessages, 1000);
    loadMessages();
</script>

</body>
</html>