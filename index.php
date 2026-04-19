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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — My Tasks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:    #1a1a2e;
            --cream:  #f5f0e8;
            --rust:   #c0392b;
            --gold:   #d4a849;
            --muted:  #8a8070;
            --card:   #fffdf8;
            --border: rgba(26,26,46,.1);
            --green:  #27ae60;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 79px, rgba(26,26,46,.04) 80px),
                repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(26,26,46,.04) 80px);
            pointer-events: none;
            z-index: 0;
        }

        /* ── nav ── */
        nav {
            position: relative; z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 2rem;
            background: var(--ink);
            color: var(--cream);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--cream);
            text-decoration: none;
        }
        .logo span { color: var(--rust); }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            font-size: .85rem;
        }
        .nav-user .greeting {
            color: rgba(245,240,232,.55);
        }
        .nav-user .greeting strong { color: var(--cream); }

        .btn-logout {
            padding: .4rem 1rem;
            background: transparent;
            color: rgba(245,240,232,.6);
            border: 1px solid rgba(245,240,232,.2);
            border-radius: 3px;
            font-family: 'DM Sans', sans-serif;
            font-size: .8rem;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s, color .2s;
        }
        .btn-logout:hover {
            background: var(--rust);
            color: #fff;
            border-color: var(--rust);
        }

        /* ── main layout ── */
        main {
            position: relative; z-index: 1;
            flex: 1;
            max-width: 680px;
            width: 100%;
            margin: 0 auto;
            padding: 3rem 1.5rem 4rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-eyebrow {
            font-size: .72rem;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--rust);
            margin-bottom: .6rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            line-height: 1.1;
            margin-bottom: .4rem;
        }

        .progress-bar-wrap {
            margin-top: 1rem;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: .78rem;
            color: var(--muted);
            margin-bottom: .4rem;
        }
        .progress-bar {
            height: 4px;
            background: rgba(26,26,46,.1);
            border-radius: 999px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: var(--rust);
            border-radius: 999px;
            transition: width .4s ease;
        }

        /* ── toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 1.2rem;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .6rem 1.3rem;
            background: var(--ink);
            color: var(--cream);
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 3px;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 3px 3px 0 rgba(26,26,46,.15);
        }
        .btn-add:hover {
            background: var(--rust);
            box-shadow: 4px 4px 0 rgba(26,26,46,.2);
            transform: translate(-1px,-1px);
        }

        /* ── list ── */
        .todo-list {
            list-style: none;
        }

        .todo-item {
            display: flex;
            align-items: center;
            gap: .9rem;
            padding: 1rem 1.1rem;
            background: var(--card);
            border: 1.5px solid var(--border);
            border-radius: 5px;
            margin-bottom: .6rem;
            transition: box-shadow .2s, transform .15s, opacity .2s;
            animation: slideIn .3s ease both;
        }
        .todo-item:hover {
            box-shadow: 3px 3px 0 rgba(26,26,46,.08);
            transform: translateX(-2px);
        }
        .todo-item.completed {
            opacity: .65;
        }

        /* custom checkbox */
        .todo-item input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 20px; height: 20px;
            border: 2px solid var(--muted);
            border-radius: 4px;
            cursor: pointer;
            flex-shrink: 0;
            position: relative;
            transition: background .15s, border-color .15s;
        }
        .todo-item input[type="checkbox"]:checked {
            background: var(--rust);
            border-color: var(--rust);
        }
        .todo-item input[type="checkbox"]:checked::after {
            content: '';
            position: absolute;
            top: 3px; left: 5px;
            width: 7px; height: 4px;
            border-left: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(-45deg);
        }
        .todo-item input[type="checkbox"]:hover {
            border-color: var(--rust);
        }

        .item-label {
            flex: 1;
            font-size: .95rem;
            line-height: 1.4;
            cursor: pointer;
            transition: color .2s;
        }
        .todo-item.completed .item-label {
            text-decoration: line-through;
            color: var(--muted);
        }

        .btn-delete {
            appearance: none;
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(26,26,46,.25);
            font-size: 1.1rem;
            line-height: 1;
            padding: .2rem .4rem;
            border-radius: 3px;
            transition: color .2s, background .2s;
            flex-shrink: 0;
        }
        .btn-delete:hover {
            color: var(--rust);
            background: rgba(192,57,43,.08);
        }

        /* ── empty state ── */
        .empty {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }
        .empty-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
        .empty h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--ink);
            margin-bottom: .5rem;
        }
        .empty p { font-size: .88rem; line-height: 1.7; }

        /* ── all-done banner ── */
        .all-done {
            display: none;
            align-items: center;
            gap: .7rem;
            padding: .9rem 1.2rem;
            background: #eafaf1;
            border: 1.5px solid #a9dfbf;
            border-radius: 5px;
            margin-bottom: 1.2rem;
            font-size: .88rem;
            color: var(--green);
            font-weight: 500;
        }
        .all-done.visible { display: flex; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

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
