<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Dashboard</title>
<style>
:root {
  --bg: #0f0f15;
  --card: rgba(30,34,53,0.85);
  --accent: #4e54c8;
  --accent2: #8f94fb;
  --text: #ffffff;
  --danger: #ff6b6b;
  --success: #4ef59f;
  --shadow: rgba(0,0,0,0.6);
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: 'Segoe UI', Arial, sans-serif;
  background: linear-gradient(135deg, #0f0f15, #1a1a2e);
  color: var(--text);
  transition: background 0.5s;
}

/* HEADER */
header {
  padding: 20px;
  background: linear-gradient(90deg, var(--accent), var(--accent2));
  text-align: center;
  font-size: 1.8rem;
  font-weight: bold;
  letter-spacing: 1px;
  box-shadow: 0 4px 20px var(--shadow);
  position: sticky;
  top: 0;
  z-index: 100;
}

/* LAYOUT */
.container {
  display: flex;
  min-height: 100vh;
}

/* NAVIGATION */
nav {
  width: 250px;
  background: var(--card);
  padding: 25px 15px;
  box-shadow: 2px 0 20px var(--shadow);
  display: flex;
  flex-direction: column;
  gap: 12px;
}

nav a {
  display: block;
  padding: 12px 15px;
  text-decoration: none;
  color: var(--text);
  border-radius: 12px;
  font-weight: 600;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(8px);
  transition: 0.3s ease-in-out;
  box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

nav a:hover {
  background: linear-gradient(90deg, var(--accent), var(--accent2));
  transform: translateX(6px) scale(1.02);
  box-shadow: 0 6px 15px rgba(78,84,200,0.5);
}

/* MAIN CONTENT */
main {
  flex: 1;
  padding: 30px;
  background: linear-gradient(180deg, rgba(15,15,21,0.9), rgba(26,26,46,0.95));
}

/* CARD */
.card {
  background: var(--card);
  padding: 25px;
  border-radius: 18px;
  box-shadow: 0 10px 30px var(--shadow);
  transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.7);
}

.card h2 {
  margin-top: 0;
  margin-bottom: 20px;
  font-size: 1.6rem;
  color: var(--accent2);
  text-shadow: 0 2px 4px rgba(0,0,0,0.7);
}

/* TABLE */
table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  border-radius: 12px;
  overflow: hidden;
}

th, td {
  padding: 15px 12px;
  text-align: left;
}

th {
  background: rgba(255,255,255,0.1);
  font-weight: 600;
  color: var(--accent2);
}

tr {
  transition: 0.3s;
}

tr:nth-child(even) {
  background: rgba(255,255,255,0.05);
}

tr:hover {
  background: rgba(78,84,200,0.15);
  transform: scale(1.01);
}

/* ACTION BUTTONS */
.action-btn {
  padding: 8px 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  color: var(--text);
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}

.edit-btn {
  background: var(--success);
}

.edit-btn:hover {
  transform: scale(1.15) rotate(-2deg);
  box-shadow: 0 8px 20px rgba(78,245,159,0.5);
}

.delete-btn {
  background: var(--danger);
}

.delete-btn:hover {
  transform: scale(1.15) rotate(2deg);
  box-shadow: 0 8px 20px rgba(255,107,107,0.5);
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .container {
    flex-direction: column;
  }
  nav {
    width: 100%;
    flex-direction: row;
    overflow-x: auto;
    padding: 10px;
  }
  nav a {
    flex: 1;
    margin-right: 10px;
    text-align: center;
  }
}
</style>
</head>
<body>
<header>Admin Dashboard</header>
<div class="container">
<nav>
  <a href="#">Dashboard</a>
  <a href="#">Users</a>
  <a href="admin_logout.php">Logout</a>
</nav>
<main>
  <?php
  include 'db_connect.php';
  $result = $conn->query("SELECT id, username, email FROM users");
  ?>
  <div class="card">
    <h2>Registered Users</h2>
    <table>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Action</th></tr>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['username']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td>
            <button class="action-btn edit-btn" onclick="window.location.href='edit_user.php?id=<?php echo $row['id']; ?>'">Edit</button>
            <button class="action-btn delete-btn" onclick="if(confirm('Are you sure?')) window.location.href='delete_user.php?id=<?php echo $row['id']; ?>'">Delete</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</main>
</div>
</body>
</html>
