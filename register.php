<?php
require_once "config.php";
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $message = "جميع الحقول مطلوبة!";
    } else {
        $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->execute([$email]);

        if ($checkEmail->rowCount() > 0) {
            $message = "البريد الإلكتروني مسجل مسبقًا!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'student')");
            $stmt->execute([$username, $email, $hashedPassword]);
            $message = "تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل حساب جديد - نحو تعليم سهل</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
html, body {
    height: 100%;
    margin: 0;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    max-width: 900px;
    width: 100%;
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    overflow: hidden;
}

.register-image {
    flex: 1 1 300px;
    background: url('reg.png') center center no-repeat;
    background-size: cover;
    min-height: 400px;
}

.register-form {
    flex: 1 1 300px;
    padding: 40px 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

h3 {
    font-weight: bold;
    color: #007bff;
    text-align: center;
    margin-bottom: 10px;
}

.alert {
    font-size: 0.95rem;
}

.form-control {
    border-radius: 50px;
    padding-left: 40px;
}

.form-control:focus {
    box-shadow: 0 0 10px rgba(0,123,255,0.5);
    border-color: #007bff;
}

.input-group-text {
    background: #007bff;
    color: #fff;
    border-radius: 50px 0 0 50px;
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #00c6ff);
    border: none;
    border-radius: 50px;
    font-weight: bold;
    transition: 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #00c6ff, #007bff);
}

.text-center a {
    color: #007bff;
    text-decoration: none;
}
.text-center a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .register-container {
        flex-direction: column;
    }
    .register-image {
        min-height: 200px;
    }
    /* Animation Card */
@keyframes fadeSlideUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.card, .login-container, .register-container {
    animation: fadeSlideUp 0.8s ease-out forwards;
}

}
</style>
</head>
<body>

<div class="register-container">
    <div class="register-image"></div>
    <div class="register-form">
        <h3>مرحبًا بك! <i class="fa-solid fa-smile"></i></h3>
        <p class="text-center text-muted mb-3">أنشئ حسابك الآن لتبدأ التعلم</p>

        <?php if($message): ?>
            <div class="alert alert-info text-center"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">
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
            <button class="btn btn-primary w-100 mt-2">إنشاء حساب</button>
        </form>

        <div class="mt-3 text-center">
            لديك حساب؟ <a href="login.php">تسجيل الدخول</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
