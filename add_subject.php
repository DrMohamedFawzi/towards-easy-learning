<?php
require_once "header.php";
?>
<?php
session_start();
if (empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $message = "Subject \"{$name}\" queued for insertion.";
    } else {
        $message = 'Name is required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Subject | Towards Easy Learning</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">
    <h1>Add Subject</h1>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>
            Subject Name
            <input type="text" name="name" required />
        </label>
        <label>
            Description
            <textarea name="description" rows="4"></textarea>
        </label>
        <button type="submit">Save Subject</button>
    </form>
</div>
</body>
</html>

