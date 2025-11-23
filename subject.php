<?php
// subject.php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param("i",$id); $stmt->execute(); $sub = $stmt->get_result()->fetch_assoc();
if (!$sub) { echo "المادة غير موجودة."; exit; }
$stmt = $conn->prepare("SELECT l.* FROM lessons l JOIN books b ON l.book_id=b.id WHERE b.subject_id=? ORDER BY l.lesson_order");
$stmt->bind_param("i",$id); $stmt->execute(); $lessons = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><title><?=htmlspecialchars($sub['name'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-3 text-right">
<div class="container">
  <a href="student_dashboard.php" class="btn btn-link">عودة</a>
  <h3><?=htmlspecialchars($sub['name'])?></h3>
  <p><?=nl2br(htmlspecialchars($sub['description']))?></p>

  <h5>الدروس</h5>
  <ul class="list-group">
    <?php foreach($lessons as $l): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <?=htmlspecialchars($l['title'])?>
        <div>
          <a class="btn btn-sm btn-primary" href="lesson.php?id=<?=$l['id']?>">عرض وابدأ الاختبار</a>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <a class="btn btn-sm btn-outline-secondary" href="edit_lesson.php?id=<?=$l['id']?>">تعديل</a>
          <?php endif; ?>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</body></html>
