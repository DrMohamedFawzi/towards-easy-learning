<?php
// submit_answer.php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location:index.php'); exit; }
$lesson_id = intval($_POST['lesson_id'] ?? 0);
$answers = $_POST['answer'] ?? [];

$stmt = $pdo->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();

$total = count($questions);
$correct = 0;
$details = [];

foreach ($questions as $q) {
    $qid = $q['id'];
    $given = $answers[$qid] ?? null;
    $is_correct = ($given && $given === $q['correct_key']) ? 1 : 0;
    if ($is_correct) $correct++;
    $details[] = ['question_id'=>$qid,'given'=>$given,'correct'=>$q['correct_key'],'is_correct'=>$is_correct];
}

$score = $total ? round(($correct/$total)*100,2) : 0;

// حفظ محاولة
$stmt = $pdo->prepare("INSERT INTO attempts (user_id, lesson_id, answers, score) VALUES (?, ?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $lesson_id, json_encode($details, JSON_UNESCAPED_UNICODE), $score]);

?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>النتيجة</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-3 text-right">
<div class="container">
  <h4>تم الانتهاء</h4>
  <div class="alert alert-success">درجتك: <?=$score?>%</div>
  <a href="student_dashboard.php" class="btn btn-primary">العودة للمواد</a>
</div>
</body></html>
