<?php
require_once "header.php";
?>
<?php
// student_results.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='student') { header("Location: login.php"); exit; }

$student_id = $_SESSION['user_id'];

// جلب كل النتائج
$stmt = $pdo->prepare("
  SELECT r.*, l.title AS lesson_title, b.name AS book_name
  FROM results r
  JOIN lessons l ON r.lesson_id = l.id
  JOIN books b ON l.book_id = b.id
  WHERE r.student_id = ?
  ORDER BY r.created_at DESC
");
$stmt->execute([$student_id]);
$results = $stmt->fetchAll();
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>نتائجك</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4 bg-light">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>نتائجك</h3>
    <a href="student_dashboard.php" class="btn btn-secondary btn-sm">لوحة الطالب</a>
  </div>

  <?php if (empty($results)): ?>
    <div class="alert alert-info">لم يتم تسجيل أي نتائج بعد.</div>
  <?php else: ?>
    <table class="table table-striped">
      <thead><tr><th>#</th><th>المادة</th><th>الكتاب</th><th>الدرس</th><th>النتيجة</th><th>التاريخ</th><th>إعادة الاختبار</th></tr></thead>
      <tbody>
      <?php foreach($results as $i => $r): 
        // حساب عدد المحاولات لهذا الدرس
        $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM results WHERE student_id=? AND lesson_id=?");
        $stmt2->execute([$student_id, $r['lesson_id']]);
        $attempts = (int)$stmt2->fetchColumn();
        $can_retake = $attempts < 3;
      ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($r['book_name']) /* subject not fetched here but book shown */ ?></td>
          <td><?= htmlspecialchars($r['book_name']) ?></td>
          <td><?= htmlspecialchars($r['lesson_title']) ?></td>
          <td><?= $r['score'] ?></td>
          <td><?= $r['created_at'] ?></td>
          <td>
            <?php if ($can_retake): ?>
              <a href="take_quiz.php?lesson_id=<?= $r['lesson_id'] ?>" class="btn btn-sm btn-warning">إعادة الاختبار</a>
            <?php else: ?>
              <span class="text-muted">انتهت المحاولات</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body></html>
