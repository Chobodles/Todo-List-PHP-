<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: welcome.php');
    exit;
}

include 'list-actions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newItem = trim($_POST['newItem'] ?? '');
    if ($newItem !== '') {
        addItem($newItem);
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Add Task</title>
</head>
<body class="page-light">

<nav>
    <a href="index.php" class="logo">Todo<span>Flow</span></a>
    <a href="logout.php" class="btn-logout">Sign out</a>
</nav>

<main>
    <div class="card">
        <a href="index.php" class="back-link">← Back to tasks</a>
        <p class="card-eyebrow">New task</p>
        <h1>Add a task</h1>

        <form method="post">
            <label for="newItem">Task name</label>
            <input
                type="text"
                id="newItem"
                name="newItem"
                placeholder="What needs to be done?"
                required
                autofocus>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Add task →</button>
                <a href="index.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
