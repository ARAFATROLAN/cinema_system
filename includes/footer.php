<?php
// Prevent direct access
if (!defined('IN_APP')) {
    exit('Direct access not allowed');
}
?>

<style>
.footer {
    width: 100%;
    text-align: center;
    padding: 12px 0;
    background: rgba(0,0,0,0.5);
    color: #ffd700;
    font-size: 13px;
    box-shadow: 0 -2px 10px rgba(255,69,0,0.3);
    position: relative;
    bottom: 0;
    margin-top: 20px;
}
.footer a {
    color: #ff8c00;
    text-decoration: none;
    margin: 0 6px;
}
.footer a:hover {
    color: #fff;
    text-decoration: underline;
}
</style>

<div class="footer">
    &copy; <?= date('Y'); ?> Kampala Smart Cinema. 
    <a href="pages/settings.php">Settings</a> | 
    <a href="pages/notifications.php">Notifications</a> | 
    <a href="pages/help.php">Help Center</a> | 
    <a href="logout.php">Logout</a>
</div>
