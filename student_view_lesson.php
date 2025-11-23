<?php
require_once "header.php";
?>

<?php
session_start();
require_once "config.php";

// التحقق من أن المستخدم طالب
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// التأكد من وجود lesson_id
if (!isset($_GET['lesson_id'])) {
    die("الدرس غير محدد.");
}

$lesson_id = intval($_GET['lesson_id']);

// جلب بيانات الدرس
$stmt = $pdo->prepare("SELECT l.*, b.id AS book_id, b.name AS book_name, s.id AS subject_id, s.name AS subject_name
                       FROM lessons l
                       JOIN books b ON l.book_id = b.id
                       JOIN subjects s ON b.subject_id = s.id
                       WHERE l.id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) {
    die("الدرس غير موجود.");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($lesson['title']) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light p-4">

<div class="container">

    <h3 class="mb-3"><?= htmlspecialchars($lesson['title']) ?></h3>
    <p class="text-secondary">المادة: <?= htmlspecialchars($lesson['subject_name']) ?> → 
       الكتاب: <?= htmlspecialchars($lesson['book_name']) ?></p>

    <div class="card p-4 shadow-sm mb-4">
        <p><?= nl2br(htmlspecialchars($lesson['content'])) ?></p>
    </div>

    <div class="d-flex gap-2">

        <!-- رجوع إلى الدروس -->
        <a href="student_lessons.php?book_id=<?= $lesson['book_id'] ?>" class="btn btn-outline-primary">
            ← الرجوع إلى الدروس
        </a>

        <!-- رجوع إلى الكتب -->
        <a href="student_books.php?subject_id=<?= $lesson['subject_id'] ?>" class="btn btn-outline-secondary">
            ← الرجوع إلى الكتب
        </a>

        <!-- الرجوع للوحة الطالب -->
        <a href="student_dashboard.php" class="btn btn-outline-dark">
            لوحة الطالب
        </a>

        <!-- اختبار الدرس -->
        <a href="take_quiz.php?lesson_id=<?= $lesson_id ?>" class="btn btn-success ms-auto">
            إجراء اختبار الدرس
        </a>

    </div>

</div>

</body>
</html>
