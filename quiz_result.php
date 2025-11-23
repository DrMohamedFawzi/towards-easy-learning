<?php
session_start();
require_once "config.php";

// التأكد من تسجيل الدخول وصلاحية الطالب
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// التأكد من وجود quiz_id و score
if (!isset($_GET['quiz_id']) || !isset($_GET['score'])) {
    die("طلب غير صحيح.");
}

$quiz_id = intval($_GET['quiz_id']);
$score   = intval($_GET['score']);

// جلب بيانات الكويز
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();
if (!$quiz) die("الكويز غير موجود.");

// جلب الدرس المرتبط بالكويز
$stmt = $pdo->prepare("SELECT title FROM lessons WHERE id = ?");
$stmt->execute([$quiz['lesson_id']]);
$lesson = $stmt->fetch();
$lesson_title = $lesson ? $lesson['title'] : "درس غير محدد";

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نتيجة الاختبار</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h3>نتيجة اختبار: <?= htmlspecialchars($lesson_title) ?></h3>
    <div class="alert alert-info">
        علامتك: <strong><?= $score ?></strong> نقطة
    </div>

    <a href="student_view_lesson.php?lesson_id=<?= $quiz['lesson_id'] ?>" class="btn btn-secondary">رجوع للدرس</a>
    <a href="student_dashboard.php" class="btn btn-primary">لوحة الطالب</a>
</div>
</body>
</html>
