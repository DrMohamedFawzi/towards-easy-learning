<?php
require_once "header.php";
?>
<?php
// student_books.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='student') { header("Location: login.php"); exit; }
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
if (!$subject_id) header("Location: student_dashboard.php");
$stmt = $pdo->prepare("SELECT * FROM subjects WHERE id=?"); $stmt->execute([$subject_id]); $subject = $stmt->fetch();
if (!$subject) die("المادة غير موجودة");
$stmt = $pdo->prepare("SELECT * FROM books WHERE subject_id=? ORDER BY uploaded_at DESC"); $stmt->execute([$subject_id]); $books = $stmt->fetchAll();
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>الكتب - <?=htmlspecialchars($subject['name'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4 bg-light">
<div class="container">
  <h4>الكتب: <?=htmlspecialchars($subject['name'])?></h4>
  <a href="student_dashboard.php" class="btn btn-sm btn-secondary mb-3">العودة</a>
  <?php if (empty($books)): ?>
    <div class="alert alert-warning">لا توجد كتب.</div>
  <?php else: ?>
    <div class="row">
      <?php foreach($books as $b): ?>
        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5><?=htmlspecialchars($b['name'])?></h5>
              <small class="text-muted">رفع: <?=$b['uploaded_at']?></small>
              <div class="mt-2">
                <a href="student_lessons.php?book_id=<?=$b['id']?>" class="btn btn-primary w-100">عرض الدروس</a>
                <?php if(!empty($b['file_path'])): ?>
                <a href="<?=htmlspecialchars($b['file_path'])?>" target="_blank" class="btn btn-outline-secondary w-100 mt-1">عرض الملف</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body></html>
