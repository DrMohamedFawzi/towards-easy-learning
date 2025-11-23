<?php
require_once "config.php";

$adminUsername = "admin";
$adminEmail = "admin@example.com";
$adminPassword = password_hash("Admin123!", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
$stmt->execute([$adminUsername, $adminEmail, $adminPassword]);

echo "تم إنشاء الأدمن بنجاح. يمكنك الآن تسجيل الدخول.";
?>
