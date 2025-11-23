<?php
require_once "header.php";
?>
<?php
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }
$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : (isset($_POST['quiz_id'])?(int)$_POST['quiz_id']:0);
if (!$quiz_id) die("الكويز غير محدد.");
$info="";
$stmt = $pdo->prepare("SELECT q.*, l.title AS lesson_title FROM quizzes q LEFT JOIN lessons l ON l.id=q.lesson_id WHERE q.id=?");
$stmt->execute([$quiz_id]); $quiz = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_question'])) {
    $question_text = trim($_POST['question_text']);
    $a = trim($_POST['option_a']); $b = trim($_POST['option_b']); $c = trim($_POST['option_c']); $d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'] ?? '';
    if (!$question_text || !$a || !$b || !$c || !$d || !in_array($correct,['a','b','c','d'])) $info="اكمل جميع الحقول.";
    else {
        $ins = $pdo->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([$quiz_id, $question_text, $a, $b, $c, $d, $correct]);
        $info="تم إضافة السؤال.";
    }
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>إضافة سؤال</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light p-4"><div class="container">
<h4>إضافة سؤال لكويز: <?=htmlspecialchars($quiz['title'])?> (درس: <?=htmlspecialchars($quiz['lesson_title'])?>)</h4>
<?php if($info): ?><div class="alert alert-info"><?=$info?></div><?php endif;?>
<form method="post">
  <input type="hidden" name="quiz_id" value="<?=$quiz_id?>">
  <textarea name="question_text" class="form-control mb-2" placeholder="نص السؤال" required></textarea>
  <input name="option_a" class="form-control mb-2" placeholder="الخيار أ" required>
  <input name="option_b" class="form-control mb-2" placeholder="الخيار ب" required>
  <input name="option_c" class="form-control mb-2" placeholder="الخيار ج" required>
  <input name="option_d" class="form-control mb-2" placeholder="الخيار د" required>
  <select name="correct_option" class="form-control mb-2" required>
    <option value="">اختر الإجابة الصحيحة</option>
    <option value="a">أ</option><option value="b">ب</option><option value="c">ج</option><option value="d">د</option>
  </select>
  <button name="add_question" class="btn btn-primary">إضافة السؤال</button>
</form>
<p class="mt-3"><a href="admin_quizzes.php" class="btn btn-outline-secondary">العودة</a></p>
</div></body></html>
