<?php
session_start();
if (isset($_SESSION['user'])) {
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
    <title>TodoFlow — Welcome</title>
</head>
<body class="page-light">
    <nav>
        <a href="welcome.php" class="logo">Todo<span>Flow</span></a>
        <a href="login.php" class="nav-cta">Sign in →</a>
    </nav>

    <main class="hero">
        <span class="hero-eyebrow">Your personal task manager</span>
        <h1>Get things<br><em>done</em>, simply.</h1>
        <p class="hero-sub">A clean, no-fuss todo list that keeps your tasks in order and your mind at ease.</p>
        <div class="hero-actions">
            <a href="login.php" class="btn-primary">Get started</a>
            <a href="login.php" class="btn-ghost">Sign in</a>
        </div>

        <div class="floating-preview">
            <div class="preview-card">
                <div class="preview-header">
                    <div class="preview-dot"></div>
                    <div class="preview-dot"></div>
                    <div class="preview-dot"></div>
                    <span class="preview-title-bar">My Tasks · Today</span>
                </div>
                <div class="preview-item">
                    <div class="preview-checkbox checked"></div>
                    <span class="preview-label done">Review project proposal</span>
                    <span class="preview-tag tag-done">Done</span>
                </div>
                <div class="preview-item">
                    <div class="preview-checkbox checked"></div>
                    <span class="preview-label done">Send follow-up email</span>
                    <span class="preview-tag tag-done">Done</span>
                </div>
                <div class="preview-item">
                    <div class="preview-checkbox"></div>
                    <span class="preview-label">Prepare presentation deck</span>
                    <span class="preview-tag tag-todo">Todo</span>
                </div>
                <div class="preview-item">
                    <div class="preview-checkbox"></div>
                    <span class="preview-label">Book team lunch</span>
                    <span class="preview-tag tag-todo">Todo</span>
                </div>
            </div>
        </div>
    </main>

    <section class="features">
        <div class="feature">
            <span class="feature-icon">✓</span>
            <h3>Simple Checking</h3>
            <p>One click to mark tasks done. Your progress is saved instantly.</p>
        </div>
        <div class="feature">
            <span class="feature-icon">+</span>
            <h3>Quick Add</h3>
            <p>Add new tasks in seconds. No friction, no fuss.</p>
        </div>
        <div class="feature">
            <span class="feature-icon">🔒</span>
            <h3>Private & Secure</h3>
            <p>Your list is yours alone. Protected behind your personal account.</p>
        </div>
    </section>

    <footer>© <?php echo date('Y'); ?> TodoFlow — Keep it simple.</footer>
</body>
</html>
