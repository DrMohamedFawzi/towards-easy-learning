<?php
require_once "config.php";

// بيانات الأدمن الجديدة
$adminEmail = "admin@example.com"; // البريد الإلكتروني للأدمن الموجود مسبقًا
$newPassword = "Admin123!"; // كلمة المرور الجديدة المرغوبة
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// تحديث كلمة المرور في قاعدة البيانات
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ? AND role = 'admin'");
$stmt->execute([$hashedPassword, $adminEmail]);

echo "تم إعادة تعيين كلمة مرور الأدمن بنجاح. كلمة المرور الجديدة: " . $newPassword;
?>

