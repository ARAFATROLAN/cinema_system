<?php
// Enable errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once(__DIR__ . '/../config/db_connect.php');

$adminUsername = "admin";
$adminPassword = "admin123";

// -------- Check if 'users' table exists --------
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows == 0) {
    die("❌ 'users' table not found in database. Please create it first.");
}

// -------- Check if admin already exists --------
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $adminUsername);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "⚠️ Admin user already exists.";
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// -------- Hash the password --------
$hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

// -------- Insert admin into database --------
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
if (!$stmt) {
    die("❌ Prepare failed (INSERT): " . $conn->error);
}
$stmt->bind_param("ss", $adminUsername, $hashedPassword);
if ($stmt->execute()) {
    echo "<h3>✅ Admin user created successfully!</h3>";
    echo "<p><strong>Username:</strong> $adminUsername<br>";
    echo "<strong>Password:</strong> $adminPassword</p>";
    echo "<a href='login.php'>➡ Go to Login</a>";
} else {
    echo "❌ Error creating admin: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
