<?php
session_start();
include_once(__DIR__ . '/../config/db_connect.php');

$message = "";

// ===== Ensure a verified user exists =====
if (!isset($_SESSION['verified_user_id'])) {
    header("Location: forgot_password.php");
    exit();
}

$user_id = $_SESSION['verified_user_id'];

// ===== Fetch current hashed password from DB =====
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// ===== Determine if user is coming from reset code =====
$from_reset_code = $_SESSION['from_reset_code'] ?? false;

// ===== Handle form submission =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = trim($_POST['old_password'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    // ===== Validation =====
    if ($password === '' || $confirm === '') {
        $message = "⚠️ Please fill in all password fields.";
    } elseif ($password !== $confirm) {
        $message = "❌ New passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "⚠️ New password must be at least 6 characters.";
    } else {
        if (!$from_reset_code) {
            if ($old_password === '') {
                $message = "⚠️ Please enter your current password.";
            } elseif (!password_verify($old_password, $user['password'])) {
                $message = "❌ Current password is incorrect.";
            }
        }

        if ($message === '') {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
            $stmt->bind_param("si", $hashed, $user_id);
            $stmt->execute();
            $stmt->close();

            unset($_SESSION['verified_user_id']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['from_reset_code']);

            // ===== Redirect to login with success =====
            header("Location: login.php?reset_success=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - Smart Cinema</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}

form {
    background: rgba(0,0,0,0.6);
    padding: 35px 30px;
    border-radius: 20px;
    width: 360px;
    text-align: center;
    box-shadow: 0 0 35px rgba(255,69,0,0.7);
    backdrop-filter: blur(10px);
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    color:#ff4500;
    margin-bottom: 20px;
    text-shadow: 0 0 10px #ff8c00;
}

input, button {
    width: 100%;
    margin: 12px 0;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-size: 15px;
}

input {
    background:#1e1e1e; 
    color:#fff; 
    border:1px solid #ff4500;
}

input:focus { 
    outline:none; 
    border:1px solid #ff8c00; 
    box-shadow:0 0 10px #ff8c00; 
}

button { 
    background:#ff4500; 
    color:#fff; 
    font-weight:bold; 
    cursor:pointer; 
    transition:0.3s; 
}
button:hover { 
    background:#ff8c00; 
    box-shadow:0 0 10px #ff8c00; 
}

.message { 
    margin-bottom:12px; 
    font-weight:bold; 
    color:#ffd700; 
}

a { 
    color:#ff8c00; 
    text-decoration:underline; 
    font-size:14px;
}
a:hover { color:#ffd700; }

.toggle-password {
    position: absolute;
    right: 15px;
    top: 42%;
    cursor: pointer;
    color: #ff4500;
}

.password-wrapper {
    position: relative;
}

@media screen and (max-width:480px){
    form { width:90%; padding:25px; }
}
</style>
</head>
<body>

<form method="POST" action="">
    <h2>Reset Password</h2>
    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <?php if (!$from_reset_code): ?>
        <div class="password-wrapper">
            <input type="password" name="old_password" placeholder="Current password">
            <span class="toggle-password" onclick="togglePassword(this, 'old_password')">👁️</span>
        </div>
    <?php endif; ?>

    <div class="password-wrapper">
        <input type="password" name="password" placeholder="New password" required>
        <span class="toggle-password" onclick="togglePassword(this, 'password')">👁️</span>
    </div>

    <div class="password-wrapper">
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <span class="toggle-password" onclick="togglePassword(this, 'confirm_password')">👁️</span>
    </div>

    <button type="submit">Reset Password</button>
    <p><a href="login.php">Back to Login</a></p>
</form>

<script>
function togglePassword(el, fieldName) {
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (input.type === "password") {
        input.type = "text";
        el.textContent = "🙈";
    } else {
        input.type = "password";
        el.textContent = "👁️";
    }
}
</script>

</body>
</html>
