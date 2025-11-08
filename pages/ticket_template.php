<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once(__DIR__ . '/../config/db_connect.php');

// Get the ticket code from URL
$ticket = isset($_GET['ticket']) ? trim($_GET['ticket']) : '';

$row = null;
if (!empty($ticket)) {
    $stmt = $conn->prepare("SELECT * FROM clients WHERE ticket_code = ?");
    $stmt->bind_param("s", $ticket);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
}

// If not found, show default
if (!$row) {
    $row = [
        'full_name'   => 'Unknown Full Name',
        'client_name' => 'Unknown Client',
        'movie_name'  => 'Unknown Movie',
        'amount_paid' => 0,
        'ticket_code' => 'Invalid / Not Found',
        'status'      => 'invalid'
    ];
}

// Generate QR code URL pointing to scan_ticket.php
$encodedTicket = urlencode($row['ticket_code']);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=" . urlencode("http://".$_SERVER['HTTP_HOST']."/cinema_system/pages/scan_ticket.php?ticket={$encodedTicket}");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🎟 Smart Cinema Ticket</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../assets/style.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg,#0f0c29,#302b63,#24243e);
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}
.ticket-card {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(255, 140, 0, 0.6);
    text-align: center;
    width: 90%;
    max-width: 420px;
    animation: fadeIn 1.2s ease;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}
.ticket-card img.logo {
    width: 110px;
    border-radius: 50%;
    margin-bottom: 15px;
    border: 3px solid #ff8c00;
    box-shadow: 0 0 20px rgba(255,140,0,0.7);
}
.ticket-card h1 {
    color: #ff8c00;
    font-size: 26px;
    margin-bottom: 10px;
}
.ticket-card p {
    font-size: 17px;
    margin: 8px 0;
}
.ticket-code {
    margin-top: 15px;
    font-weight: bold;
    color: #ffd700;
    letter-spacing: 2px;
    font-size: 18px;
}
.qr-container {
    margin: 20px 0;
}
.qr-container img {
    border-radius: 12px;
    border: 2px solid #ff8c00;
    box-shadow: 0 0 20px rgba(255,140,0,0.7);
}
footer {
    margin-top: 30px;
    font-size: 14px;
    color: #ffd700;
}
.animated-btn {
    background: linear-gradient(270deg, #ff3cac, #784ba0, #2b86c5, #27ae60, #f39c12);
    background-size: 1000% 1000%;
    animation: gradientShift 5s infinite alternate;
    border: none;
    padding: 12px 22px;
    color: white;
    font-weight: bold;
    border-radius: 12px;
    font-size: 16px;
    cursor: pointer;
    margin: 10px;
    transition: transform 0.3s, box-shadow 0.3s;
    text-decoration: none;
    display: inline-block;
}
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.animated-btn:hover {
    animation-play-state: paused;
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(255,255,255,0.6);
}
.print-btn:hover { background: #2ecc71 !important; box-shadow: 0 0 25px rgba(46,204,113,0.8);}
.back-btn:hover { background: #2980b9 !important; box-shadow: 0 0 25px rgba(52,152,219,0.8);}
</style>
</head>
<body>

<div class="ticket-card">
    <img src="../images/images (1).png" alt="Cinema Logo" class="logo">
    <h1>🎬 Kampala Smart Cinema</h1>

    <p><strong>Full Name:</strong> <?= htmlspecialchars($row['full_name']); ?></p>
    <p><strong>Client Username:</strong> <?= htmlspecialchars($row['client_name']); ?></p>
    <p><strong>Movie:</strong> <?= htmlspecialchars($row['movie_name']); ?></p>
    <p><strong>Amount Paid:</strong> UGX <?= number_format($row['amount_paid']); ?></p>

    <div class="ticket-code">🎟 Ticket Code: <?= htmlspecialchars($row['ticket_code']); ?></div>

    <div class="qr-container">
        <a href="scan_ticket.php?ticket=<?= urlencode($row['ticket_code']); ?>" target="_blank">
            <img src="<?= $qrUrl ?>" alt="QR Code">
        </a>
    </div>

    <p style="font-style: italic; color: #f5f5f5;">
        Scan QR to validate ticket online! Ticket will be marked as <strong>used</strong> automatically.
    </p>
</div>

<!-- Buttons -->
<div style="text-align:center;">
    <button class="animated-btn print-btn" onclick="window.print()">🖨 Print Ticket</button>
    <a href="dashboard.php" class="animated-btn back-btn">⬅ Back to Dashboard</a>
</div>

<footer>
  &copy; <?= date('Y'); ?> Kampala Smart Cinema — All Rights Reserved
</footer>

</body>
</html>
