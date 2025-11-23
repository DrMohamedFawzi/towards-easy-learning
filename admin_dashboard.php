<?php
require_once "header.php";
?>
<?php
// admin_dashboard.php
require_once "config.php";

// تأكد من أن الجلسة مُشتغلة وأن المستخدم أدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// جلب بعض الإحصاءات البسيطة لعرضها في اللوحة
try {
    $counts = [];

    $counts['subjects'] = (int)$pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    $counts['books']    = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
    $counts['lessons']  = (int)$pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn();
    $counts['quizzes']  = (int)$pdo->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();
    $counts['students'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
    $counts['admins']   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
} catch (PDOException $e) {
    // في حال حدوث خطأ بقاعدة البيانات، اعرض رسالة بدل الانهيار
    $error = "حدث خطأ أثناء جلب البيانات: " . $e->getMessage();
    $counts = [
        'subjects'=>0,'books'=>0,'lessons'=>0,'quizzes'=>0,'students'=>0,'admins'=>0
    ];
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>لوحة الإدارة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-0">لوحة الإدارة</h4>
      <small class="text-muted">مرحبًا، <?= htmlspecialchars($_SESSION['username']) ?></small>
    </div>
    <div>
      <a href="logout.php" class="btn btn-outline-danger">تسجيل الخروج</a>
    </div>
  </div>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- إحصاءات سريعة -->
  <div class="row g-3 mb-4">
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['subjects'] ?></div>
        <small class="text-muted">المواد</small>
      </div>
    </div>
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['books'] ?></div>
        <small class="text-muted">الكتب</small>
      </div>
    </div>
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['lessons'] ?></div>
        <small class="text-muted">الدروس</small>
      </div>
    </div>
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['quizzes'] ?></div>
        <small class="text-muted">الكويزات</small>
      </div>
    </div>
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['students'] ?></div>
        <small class="text-muted">الطلاب</small>
      </div>
    </div>
    <div class="col-md-2 col-6">
      <div class="card text-center p-2">
        <div class="h5 mb-0"><?= $counts['admins'] ?></div>
        <small class="text-muted">الأدمن</small>
      </div>
    </div>
  </div>

  <!-- روابط الإدارة -->
  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">إدارة المواد</h5>
          <p class="card-text text-muted">أضف، عدّل أو حذف المواد ثم اذهب لإدارة الكتب داخل كل مادة.</p>
          <a href="admin_subjects.php" class="btn btn-primary mt-auto">إدارة المواد</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">إدارة الكتب</h5>
          <p class="card-text text-muted">ارفع الكتب وربطها بالمادة (TXT / PDF...).</p>
          <a href="admin_books.php" class="btn btn-primary mt-auto">إدارة الكتب</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">إدارة الدروس</h5>
          <p class="card-text text-muted">أضف دروسًا داخل الكتب أو قسّم الكتاب إلى دروس.</p>
          <a href="admin_lessons.php" class="btn btn-primary mt-auto">إدارة الدروس</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">إدارة الكويزات</h5>
          <p class="card-text text-muted">إنشاء كويز داخل الدرس، وتحديد الوقت وعدد المحاولات.</p>
          <a href="admin_quizzes.php" class="btn btn-primary mt-auto">إدارة الكويزات</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">إدارة الأسئلة</h5>
          <p class="card-text text-muted">أضف أو عدّل أسئلة كل كويز (MCQ).</p>
          <a href="admin_add_question.php" class="btn btn-primary mt-auto">إدارة الأسئلة</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">نتائج الطلاب</h5>
          <p class="card-text text-muted">عرض نتائج المحاولات وتصديرها إن أردت.</p>
          <a href="admin_results.php" class="btn btn-primary mt-auto">عرض النتائج</a>
        </div>
      </div>
    </div>

  </div>

  <div class="mt-4">
    <a href="change_admin_password.php" class="btn btn-outline-secondary">تغيير كلمة المرور</a>
  </div>

</div>
</body>
</html>
