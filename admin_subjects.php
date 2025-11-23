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

// إضافة مادة
if (isset($_POST['add_subject'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if ($name != "") {
        $stmt = $pdo->prepare("INSERT INTO subjects (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
    }
}

// حذف مادة
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM subjects WHERE id = ?")->execute([$id]);
}

// جلب المواد
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang='ar' dir='rtl'>
<head>
<meta charset='UTF-8'>
<title>إدارة المواد</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class='p-3'>

<h3>إدارة المواد</h3>
<a href="admin_dashboard.php" class="btn btn-secondary mb-3">رجوع للوحة الأدمن</a>

<div class="card p-3 mb-3">
    <h5>إضافة مادة جديدة</h5>
    <form method="POST">
        <input type="text" name="name" class="form-control mb-2" placeholder="اسم المادة" required>
        <textarea name="description" class="form-control mb-2" placeholder="وصف المادة"></textarea>
        <button name="add_subject" class="btn btn-primary">إضافة</button>
    </form>
</div>

<table class="table table-bordered">
<tr>
    <th>المادة</th>
    <th>الوصف</th>
    <th>إدارة</th>
</tr>
<?php foreach ($subjects as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['description']) ?></td>
    <td>
        <a href="admin_books.php?subject_id=<?= $s['id'] ?>" class="btn btn-sm btn-info">الكتب</a>
        <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('حذف المادة؟')">حذف</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
