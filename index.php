<?php
session_start();
require 'config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $pass = $_POST['password'];

        if ($name && $email && $pass) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password,role) VALUES (?, ?, ?, 'student')");
            try {
                $stmt->execute([$name,$email,$hash]);
                $err = "تم التسجيل. يمكنك تسجيل الدخول الآن.";
            } catch (Exception $e) {
                $err = "خطأ: ربما البريد مستخدم.";
            }
        } else $err = "أكمل كل الحقول.";
    } elseif (isset($_POST['login'])) {
        $email = trim($_POST['email']);
        $pass = $_POST['password'];
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['role'] = $u['role'];
            header('Location: '.($u['role']=='admin' ? 'admin_dashboard.php' : 'student_dashboard.php'));
            exit;
        } else $err = "خطأ في البريد أو كلمة المرور.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>منصة الامتحانات - تسجيل / دخول</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg,#00c6ff,#007bff);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    flex-direction: column;
}

.container-auth {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    width: 90%;
    max-width: 900px;
}

.card-auth {
    flex: 1 1 350px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card-auth:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

.card-body {
    padding: 25px;
}

.card-body h4 {
    text-align: center;
    margin-bottom: 20px;
    color: #007bff;
}

.input-group-text {
    background: #007bff;
    color: #fff;
    border-radius: 50px 0 0 50px;
    border: none;
}

.form-control {
    border-radius: 50px;
}

.form-control:focus {
    box-shadow: 0 0 8px rgba(0,123,255,0.5);
    border-color: #007bff;
}

.btn-primary, .btn-success {
    border-radius: 50px;
    font-weight: bold;
    transition: 0.3s;
}
.btn-primary { background: linear-gradient(135deg,#007bff,#00c6ff); border:none;}
.btn-primary:hover { background: linear-gradient(135deg,#00c6ff,#007bff);}
.btn-success { background: linear-gradient(135deg,#28a745,#5cd65c); border:none;}
.btn-success:hover { background: linear-gradient(135deg,#5cd65c,#28a745);}
.alert {
    font-size: 0.9rem;
    text-align: center;
}

.learning-text {
    margin-top: 30px;
    font-size: 1.2rem;
    color: #fff;
    text-align: center;
    max-width: 700px;
}
</style>
</head>
<body>
<header class="text-center mb-4" style="width:90%;max-width:900px;">
  <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.08); backdrop-filter: blur(6px); box-shadow: 0 12px 30px rgba(0,0,0,0.18);">
    <h1 class="fw-bold" style="font-size:1.8rem; color:#fff; margin-bottom:6px;">نحو تعليم سهل</h1>
    <p style="color:rgba(255,255,255,0.95); font-size:1.05rem; margin-bottom:10px;">
      منصة تعليمية عصرية تصنع تجربة تعلم ممتعة وبسيطة — من الدروس إلى الاختبارات، كل شيء مصمم من أجلك.
    </p>
    <div>
      <a href="#register" class="btn btn-light btn-sm rounded-pill mx-1">ابدأ الآن</a>
      <a href="#learn-more" class="btn btn-outline-light btn-sm rounded-pill mx-1" style="border-color:rgba(255,255,255,0.8); color:#fff;"></a>
    </div>
  </div>
</header>
<div class="container-auth">
    <!-- بطاقة التسجيل -->
    <div class="card-auth">
        <div class="card-body">
            <h4>تسجيل طالب <i class="fa-solid fa-user-plus"></i></h4>
            <?php if($err && isset($_POST['register'])): ?>
                <div class="alert alert-info"><?=htmlspecialchars($err)?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="الاسم" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
                </div>
                <button name="register" class="btn btn-primary w-100">تسجيل</button>
            </form>
        </div>
    </div>

    <!-- بطاقة تسجيل الدخول -->
    <div class="card-auth">
        <div class="card-body">
            <h4>تسجيل دخول <i class="fa-solid fa-right-to-bracket"></i></h4>
            <?php if($err && isset($_POST['login'])): ?>
                <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
                </div>
                <button name="login" class="btn btn-success w-100">دخول</button>
            </form>
        </div>
    </div>
</div>

<!-- نص ملهم للتعلم -->
<div class="learning-text">
    🌟 اكتشف متعة التعلم مع <strong>نحو تعليم سهل</strong>، واستمتع بتجربة تعليمية ممتعة وشيقة! 📚✨
</div>

</body>
</html>
