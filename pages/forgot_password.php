<?php
session_start();
include_once(__DIR__ . '/../config/db_connect.php');

// PHPMailer includes
require '../includes/phpmailer/src/PHPMailer.php';
require '../includes/phpmailer/src/SMTP.php';
require '../includes/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";
$resend_link = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $message = "Please enter your email.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            // Generate 6-digit reset code and expiry
            $code = random_int(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            // Save code to DB
            $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $stmt->bind_param("ssi", $code, $expiry, $user['id']);
            $stmt->execute();
            $stmt->close();

            $_SESSION['reset_email'] = $email;

            // Send email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'arafatrolanm@gmail.com';
                $mail->Password = 'kmslmjbaaojpqpmb';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('arafatrolanm@gmail.com', 'Smart Cinema System');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Smart Cinema Password Reset Code';
                $mail->Body = "
                    <h2>Your 6-digit password reset code:</h2>
                    <h1 style='color:#ff4500;'>$code</h1>
                    <p>This code will expire in 10 minutes.</p>
                ";

                $mail->send();

                // ✅ Auto-redirect to verify_code.php
                header("Location: verify_code.php");
                exit();

            } catch (Exception $e) {
                $message = "❌ Email sending failed. Please check your email address or network.";
                $resend_link = "<a href='forgot_password.php'>Resend Code</a>";
            }
        } else {
            $message = "❌ Email not found in our system.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - Smart Cinema</title>
<style>
/* (same styling as before) */
body { font-family:'Segoe UI'; background: linear-gradient(135deg,#0f0c29,#302b63,#24243e); color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background: rgba(255,69,0,0.05); padding:30px; border-radius:15px; width:350px; text-align:center; backdrop-filter: blur(8px);}
input, button { width:100%; margin:10px 0; padding:12px; border-radius:8px; border:none; font-size:15px;}
input { background:#1e1e1e; color:#fff; border:1px solid #ff4500; }
button { background:#ff4500; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s;}
button:hover { background:#ff8c00; box-shadow:0 0 10px #ff8c00;}
.message { margin-bottom:10px; font-weight:bold; color:#ffd700;}
a { color:#ff8c00; text-decoration:underline;}
</style>
</head>
<body>
<form method="POST" action="">
    <h2>Forgot Password</h2>
    <?php if($message): ?><div class="message"><?= $message ?></div><?php endif; ?>
    <?php if($resend_link): ?><div class="message"><?= $resend_link ?></div><?php endif; ?>
    <input type="email" name="email" placeholder="Enter your registered email" required>
    <button type="submit">Send Code</button>
    <p><a href="login.php">⬅ Back to Login</a></p>
</form>
</body>
</html>
