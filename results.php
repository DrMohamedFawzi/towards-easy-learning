<?php
require_once "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// جلب نتائج الطالب
$stmt = $pdo->prepare("
    SELECT r.*, l.title AS lesson_title, b.name AS book_name
    FROM results r
    JOIN lessons l ON r.lesson_id = l.id
    JOIN books b ON l.book_id = b.id
    WHERE r.student_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نتائج الطالب</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>نتائجك - <?= htmlspecialchars($_SESSION['username']) ?></h3>
        <a href="student_dashboard.php" class="btn btn-outline-secondary btn-sm">لوحة الطالب</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">تسجيل الخروج</a>
    </div>

    <?php if (empty($results)): ?>
        <div class="alert alert-info">لم يتم تسجيل أي نتائج بعد.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الكتاب</th>
                    <th>الدرس</th>
                    <th>النتيجة</th>
                    <th>تاريخ الاختبار</th>
                    <th>إعادة الاختبار</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $index => $res): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($res['book_name']) ?></td>
                        <td><?= htmlspecialchars($res['lesson_title']) ?></td>
                        <td><?= $res['score'] ?>/100</td>
                        <td><?= $res['created_at'] ?? '-' ?></td>
                        <td>
                            <?php
                            // حساب عدد المحاولات لهذا الدرس
                            $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM results WHERE student_id = ? AND lesson_id = ?");
                            $stmt2->execute([$_SESSION['user_id'], $res['lesson_id']]);
                            $attempts = $stmt2->fetchColumn();
                            ?>
                            <?php if ($attempts < 3): ?>
                                <a href="quiz.php?lesson_id=<?= $res['lesson_id'] ?>" class="btn btn-sm btn-warning">إعادة الاختبار</a>
                            <?php else: ?>
                                <span class="text-muted">وصلت للحد الأقصى من المحاولات</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

</body>
</html>
