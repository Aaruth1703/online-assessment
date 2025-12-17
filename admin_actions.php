<?php
$conn = new mysqli("localhost","root","","quiz_db");
if ($conn->connect_error) die("DB Error");

/* TOGGLE */
if(isset($_GET['toggle'])){
    $id = (int)$_GET['toggle'];
    $q = $conn->query("SELECT status FROM questions WHERE s_no=$id")->fetch_assoc();
    $new = ($q['status']=='active') ? 'inactive' : 'active';
    $conn->query("UPDATE questions SET status='$new' WHERE s_no=$id");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM questions WHERE s_no=$id");
}

header("Location: admin_questions.php");
exit;
?>
