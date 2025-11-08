<?php
session_start();
include_once(__DIR__ . '/../config/db_connect.php');

$message = "";

// ===== Ensure the reset email is set =====
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

// ===== Check if code is pre-filled via GET (optional) =====
$pre_filled_code = trim($_GET['code'] ?? '');

// ===== Handle form submission =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');

    if ($code === '') {
        $message = "⚠️ Please enter the code.";
    } else {
        // ===== Verify code and expiry =====
        $stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE email = ? AND reset_token = ?");
        $stmt->bind_param("ss", $email, $code);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            $expiry_time = strtotime($user['reset_expires']);
            $current_time = time();

            if ($expiry_time > $current_time) {
                // ✅ Code valid and not expired
                $_SESSION['verified_user_id'] = $user['id']; // store user id for reset_password.php

                // ===== Mark this session as coming from reset code =====
                $_SESSION['from_reset_code'] = true;

                // ===== Optional: Clear reset token so it can't be reused =====
                $stmt = $conn->prepare("UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?");
                $stmt->bind_param("i", $user['id']);
                $stmt->execute();
                $stmt->close();

                // ===== Auto-redirect to reset_password.php =====
                header("Location: reset_password.php");
                exit();
            } else {
                $message = "❌ Code expired. Please request a new one.";
            }
        } else {
            $message = "❌ Invalid code. Please check your email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enter Reset Code - Smart Cinema</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: rgba(255,69,0,0.05);
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    text-align: center;
    box-shadow: 0 0 25px rgba(255,69,0,0.5);
    backdrop-filter: blur(8px);
}
input, button {
    width: 100%;
    margin: 10px 0;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-size: 15px;
}
input { background:#1e1e1e; color:#fff; border:1px solid #ff4500; }
input:focus { outline:none; border:1px solid #ff8c00; box-shadow:0 0 10px #ff8c00; }
button { background:#ff4500; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
button:hover { background:#ff8c00; box-shadow:0 0 10px #ff8c00; }
.message { margin-bottom:10px; font-weight:bold; color:#ffd700; }
a { color:#ff8c00; text-decoration:underline; }
</style>
</head>
<body>
<form method="POST" action="">
    <h2>Enter Reset Code</h2>
    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    <input type="text" name="code" placeholder="6-digit code" required value="<?= htmlspecialchars($pre_filled_code) ?>">
    <button type="submit">Verify Code</button>
    <p><a href="forgot_password.php">⬅ Back</a></p>
</form>
</body>
</html>
