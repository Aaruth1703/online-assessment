<?php
$conn = new mysqli("localhost","root","","quiz_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$result = $conn->query("SELECT * FROM questions ORDER BY s_no ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Questions</title>
<style>
body{
    font-family:Segoe UI, sans-serif;
    background:#f8bbd0;
    padding:20px;
}
h2{
    margin-bottom:15px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th{
    background:#f06292;
    color:#000;
}
.btn{
    padding:6px 10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    color:#fff;
}
.add{ background:#4caf50; }
.toggle{ background:#ff9800; }
.edit{ background:#2196f3; }
.delete{ background:#f44336; }
.back{
    margin-top:15px;
    background:#9c27b0;
    padding:8px 16px;
}
.active{ color:green; font-weight:bold; }
.inactive{ color:red; font-weight:bold; }
</style>
</head>

<body>

<h2>Manage Questions</h2>

<!-- ADD QUESTION BUTTON -->
<a href="question_add.php">
    <button class="btn add">➕ Add Question</button>
</a>

<br><br>

<table>
<tr>
    <th>S.No</th>
    <th>Question</th>
    <th>Option A</th>
    <th>Option B</th>
    <th>Option C</th>
    <th>Option D</th>
    <th>Correct</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php
$serial = 1;   // 🔑 DISPLAY SERIAL NUMBER
while ($row = $result->fetch_assoc()) {
?>
<tr>
    <!-- DISPLAY SERIAL (NO SKIP) -->
    <td><?= $serial++ ?></td>

    <td><?= htmlspecialchars($row['questions']) ?></td>
    <td><?= htmlspecialchars($row['option_a']) ?></td>
    <td><?= htmlspecialchars($row['option_b']) ?></td>
    <td><?= htmlspecialchars($row['option_c']) ?></td>
    <td><?= htmlspecialchars($row['option_d']) ?></td>

    <td><?= $row['correct_answer'] ?></td>

    <td>
        <?php if($row['status']=='active'){ ?>
            <span class="active">Active</span>
        <?php } else { ?>
            <span class="inactive">Inactive</span>
        <?php } ?>
    </td>

    <td>
        <!-- TOGGLE -->
        <a href="admin_actions.php?toggle=<?= $row['s_no'] ?>">
            <button class="btn toggle">Toggle</button>
        </a>

        <!-- EDIT -->
        <a href="edit_question.php?id=<?= $row['s_no'] ?>">
            <button class="btn edit">Edit</button>
        </a>

        <!-- DELETE -->
        <a href="admin_actions.php?delete=<?= $row['s_no'] ?>"
           onclick="return confirm('Delete this question?')">
            <button class="btn delete">Delete</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="admin_dashboard.php">
    <button class="btn back">⬅ Back</button>
</a>

</body>
</html>
