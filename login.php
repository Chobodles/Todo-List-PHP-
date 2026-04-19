<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = ['admin' => 'password123', 'user' => 'todoflow'];
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if (isset($users[$u]) && $users[$u] === $p) {
        $_SESSION['user'] = $u;
        header('Location: index.php'); exit;
    }
    $error = 'Invalid credentials.';
}
?>
<h1>Login</h1>
<?php if ($error) echo "<p>$error</p>"; ?>
<form method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
<a href="welcome.php">Back</a>
