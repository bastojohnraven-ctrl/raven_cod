<?php
session_start();
session_unset();
session_destroy();
header('Location: admin_login.php');
exit();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout</title>
<style>
:root {
  --bg: #0f0f15;
  --card: rgba(30,34,53,0.85);
  --accent: #4e54c8;
  --accent2: #8f94fb;
  --text: #ffffff;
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
.logout-card {
  background: var(--card);
  backdrop-filter: blur(12px);
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.5);
  text-align: center;
  transition: transform 0.3s;
}
.logout-card:hover {
  transform: scale(1.03);
}
.logout-card h2 {
  color: var(--accent2);
  margin-bottom: 20px;
}
.logout-card a {
  display: inline-block;
  padding: 12px 25px;
  border-radius: 10px;
  background: linear-gradient(90deg, var(--accent), var(--accent2));
  color: var(--text);
  text-decoration: none;
  font-weight: bold;
  transition: transform 0.2s, opacity 0.3s;
}
.logout-card a:hover {
  transform: scale(1.05);
  opacity: 0.9;
}
</style>
</head>
<body>
<div class="logout-card">
  <h2>You have been logged out</h2>
  <p>Redirecting to login page...</p>
  <a href="admin_login.php">Go to Login</a>
</div>
</body>
</html>