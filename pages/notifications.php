<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications - Smart Cinema</title>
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
    background: rgba(0,0,0,0.6);
    padding: 40px 30px;
    border-radius: 20px;
    width: 450px;
    text-align: center;
    box-shadow: 0 0 30px rgba(255,69,0,0.7);
    backdrop-filter: blur(12px);
}

h2 {
    color:#ff4500;
    margin-bottom: 20px;
    text-shadow: 0 0 10px #ff8c00;
}

.notification {
    background:#1e1e1e;
    border:1px solid #ff4500;
    padding:15px;
    margin:12px 0;
    border-radius:12px;
    text-align: left;
    font-size: 16px;
    box-shadow: 0 0 10px rgba(255,69,0,0.5);
    transition: 0.3s;
}
.notification:hover {
    background:#292929;
    border-color:#ff8c00;
    box-shadow: 0 0 20px rgba(255,140,0,0.7);
}

a.back-btn {
    color:#ff8c00;
    text-decoration:none;
    display:inline-block;
    margin-top:15px;
    font-weight:bold;
    transition: 0.3s;
}
a.back-btn:hover {
    color:#ffd700;
    text-shadow: 0 0 8px #ffd700;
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
        <h2>Notifications</h2>
        <p>Welcome, <?= htmlspecialchars($username) ?>! Here are your latest notifications:</p>

        <div class="notification">🎬 New movie added: "Black Panther 2"</div>
        <div class="notification">🕒 Your booking for "Avengers" is confirmed.</div>
        <div class="notification">💬 Message from admin: "Cinema closed on Monday."</div>

        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

<div class="footer-note">&copy; <?= date('Y'); ?> Kampala Smart Cinema</div>

</body>
</html>
