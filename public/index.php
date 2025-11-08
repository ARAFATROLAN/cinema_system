<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🎬 Kampala Cinema Hall</title>
      <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #f9c5d1, #fcd5ce);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            color: #333;
        }
        img.logo {
            width: 150px;
            margin-bottom: 20px;
        }
        a.button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: bold;
            transition: 0.3s;
        }
        a.button:hover {
            background-color: #ff8787;
        }
        h1 {
            margin-bottom: 10px;
        }
        p {
            font-size: 18px;
        }
    </style>
  

</head>
<body>
    <img src="assets/logo.png" alt="Cinema Logo" class="logo">
    <h1>Welcome to Kampala Cinema Hall</h1>
    <p>Manage tickets, clients, and validate entries easily!</p>
    <a href="pages/login.php" class="button">Go to Login</a>
    <br>
    <br>
     <a href="logout.php" class="button1 logout">Next</a>
      <a href="logout.php" class="button1 logout">prev</a>
     <br>
     <a href="dashboard.php" style="
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background-color:#3498db;
    color:white;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;">⬅ Back to Dashboard</a>
      <br>
      <?php include('../includes/footer.php'); ?>

</body>
</html>
