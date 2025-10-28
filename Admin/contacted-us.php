<?php
session_start();
if (!isset($_SESSION['id'])) {
    echo "<script>alert('You are not logged in.');</script>";
    header("Location:login.php");
    exit;
}
include("../connection.php");
$user_id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT fname, lname FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($ufname, $ulname);
$stmt->fetch();
$fname=$ufname;
$lname=$ulname;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Chat System</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
  <link rel="stylesheet" href="assets/css/styles.min.css">
  <style>
    .chat-container {
      display: flex;
      height: 100vh;
    }
    .users-list {
      overflow-y: auto;
      max-height: calc(100vh - 10rem);
    }
    .messages-container {
      display: flex;
      flex-direction: column;
      height: calc(100vh - 10rem);
      overflow-y: auto;
      border-left: 1px solid #dee2e6;
      width: 100%;
    }
    .messages {
      flex: 1;
      overflow-y: auto;
      padding-bottom: 1rem;
    }
    .message-input-container {
      position: fixed;
      bottom: 0;
/*      left: 0;*/
width: 65%;
      right: 0;
      background: rgba(52, 58, 64, 0.2);
      padding: 1rem;
      display: flex;
      justify-content: space-between;
    }
    #messageInput {
      flex: 1;
      border: 0;
      border-radius: 0;
      padding: 0.5rem;
    }
    #sendMessageBtn {
      margin-left: 0.5rem;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-4 col-xl-4">
        <div class="row">
          <div class="col d-flex justify-content-center align-items-center py-2" style="background: var(--bs-blue);height: 4rem;margin-top: 63px;">
            <h5 class="my-auto mr-auto" style="text-align: left;"><strong><span style="color: rgb(255, 255, 255);">OMRP </span></strong><span style="color: rgb(255, 255, 255);">- Contacted Us</span></h5>
          </div>
         <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
        <div class="container"><a class="navbar-brand logo" href="#"><strong>OMRP</strong></a><button
            data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span
              class="visually-hidden">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse" id="navcol-2">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link active" href="announcements.php" style="font-weight: bold;"><span
                    style="font-weight: normal;"><span style="color: rgb(0, 0, 0);">Announcements</span></span></a></li>
              <li class="nav-item"><a class="nav-link" href="#" style="font-weight: bold;"><span
                    style="color: rgb(0, 0, 0);"><span
                      style="font-weight: normal;">applications</span></span></a></li>
              <li class="nav-item"><a class="nav-link active" href="shortlisted.php"><span
                    style="font-weight: normal;">SHORTLISTED</span></a></li>
              <li class="nav-item"><a class="nav-link active" href="not-shortlisted.php"><span
                    style="font-weight: normal;">NOT SHORTLISTED</span></a></li>
              <!-- <li class="nav-item"><a class="nav-link active" href="appealed.php"><span
                    style="font-weight: normal;">APPEALED</span></a></li> -->
              <li class="nav-item" style="margin-right: -53px;margin-top: -44px;"><a class="nav-link active"
                  href="user.php">
                  <nav id="primary_nav_wrap">
                    <ul>

                      <li><a href="#">MORE</a>
                        <ul>
                          <li><a href="chat.php">Chat</a></li>
                          <li><a href="faqs.php">FAQs</a></li>


                        </ul>
                      </li>

                      <li><a href="#">USER</a>
                        <ul>
                          <li><a href="#"><?= $fname ?> <?= $lname ?></a></li>
                          <li><a href="logout.php">Logout</a></li>
                        </ul>
                      </li>
                    </ul>
                  </nav>
                </a></li>
            </ul>
          </div>
        </div>
      </nav>
        </div>
        <div class="row">
          <div class="col-xxl-12 users-list">
            <div id="userList"></div>
          </div>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 chat-container">
        <div class="messages-container">
          <div class="d-flex align-items-center" style="background: var(--bs-blue);height: 4rem;margin-top: 63px;">
            <button class="btn border-0 d-block d-sm-block d-md-block d-lg-none d-xl-none my-auto" type="button" style="width: 2.5rem;height: 2.5rem;"><i class="far fa-arrow-alt-circle-left"></i></button>
            <h5 class="my-auto mr-auto" style="text-align: center;"></h5><span class="my-auto">&nbsp;&nbsp;<i class="fas fa-info-circle" style="text-align: center;"></i></span>&nbsp;<span style="color: rgb(255, 255, 255);" id="currentUser">User</span>
          </div>
          <div class="messages" id="messages">
            <!-- Messages will go here -->
          </div>
        </div>
        <div class="message-input-container">
          <textarea id="messageInput" rows="1" placeholder="Type your message..."></textarea>
          <button class="btn btn-light" type="button" id="sendMessageBtn"><i class="fab fa-telegram-plane"></i></button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let currentSessionId = null;

function loadUsers() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'fetchUsers.php', true);
    xhr.onload = function () {
        if (this.status === 200) {
            const users = JSON.parse(this.responseText).users;
            const userList = document.getElementById('userList');
            userList.innerHTML = '';
            users.forEach(user => {
                const userElement = document.createElement('div');
                userElement.innerHTML = `User: ${user.session_id} - Last Message: ${user.last_message}`;
                userElement.innerHTML+="<br>";
                userElement.innerHTML += `${user.last_message_time}`;
                userElement.style.cursor = 'pointer';
                userElement.addEventListener('click', () => loadMessages(user.session_id));
                userList.appendChild(userElement);
                userElement.innerHTML += "<hr>";
            });
        }
    }
    xhr.send();
}

function loadMessages(sessionId) {
    currentSessionId = sessionId;
    const xhr = new XMLHttpRequest();
    xhr.open('GET', `fetchMessages.php?session_id=${sessionId}`, true);
    xhr.onload = function () {
        if (this.status === 200) {
            const messages = JSON.parse(this.responseText).messages;
            const messagesContainer = document.getElementById('messages');
            messagesContainer.innerHTML = '';
            messages.forEach(message => {
                const messageElement = document.createElement('li');
                messageElement.classList.add('d-flex', 'my-2');
                if (message.sender === 'admin') {
                    messageElement.classList.add('justify-content-end');
                } else {
                    messageElement.classList.add('justify-content-start');
                }

                const card = document.createElement('div');
                card.classList.add('card', 'border', 'border-muted');
                card.style.width = 'auto';
                card.style.borderTopLeftRadius = '20px';
                card.style.borderBottomRightRadius = '20px';
                card.style.borderBottomLeftRadius = '20px';
                card.style.background = 'rgba(52,58,64,0.05)';
                if (message.sender === 'admin') {
                    card.style.borderTopRightRadius = '0px';
                    card.style.backgroundColor = 'lightgrey';
                    
                } else {
                    card.style.borderTopLeftRadius = '0px';
                }

                const cardBody = document.createElement('div');
                cardBody.classList.add('card-body', 'text-center', 'p-2');

                const messageText = document.createElement('p');
                messageText.classList.add('text-start', 'card-text');
                messageText.style.fontSize = '1rem';

                messageText.innerHTML = `<em><span style="background-color: rgba(52, 58, 64, 0);"><b>${message.sender}</b>: ${message.message}</span></em>`;

                const timestamp = document.createElement('h6');
                timestamp.classList.add('text-muted', 'card-subtitle', 'text-start');
                timestamp.style.fontSize = '.75rem';
                timestamp.textContent = new Date(message.timestamp).toLocaleString();

                cardBody.appendChild(messageText);
                cardBody.appendChild(timestamp);
                card.appendChild(cardBody);
                messageElement.appendChild(card);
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
    if (message.trim() === '' || currentSessionId === null) return;

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'sendMessage.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        if (this.status === 200) {
            messageInput.value = '';
            loadMessages(currentSessionId);
        }
    }
    xhr.send(`message=${encodeURIComponent(message)}&session_id=${currentSessionId}&sender=admin`);
}

document.getElementById('sendMessageBtn').addEventListener('click', sendMessage);

setInterval(() => {
    if (currentSessionId !== null) {
        loadMessages(currentSessionId);
        loadUsers();
    }
}, 1000);

loadUsers();

  </script>
</body>

</html>
