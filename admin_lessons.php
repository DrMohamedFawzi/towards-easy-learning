<?php
require_once "header.php";
?>
<?php
require_once "config.php";

// التحقق من صلاحية الأدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['book_id'])) die("الكتاب غير محدد");
$book_id = intval($_GET['book_id']);

// جلب الكتاب
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

// إضافة درس يدويًا
if (isset($_POST['add_lesson'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title && $content) {
        $stmt = $pdo->prepare("INSERT INTO lessons (book_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$book_id, $title, $content]);
        $info = "تم إضافة الدرس يدويًا.";
    } else {
        $info = "يرجى إدخال العنوان والمحتوى.";
    }
}

// إضافة درس من ملف TXT
if (isset($_POST['upload_lesson']) && isset($_FILES['lesson_file'])) {
    $f = $_FILES['lesson_file'];
    if ($f['error'] === 0) {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($ext !== 'txt') {
            $info = "الملف يجب أن يكون بصيغة TXT فقط.";
        } else {
            $content = file_get_contents($f['tmp_name']);
            $title = pathinfo($f['name'], PATHINFO_FILENAME);
            $stmt = $pdo->prepare("INSERT INTO lessons (book_id, title, content) VALUES (?, ?, ?)");
            $stmt->execute([$book_id, $title, $content]);
            $info = "تم إنشاء درس من الملف: " . htmlspecialchars($f['name']);
        }
    } else {
        $info = "حدث خطأ أثناء رفع الملف.";
    }
}

// حذف درس
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM lessons WHERE id = ?")->execute([$id]);
}

// جلب الدروس
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE book_id = ? ORDER BY id DESC");
$stmt->execute([$book_id]);
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الدروس</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>الدروس الخاصة بالكتاب: <?= htmlspecialchars($book['name']) ?></h3>
<a href="admin_books.php?subject_id=<?= $book['subject_id'] ?>" class="btn btn-secondary mb-3">رجوع للكتب</a>

<?php if (!empty($info)): ?>
    <div class="alert alert-info"><?= $info ?></div>
<?php endif; ?>

<div class="row">
    <!-- إضافة درس يدوي -->
    <div class="col-md-6">
        <div class="card p-3 mb-3">
            <h5>إضافة درس يدوي</h5>
            <form method="POST">
                <input type="text" name="title" class="form-control mb-2" placeholder="عنوان الدرس" required>
                <textarea name="content" class="form-control mb-2" placeholder="محتوى الدرس" required></textarea>
                <button name="add_lesson" class="btn btn-primary">إضافة</button>
            </form>
        </div>
    </div>

    <!-- إضافة درس من ملف TXT -->
    <div class="col-md-6">
        <div class="card p-3 mb-3">
            <h5>رفع درس من ملف TXT</h5>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="lesson_file" class="form-control mb-2" accept=".txt" required>
                <button name="upload_lesson" class="btn btn-secondary">رفع وإنشاء درس</button>
            </form>
        </div>
    </div>
</div>

<!-- عرض الدروس -->
<h5>الدروس الحالية</h5>
<table class="table table-bordered">
<tr>
    <th>عنوان الدرس</th>
    <th>إدارة</th>
</tr>
<?php foreach ($lessons as $l): ?>
<tr>
    <td><?= htmlspecialchars($l['title']) ?></td>
    <td>
        <a href="admin_quiz.php?lesson_id=<?= $l['id'] ?>" class="btn btn-sm btn-warning">الكويز</a>
        <a href="?book_id=<?= $book_id ?>&delete=<?= $l['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('حذف الدرس؟')">حذف</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
