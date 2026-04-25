<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];
$message = '';
$stmt = $conn->prepare("SELECT title, content FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}
$post = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $content, $id);
        $stmt->execute();
        header("Location: index.php");
        exit();
        $message = "Post updated successfully.";
    } else {
        $message = "Both fields are required.";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Edit Post</title><style>
body { font-family: Arial; background: linear-gradient(to right, #c9d6ff, #e2e2e2); padding: 30px; }
form { background: #fff; max-width: 600px; margin: auto; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
input, textarea { width: 100%; margin-bottom: 20px; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; }
button { background-color: #2980b9; color: white; padding: 12px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
</style></head>
<body>
<div id="error-box" style="display:none; color:red; font-weight:bold; margin-bottom:15px;"></div>
<form method="post" onsubmit="return validateForm();">
<h2>Edit Post</h2>
<p style="color:green; font-weight:bold; text-align:center;"> <?= $message ?> </p>
<input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
<textarea name="content" rows="6" required><?= htmlspecialchars($post['content']) ?></textarea>
<button type="submit">Update</button>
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