<?php
// login.php
session_start();
require_once 'db_connect.php'; // make sure this file is in same folder

// only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

// read and validate inputs
$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// basic server validation
if ($id === '' || $user_id === '' || $username === '' || $password === '') {
    echo "<p style='color:red;text-align:center;'>Please fill all fields. <a href='login.html'>Back</a></p>";
    exit;
}

// prepare statement
$stmt = $conn->prepare("SELECT id, user_id, username FROM `login_table` WHERE id = ? AND user_id = ? AND username = ? AND password = ?");
if (!$stmt) {
    // fatal DB error
    echo "<p style='color:red;text-align:center;'>Database error. <a href='login.html'>Back</a></p>";
    exit;
}
$stmt->bind_param("iiss", $id, $user_id, $username, $password);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();
    // login success: you can store in session if you later want server-side login checks
    $_SESSION['login_user'] = $row['username'];
    $_SESSION['login_user_id'] = $row['user_id'];

    // Redirect to quiz page (existing index.html)
    header("Location: index.html");
    exit;
} else {
    // invalid credentials
    echo "<div style='max-width:600px;margin:40px auto;background:#fff;padding:20px;border-radius:8px;text-align:center;'>
            <h3 style='color:#c00;margin:0 0 12px;'>Invalid login details</h3>
            <p>Check ID, user id, username and password.</p>
            <p><a href='login.html'>Try again</a></p>
          </div>";
    exit;
}
