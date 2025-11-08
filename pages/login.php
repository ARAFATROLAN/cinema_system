<?php
// ===== Enable error reporting =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Include the database connection
include_once(__DIR__ . '/../config/db_connect.php');

$message = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $message = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ? LIMIT 1");

        if (!$stmt) {
            $message = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($user_id, $db_password);
                $stmt->fetch();

                // Password verification
                if ($db_password && password_verify($password, $db_password)) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $user_id;
                    header("Location: welcome.php"); // Redirect to animated welcome page
                    exit();
                }

                // Fallback for legacy plaintext passwords
                if ($db_password === $password) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    if ($update) {
                        $update->bind_param("si", $newHash, $user_id);
                        $update->execute();
                        $update->close();
                    }
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $user_id;
                    header("Location: welcome.php"); // Redirect to animated welcome page
                    exit();
                }

                $message = "Incorrect password.";
            } else {
                $message = "User not found.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Cinema Login</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    min-height: 100vh;
    padding-top: 60px;
    overflow-x: hidden;
}

.logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 25px;
    animation: fadeInLogo 2s ease-in-out;
}
.logo img { width: 90px; height: 90px; margin-bottom: 10px; }
.logo h1 { color: #ff4500; margin: 0; letter-spacing: 2px; font-size: 28px; text-shadow: 0 0 15px #ff8c00; }

@keyframes fadeInLogo {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

form {
    background: rgba(0,0,0,0.6);
    padding: 45px;
    border-radius: 25px;
    width: 360px;
    text-align: center;
    box-shadow: 0 0 35px rgba(255, 69, 0, 0.7);
    backdrop-filter: blur(12px);
    animation: fadeInForm 2s ease-in-out 0.5s forwards;
    opacity: 0;
}
@keyframes fadeInForm {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); opacity: 1; }
}

input, button {
    width: 100%;
    margin: 12px 0;
    padding: 14px;
    border-radius: 10px;
    border: none;
    font-size: 16px;
}
input { background: #1e1e1e; color: #fff; border: 1px solid #ff4500; }
input:focus { outline:none; border: 1px solid #ff8c00; box-shadow:0 0 10px #ff8c00; }

button { background: #ff4500; color: #fff; font-weight: bold; cursor: pointer; transition:0.3s; }
button:hover { background: #ff8c00; box-shadow: 0 0 15px #ff8c00; }

.error { color: #ff6b6b; margin-bottom: 12px; font-weight: bold; }

.decorative-text {
    margin-top: 20px;
    font-style: italic;
    color: #ff8c00;
    text-align: center;
    animation: glowText 3s infinite alternate;
}
@keyframes glowText {
    from { text-shadow: 0 0 5px #ff4500; }
    to { text-shadow: 0 0 25px #ffd700; }
}

.footer-note { color: #ffd700; font-size: 12px; margin-top: 15px; text-align:center; }
.forgot { color: #ff8c00; text-decoration: underline; display: block; text-align:center; margin-top:10px; font-weight:bold; }
.forgot:hover { color:#ffd700; }

.password-wrapper {
    position: relative;
}
.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #ff4500;
}
</style>
</head>
<body>

<div class="logo">
    <img src="../images/Free.png" alt="Cinema Logo">
    <h1>Kampala Smart Cinema</h1>
</div>

<form method="POST" action="">
    <h2>Admin Login</h2>
    
    <?php if ($message): ?>
        <div class="error"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <input type="text" name="username" placeholder="Enter your username" required>
    
    <div class="password-wrapper">
        <input type="password" name="password" placeholder="Enter your password" id="password" required>
        <span class="toggle-password" onclick="togglePassword()">👁️</span>
    </div>
    
    <button type="submit">Login</button>

    <div class="decorative-text">
        🎬 Enter the world of movies! ✨<br>
        🍿 Your cinema adventure awaits... 🌟<br>
        🎥 Lights, camera, action! 🚀
    </div>
</form>

<a href="forgot_password.php" class="forgot">Forgot Password?</a>

<div class="footer-note">&copy; <?= date('Y'); ?> Kampala Smart Cinema</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const toggle = document.querySelector('.toggle-password');
    if (input.type === 'password') {
        input.type = 'text';
        toggle.textContent = '🙈';
    } else {
        input.type = 'password';
        toggle.textContent = '👁️';
    }
}
</script>

</body>
</html>
