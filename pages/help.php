<?php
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
<title>Help Center - Smart Cinema</title>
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
    width: 500px;
    text-align: left;
    box-shadow: 0 0 30px rgba(255,69,0,0.7);
    backdrop-filter: blur(12px);
}

h1 {
    color:#ff4500;
    margin-bottom: 15px;
    text-align: center;
    text-shadow: 0 0 10px #ff8c00;
}

p {
    margin-bottom: 20px;
    font-size: 16px;
    text-align: center;
}

ul {
    list-style-type: none;
    padding: 0;
}

ul li {
    background: #1e1e1e;
    border: 1px solid #ff4500;
    padding: 12px 15px;
    margin: 10px 0;
    border-radius: 10px;
    transition: 0.3s;
}

ul li:hover {
    background: rgba(255,69,0,0.15);
}

ul li strong {
    color: #ff8c00;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #ff8c00;
    text-decoration: underline;
    font-weight: bold;
}
.back-link:hover {
    color: #ffd700;
}

/* Search box */
.search-form {
    display: flex;
    justify-content: center;
    margin: 25px 0;
}
.search-form input[type="text"] {
    width: 70%;
    padding: 10px 12px;
    border-radius: 10px 0 0 10px;
    border: none;
    outline: none;
    font-size: 16px;
}
.search-form button {
    padding: 10px 15px;
    border: none;
    border-radius: 0 10px 10px 0;
    background: #ff4500;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.search-form button:hover {
    background: #ff8c00;
    box-shadow: 0 0 10px #ff8c00;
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
    .search-form input[type="text"] { width: 65%; }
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
        <h1>💡 Help Center</h1>
        <p>Hello, <?= htmlspecialchars($username) ?>! Find answers to common questions below or search online.</p>

        <ul>
            <li><strong>Q:</strong> How do I book a ticket?<br><strong>A:</strong> Go to Dashboard → Select movie → Book ticket.</li>
            <li><strong>Q:</strong> How do I reset my password?<br><strong>A:</strong> Click "Forgot Password?" on login page.</li>
            <li><strong>Q:</strong> How do I update my profile?<br><strong>A:</strong> Go to Settings and edit your information.</li>
        </ul>

        <!-- Search Form -->
        <form class="search-form" method="GET" action="search_results.php" target="_blank">
            <input type="text" name="query" placeholder="Search your question..." required>
            <button type="submit">Search</button>
        </form>

        <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</div>

<div class="footer-note">&copy; <?= date('Y'); ?> Kampala Smart Cinema</div>

</body>
</html>
