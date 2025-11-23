<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require_once "config.php";
$message = "";

// جلب جميع الدروس
$lessons = $pdo->query("SELECT * FROM lessons")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lesson_id = $_POST['lesson_id'];
    $question_text = trim($_POST['question_text']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_option = $_POST['correct_option'];

    if (empty($question_text) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($correct_option)) {
        $message = "جميع الحقول مطلوبة!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO questions (lesson_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$lesson_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option]);
        $message = "تم إضافة السؤال بنجاح!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة سؤال</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>إضافة سؤال جديد</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>اختر الدرس</label>
        <select name="lesson_id" class="form-control" required>
            <?php foreach ($lessons as $lesson): ?>
                <option value="<?php echo $lesson['id']; ?>"><?php echo htmlspecialchars($lesson['title']); ?></option>
            <?php endforeach; ?>
        </select>
        <label class="mt-2">نص السؤال</label>
        <textarea name="question_text" class="form-control" rows="3" required></textarea>
        <label class="mt-2">الخيار أ</label>
        <input type="text" name="option_a" class="form-control" required>
        <label class="mt-2">الخيار ب</label>
        <input type="text" name="option_b" class="form-control" required>
        <label class="mt-2">الخيار ج</label>
        <input type="text" name="option_c" class="form-control" required>
        <label class="mt-2">الخيار د</label>
        <input type="text" name="option_d" class="form-control" required>
        <label class="mt-2">الإجابة الصحيحة</label>
        <select name="correct_option" class="form-control" required>
            <option value="a">أ</option>
            <option value="b">ب</option>
            <option value="c">ج</option>
            <option value="d">د</option>
        </select>
        <button class="btn btn-success mt-3">إضافة السؤال</button>
    </form>
    <div class="mt-2"><a href="admin_dashboard.php">العودة للوحة الإدارة</a></div>
</div>
</body>
</html>
