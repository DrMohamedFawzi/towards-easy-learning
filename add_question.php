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
    $lesson = trim($_POST['lesson'] ?? '');
    $question = trim($_POST['question'] ?? '');
    $correct = (int)($_POST['correct'] ?? 0);
    if ($lesson !== '' && $question !== '' && $correct >= 1 && $correct <= 4) {
        $message = "Question saved for lesson {$lesson}.";
    } else {
        $message = 'Lesson, question text, and valid correct option are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Question | Towards Easy Learning</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">
    <h1>Add Question</h1>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>
            Lesson ID
            <input type="number" name="lesson" min="1" required />
        </label>
        <label>
            Question Text
            <textarea name="question" rows="4" required></textarea>
        </label>
        <label>Options</label>
        <?php for ($i = 1; $i <= 4; $i++): ?>
            <input type="text" name="option_<?= $i ?>" placeholder="Option <?= $i ?>" required />
        <?php endfor; ?>
        <label>
            Correct Option (1-4)
            <input type="number" name="correct" min="1" max="4" required />
        </label>
        <button type="submit">Save Question</button>
    </form>
</div>
</body>
</html>

