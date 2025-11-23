<?php
session_start();
require_once "config.php";

// التأكد من تسجيل دخول الطالب
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// التأكد من تمرير quiz_id
if (!isset($_GET['quiz_id'])) die("الكويز غير محدد");
$quiz_id = intval($_GET['quiz_id']);

// جلب بيانات الكويز
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();
if (!$quiz) die("الكويز غير موجود");

// جلب الأسئلة المرتبطة بالكويز
$stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$questions) die("لا توجد أسئلة لهذا الكويز");

// معالجة إجابات الطالب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    foreach ($questions as $q) {
        $answer = $_POST['answer_'.$q['id']] ?? 0;
        if ($answer == $q['correct_answer']) $score++;
    }

    // حفظ النتيجة
    $stmt = $pdo->prepare("INSERT INTO results (student_name, exam_id, score) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['username'], $quiz_id, $score]);

    header("Location: quiz_result.php?quiz_id=$quiz_id&score=$score");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>اختبار الدرس</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
<h3>اختبار الدرس</h3>

<form method="post">
    <?php foreach ($questions as $index => $q): ?>
    <div class="card mb-3 p-3">
        <h5>سؤال <?= $index + 1 ?>: <?= htmlspecialchars($q['question_text']) ?></h5>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="answer_<?= $q['id'] ?>" value="1" required>
            <label class="form-check-label"><?= htmlspecialchars($q['option_1']) ?></label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="answer_<?= $q['id'] ?>" value="2">
            <label class="form-check-label"><?= htmlspecialchars($q['option_2']) ?></label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="answer_<?= $q['id'] ?>" value="3">
            <label class="form-check-label"><?= htmlspecialchars($q['option_3']) ?></label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="answer_<?= $q['id'] ?>" value="4">
            <label class="form-check-label"><?= htmlspecialchars($q['option_4']) ?></label>
        </div>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-success">إرسال الإجابات</button>
</form>

<a href="student_view_lesson.php?lesson_id=<?= $quiz['lesson_id'] ?>" class="btn btn-secondary mt-3">رجوع للدرس</a>
</div>
</body>
</html>
