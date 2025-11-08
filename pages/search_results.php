<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get the search query and sanitize it
$query = isset($_GET['query']) ? urlencode(trim($_GET['query'])) : '';

if ($query) {
    // Redirect to Google search in a new tab
    header("Location: https://www.google.com/search?q=$query");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Results - Smart Cinema</title>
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

.no-query {
    text-align: center;
    margin-top: 50px;
    font-size: 18px;
    color: #ffd700;
}

.footer-note {
    text-align: center;
    padding: 10px;
    color: #ffd700;
    background: rgba(0,0,0,0.3);
    font-size: 13px;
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

<?php if (!$query): ?>
    <p class="no-query">No search query provided. Please go back and enter a search term.</p>
<?php endif; ?>

<div class="footer-note">&copy; <?= date('Y'); ?> Kampala Smart Cinema</div>

</body>
</html>
