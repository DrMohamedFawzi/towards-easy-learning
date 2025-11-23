<?php
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit; }

$attempt_id = isset($_POST['attempt_id']) ? (int)$_POST['attempt_id'] : 0;
$answers = $_POST['answers'] ?? [];

if (!$attempt_id) die("محاولة غير صحيحة.");

# جلب المحاولة والتأكد من أنها للمستخدم
$stmt = $pdo->prepare("SELECT * FROM quiz_attempts WHERE id = ?");
$stmt->execute([$attempt_id]);
$attempt = $stmt->fetch();
if (!$attempt || $attempt['user_id'] != $_SESSION['user_id']) die("محاولة غير مصرح بها.");

// جلب الكويز لمعرفة وقت البدء والمدة
$stmt = $pdo->prepare("SELECT q.*, qu.time_limit_minutes FROM quiz_attempts qatt JOIN quizzes qu ON qu.id=qatt.quiz_id WHERE qatt.id = ?");
$stmt->execute([$attempt_id]);
$info = $stmt->fetch();
// الأمان: تأكد أن الوقت لم يتجاوز المسموح (خيار)
if ($info && $info['time_limit_minutes'] > 0) {
    $deadline = strtotime($attempt['started_at']) + ((int)$info['time_limit_minutes'] * 60);
    if (time() > $deadline) {
        // وضع سياسة: نسمح بتصحيح الإجابات لكن نعلم الطالب بأن الوقت انتهى
        // نستمر في التصحيح هنا
    }
}

// جلب الأسئلة الصحيحة
$stmt = $pdo->prepare("SELECT id, correct_option FROM questions WHERE quiz_id = ?");
$stmt->execute([$attempt['quiz_id']]);
$qs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // يحتاج لتمثيل id=>correct_option

// Grade
$total = count($qs);
$correct = 0;
$insertAns = $pdo->prepare("INSERT INTO attempt_answers (attempt_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?)");

foreach ($qs as $qid => $correct_opt) {
    $sel = $answers[$qid] ?? null;
    $is_correct = ($sel && $sel === $correct_opt) ? 1 : 0;
    if ($is_correct) $correct++;
    $insertAns->execute([$attempt_id, $qid, $sel, $is_correct]);
}

// تحديث المحاولة
$score = $correct;
$update = $pdo->prepare("UPDATE quiz_attempts SET finished_at = NOW(), score = ?, total = ? WHERE id = ?");
$update->execute([$score, $total, $attempt_id]);

// إعادة توجيه لنتيجة المحاولة
header("Location: quiz_result.php?attempt_id=" . $attempt_id);
exit;
