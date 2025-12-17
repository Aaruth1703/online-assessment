<?php
// get_questions.php
header('Content-Type: application/json');
require 'db_connect.php';

/*
  IMPORTANT:
  - Fetch ALL active questions
  - No LIMIT
  - Admin changes reflect instantly
*/

$sql = "
SELECT 
    s_no,
    `questions`,
    `option_a`,
    `option_b`,
    `option_c`,
    `option_d`,
    `correct_answer`
FROM questions
WHERE status = 'active'
ORDER BY s_no ASC
";

$res = $conn->query($sql);

$questions = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $questions[] = [
            's_no' => (int)$row['s_no'],
            'question' => $row['questions'],
            'options' => [
                $row['option_a'],
                $row['option_b'],
                $row['option_c'],
                $row['option_d']
            ],
            'correct' => (int)$row['correct_answer']
        ];
    }

    echo json_encode([
        'status' => 'ok',
        'questions' => $questions
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $conn->error
    ]);
}

$conn->close();