<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: welcome.php'); exit; }
include 'list-actions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $list = listItems();
    foreach ($list as &$item) {
        $item['completed'] = isset($_POST[$item['id']]);
    }
    setcookie('todolist', json_encode($list), 0, '/');
    header('Location: index.php'); exit;
}
?>
<h1>Todo List</h1>
<p>Logged in as <?php echo htmlspecialchars($_SESSION['user']); ?> — <a href="logout.php">Logout</a></p>
<a href="add-item.php">Add item</a>

<form method="post">
    <?php foreach (listItems() as $item): ?>
        <div>
            <input type="checkbox"
                name="<?php echo $item['id']; ?>"
                <?php echo $item['completed'] ? 'checked' : ''; ?>
                onchange="this.form.submit()">
            <?php echo htmlspecialchars($item['name']); ?>
            <a href="delete-item.php?id=<?php echo urlencode($item['id']); ?>"
               onclick="return confirm('Delete?')">Delete</a>
        </div>
    <?php endforeach; ?>
</form>
