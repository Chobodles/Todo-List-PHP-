<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: welcome.php'); exit; }
include 'list-actions.php';

if (!empty($_GET['id'])) deleteItem($_GET['id']);
header('Location: index.php'); exit;
