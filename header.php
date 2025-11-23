<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نحو تعليم سهل</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
/* جعل الصفحة كاملة الطول */
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}

/* الحاوية الرئيسية */
.main-content {
    flex: 1 0 auto; /* المحتوى يأخذ المساحة المتبقية */
}

/* تصميم الهيدر */
.navbar {
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.navbar-brand {
    font-size: 1.8rem;
    font-weight: bold;
    color: #fff !important;
}
.nav-link {
    color: #fff !important;
    font-weight: 500;
}
.nav-link:hover {
    color: #ffd700 !important;
}
body {
    padding-top: 90px; /* لإتاحة مساحة الهيدر */
}
</style>
</head>
<body class="bg-light">

<!-- الهيدر -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="student_dashboard.php">نحو تعليم سهل</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['username'])): ?>
          <li class="nav-item"><a class="nav-link" href="student_dashboard.php">لوحة الطالب</a></li>
          <li class="nav-item"><a class="nav-link btn btn-outline-light ms-2" href="logout.php">خروج</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link btn btn-outline-light" href="login.php">تسجيل الدخول</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- بداية المحتوى الرئيسي -->
<div class="main-content container mt-5">
