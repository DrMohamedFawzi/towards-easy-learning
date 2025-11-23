<?php
require_once "header.php";
?>
<?php
// student_dashboard.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

// Subjects
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY id DESC")->fetchAll();

// Recent lessons for tests with attempt count and last score
$stmt = $pdo->prepare("
  SELECT l.id AS lesson_id, l.title AS lesson_title, b.name AS book_name,
    (SELECT COUNT(*) FROM results r WHERE r.student_id=? AND r.exam_id=l.id) AS attempts,
    (SELECT score FROM results r WHERE r.student_id=? AND r.exam_id=l.id ORDER BY r.created_at DESC LIMIT 1) AS last_score
  FROM lessons l
  JOIN books b ON b.id = l.book_id
  ORDER BY l.created_at DESC
  LIMIT 10
");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$recent_lessons = $stmt->fetchAll();

// Recent results (last 5)
$stmt = $pdo->prepare("
  SELECT r.*, l.title AS lesson_title, b.name AS book_name
  FROM results r
  JOIN lessons l ON r.exam_id = l.id
  JOIN books b ON l.book_id = b.id
  WHERE r.student_id = ?
  ORDER BY r.created_at DESC
  LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$recent_results = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>لوحة الطالب</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>مرحبا <?=htmlspecialchars($_SESSION['username'])?></h3>
    <div>
      <a href="student_results.php" class="btn btn-outline-primary btn-sm">جميع النتائج</a>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">خروج</a>
    </div>
  </div>

  <div class="row g-3">
    <!-- المواد -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">المواد</div>
        <div class="card-body">
          <?php if (empty($subjects)): ?>
            <div class="alert alert-info">لا توجد مواد حالياً.</div>
          <?php else: foreach($subjects as $s): ?>
            <div class="mb-3">
              <h6 class="mb-0"><?=htmlspecialchars($s['name'])?></h6>
              <small class="text-muted"><?=htmlspecialchars($s['description'] ?? '')?></small>
              <div class="mt-2">
                <a href="student_books.php?subject_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary w-100">عرض الكتب</a>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>

    <!-- الاختبارات -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-warning">الاختبارات</div>
        <div class="card-body">
          <?php if (empty($recent_lessons)): ?>
            <div class="alert alert-info">لا توجد اختبارات متاحة الآن.</div>
          <?php else: foreach($recent_lessons as $l): ?>
            <div class="mb-3">
              <strong><?=htmlspecialchars($l['lesson_title'])?></strong>
              <div class="small text-muted"><?=htmlspecialchars($l['book_name'])?></div>
              <div class="mt-1">
                المحاولات: <?= $l['attempts'] ?> / 3
                <?php if ($l['attempts'] < 3): ?>
                  <a href="take_quiz.php?lesson_id=<?= $l['lesson_id'] ?>" class="btn btn-sm btn-warning ms-2">أداء الاختبار</a>
                <?php else: ?>
                  <span class="badge bg-secondary ms-2">انتهت المحاولات</span>
                <?php endif; ?>
              </div>
              <?php if ($l['last_score'] !== null): ?>
                <div class="mt-1 text-success">آخر نتيجة: <?= htmlspecialchars($l['last_score']) ?></div>
              <?php endif; ?>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>

    <!-- النتائج -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">آخر النتائج</div>
        <div class="card-body">
          <?php if (empty($recent_results)): ?>
            <div class="alert alert-info">لم تقم بأي اختبارات بعد.</div>
          <?php else: ?>
            <ul class="list-group list-group-flush">
              <?php foreach($recent_results as $r): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-bold"><?=htmlspecialchars($r['lesson_title'])?></div>
                    <small class="text-muted"><?=htmlspecialchars($r['book_name'])?></small>
                  </div>
                  <div class="text-end">
                    <span class="badge bg-primary"><?= $r['score'] ?></span>
                    <div class="small text-muted"><?= $r['created_at'] ?></div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
            <a href="student_results.php" class="btn btn-sm btn-outline-secondary mt-2 w-100">عرض كل النتائج</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>
</body>

</html>
<?php
require_once "footer.php";
?>