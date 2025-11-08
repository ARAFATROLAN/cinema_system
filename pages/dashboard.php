<?php
// ===== Enable error reporting =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Only start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// ===== Database connection =====
include_once(__DIR__ . '/../config/db_connect.php');

// ===== Fetch stats =====
// Total clients
$total_clients = $conn->query("SELECT COUNT(*) AS total FROM clients")->fetch_assoc()['total'] ?? 0;

// Total tickets validated (used)
$total_tickets = $conn->query("SELECT COUNT(*) AS total FROM clients WHERE status='used'")->fetch_assoc()['total'] ?? 0;

// Today's sales
$today = date('Y-m-d');
$today_sales = $conn->query("SELECT SUM(amount_paid) AS total FROM clients WHERE DATE(created_at)='$today'")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Smart Cinema Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* === Body & Background === */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#0f0c29,#302b63,#24243e);
    margin: 0;
    padding: 0;
    color: #fff;
    overflow-x: hidden;
    position: relative;
}

/* === Particle Canvas === */
#particles-js {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    z-index: 0;
    pointer-events: none;
}

/* === Floating Icons === */
.floating-icons {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    z-index: 1;
    pointer-events: none;
}
.floating-icons img {
    position: absolute;
    width: 35px;
    animation: floatIcon linear infinite;
}
@keyframes floatIcon {
    0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(-50px) rotate(360deg); opacity: 0; }
}

/* === Navbar with rotating neon border === */
.navbar-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
    margin: 20px auto;
    padding: 5px;
    border-radius: 14px;
    background: linear-gradient(270deg, #ff4500, #ff8c00, #ffd700, #ff4500);
    background-size: 600% 600%;
    animation: rotateBorder 8s linear infinite;
}
@keyframes rotateBorder {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.navbar {
    display: flex;
    justify-content: center;
    gap: 25px;
    background: rgba(0,0,0,0.7);
    padding: 14px 24px;
    border-radius: 10px;
    position: relative;
    z-index: 2;
}
.navbar a {
    color: #ff8c00;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    padding: 8px 16px;
    border-radius: 8px;
    transition: 0.3s;
}
.navbar a:hover {
    color: #ffd700;
    transform: scale(1.1);
    text-shadow: 0 0 10px #ff8c00;
}

/* === Stats Box === */
.stats-box {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin: 20px auto 40px;
    flex-wrap: wrap;
    z-index: 10;
    position: relative;
}
.stat-card {
    background: rgba(0,0,0,0.6);
    padding: 20px 25px;
    border-radius: 14px;
    box-shadow: 0 0 25px rgba(255,140,0,0.5);
    min-width: 180px;
    text-align: center;
    transition: 0.3s;
}
.stat-card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 35px rgba(255,140,0,0.8);
}
.stat-card h2 {
    font-size: 28px;
    color: #ff4500;
    margin-bottom: 8px;
}
.stat-card p {
    font-size: 14px;
    color: #ffd700;
}

/* === Welcome Section === */
.content {
    text-align: center;
    padding: 30px 20px;
    position: relative;
    z-index: 10;
}
.content h1 {
    font-size: 38px;
    color: #ff4500;
    text-shadow: 0 0 25px #ff8c00;
    margin-bottom: 15px;
    animation: fadeInOut 4s ease-in-out infinite;
}
@keyframes fadeInOut {
    0%, 100% { opacity: 0; }
    50% { opacity: 1; }
}
.content p {
    font-size: 18px;
    color: #f0f0f0;
    margin-bottom: 30px;
}

/* === Video Display === */
.video-container {
    display: flex;
    justify-content: center;
    margin-bottom: 50px;
}
.video-container video {
    width: 80%;
    max-width: 700px;
    height: 300px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 0 30px rgba(255,69,0,0.8);
    animation: float 6s ease-in-out infinite;
}
@keyframes float {
    0%,100%{ transform: translateY(0px); }
    50% { transform: translateY(-8px); }
}

/* === Action Buttons === */
.actions {
    text-align: center;
    margin-bottom: 50px;
    z-index: 10;
}
.actions a {
    display: inline-block;
    background: linear-gradient(45deg, #ff4500, #ff8c00, #ffd700);
    background-size: 300% 300%;
    padding: 14px 28px;
    margin: 12px;
    border-radius: 14px;
    color: white;
    font-weight: bold;
    font-size: 16px;
    text-decoration: none;
    box-shadow: 0 0 20px rgba(255,140,0,0.8);
    transition: all 0.4s ease;
    animation: gradientShift 6s ease infinite;
}
.actions a:hover {
    transform: scale(1.1) translateY(-3px);
    box-shadow: 0 0 30px rgba(255,140,0,1);
}
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* === Footer === */
footer {
    text-align: center;
    padding: 20px;
    color: #ffd700;
    background: rgba(0,0,0,0.4);
    box-shadow: 0 -2px 10px rgba(255,69,0,0.4);
    z-index: 10;
    position: relative;
    font-size: 14px;
}

/* === Responsive === */
@media screen and (max-width:480px){
    .navbar { flex-direction: column; gap: 15px; }
    .video-container video { width: 95%; height: 200px; }
    .actions a { width: 80%; padding: 12px 0; margin: 10px 0; }
    .stats-box { flex-direction: column; align-items: center; }
}
</style>
</head>
<body>

<!-- Particle background -->
<div id="particles-js"></div>

<!-- Floating icons -->
<div class="floating-icons">
    <img src="../images/star.png" style="left:5%; animation-duration: 12s;">
    <img src="../images/ticket.png" style="left:25%; animation-duration: 15s;">
    <img src="../images/reel.png" style="left:45%; animation-duration: 18s;">
    <img src="../images/star.png" style="left:70%; animation-duration: 14s;">
    <img src="../images/ticket.png" style="left:85%; animation-duration: 16s;">
</div>

<!-- Navbar with rotating border -->
<div class="navbar-wrapper">
    <div class="navbar">
        <a href="register_client.php">🎟 Register Client</a>
        <a href="validate_ticket.php">✅ Validate Ticket</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="notifications.php">🔔 Notifications</a>
        <a href="help.php">❓ Help</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<!-- Stats Box -->
<div class="stats-box">
    <div class="stat-card">
        <h2><?= $total_clients ?></h2>
        <p>Total Clients Registered</p>
    </div>
    <div class="stat-card">
        <h2><?= $total_tickets ?></h2>
        <p>Total Tickets Validated</p>
    </div>
    <div class="stat-card">
        <h2>UGX <?= number_format($today_sales) ?></h2>
        <p>Today's Sales</p>
    </div>
</div>

<!-- Welcome Content -->
<div class="content">
    <h1>🎬 Welcome, <?= htmlspecialchars($username) ?>!</h1>
    <p>Manage your cinema operations efficiently: register clients, validate tickets, and track sales.</p>

    <div class="video-container">
        <video autoplay muted loop>
            <source src="../videos/vidio.mp4" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>
    </div>
</div>

<!-- Action Buttons -->
<div class="actions">
    <a href="register_client.php">🎟 Register Client</a>
    <a href="validate_ticket.php">✅ Validate Ticket</a>
</div>

<footer>
    &copy; <?= date('Y') ?> Kampala Smart Cinema | SmartTech Innovations
