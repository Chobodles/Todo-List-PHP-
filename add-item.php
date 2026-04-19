<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: welcome.php'); exit; }
include 'list-actions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['newItem'] ?? '');
    if ($name !== '') addItem($name);
    header('Location: index.php'); exit;
}
?>
<h1>Add Item</h1>
<form method="post">
    <input type="text" name="newItem" placeholder="Task name" required>
    <button type="submit">Add</button>
</form>
<a href="index.php">Back</a>
