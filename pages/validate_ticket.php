<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include_once(__DIR__ . '/../config/db_connect.php');

$message = '';
$ticket_valid = null;
$ticket = null;

// ===== Handle ticket validation =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticket_code = trim($_POST['ticket_code'] ?? '');

    if ($ticket_code === '') {
        $message = "⚠️ Please enter a ticket code.";
    } else {
        // ✅ Validate ticket from 'clients' table
        $stmt = $conn->prepare("SELECT id, full_name, movie_name, amount_paid, status, created_at 
                                FROM clients WHERE ticket_code = ? LIMIT 1");
        $stmt->bind_param("s", $ticket_code);
        $stmt->execute();
        $result = $stmt->get_result();
        $ticket = $result->fetch_assoc();
        $stmt->close();

        if ($ticket) {
            if ($ticket['status'] === 'used') {
                $ticket_valid = false;
                $message = "❌ This ticket has already been used!";
            } else {
                $ticket_valid = true;
                $message = "✅ Ticket verified successfully!";
                
                // ✅ Mark ticket as used
                $update = $conn->prepare("UPDATE clients SET status='used' WHERE id=?");
                $update->bind_param("i", $ticket['id']);
                $update->execute();
                $update->close();
            }
        } else {
            $ticket_valid = false;
            $message = "❌ Invalid ticket code.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🎫 Validate Ticket - Smart Cinema</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* === Global Styling === */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
    color: white;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
}

/* Animated background effect */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 25% 25%, rgba(255,69,0,0.15), transparent 40%),
                radial-gradient(circle at 75% 75%, rgba(255,140,0,0.15), transparent 40%);
    animation: moveBg 15s infinite linear;
    z-index: -1;
}
@keyframes moveBg {
    0% {transform: translate(0,0);}
    50% {transform: translate(-10%, -10%);}
    100% {transform: translate(0,0);}
}

/* === Navbar with rotating border === */
.navbar-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
    padding: 4px;
    margin: 15px auto;
    border-radius: 12px;
    background: linear-gradient(90deg, #ff4500, #ff8c00, #ff4500, #ff8c00);
    background-size: 300% 300%;
    animation: rotateBorder 6s linear infinite;
}
@keyframes rotateBorder {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}
.navbar {
    display: flex;
    justify-content: center;
    gap: 20px;
    background: rgba(0,0,0,0.7);
    padding: 12px 20px;
    border-radius: 8px;
    position: relative;
    z-index: 2;
}
.navbar a {
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    padding: 8px 18px;
    border-radius: 6px;
    transition: 0.3s;
}
.navbar a:hover {
    background: rgba(255,140,0,0.8);
    box-shadow: 0 0 10px rgba(255,140,0,0.7);
}

/* === Container === */
.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 40px;
    padding-bottom: 40px;
    animation: fadeIn 1.5s ease-in-out;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

/* === Validation Form === */
.ticket-form {
    background: rgba(0,0,0,0.6);
    padding: 40px 30px;
    border-radius: 18px;
    width: 420px;
    text-align: center;
    box-shadow: 0 0 25px rgba(255,69,0,0.7);
    backdrop-filter: blur(10px);
    transition: 0.3s ease-in-out;
}
.ticket-form:hover {
    transform: scale(1.02);
}

h1 {
    color:#ff4500;
    margin-bottom: 10px;
    text-shadow: 0 0 15px #ff8c00;
}

p.sub {
    color: #ccc;
    font-size: 14px;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ff4500;
    background: #1e1e1e;
    color: #fff;
    font-size: 16px;
    transition: 0.3s;
}
input:focus {
    border: 1px solid #ff8c00;
    box-shadow: 0 0 10px #ff8c00;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #ff4500, #ff8c00);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 0 15px rgba(255,140,0,0.8);
}

/* === Message Styling === */
.message {
    margin-bottom: 15px;
    font-weight: bold;
    font-size: 15px;
}
.message.valid { color: #4CAF50; }
.message.invalid { color: #ff6b6b; }

/* === Ticket Display Card === */
.ticket-card {
    margin-top: 25px;
    padding: 20px;
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    box-shadow: 0 0 15px rgba(255,69,0,0.3);
    text-align: left;
    animation: slideUp 1s ease-in-out;
}
@keyframes slideUp {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
.ticket-card h3 {
    color: #ffd700;
    margin-bottom: 10px;
}
.ticket-card p {
    margin: 5px 0;
    font-size: 15px;
}

/* === Footer === */
footer {
    text-align: center;
    padding: 12px;
    color: #ffd700;
    background: rgba(0,0,0,0.4);
    font-size: 13px;
    box-shadow: 0 -2px 10px rgba(255,69,0,0.3);
}

/* === Responsive === */
@media screen and (max-width:480px){
    .ticket-form { width: 90%; padding: 25px; }
}
</style>
</head>
<body>

<!-- === Navbar with rotating border === -->
<div class="navbar-wrapper">
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="notifications.php">🔔 Notifications</a>
        <a href="help.php">❓ Help</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<!-- === Main Container === -->
<div class="container">
    <div class="ticket-form">
        <h1>🎫 Validate Ticket</h1>
        <p class="sub">Enter a ticket code below to check its validity.</p>

        <?php if($message): ?>
            <div class="message <?= $ticket_valid ? 'valid' : 'invalid' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="ticket_code" placeholder="Enter ticket code..." required>
            <button type="submit">Validate Ticket</button>
        </form>

        <!-- ✅ Show ticket details if valid -->
        <?php if($ticket_valid && $ticket): ?>
            <div class="ticket-card">
                <h3>🎟 Ticket Details</h3>
                <p><strong>Client:</strong> <?= htmlspecialchars($ticket['full_name']) ?></p>
                <p><strong>Movie:</strong> <?= htmlspecialchars($ticket['movie_name']) ?></p>
                <p><strong>Amount Paid:</strong> UGX <?= htmlspecialchars($ticket['amount_paid']) ?></p>
                <p><strong>Issued On:</strong> <?= date("F j, Y, g:i a", strtotime($ticket['created_at'])) ?></p>
                <p><strong>Status:</strong> ✅ Marked as Used</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- === Footer === -->
<footer>
    &copy; <?= date('Y'); ?> Kampala Smart Cinema | Designed by SmartTech Innovations
</footer>

</body>
</html>
