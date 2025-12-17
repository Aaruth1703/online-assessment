<?php
$conn = new mysqli("localhost","root","","quiz_db");
if ($conn->connect_error) die("DB Error");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<style>
body{
    font-family:Segoe UI, sans-serif;
    background:#fce4ec;
    padding:40px;
}
form{
    background:#fff;
    padding:25px;
    border-radius:10px;
    width:500px;
}
input, select{
    width:100%;
    padding:8px;
    margin:6px 0;
}
button{
    padding:10px;
    border:none;
    border-radius:6px;
    color:#fff;
    cursor:pointer;
}
.save{background:#4caf50}
.back{background:#9c27b0;margin-top:10px}
</style>
</head>

<body>

<h2>Add New Question</h2>

<form action="question_save.php" method="POST">

<input type="text" name="question" placeholder="Enter Question" required>

<input type="text" name="a" placeholder="Option A" required>
<input type="text" name="b" placeholder="Option B" required>
<input type="text" name="c" placeholder="Option C" required>
<input type="text" name="d" placeholder="Option D" required>

<select name="correct" required>
    <option value="">-- Select Correct Answer --</option>
    <option value="1">Option A</option>
    <option value="2">Option B</option>
    <option value="3">Option C</option>
    <option value="4">Option D</option>
</select>

<select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
</select>

<button type="submit" class="save">Save Question</button>
</form>

<br>
<a href="admin_questions.php">
    <button class="back">⬅ Back</button>
</a>

</body>
</html>
