<?php
// Database credentials
$host = 'sql211.infinityfree.com';
$db   = 'if0_40257462_db_raven';
$user = 'if0_40257462'; // Change if your MySQL user is different
$pass = '6OnQqItvhq1';     // Change if your MySQL password is set

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>