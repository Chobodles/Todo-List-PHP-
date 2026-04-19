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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoFlow — Welcome</title>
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
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ── decorative grid lines ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 79px, rgba(26,26,46,.05) 80px),
                repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(26,26,46,.05) 80px);
            pointer-events: none;
            z-index: 0;
        }

        nav {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 3rem;
            border-bottom: 1px solid rgba(26,26,46,.1);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--ink);
            text-decoration: none;
            letter-spacing: -.5px;
        }
        .logo span { color: var(--rust); }

        .nav-cta {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .55rem 1.4rem;
            background: var(--ink);
            color: var(--cream);
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 2px;
            letter-spacing: .03em;
            transition: background .2s, transform .15s;
        }
        .nav-cta:hover { background: var(--rust); transform: translateY(-1px); }

        /* ── hero ── */
        .hero {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            padding: 6rem 2rem 4rem;
            text-align: center;
        }

        .hero-eyebrow {
            display: inline-block;
            font-size: .72rem;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--rust);
            margin-bottom: 1.5rem;
            padding: .3rem .9rem;
            border: 1px solid var(--rust);
            border-radius: 2px;
            animation: fadeUp .6s ease both;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 8vw, 6.5rem);
            line-height: 1.05;
            color: var(--ink);
            max-width: 14ch;
            margin-bottom: 1.5rem;
            animation: fadeUp .7s .1s ease both;
        }
        h1 em {
            font-style: italic;
            color: var(--rust);
        }

        .hero-sub {
            font-size: 1.1rem;
            font-weight: 300;
            color: var(--muted);
            max-width: 40ch;
            line-height: 1.7;
            margin-bottom: 3rem;
            animation: fadeUp .7s .2s ease both;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeUp .7s .3s ease both;
        }

        .btn-primary {
            padding: .85rem 2.2rem;
            background: var(--rust);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 2px;
            letter-spacing: .02em;
            transition: background .2s, box-shadow .2s, transform .15s;
            box-shadow: 4px 4px 0 var(--ink);
        }
        .btn-primary:hover {
            background: #a93226;
            box-shadow: 6px 6px 0 var(--ink);
            transform: translate(-2px, -2px);
        }

        .btn-ghost {
            padding: .85rem 2.2rem;
            background: transparent;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 2px;
            border: 1.5px solid var(--ink);
            letter-spacing: .02em;
            transition: background .2s, color .2s, transform .15s;
        }
        .btn-ghost:hover {
            background: var(--ink);
            color: var(--cream);
            transform: translateY(-1px);
        }

        /* ── floating cards ── */
        .floating-preview {
            position: relative;
            margin-top: 5rem;
            width: min(540px, 90vw);
            animation: fadeUp .8s .4s ease both;
        }

        .preview-card {
            background: var(--card);
            border: 1.5px solid rgba(26,26,46,.12);
            border-radius: 6px;
            padding: 1.8rem 2rem;
            box-shadow: 8px 8px 0 rgba(26,26,46,.08);
        }

        .preview-header {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.4rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(26,26,46,.08);
        }
        .preview-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }
        .preview-dot:nth-child(1) { background: #e74c3c; }
        .preview-dot:nth-child(2) { background: #f39c12; }
        .preview-dot:nth-child(3) { background: #2ecc71; }
        .preview-title-bar {
            flex: 1;
            font-size: .75rem;
            font-weight: 500;
            letter-spacing: .05em;
            color: var(--muted);
            text-align: center;
        }

        .preview-item {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: .65rem 0;
            border-bottom: 1px dashed rgba(26,26,46,.08);
        }
        .preview-item:last-child { border-bottom: none; }

        .preview-checkbox {
            width: 18px; height: 18px;
            border-radius: 3px;
            border: 2px solid var(--muted);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .preview-checkbox.checked {
            background: var(--rust);
            border-color: var(--rust);
        }
        .preview-checkbox.checked::after {
            content: '';
            width: 10px; height: 6px;
            border-left: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(-45deg) translateY(-1px);
        }
        .preview-label {
            font-size: .9rem;
            color: var(--ink);
        }
        .preview-label.done {
            text-decoration: line-through;
            color: var(--muted);
        }
        .preview-tag {
            margin-left: auto;
            font-size: .65rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            font-weight: 500;
            padding: .2rem .5rem;
            border-radius: 2px;
        }
        .tag-done { background: #eafaf1; color: #27ae60; }
        .tag-todo { background: #fef9ef; color: var(--gold); }

        /* ── features strip ── */
        .features {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            gap: 0;
            border-top: 1px solid rgba(26,26,46,.1);
            margin-top: 5rem;
        }
        .feature {
            flex: 1;
            max-width: 280px;
            padding: 2.5rem 2rem;
            border-right: 1px solid rgba(26,26,46,.1);
            text-align: center;
            animation: fadeUp .7s .5s ease both;
        }
        .feature:last-child { border-right: none; }
        .feature-icon {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            display: block;
        }
        .feature h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            margin-bottom: .5rem;
        }
        .feature p {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.6;
        }

        footer {
            position: relative; z-index: 1;
            text-align: center;
            padding: 1.5rem;
            font-size: .78rem;
            color: var(--muted);
            border-top: 1px solid rgba(26,26,46,.08);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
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
