<?php
include_once(__DIR__ . '/../config/db_connect.php');

$new_password = 'admin123'; // the password you want
$hash = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hash, $username = 'admin');
$stmt->execute();
$stmt->close();

echo "Password reset done. Use 'admin123' to login.";
?>
