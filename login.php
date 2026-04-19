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
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Sign In</title>
</head>
<body class="page-dark">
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
