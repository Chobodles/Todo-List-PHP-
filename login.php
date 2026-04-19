<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Demo credentials — replace with real DB check as needed
    $validUsers = [
        'admin' => 'password123',
        'user'  => 'todoflow',
    ];

    if (isset($validUsers[$username]) && $validUsers[$username] === $password) {
        $_SESSION['user'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Sign In</title>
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
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ink);
            color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* left panel */
        .panel-left {
            display: none;
            flex: 1;
            background: var(--rust);
            padding: 3rem;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        @media (min-width: 900px) { .panel-left { display: flex; } }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }
        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(0,0,0,.08);
        }

        .panel-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #fff;
            text-decoration: none;
            letter-spacing: -.5px;
            position: relative; z-index: 1;
        }

        .panel-quote {
            position: relative; z-index: 1;
        }
        .panel-quote blockquote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2rem;
            line-height: 1.3;
            color: rgba(255,255,255,.9);
            margin-bottom: 1rem;
        }
        .panel-quote cite {
            font-size: .8rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.6);
        }

        /* right panel */
        .panel-right {
            width: 100%;
            max-width: 480px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 2.5rem;
            margin: 0 auto;
        }
        @media (min-width: 900px) { .panel-right { max-width: 480px; margin: 0; } }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .82rem;
            color: rgba(245,240,232,.5);
            text-decoration: none;
            margin-bottom: 3rem;
            transition: color .2s;
        }
        .back-link:hover { color: var(--cream); }

        .login-eyebrow {
            font-size: .72rem;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--rust);
            margin-bottom: 1rem;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            line-height: 1.1;
            margin-bottom: .8rem;
        }

        .sub {
            font-size: .9rem;
            color: rgba(245,240,232,.55);
            margin-bottom: 2.5rem;
            line-height: 1.6;
        }

        .error-box {
            background: rgba(192,57,43,.2);
            border: 1px solid rgba(192,57,43,.5);
            border-radius: 4px;
            padding: .8rem 1rem;
            font-size: .87rem;
            color: #e88;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.4rem;
        }

        label {
            display: block;
            font-size: .78rem;
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(245,240,232,.55);
            margin-bottom: .5rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: .85rem 1rem;
            background: rgba(255,255,255,.06);
            border: 1.5px solid rgba(245,240,232,.15);
            border-radius: 4px;
            color: var(--cream);
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            outline: none;
            transition: border-color .2s, background .2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--rust);
            background: rgba(255,255,255,.09);
        }
        input::placeholder { color: rgba(245,240,232,.25); }

        .btn-submit {
            width: 100%;
            padding: .95rem;
            margin-top: .5rem;
            background: var(--rust);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            letter-spacing: .03em;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 15px rgba(192,57,43,.35);
        }
        .btn-submit:hover {
            background: #a93226;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(192,57,43,.45);
        }
        .btn-submit:active { transform: translateY(0); }

        .demo-hint {
            margin-top: 2rem;
            padding: 1rem;
            border: 1px dashed rgba(245,240,232,.15);
            border-radius: 4px;
            font-size: .8rem;
            color: rgba(245,240,232,.4);
            line-height: 1.7;
        }
        .demo-hint strong { color: rgba(245,240,232,.65); }
    </style>
</head>
<body>
    <div class="panel-left">
        <a href="welcome.php" class="panel-logo">TodoFlow</a>
        <div class="panel-quote">
            <blockquote>"The secret of getting ahead is getting started."</blockquote>
            <cite>— Mark Twain</cite>
        </div>
    </div>

    <div class="panel-right">
        <a href="welcome.php" class="back-link">← Back to home</a>

        <p class="login-eyebrow">Welcome back</p>
        <h1>Sign in to<br>TodoFlow</h1>
        <p class="sub">Enter your credentials to access your personal task list.</p>

        <?php if ($error): ?>
            <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    required
                    autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password">
            </div>
            <button type="submit" class="btn-submit">Sign in →</button>
        </form>

        <div class="demo-hint">
            <strong>Demo credentials:</strong><br>
            Username: <strong>admin</strong> / Password: <strong>password123</strong><br>
            Username: <strong>user</strong> / Password: <strong>todoflow</strong>
        </div>
    </div>
</body>
</html>
