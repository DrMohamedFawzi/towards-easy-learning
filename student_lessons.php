<?php
require_once "header.php";
?>
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

if (!isset($_GET['book_id'])) die("الكتاب غير محدد");
$book_id = intval($_GET['book_id']);

// جلب الكتاب
$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();
if (!$book) die("الكتاب غير موجود");

// جلب الدروس المرتبطة بالكتاب
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE book_id=? ORDER BY id ASC");
$stmt->execute([$book_id]);
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الدروس - <?= htmlspecialchars($book['name']) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
<h3>الدروس الخاصة بالكتاب: <?= htmlspecialchars($book['name']) ?></h3>
<a href="student_books.php?subject_id=<?= $book['subject_id'] ?>" class="btn btn-secondary mb-3">رجوع للكتب</a>

<?php if (empty($lessons)): ?>
<div class="alert alert-warning">لا توجد دروس لهذا الكتاب.</div>
<?php else: ?>
<ul class="list-group">
    <?php foreach ($lessons as $lesson): ?>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <?= htmlspecialchars($lesson['title']) ?>
        <!-- الرابط مباشرة إلى صفحة عرض الدرس -->
       <a href="student_view_lesson.php?lesson_id=<?= $lesson['id'] ?>" class="btn btn-sm btn-primary">
    عرض الدرس
</a>

    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
</div>
</body>
</html>
