<?php
require_once "header.php";
?>
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require_once "config.php";
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "جميع الحقول مطلوبة!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO lessons (title, content) VALUES (?, ?)");
        $stmt->execute([$title, $content]);
        $message = "تم إضافة الدرس بنجاح!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة درس</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>إضافة درس جديد</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>عنوان الدرس</label>
        <input type="text" name="title" class="form-control" required>
        <label class="mt-2">محتوى الدرس</label>
        <textarea name="content" class="form-control" rows="5" required></textarea>
        <button class="btn btn-success mt-3">إضافة درس</button>
    </form>
    <div class="mt-2"><a href="admin_dashboard.php">العودة للوحة الإدارة</a></div>
</div>
</body>
</html>
