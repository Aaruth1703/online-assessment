<?php
$conn = new mysqli("localhost","root","","quiz_db");
$id = (int)$_GET['id'];
$q = $conn->query("SELECT * FROM questions WHERE s_no=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>
<style>
body{font-family:Segoe UI;background:#fce4ec;padding:40px}
form{background:#fff;padding:25px;border-radius:10px;width:500px}
input,select{width:100%;padding:8px;margin:6px 0}
button{padding:10px;border:none;border-radius:6px;color:#fff}
.save{background:#4caf50}
.back{background:#9c27b0;margin-top:10px}
</style>
</head>

<body>

<h2>Edit Question</h2>

<form action="question_save.php" method="POST">
<input type="hidden" name="id" value="<?= $q['s_no'] ?>">

<input name="question" value="<?= htmlspecialchars($q['questions']) ?>" required>
<input name="a" value="<?= htmlspecialchars($q['option a']) ?>" required>
<input name="b" value="<?= htmlspecialchars($q['option b']) ?>" required>
<input name="c" value="<?= htmlspecialchars($q['option c']) ?>" required>
<input name="d" value="<?= htmlspecialchars($q['option d']) ?>" required>

<select name="correct">
    <option value="1" <?= $q['correct answer']==1?'selected':'' ?>>Option A</option>
    <option value="2" <?= $q['correct answer']==2?'selected':'' ?>>Option B</option>
    <option value="3" <?= $q['correct answer']==3?'selected':'' ?>>Option C</option>
    <option value="4" <?= $q['correct answer']==4?'selected':'' ?>>Option D</option>
</select>

<select name="status">
    <option value="active" <?= $q['status']=='active'?'selected':'' ?>>Active</option>
    <option value="inactive" <?= $q['status']=='inactive'?'selected':'' ?>>Inactive</option>
</select>

<button class="save">Save</button>
</form>

<br>
<a href="admin_questions.php">
    <button class="back">⬅ Back</button>
</a>

</body>
</html>
