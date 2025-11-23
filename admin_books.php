<?php
require_once "header.php";
?>
<?php
require_once "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['subject_id'])) {
    die("المادة غير محددة");
}

$subject_id = intval($_GET['subject_id']);

// جلب المادة
$subject = $pdo->prepare("SELECT * FROM subjects WHERE id = ?");
$subject->execute([$subject_id]);
$subject = $subject->fetch();

// رفع كتاب
if (isset($_POST['upload_book'])) {
    $name = $_POST['name'];

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

        if ($ext !== 'txt')
            die("الكتاب يجب أن يكون TXT فقط");

        if (!is_dir("uploads")) mkdir("uploads");
        $path = "uploads/" . time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], $path);

        $stmt = $pdo->prepare("INSERT INTO books (subject_id, name, file_path) VALUES (?, ?, ?)");
        $stmt->execute([$subject_id, $name, $path]);
    }
}

// حذف كتاب
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
}

// جلب الكتب
$books = $pdo->prepare("SELECT * FROM books WHERE subject_id = ?");
$books->execute([$subject_id]);
$books = $books->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الكتب</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>الكتب التابعة للمادة: <?= htmlspecialchars($subject['name']) ?></h3>
<a href="admin_subjects.php" class="btn btn-secondary mb-3">رجوع للمواد</a>

<div class="card p-3 mb-3">
    <h5>رفع كتاب جديد</h5>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" class="form-control mb-2" placeholder="اسم الكتاب" required>
        <input type="file" name="file" class="form-control mb-2" accept=".txt" required>
        <button name="upload_book" class="btn btn-primary">رفع</button>
    </form>
</div>

<table class="table table-bordered">
<tr>
    <th>اسم الكتاب</th>
    <th>إدارة</th>
</tr>

<?php foreach ($books as $b): ?>
<tr>
    <td><?= htmlspecialchars($b['name']) ?></td>
    <td>
        <a href="admin_lessons.php?book_id=<?= $b['id'] ?>" class="btn btn-sm btn-info">الدروس</a>
        <a href="?subject_id=<?= $subject_id ?>&delete=<?= $b['id'] ?>" onclick="return confirm('حذف الكتاب؟')" class="btn btn-sm btn-danger">حذف</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
