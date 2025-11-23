<?php
// lesson.php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->bind_param("i",$id); $stmt->execute(); $lesson = $stmt->get_result()->fetch_assoc();
if (!$lesson) { echo "الدرس غير موجود."; exit; }

// جلب أسئلة الدرس
$stmt = $conn->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->bind_param("i",$id); $stmt->execute(); $qs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><title><?=htmlspecialchars($lesson['title'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-3 text-right">
<div class="container">
  <a href="subject.php?id=<?=$_GET['subject_id'] ?? ''?>" class="btn btn-link">عودة</a>
  <h3><?=htmlspecialchars($lesson['title'])?></h3>
  <div class="card p-3 mb-3"><?=nl2br(htmlspecialchars($lesson['content']))?></div>

  <?php if (count($qs) === 0): ?>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <form method="post" action="generate_questions.php">
        <input type="hidden" name="lesson_id" value="<?=$id?>">
        <button class="btn btn-warning">توليد أسئلة تلقائياً (5 أسئلة)</button>
      </form>
      <a href="add_question.php?lesson_id=<?=$id?>" class="btn btn-outline-primary mt-2">أضف أسئلة يدوياً</a>
    <?php else: ?>
      <div class="alert alert-info">لا توجد أسئلة لهذا الدرس بعد. تواصل مع المدرس.</div>
    <?php endif; ?>
  <?php else: ?>
    <a href="take_exam.php?lesson_id=<?=$id?>" class="btn btn-success">ابدأ الاختبار (<?=count($qs)?> سؤال)</a>
  <?php endif; ?>
</div>
</body></html>
