<?php
// generate_questions.php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { header('Location: login.php'); exit; }
if (!isset($_POST['lesson_id'])) { header('Location: admin_dashboard.php'); exit; }

$lesson_id = intval($_POST['lesson_id']);
$stmt = $conn->prepare("SELECT content FROM lessons WHERE id = ?");
$stmt->bind_param("i",$lesson_id); $stmt->execute(); $lesson = $stmt->get_result()->fetch_assoc();
if (!$lesson) die("الدرس غير موجود.");

$text = strip_tags($lesson['content']);
$text = preg_replace('/\s+/u',' ', $text);
$sentences = preg_split('/(?<=[.؟!\n])\s+/u', $text);
$sentences = array_filter($sentences, function($s){ return mb_strlen(trim($s))>30; });
$sentences = array_values($sentences);
shuffle($sentences);
$pick = array_slice($sentences,0,5);

foreach ($pick as $s) {
    $s = trim($s);
    $words = preg_split('/\s+/u', $s);
    if (count($words) < 4) continue;
    $correct_word = $words[2];
    $stem = preg_replace('/\b'.preg_quote($correct_word,'/').'\b/u','____',$s,1);

    // احصل مشتتات من الكلمات في النص
    $all_words = preg_split('/\s+/u', $text);
    $distractors = [];
    $tries = 0;
    while (count($distractors) < 3 && $tries < 300) {
        $w = trim($all_words[array_rand($all_words)]);
        if ($w && $w !== $correct_word && mb_strlen($w) > 1 && !in_array($w,$distractors)) $distractors[] = $w;
        $tries++;
    }
    $choices = $distractors;
    $choices[] = $correct_word;
    shuffle($choices);
    // درجات 1..4 => نوجد index للعنصر الصحيح
    $correct_idx = array_search($correct_word, $choices);
    $correct_idx = ($correct_idx === false) ? 1 : ($correct_idx + 1);

    $stmt = $conn->prepare("INSERT INTO questions (lesson_id, question_text, option_1, option_2, option_3, option_4, correct_answer, source) VALUES (?,?,?,?,?,?,?, 'auto')");
    $stmt->bind_param("issssii", $lesson_id, $stem, $choices[0], $choices[1], $choices[2], $choices[3], $correct_idx);
    $stmt->execute();
}

header('Location: lesson.php?id='.$lesson_id);
