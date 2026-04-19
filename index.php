<?php
session_start();

// ── Auth guard ──────────────────────────────────────────────────────────────
if (!isset($_SESSION['user'])) {
    header('Location: welcome.php');
    exit;
}

include 'list-actions.php';

// ── Handle POST (toggle checkboxes) ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action']) && $_POST['_action'] === 'toggle') {
    $list = listItems();
    foreach ($list as &$item) {
        $item['completed'] = isset($_POST[$item['id']]);
    }
    setcookie('todolist', json_encode($list), 0, '/');
    header('Location: index.php');
    exit;
}

$username = htmlspecialchars($_SESSION['user']);
$items    = listItems();
$done     = array_filter($items, fn($i) => $i['completed']);
$total    = count($items);
$doneCount= count($done);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — My Tasks</title>
</head>
<body class="page-light">

<nav>
    <a href="index.php" class="logo">Todo<span>Flow</span></a>
    <div class="nav-user">
        <span class="greeting">Hello, <strong><?php echo $username; ?></strong></span>
        <a href="logout.php" class="btn-logout">Sign out</a>
    </div>
</nav>

<main>
    <div class="page-header">
        <p class="page-eyebrow">My workspace</p>
        <h1>My Tasks</h1>
        <div class="progress-bar-wrap">
            <div class="progress-label">
                <span><?php echo $doneCount; ?> of <?php echo $total; ?> completed</span>
                <span><?php echo $total > 0 ? round($doneCount / $total * 100) : 0; ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $total > 0 ? round($doneCount / $total * 100) : 0; ?>%"></div>
            </div>
        </div>
    </div>

    <div class="toolbar">
        <a href="add-item.php" class="btn-add">＋ Add task</a>
    </div>

    <?php if ($total > 0 && $doneCount === $total): ?>
    <div class="all-done visible">
        <span>🎉</span> All tasks complete — great work!
    </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="empty">
            <span class="empty-icon">📋</span>
            <h3>No tasks yet</h3>
            <p>Click <em>Add task</em> above to create your first item.</p>
        </div>
    <?php else: ?>
        <form method="post" id="toggleForm">
            <input type="hidden" name="_action" value="toggle">
            <ul class="todo-list">
                <?php foreach ($items as $item): ?>
                    <li class="todo-item <?php echo $item['completed'] ? 'completed' : ''; ?>">
                        <input
                            type="checkbox"
                            id="chk-<?php echo $item['id']; ?>"
                            name="<?php echo $item['id']; ?>"
                            <?php echo $item['completed'] ? 'checked' : ''; ?>
                            onchange="document.getElementById('toggleForm').submit()">
                        <label class="item-label" for="chk-<?php echo $item['id']; ?>">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </label>
                        <a href="delete-item.php?id=<?php echo urlencode($item['id']); ?>"
                           class="btn-delete"
                           title="Delete task"
                           onclick="return confirm('Delete this task?')">✕</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </form>
    <?php endif; ?>
</main>

</body>
</html>
