<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}
include 'db_connect.php';

$id = $_GET['id'] ?? 0;
$error = '';

// Fetch user data
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($username, $email);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    $update = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $update->bind_param("ssi", $username, $email, $id);
    if($update->execute()) {
        $update->close();
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Failed to update user';
        $update->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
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
.edit-card {
  background: var(--card);
  backdrop-filter: blur(12px);
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.5);
  width: 380px;
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}
.edit-card:hover {
  transform: scale(1.03);
  box-shadow: 0 12px 40px rgba(0,0,0,0.7);
}
.edit-card h2 {
  margin-bottom: 25px;
  color: var(--accent2);
}
.edit-card input {
  width: 100%;
  padding: 14px;
  margin: 12px 0;
  border-radius: 10px;
  border: none;
  outline: none;
  background: rgba(255,255,255,0.05);
  color: var(--text);
}
.edit-card input::placeholder {
  color: rgba(255,255,255,0.7);
}
.edit-card button {
  width: 100%;
  padding: 14px;
  margin-top: 15px;
  border-radius: 10px;
  border: none;
  background: linear-gradient(90deg, var(--accent), var(--accent2));
  color: var(--text);
  font-weight: bold;
  font-size: 1rem;
  cursor: pointer;
  transition: transform 0.2s, opacity 0.3s;
}
.edit-card button:hover {
  transform: scale(1.03);
  opacity: 0.9;
}
.error-msg {
  color: var(--error);
  margin-top: 12px;
  font-weight: bold;
}
</style>
</head>
<body>
<div class="edit-card">
  <h2>Edit User</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>" required />
    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required />
    <button type="submit">Update User</button>
  </form>
  <?php if($error) echo '<div class="error-msg">'.$error.'</div>'; ?>
</div>
</body>
</html>
