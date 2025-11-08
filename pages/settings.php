<?php
// Enable error display
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings - Smart Cinema</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
    color: white;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin: 0;
}

.navbar {
    background: rgba(255,69,0,0.85);
    display: flex;
    justify-content: center;
    padding: 12px 0;
    gap: 15px;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 0 15px rgba(255,69,0,0.6);
}
.navbar a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    padding: 8px 14px;
    border-radius: 8px;
    transition: 0.3s;
}
.navbar a:hover {
    background: rgba(255,140,0,0.85);
    box-shadow: 0 0 15px rgba(255,140,0,0.7);
}

.container-wrapper {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    animation: fadeInContainer 3s ease-in-out;
}

@keyframes fadeInContainer {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

.container {
    background: rgba(0,0,0,0.65);
    padding: 40px 30px;
    border-radius: 20px;
    width: 450px;
    text-align: center;
    box-shadow: 0 0 30px rgba(255,69,0,0.7);
    backdrop-filter: blur(12px);
}

h1 {
    color:#ff4500;
    margin-bottom: 20px;
    text-shadow: 0 0 10px #ff8c00;
}

p { margin-bottom: 25px; font-size: 16px; }

.settings-form {
    text-align: left;
}

.settings-form label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #ff8c00;
}

.settings-form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 10px;
    border: 1px solid #ff4500;
    background: #1e1e1e;
    color: #fff;
    font-size: 14px;
}

.settings-form button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: #ff4500;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.settings-form button:hover {
    background: #ff8c00;
    box-shadow: 0 0 15px #ff8c00;
}

.footer-note {
    text-align: center;
    padding: 15px;
    color: #ffd700;
    background: rgba(0,0,0,0.3);
    box-shadow: 0 -2px 10px rgba(255,69,0,0.3);
    font-size: 13px;
}

@media screen and (max-width:480px){
    .container { width:90%; padding:25px; }
}
</style>
</head>
<body>

<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="settings.php">Settings</a>
    <a href="notifications.php">Notifications</a>
    <a href="help.php">Help Center</a>
    <a href="logout.php">Logout</a>
</div>


<div class="container-wrapper">
    <div class="container">
        <h1>⚙️ Settings</h1>
        <p>Welcome, <?= htmlspecialchars($username) ?>! Update your account and preferences below.</p>

        <form class="settings-form" method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">New Password</label>
            <input type="password" id="password" name="password" placeholder="Enter new password">

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password">

            <button type="submit">Update Settings</button>
        </form>
    </div>
</div>

<div class="footer-note">&copy; <?= date('Y'); ?> Kampala Smart Cinema</div>

</body>
</html>
