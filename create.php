<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        header("Location: index.php");
        exit();
    } else {
        $message = "Title and content are required.";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Create Post</title><style>
body { font-family: Arial; background: linear-gradient(to right, #fdfbfb, #ebedee); padding: 30px; }
form { background: #fff; max-width: 600px; margin: auto; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
input, textarea { width: 100%; margin-bottom: 20px; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; }
button { background-color: #27ae60; color: white; padding: 12px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
</style></head>
<body>
<div id="error-box" style="display:none; color:red; font-weight:bold; margin-bottom:15px;"></div>
<form method="post" onsubmit="return validateForm();">
<h2>Create Post</h2>
<p style="color:green; font-weight:bold; text-align:center;"> <?= $message ?? '' ?> </p>
<input type="text" name="title" placeholder="Post Title" required>
<textarea name="content" placeholder="Post Content" rows="6" required></textarea>
<button type="submit">Publish</button>
</form>
<script>
function validateForm() {
    const title = document.querySelector('input[name="title"]');
    const content = document.querySelector('textarea[name="content"]');
    const errorBox = document.getElementById('error-box');
    let errors = [];

    if (title && title.value.trim().length < 5) {
        errors.push("Title must be at least 5 characters long.");
    }
    if (content && content.value.trim().length < 20) {
        errors.push("Content must be at least 20 characters long.");
    }

    if (errors.length > 0) {
        errorBox.innerHTML = "<ul>" + errors.map(e => `<li>${e}</li>`).join('') + "</ul>";
        errorBox.style.display = 'block';
        return false;
    }
    errorBox.style.display = 'none';
    return true;
}
</script>
</body></html>