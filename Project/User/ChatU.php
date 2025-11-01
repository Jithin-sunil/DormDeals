<?php
include("../Assets/Connection/Connection.php");
session_start();

$rid = $_GET["rid"];
$sel = "SELECT * FROM tbl_user WHERE user_id = '" . $rid . "'";
$res = $Con->query($sel);
$row = $res->fetch_assoc();

$user_id = $_SESSION['uid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chat with <?php echo $row["user_name"] ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* Chat UI */
body {
  background: #f0f2f5;
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  font-family: Arial, sans-serif;
}

.chat-container {
  width: 100%;
  max-width: 900px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  height: 90vh;
}

.chat-header {
  background: #0084ff;
  color: white;
  padding: 15px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.chat-header-left {
  display: flex;
  align-items: center;
  gap: 12px;
}

.chat-header img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
}

.chat-header .user-info h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 500;
}

.chat-body {
  flex: 1;
  overflow-y: auto;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  background: #e9ebee;
}

.message {
  max-width: 70%;
  padding: 8px 12px;
  border-radius: 8px;
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 4px;
  transition: background 0.2s;
  word-wrap: break-word;
}

.message.sent {
  background: #dcf8c6;
  align-self: flex-end;
}

.message.received {
  background: white;
  align-self: flex-start;
  box-shadow: 0 1px 0.5px rgba(0,0,0,0.13);
}

/* Hide delete by default */
.delete-btn {
  display: none;
  position: absolute;
  top: 6px;
  right: 6px;
  font-size: 14px;
  color: #888;
  cursor: pointer;
}

.message:hover .delete-btn {
  display: block;
  color: #e74c3c;
}

.message-content {
  font-size: 14px;
  line-height: 1.4;
}

.message-time {
  font-size: 11px;
  color: #777;
  align-self: flex-end;
}

/* File preview styling */
.file-preview {
  margin-top: 5px;
}

.file-preview img {
  max-width: 200px;
  border-radius: 6px;
  display: block;
}

.file-preview a {
  color: #0084ff;
  text-decoration: none;
  font-size: 14px;
}

.file-preview a:hover {
  text-decoration: underline;
}

/* Date divider */
.date-divider {
  text-align: center;
  font-size: 12px;
  color: #666;
  margin: 10px 0;
  position: relative;
}

.date-divider::before,
.date-divider::after {
  content: "";
  position: absolute;
  top: 50%;
  width: 40%;
  height: 1px;
  background: #ccc;
}

.date-divider::before {
  left: 0;
}

.date-divider::after {
  right: 0;
}

/* Footer */
.chat-footer {
  padding: 10px 20px;
  background: #f0f2f5;
  display: flex;
  flex-direction: column;
  gap: 8px;
  border-top: 1px solid #d9d9d9;
}

.footer-row {
  display: flex;
  align-items: center;
  gap: 10px;
}

.message-input {
  flex: 1;
  padding: 10px 15px;
  border: none;
  border-radius: 20px;
  background: white;
  font-size: 14px;
  outline: none;
}

.send-btn, .attach-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 20px;
  color: #0084ff;
}
</style>
</head>
<body>
<div class="chat-container">
    <div class="chat-header">
        <div class="chat-header-left">
            <img src="../Assets/Files/User/Photo/<?php echo $row["user_photo"] ?>" alt="Profile">
            <div class="user-info">
                <h3><?php echo $row["user_name"] ?></h3>
                <input type="hidden" id="receiverId" value="<?php echo $rid ?>">
                <input type="hidden" id="userId" value="<?php echo $user_id ?>">
            </div>
        </div>
    </div>

    <div class="chat-body" id="chatBody"></div>

    <div class="chat-footer">
        <div class="footer-row">
            <label for="fileInput"><i class="fas fa-paperclip attach-btn"></i></label>
            <input type="file" id="fileInput" style="display:none;" onchange="previewFile()">
            <input type="text" class="message-input" id="messageInput" placeholder="Type a message..." autocomplete="off">
            <button class="send-btn" id="sendBtn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
        <div id="filePreview" class="file-preview"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let isSending = false;

// Load messages
function loadMessages() {
    const userId = $("#userId").val();
    const receiverId = $("#receiverId").val();
    $.get(`../Assets/AjaxPages/AjaxChatLoadUU.php?user_id=${userId}&receiver_id=${receiverId}`, data => {
        $("#chatBody").html(data);
        $("#chatBody").scrollTop($("#chatBody")[0].scrollHeight);
    });
}

// Send message
function sendMessage() {
    if (isSending) return;
    const message = $("#messageInput").val().trim();
    const file = $("#fileInput")[0].files[0];
    const userId = $("#userId").val();
    const receiverId = $("#receiverId").val();
    if (!message && !file) return;

    isSending = true;
    const formData = new FormData();
    formData.append("message", message);
    formData.append("user_id", userId);
    formData.append("receiver_id", receiverId);
    if (file) formData.append("file", file);

    $.ajax({
        url: "../Assets/AjaxPages/AjaxChatUU.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function() {
            $("#messageInput").val("");
            $("#fileInput").val("");
            $("#filePreview").html("");
            loadMessages();
            isSending = false;
        }
    });
}

// Preview file before sending
function previewFile() {
    const file = $("#fileInput")[0].files[0];
    const preview = $("#filePreview");
    preview.html("");
    if (file) {
        if (file.type.startsWith("image/")) {
            preview.html(`<img src="${URL.createObjectURL(file)}">`);
        } else {
            preview.html(`<p>Selected: ${file.name}</p>`);
        }
    }
}

// Delete message
function deleteMessage(chatId) {
    if (!confirm("Delete this message?")) return;
    $.get(`../Assets/AjaxPages/AjaxChatUU.php?action=delete&chat_id=${chatId}`, function() {
        loadMessages();
    });
}

// Auto-refresh
loadMessages();
setInterval(loadMessages, 5000);
</script>
</body>
</html>