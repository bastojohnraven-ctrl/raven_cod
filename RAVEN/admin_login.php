<?php
session_start();
include 'db_connect.php';

// Set your own admin username and password here
$admin_username = 'admin';
$admin_password_plain = 'Raven456'; // Change to a strong password
$hashed_password = password_hash($admin_password_plain, PASSWORD_DEFAULT);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $admin_username && password_verify($password, $hashed_password)) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Login</title>
<style>
:root {
  --primary: #4e54c8;
  --secondary: #8f94fb;
  --accent: #6ef0ff;
  --glass-bg: rgba(30,34,53,0.75);
  --glass-blur: 15px;
  --text: #ffffff;
  --error: #ff6b6b;
  --shadow: rgba(0,0,0,0.7);
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: 'Segoe UI', Arial, sans-serif;
  background: linear-gradient(135deg, #0f0f15, #1a1a24);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  overflow: hidden;
}

/* LOGIN CARD */
.login-card {
  background: var(--glass-bg);
  backdrop-filter: blur(var(--glass-blur));
  padding: 45px 35px;
  border-radius: 20px;
  box-shadow: 0 15px 40px var(--shadow);
  width: 400px;
  max-width: 90%;
  text-align: center;
  color: var(--text);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
  position: relative;
  overflow: hidden;
}

/* Neon glow effect */
.login-card::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent), var(--primary));
  animation: rotate 6s linear infinite;
  z-index: 0;
  opacity: 0.2;
}

@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.login-card:hover {
  transform: scale(1.06) translateY(-5px);
  box-shadow: 0 20px 60px var(--shadow);
}

.login-card h2 {
  margin-bottom: 30px;
  color: var(--secondary);
  font-size: 2rem;
  position: relative;
  z-index: 1;
  text-shadow: 0 2px 10px var(--accent);
  letter-spacing: 1px;
}

/* INPUTS */
.login-card input {
  width: 100%;
  padding: 15px 18px;
  margin: 15px 0;
  border-radius: 12px;
  border: none;
  outline: none;
  background: rgba(255,255,255,0.05);
  color: var(--text);
  font-size: 1rem;
  position: relative;
  z-index: 1;
  transition: background 0.3s, transform 0.2s;
}

.login-card input:focus {
  background: rgba(78,84,200,0.2);
  transform: scale(1.02);
}

/* PLACEHOLDER */
.login-card input::placeholder {
  color: rgba(255,255,255,0.6);
  font-weight: 500;
}

/* BUTTON */
.login-card button {
  width: 100%;
  padding: 16px;
  margin-top: 20px;
  border-radius: 14px;
  border: none;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  color: var(--text);
  font-weight: bold;
  font-size: 1.1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 8px 20px var(--shadow);
  position: relative;
  z-index: 1;
}

.login-card button:hover {
  transform: scale(1.08) translateY(-2px);
  box-shadow: 0 12px 30px rgba(78,84,200,0.6);
}

/* ERROR MESSAGE */
.error {
  color: var(--error);
  margin-top: 15px;
  font-weight: bold;
  font-size: 0.95rem;
  position: relative;
  z-index: 1;
  animation: shake 0.3s ease;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-5px); }
  40%, 80% { transform: translateX(5px); }
}
</style>
</head>
<body>
<div class="login-card">
  <h2>Admin Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Login</button>
  </form>
  <?php if($error) echo '<div class="error">'.$error.'</div>'; ?>
</div>
</body>
</html>