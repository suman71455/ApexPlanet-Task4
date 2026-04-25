<?php
session_start();
require 'db.php';
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html><head><title>All Posts</title><style>
body { font-family: Arial; background: linear-gradient(to right, #ffeaa7, #fab1a0); padding: 20px; }
.container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
.post { margin-bottom: 30px; border-bottom: 1px solid #ccc; padding-bottom: 15px; }
.post h3 { margin-top: 0; }
.actions { margin-top: 10px; }
.actions a { margin-right: 10px; color: #2980b9; text-decoration: none; font-weight: bold; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
</style></head>
<body>
<div class="container">
<div class="header">
<h2>Posts</h2>
<?php if (isset($_SESSION['user'])): ?>
    <div>
    Logged in as <strong><?= $_SESSION['user'] ?></strong> | <a href="logout.php">Logout</a>
    </div>
<?php endif; ?>
</div>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <p><a href="create.php" style="background:#27ae60;color:white;padding:10px 15px;border-radius:6px;text-decoration:none;">+ Create New Post</a></p>
<?php endif; ?>
<?php while ($row = $result->fetch_assoc()): ?>
<div class="post">
<h3><?= htmlspecialchars($row['title']) ?></h3>
<p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
<div class="actions">
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this post?');">Delete</a>
</div>
<?php endif; ?>
</div>
<?php endwhile; ?>
</div>
</body></html>