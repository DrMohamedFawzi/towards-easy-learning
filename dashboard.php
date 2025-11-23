<?php
session_start();
if (empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard | Towards Easy Learning</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="topbar">
    <h1>Admin Dashboard</h1>
    <nav>
        <a href="add_subject.php">Subjects</a>
        <a href="add_lesson.php">Lessons</a>
        <a href="add_question.php">Questions</a>
        <a href="exam.php">Exams</a>
        <a href="logout.php">Logout</a>
    </nav>
    <p>Welcome back, Admin!</p>
</header>
</body>
</html>

