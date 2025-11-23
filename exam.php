<?php
session_start();
if (empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $total = (int)($_POST['total'] ?? 0);
    if ($subject !== '' && $name !== '' && $total > 0) {
        $message = "Exam \"{$name}\" prepared.";
    } else {
        $message = 'Subject, name, and total questions are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Exams | Towards Easy Learning</title>
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>Manage Exams</h1>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>
            Subject ID
            <input type="number" name="subject" min="1" required />
        </label>
        <label>
            Exam Name
            <input type="text" name="name" required />
        </label>
        <label>
            Total Questions
            <input type="number" name="total" min="1" required />
        </label>
        <div class="timer" data-duration="30">00:30</div>
        <button type="submit">Save Exam</button>
    </form>
</div>
</body>
</html>

