<?php
$servername = "localhost";   // XAMPP default server
$username = "root";          // XAMPP default user
$password = "";              // XAMPP default password (empty)
$dbname = "celesticare";     // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Database connected successfully!";
}
?>
