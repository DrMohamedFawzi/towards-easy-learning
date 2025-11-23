<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}
require_once "config.php";

$lessons = $pdo->query("SELECT * FROM lessons")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الدروس</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>الدروس المتاحة</h3>
    <ul class="list-group mt-3">
        <?php foreach ($lessons as $lesson): ?>
            <li class="list-group-item">
                <h5><?php echo htmlspecialchars($lesson['title']); ?></h5>
                <p><?php echo nl2br(htmlspecialchars($lesson['content'])); ?></p>
                <a href="take_quiz.php?lesson_id=<?php echo $lesson['id']; ?>" class="btn btn-primary btn-sm">أداء الاختبار</a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="mt-3"><a href="student_dashboard.php">العودة للوحة الطالب</a></div>
</div>
</body>
</html>
