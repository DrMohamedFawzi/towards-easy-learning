<?php
require_once "config.php"; // session_start() موجود هنا

$student_id = $_SESSION['user_id'] ?? null;
if (!$student_id || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// التحقق من وجود lesson_id
$lesson_id = intval($_GET['lesson_id'] ?? 0);
if (!$lesson_id) die("الدرس غير محدد.");

// جلب بيانات الدرس + الكتاب + المادة
$stmt = $pdo->prepare("
    SELECT l.*, b.id AS book_id, b.name AS book_name, s.id AS subject_id, s.name AS subject_name
    FROM lessons l
    JOIN books b ON l.book_id = b.id
    JOIN subjects s ON b.subject_id = s.id
    WHERE l.id = ?
");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();
if (!$lesson) die("الدرس غير موجود.");

// جلب الأسئلة للدرس
$stmt = $pdo->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// جلب المحاولات السابقة للطالب
$stmt = $pdo->prepare("SELECT * FROM results WHERE student_id = ? AND exam_id = ? ORDER BY created_at DESC");
$stmt->execute([$student_id, $lesson_id]);
$attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
$attempt_count = count($attempts);
$max_attempts = 3;

// التحقق من إرسال الاختبار
$submitted_answers = $_POST['answer'] ?? null;
$score = 0;
if ($submitted_answers && $attempt_count < $max_attempts) {
    foreach ($questions as $q) {
        $user_answer = $submitted_answers[$q['id']] ?? null;
        $correct = $q['correct_option'];

        // المقارنة باستخدام == لتجنب مشاكل النوع (string vs int)
        if ($user_answer != null && $user_answer == $correct) {
            $score++;
        }
    }

    // حفظ النتيجة في جدول results
    $stmt = $pdo->prepare("INSERT INTO results (student_id, exam_id, score, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$student_id, $lesson_id, $score]);
    $attempt_count++;
    $attempts[] = ['score'=>$score]; // تحديث المحاولات للعرض بعد الإرسال
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>اختبار الدرس: <?= htmlspecialchars($lesson['title']) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
    .correct { background-color: #d4edda; }
    .incorrect { background-color: #f8d7da; }
</style>
</head>
<body class="bg-light">
<div class="container mt-5">

    <h3>اختبار الدرس: <?= htmlspecialchars($lesson['title']) ?></h3>
    <p class="text-secondary">المادة: <?= htmlspecialchars($lesson['subject_name']) ?> → الكتاب: <?= htmlspecialchars($lesson['book_name']) ?></p>

    <?php if ($attempt_count > 0): ?>
        <div class="alert alert-info">
            لقد قمت بمحاولة/محاولات سابقة لهذا الاختبار. عدد المحاولات: <?= $attempt_count ?>/<?= $max_attempts ?>
            <ul>
                <?php foreach($attempts as $idx => $a): ?>
                    <li>المحاولة <?= $idx+1 ?>: <?= $a['score'] ?>/<?= count($questions) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($attempt_count >= $max_attempts): ?>
        <div class="alert alert-warning">
            لقد تجاوزت الحد الأقصى للمحاولات لهذا الاختبار.
        </div>
        <a href="student_view_lesson.php?lesson_id=<?= $lesson_id ?>" class="btn btn-secondary">رجوع للدرس</a>

    <?php elseif (empty($questions)): ?>
        <div class="alert alert-danger">لا توجد أسئلة لهذا الدرس بعد.</div>
        <a href="student_view_lesson.php?lesson_id=<?= $lesson_id ?>" class="btn btn-secondary">رجوع للدرس</a>

    <?php else: ?>
        <?php if ($submitted_answers): ?>
            <div class="alert alert-success">
                لقد أتممت الاختبار! نتيجتك: <?= $score ?>/<?= count($questions) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?php foreach($questions as $index => $q): ?>
                <?php 
                    $user_answer = $submitted_answers[$q['id']] ?? null;
                    $correct = $q['correct_option'];
                    $class = '';
                    if ($submitted_answers) {
                        $class = ($user_answer == $correct) ? 'correct' : 'incorrect';
                    }
                ?>
                <div class="mb-3 card p-3 shadow-sm <?= $class ?>">
                    <p><strong><?= ($index+1) . ". " . htmlspecialchars($q['question_text']) ?></strong></p>
                    <?php 
                        // خيارات الأسئلة
                        $options = ['1'=>'option_a','2'=>'option_b','3'=>'option_c','4'=>'option_d'];
                        foreach ($options as $key => $col): 
                            $checked = ($user_answer == $key) ? 'checked' : '';
                            $is_correct = ($submitted_answers && $key == $correct) ? '✔️' : '';
                    ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answer[<?= $q['id'] ?>]" value="<?= $key ?>" <?= $checked ?> <?= $submitted_answers ? 'disabled' : 'required' ?>>
                            <label class="form-check-label"><?= htmlspecialchars($q[$col]) ?> <?= $is_correct ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <?php if (!$submitted_answers && $attempt_count < $max_attempts): ?>
                <input type="hidden" name="lesson_id" value="<?= $lesson_id ?>">
                <button class="btn btn-success">إرسال الإجابات</button>
            <?php endif; ?>
        </form>
    <?php endif; ?>

    <div class="mt-3">
        <a href="student_lessons.php?book_id=<?= $lesson['book_id'] ?>" class="btn btn-outline-primary">رجوع للدروس</a>
        <a href="student_books.php?subject_id=<?= $lesson['subject_id'] ?>" class="btn btn-outline-secondary">رجوع للكتب</a>
        <a href="student_dashboard.php" class="btn btn-outline-dark">لوحة الطالب</a>
    </div>

</div>
</body>
</html>
