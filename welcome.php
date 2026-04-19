<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }
?>
<h1>Welcome</h1>
<a href="login.php">Login</a>
