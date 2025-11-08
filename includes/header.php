<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current file name (helps to avoid redirecting login.php)
$current_page = basename($_SERVER['PHP_SELF']);

// Redirect only if NOT logged in AND not on the login page
if (!isset($_SESSION['username']) && $current_page !== 'login.php') {
    header("Location: ../pages/login.php");
    exit;
}
?>
<!-- Shared Header Navigation -->
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(120deg, #89f7fe, #66a6ff);
        min-height: 100vh;
        color: #333;
    }
    .navbar {
        background-color: #222;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 30px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    .navbar .logo {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .navbar .logo img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }
    .navbar h1 {
        font-size: 18px;
        margin: 0;
    }
    .navbar a {
        color: white;
        text-decoration: none;
        margin: 0 10px;
        font-weight: bold;
        transition: 0.3s;
    }
    .navbar a:hover {
        color: #4CAF50;
    }
</style>

<div class="navbar">
    <div class="logo">
        <img src="../assets/logo.png" alt="Cinema Logo">
        <h1>Cinema Admin Panel</h1>
    </div>
    <div class="nav-links">
        <a href="../pages/dashboard.php">🏠 Dashboard</a>
        <a href="../pages/register_client.php">🎟 Register Client</a>
        <a href="../pages/validate_ticket.php">✅ Validate Ticket</a>
        <a href="../pages/logout.php">🚪 Logout</a>
    </div>
</div>
