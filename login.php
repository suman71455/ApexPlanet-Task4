<?php
session_start();
require 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Login</title><style>
body { font-family: Arial; background: #dfe6e9; display: flex; justify-content: center; align-items: center; height: 100vh; }
.card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 400px; }
input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; }
button { width: 100%; padding: 12px; background: #0984e3; color: white; font-weight: bold; border: none; border-radius: 6px; }
</style></head><body>
<div class="card">
<h2>Login</h2>
<p style="color:red;"> <?= $message ?> </p>
<form method="post" onsubmit="return validateForm();">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<p>Don't have an account? <a href="register.php">Register here</a></p>
</form>
</div>
<script>
function validateForm() {
    const username = document.querySelector('input[name="username"]');
    const password = document.querySelector('input[name="password"]');
    let errors = [];

    if (!username.value.trim()) {
        errors.push("Username is required.");
    } else if (username.value.trim().length < 4 || username.value.trim().length > 20) {
        errors.push("Username must be between 4 and 20 characters.");
    }

    if (!password.value.trim()) {
        errors.push("Password is required.");
    } else if (password.value.trim().length < 6 || password.value.trim().length > 30) {
        errors.push("Password must be between 6 and 30 characters.");
    }

    if (errors.length > 0) {
        alert(errors.join("
"));
        return false;
    }
    return true;
}
</script>
</body></html>