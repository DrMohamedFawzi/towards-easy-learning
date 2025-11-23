<?php
// take_exam.php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$lesson_id = intval($_GET['lesson_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->bind_param("i",$lesson_id); $stmt->execute(); $questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
if (count($questions) === 0) { echo "لا توجد أسئلة لهذا الدرس."; exit; }

// نبدأ محاولة ونحفظ start_time
$student_id = $_SESSION['user_id'];
$start_time = date('Y-m-d H:i:s');
$stmt = $conn->prepare("INSERT INTO lesson_attempts (lesson_id, student_id, start_time) VALUES (?,?,?)");
$stmt->bind_param("iis",$lesson_id,$student_id,$start_time);
$stmt->execute();
$attempt_id = $stmt->insert_id;

// مدة الاختبار: 5 دقائق مثلاً (يمكن تغيير)
$duration_seconds = 5 * 60;
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><title>اختبار الدرس</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-3 text-right">
<div class="container">
  <h4>اختبار الدرس</h4>
  <div id="timer" class="alert alert-info">الوقت المتبقي: <span id="time"></span></div>

  <form id="examForm" method="post" action="submit_answer.php">
    <input type="hidden" name="attempt_id" value="<?=$attempt_id?>">
    <input type="hidden" name="lesson_id" value="<?=$lesson_id?>">
    <?php foreach($questions as $idx => $q): ?>
      <div class="card mb-2 p-2">
        <div><strong>سؤال <?=($idx+1)?></strong></div>
        <div class="mb-2"><?=htmlspecialchars($q['question_text'])?></div>
        <?php for ($i=1;$i<=4;$i++): $opt = $q["option_$i"]; ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="answer[<?=$q['id']?>]" id="q<?=$q['id']?>_<?=$i?>" value="<?=$i?>">
            <label class="form-check-label" for="q<?=$q['id']?>_<?=$i?>"><?=htmlspecialchars($opt)?></label>
          </div>
        <?php endfor; ?>
      </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-success">إرسال الإجابات</button>
  </form>
</div>

<script>
let timeLeft = <?= $duration_seconds ?>;
function format(t){ return Math.floor(t/60) + ':' + String(t%60).padStart(2,'0'); }
document.getElementById('time').innerText = format(timeLeft);
let timer = setInterval(()=> {
  timeLeft--;
  document.getElementById('time').innerText = format(timeLeft);
  if (timeLeft <= 0) {
    clearInterval(timer);
    alert('انتهى الوقت. سيتم إرسال الإجابات تلقائياً.');
    document.getElementById('examForm').submit();
  }
},1000);
</script>
</body></html>
