<?php
require 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    $role = $_POST['role'] ?? 'editor';

    // Check if user already exists (optional, but good practice)
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Username already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $message = "Error creating user.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <style>
    body {
      font-family: Arial;
      background: #dff9fb;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      width: 400px;
    }
    input, select {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #6ab04c;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
    }
    .message {
      color: red;
      text-align: center;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Register</h2>
    <p class="message"><?= $message ?></p>
    <form method="post" onsubmit="return validateForm();">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <select name="role">
        <option value="editor" selected>Editor</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit">Register</button>
      <p style="text-align:center;">Already have an account? <a href="login.php">Login here</a></p>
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
        alert(errors.join("\n"));
        return false;
      }

      return true;
    }
  </script>
</body>
</html>
