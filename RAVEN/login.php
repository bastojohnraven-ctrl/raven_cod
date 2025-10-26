<?php
session_start();
include 'db_connect.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    // Allow login using username OR email
    $stmt = $conn->prepare("SELECT id, password FROM users 
                            WHERE LOWER(username)=LOWER(?) 
                            OR LOWER(email)=LOWER(?)");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed);
        $stmt->fetch();
        if (password_verify($password, $hashed)) {
            $_SESSION['user_id'] = $id;
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Call of Duty Fan Site</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="login.css">
</head>
<body>
<div class="login-bg"></div>
<div class="login-container">
<div class="login-card">
<h2>Welcome Back</h2>
<?php if (!empty($error)): ?>
<div class="error-message"><?php echo $error; ?></div>
<?php endif; ?>
<form method="post" class="login-form" autocomplete="off">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Log In</button>
</form>
<div class="signup-link">Don't have an account? <a href="signup.php">Sign Up</a></div>
</div>
</div>
</body>
</html>

