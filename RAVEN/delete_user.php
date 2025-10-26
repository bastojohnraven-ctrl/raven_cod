<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}
include 'db_connect.php';

$id = $_GET['id'] ?? 0;
$error = '';

if ($id) {
    $delete = $conn->prepare("DELETE FROM users WHERE id=?");
    $delete->bind_param("i", $id);
    if($delete->execute()) {
        $delete->close();
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Failed to delete user';
        $delete->close();
    }
} else {
    $error = 'Invalid user ID';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete User</title>
<style>
:root {
  --bg: #0f0f15;
  --card: rgba(30,34,53,0.85);
  --accent: #4e54c8;
  --accent2: #8f94fb;
  --text: #ffffff;
  --error: #ff6b6b;
}
body {
  margin: 0;
  font-family: 'Segoe UI', Arial, sans-serif;
  background: linear-gradient(135deg, #1a1a24, #0f0f15);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  color: var(--text);
}
.delete-card {
  background: var(--card);
  backdrop-filter: blur(12px);
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.5);
  width: 380px;
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}
.delete-card:hover {
  transform: scale(1.03);
  box-shadow: 0 12px 40px rgba(0,0,0,0.7);
}
.delete-card h2 {
  margin-bottom: 25px;
  color: var(--accent2);
}
.delete-card a {
  display: inline-block;
  padding: 12px 25px;
  border-radius: 10px;
  background: linear-gradient(90deg, var(--accent), var(--accent2));
  color: var(--text);
  text-decoration: none;
  font-weight: bold;
  margin-top: 15px;
  transition: transform 0.2s, opacity 0.3s;
}
.delete-card a:hover {
  transform: scale(1.05);
  opacity: 0.9;
}
.error-msg {
  color: var(--error);
  font-weight: bold;
  margin-top: 15px;
}
</style>
</head>
<body>
<div class="delete-card">
  <h2>Delete User</h2>
  <?php if($error): ?>
    <div class="error-msg"><?php echo $error; ?></div>
  <?php else: ?>
    <p>User deleted successfully. Redirecting...</p>
    <a href="admin.php">Back to Dashboard</a>
  <?php endif; ?>
</div>
</body>
</html>