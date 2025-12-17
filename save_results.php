<?php
// save_results.php
header('Content-Type: application/json');
require 'db_connect.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Invalid JSON']);
    exit;
}

$username  = isset($input['username']) ? $conn->real_escape_string($input['username']) : 'Guest';
$score     = isset($input['score']) ? intval($input['score']) : 0;
$time_left = isset($input['time_left']) ? $conn->real_escape_string($input['time_left']) : '';
$answers   = isset($input['answers']) ? $conn->real_escape_string(json_encode($input['answers'])) : '[]';

// store results to a new table 'results' — create table if not exists
$create = "CREATE TABLE IF NOT EXISTS `results` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    score INT,
    time_left VARCHAR(50),
    answers TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($create);

$sql = "INSERT INTO `results` (username, score, time_left, answers)
        VALUES ('$username', $score, '$time_left', '$answers')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status'=>'ok','message'=>'saved']);
} else {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$conn->error]);
}
$conn->close();
