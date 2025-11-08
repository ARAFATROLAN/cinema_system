<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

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

// Define ticket prices for automatic assignment
$ticket_prices = [
    'Standard' => 5000,
    'VIP' => 10000,
    'Premium' => 20000
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = trim($_POST['client_name'] ?? '');
    $movie_name = trim($_POST['movie_name'] ?? '');
    $ticket_type = trim($_POST['ticket_type'] ?? '');

    // Assign amount based on ticket type
    $amount_paid = $ticket_prices[$ticket_type] ?? 0;

    // Validation
    if ($client_name === '' || $movie_name === '' || $ticket_type === '') {
        $message = "⚠️ All fields are required.";
    } elseif ($amount_paid <= 0) {
        $message = "❌ Invalid ticket type selected.";
    } else {
        // Generate unique ticket code
        $ticket_code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

        $stmt = $conn->prepare("INSERT INTO clients (client_name, movie_name, amount_paid, ticket_code, status, created_at) VALUES (?, ?, ?, ?, 'valid', NOW())");
        if ($stmt) {
            $stmt->bind_param("ssds", $client_name, $movie_name, $amount_paid, $ticket_code);
            if ($stmt->execute()) {
                // Redirect to ticket template page
                header("Location: ticket_template.php?ticket=" . urlencode($ticket_code));
                exit();
            } else {
                $message = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "❌ Database error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Client - Smart Cinema</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg,#0f0c29,#302b63,#24243e); color:#fff; margin:0; padding:0; min-height:100vh; display:flex; flex-direction:column; align-items:center;}
nav {width:100%; background:rgba(0,0,0,0.7); padding:15px; text-align:center; box-shadow:0 0 15px rgba(255,69,0,0.5); position:sticky; top:0; z-index:1000;}
nav a {color:#ff8c00; text-decoration:none; font-weight:bold; margin:0 12px; font-size:17px; transition:0.3s;}
nav a:hover {color:#ffd700; transform:scale(1.1);}
h1 {margin-top:40px; font-size:36px; color:#ff4500; text-shadow:0 0 15px #ff8c00;}
p {color:#f0f0f0; font-size:18px; margin-bottom:20px;}
.form-card {background:rgba(0,0,0,0.6); padding:40px; border-radius:20px; box-shadow:0 0 25px rgba(255,69,0,0.6); width:100%; max-width:500px; text-align:center;}
.form-card input, .form-card select {width:100%; padding:14px; margin:12px 0; border-radius:10px; border:1px solid #ff4500; background:#1e1e1e; color:#fff; font-size:16px;}
.form-card input:focus, .form-card select:focus {border-color:#ff8c00; box-shadow:0 0 10px #ff8c00; outline:none;}
.form-card button {width:100%; padding:14px; border-radius:12px; border:none; background:#ff4500; color:#fff; font-size:18px; font-weight:bold; cursor:pointer; transition:0.3s; box-shadow:0 0 15px rgba(255,69,0,0.6);}
.form-card button:hover {background:#ff8c00; box-shadow:0 0 25px rgba(255,140,0,0.9); transform:scale(1.05);}
.message {margin-bottom:15px; font-weight:bold; font-size:16px; color:#ffd700;}
footer {text-align:center; margin-top:40px; padding:20px; font-size:14px; color:#ffd700; width:100%;}
</style>
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="settings.php">Settings</a>
    <a href="notifications.php">Notifications</a>
    <a href="help.php">Help Center</a>
    <a href="logout.php">Logout</a>
</nav>

<h1>🎟 Register Client</h1>
<p>Fill the form below to register a new client and generate ticket.</p>

<div class="form-card">
    <?php if($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="client_name" placeholder="Client Name" required value="<?= htmlspecialchars($_POST['client_name'] ?? '') ?>">
        <input type="text" name="movie_name" placeholder="Movie Name" required value="<?= htmlspecialchars($_POST['movie_name'] ?? '') ?>">
        <select name="ticket_type" required>
            <option value="">Select Ticket Type</option>
            <option value="Standard" <?= (($_POST['ticket_type'] ?? '') === 'Standard')?'selected':'' ?>>Standard (5,000 UGX)</option>
            <option value="VIP" <?= (($_POST['ticket_type'] ?? '') === 'VIP')?'selected':'' ?>>VIP (10,000 UGX)</option>
            <option value="Premium" <?= (($_POST['ticket_type'] ?? '') === 'Premium')?'selected':'' ?>>Premium (20,000 UGX)</option>
        </select>
        <button type="submit">Register Client & Generate Ticket</button>
    </form>
</div>

<footer>
  &copy; <?= date('Y'); ?> Kampala Smart Cinema
</footer>

</body>
</html>
