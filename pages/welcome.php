<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Optional: Get admin name from session (if stored)
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>
<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1f1c2c, #928dab);
    color: white;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}

.welcome-container {
    text-align: center;
    animation: fadeIn 1.5s ease-in-out;
}

h1 {
    font-size: 3rem;
    letter-spacing: 2px;
    animation: slideUp 1.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.8); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Add a loading animation or logo */
.loader {
    border: 5px solid #fff;
    border-top: 5px solid #928dab;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    margin: 20px auto;
    animation: spin 2s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<!-- Redirect to dashboard after 3 seconds -->
<meta http-equiv="refresh" content="3;url=dashboard.php">
</head>
<body>
    <div class="welcome-container">
        <h1>Welcome back, <?php echo htmlspecialchars($admin_name); ?>!</h1>
        <div class="loader"></div>
        <p>Loading your dashboard...</p>
    </div>
</body>
</html>
