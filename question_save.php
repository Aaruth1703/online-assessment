<?php
$conn = new mysqli("localhost","root","","quiz_db");

$id = $_POST['id'] ?? null;
$q  = $_POST['question'];
$a  = $_POST['a'];
$b  = $_POST['b'];
$c  = $_POST['c'];
$d  = $_POST['d'];
$cr = $_POST['correct'];
$st = $_POST['status'];

if($id){
    $conn->query("UPDATE questions SET
        `questions`='$q',
        `option a`='$a',
        `option b`='$b',
        `option c`='$c',
        `option d`='$d',
        `correct answer`='$cr',
        status='$st'
        WHERE s_no=$id
    ");
}else{
    $conn->query("INSERT INTO questions
    (`questions`,`option a`,`option b`,`option c`,`option d`,`correct answer`,status)
    VALUES('$q','$a','$b','$c','$d','$cr','$st')");
}

header("Location: admin_questions.php");
exit;
?>
