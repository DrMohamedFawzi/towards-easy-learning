<?php
require_once "header.php";
?>
<?php
session_start();
require_once "config.php";

// التحقق من صلاحيات الأدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// التحقق من وصول lesson_id
if (!isset($_GET['lesson_id'])) die("❌ الدرس غير محدد");

$lesson_id = intval($_GET['lesson_id']);

// جلب بيانات الدرس
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) die("❌ الدرس غير موجود");

// جلب الكويز الخاص بالدرس أو إنشاؤه
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    $pdo->prepare("INSERT INTO quizzes (lesson_id, time_limit, attempts) VALUES (?, 10, 3)")
        ->execute([$lesson_id]);

    $stmt = $pdo->prepare("SELECT * FROM quizzes WHERE lesson_id = ?");
    $stmt->execute([$lesson_id]);
    $quiz = $stmt->fetch();
}

// -------------------------
//   تحديث إعدادات الكويز
// -------------------------
if (isset($_POST['update_settings'])) {
    $time = intval($_POST['time_limit']);
    $attempts = intval($_POST['attempts']);

    $pdo->prepare("UPDATE quizzes SET time_limit=?, attempts=? WHERE id=?")
        ->execute([$time, $attempts, $quiz['id']]);

    $info = "✔ تم تحديث الإعدادات بنجاح!";
}

// -------------------------
//       إضافة سؤال
// -------------------------
if (isset($_POST['add_question'])) {
    $q = trim($_POST['question']);
    $o1 = trim($_POST['o1']);
    $o2 = trim($_POST['o2']);
    $o3 = trim($_POST['o3']);
    $o4 = trim($_POST['o4']);
    $correct = intval($_POST['correct']);

    $stmt = $pdo->prepare("
        INSERT INTO questions (lesson_id, question_text, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$lesson_id, $q, $o1, $o2, $o3, $o4, $correct]);

    $info = "✔ تم إضافة السؤال بنجاح";
}

// -------------------------
//       حذف سؤال
// -------------------------
if (isset($_GET['delete_q'])) {
    $qid = intval($_GET['delete_q']);
    $pdo->prepare("DELETE FROM questions WHERE id = ?")->execute([$qid]);
    $info = "✔ تم حذف السؤال";
}

// -------------------------
//   جلب الأسئلة الحالية
// -------------------------
$stmt = $pdo->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة كويز الدرس</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4 bg-light">

<h3 class="mb-3">📘 إدارة كويز الدرس: <span class="text-primary"><?= htmlspecialchars($lesson['title']) ?></span></h3>

<a href="admin_lessons.php?book_id=<?= $lesson['book_id'] ?>" class="btn btn-secondary mb-3">← رجوع للدروس</a>

<?php if (!empty($info)): ?>
<div class="alert alert-success"><?= $info ?></div>
<?php endif; ?>

<!-- إعدادات الكويز -->
<div class="card p-3 shadow-sm mb-4">
    <h5 class="mb-3">⚙ إعدادات الكويز</h5>

    <form method="POST">
        <label class="form-label">⏱ الوقت (بالدقائق)</label>
        <input type="number" name="time_limit" class="form-control mb-2" value="<?= $quiz['time_limit'] ?>">

        <label class="form-label">🔁 عدد المحاولات</label>
        <input type="number" name="attempts" class="form-control mb-3" value="<?= $quiz['attempts'] ?>">

        <button name="update_settings" class="btn btn-success">💾 حفظ الإعدادات</button>
    </form>
</div>

<!-- إضافة سؤال -->
<div class="card p-3 shadow-sm mb-4">
    <h5 class="mb-3">➕ إضافة سؤال جديد</h5>

    <form method="POST">
        <textarea name="question" class="form-control mb-2" placeholder="نص السؤال" required></textarea>

        <input name="o1" class="form-control mb-2" placeholder="الخيار A" required>
        <input name="o2" class="form-control mb-2" placeholder="الخيار B" required>
        <input name="o3" class="form-control mb-2" placeholder="الخيار C" required>
        <input name="o4" class="form-control mb-2" placeholder="الخيار D" required>

        <label class="form-label">✔ اختر الإجابة الصحيحة</label>
        <select name="correct" class="form-control mb-3">
            <option value="1">الخيار A</option>
            <option value="2">الخيار B</option>
            <option value="3">الخيار C</option>
            <option value="4">الخيار D</option>
        </select>

        <button name="add_question" class="btn btn-primary">📌 إضافة السؤال</button>
    </form>
</div>

<!-- قائمة الأسئلة -->
<h4>📋 الأسئلة المضافة</h4>

<table class="table table-bordered table-striped bg-white shadow-sm">
<tr class="table-dark">
    <th>نص السؤال</th>
    <th width="120">إدارة</th>
</tr>

<?php foreach ($questions as $q): ?>
<tr>
    <td><?= htmlspecialchars($q['question_text']) ?></td>
    <td>
        <a href="?lesson_id=<?= $lesson_id ?>&delete_q=<?= $q['id'] ?>"
           onclick="return confirm('هل أنت متأكد من حذف السؤال؟')"
           class="btn btn-danger btn-sm">🗑 حذف</a>
    </td>
</tr>
<?php endforeach; ?>

<?php if (empty($questions)): ?>
<tr><td colspan="2" class="text-center text-muted">لا توجد أسئلة مضافة بعد.</td></tr>
<?php endif; ?>

</table>

</body>
</html>
