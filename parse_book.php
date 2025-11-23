<?php
// parse_book.php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['book_id'])) { header('Location: admin_dashboard.php'); exit; }

$book_id = intval($_POST['book_id']);
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i",$book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) { die("الكتاب غير موجود."); }

$txt = @file_get_contents($book['file_path']);
if ($txt === false) { die("لم أتمكن من قراءة ملف الكتاب."); }

$txt = str_replace("\r\n","\n",$txt);
$txt = preg_replace("/\n{2,}/u","\n\n",$txt);

// نقسم على سطور تبدأ بكلمة "الفصل" أو "Chapter" أو عند فواصل طويلة
$parts = preg_split('/\n(?=الفصل|الفَصْل|Chapter)/iu', $txt);
if (count($parts) === 1) {
    // لو لم نجد فواصل، نقسم كل 1200 حرف
    $parts = str_split($txt, 1200);
}

$order = 1;
$inserted = 0;
foreach ($parts as $p) {
    $content = trim($p);
    if (mb_strlen($content) < 30) continue;
    // عنوان من أول سطر
    $lines = preg_split('/\n+/u', $content);
    $title = trim($lines[0]);
    if (mb_strlen($title) > 80) $title = mb_substr($title,0,60).'...';
    if (!$title) $title = "درس $order";
    $stmt = $conn->prepare("INSERT INTO lessons (book_id, title, content, lesson_order) VALUES (?,?,?,?)");
    $stmt->bind_param("issi",$book_id,$title,$content,$order);
    $stmt->execute();
    $order++; $inserted++;
}

header('Location: admin_dashboard.php?msg=parsed&count='.$inserted);
