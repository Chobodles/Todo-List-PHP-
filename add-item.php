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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Add Task</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:   #1a1a2e;
            --cream: #f5f0e8;
            --rust:  #c0392b;
            --muted: #8a8070;
            --card:  #fffdf8;
            --border:rgba(26,26,46,.12);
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
            position: fixed; inset: 0;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 79px, rgba(26,26,46,.04) 80px),
                repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(26,26,46,.04) 80px);
            pointer-events: none; z-index: 0;
        }

        nav {
            position: relative; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.2rem 2rem;
            background: var(--ink); color: var(--cream);
        }
        .logo {
            font-family: 'Playfair Display', serif; font-size: 1.3rem;
            color: var(--cream); text-decoration: none;
        }
        .logo span { color: var(--rust); }
        .btn-logout {
            padding: .4rem 1rem;
            background: transparent;
            color: rgba(245,240,232,.6);
            border: 1px solid rgba(245,240,232,.2);
            border-radius: 3px;
            font-family: 'DM Sans', sans-serif; font-size: .8rem;
            cursor: pointer; text-decoration: none;
            transition: background .2s, color .2s;
        }
        .btn-logout:hover { background: var(--rust); color: #fff; border-color: var(--rust); }

        main {
            position: relative; z-index: 1;
            flex: 1;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 4rem 1.5rem;
        }

        .card {
            background: var(--card);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 2.5rem 2.2rem;
            width: 100%; max-width: 500px;
            box-shadow: 6px 6px 0 rgba(26,26,46,.06);
            animation: fadeUp .5s ease both;
        }

        .back-link {
            display: inline-flex; align-items: center; gap: .35rem;
            font-size: .82rem; color: var(--muted); text-decoration: none;
            margin-bottom: 1.8rem;
            transition: color .2s;
        }
        .back-link:hover { color: var(--rust); }

        .card-eyebrow {
            font-size: .72rem; letter-spacing: .16em; text-transform: uppercase;
            color: var(--rust); margin-bottom: .6rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; margin-bottom: 1.8rem;
        }

        label {
            display: block;
            font-size: .78rem; font-weight: 500;
            letter-spacing: .08em; text-transform: uppercase;
            color: var(--muted); margin-bottom: .5rem;
        }

        input[type="text"] {
            width: 100%;
            padding: .85rem 1rem;
            background: var(--cream);
            border: 1.5px solid var(--border);
            border-radius: 4px;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif; font-size: .95rem;
            outline: none;
            transition: border-color .2s;
            margin-bottom: 1.2rem;
        }
        input[type="text"]:focus { border-color: var(--rust); }
        input::placeholder { color: rgba(26,26,46,.3); }

        .form-actions {
            display: flex; gap: .8rem; flex-wrap: wrap;
        }

        .btn-primary {
            flex: 1;
            padding: .85rem;
            background: var(--rust); color: #fff;
            font-family: 'DM Sans', sans-serif; font-size: .95rem; font-weight: 500;
            border: none; border-radius: 4px; cursor: pointer;
            letter-spacing: .02em;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 3px 3px 0 rgba(26,26,46,.1);
        }
        .btn-primary:hover {
            background: #a93226;
            box-shadow: 5px 5px 0 rgba(26,26,46,.12);
            transform: translate(-1px,-1px);
        }

        .btn-cancel {
            padding: .85rem 1.4rem;
            background: transparent; color: var(--muted);
            font-family: 'DM Sans', sans-serif; font-size: .95rem;
            border: 1.5px solid var(--border); border-radius: 4px;
            cursor: pointer; text-decoration: none;
            transition: border-color .2s, color .2s;
        }
        .btn-cancel:hover { border-color: var(--muted); color: var(--ink); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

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
