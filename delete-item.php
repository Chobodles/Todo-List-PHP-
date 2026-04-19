<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: welcome.php');
    exit;
}

include 'list-actions.php';

$id = $_GET['id'] ?? '';
if ($id !== '') {
    deleteItem($id);
}

header('Location: index.php');
exit;
