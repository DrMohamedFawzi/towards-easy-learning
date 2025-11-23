<?php
require_once "header.php";
?>
<?php
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit; }

$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
if (!$subject_id) { header("Location: student_dashboard.php"); exit; }

// جلب اسم المادة
$stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->execute([$subject_id]);
$subject = $stmt->fetch();
if (!$subject) { die("المادة غير موجودة."); }

// جلب الكتب
$stmt = $pdo->prepare("SELECT * FROM books WHERE subject_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$subject_id]);
$books = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><title>الكتب - <?=htmlspecialchars($subject['name'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light p-4">
<div class="container">
  <h4>المادة: <?=htmlspecialchars($subject['name'])?></h4>
  <p><?=htmlspecialchars($subject['description'])?></p>
  <a href="student_dashboard.php" class="btn btn-sm btn-outline-secondary mb-3">العودة للمواد</a>

  <?php if (empty($books)): ?>
    <div class="alert alert-info">لا توجد كتب في هذه المادة.</div>
  <?php else: ?>
    <div class="list-group">
      <?php foreach($books as $b): ?>
        <div class="list-group-item">
          <h5><?=htmlspecialchars($b['name'])?></h5>
          <small>تم الرفع: <?=$b['uploaded_at']?></small>
          <div class="mt-2">
         <a href="student_lessons.php?book_id=<?=$b['id']?>" class="btn btn-primary btn-sm">عرض الدروس</a>

            <a href="<?=htmlspecialchars($b['file_path'])?>" target="_blank" class="btn btn-outline-secondary btn-sm">عرض الملف</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
