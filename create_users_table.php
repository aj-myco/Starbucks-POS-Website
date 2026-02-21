<?php
// create_users_table.php - Script to create the users table

$conn = new mysqli('localhost', 'root', '', 'starbucks_pos', 3306);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('cashier', 'manager') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully.\n";
} else {
    echo "Error creating users table: " . $conn->error . "\n";
}

// Insert a default cashier user for testing
$username = 'cashier1';
$password = 'password123'; // Plain text as per current code
$role = 'cashier';

$stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $password, $role);
if ($stmt->execute()) {
    echo "Default cashier user inserted.\n";
} else {
    echo "Error inserting user: " . $stmt->error . "\n";
}

$conn->close();
?>
