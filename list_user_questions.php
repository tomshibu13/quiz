<?php
session_start();
require_once "db_config.php"; 

header("Content-Type: application/json; charset=UTF-8");

// 1. Authenticate the user and validate the input
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Unauthorized: Please log in."]);
    exit;
}

$exam_id = filter_input(INPUT_GET, 'exam_id', FILTER_VALIDATE_INT);
if (!$exam_id) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid or missing Exam ID."]);
    exit;
}

try {
    // 2. Fetch all questions for the given exam ID
    $stmt = $conn->prepare("SELECT id, question_text, q_type, media_url FROM questions WHERE exam_id = ?");
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();
    $questions_result = $stmt->get_result();

    $questions_map = [];
    $question_ids = [];

    while ($row = $questions_result->fetch_assoc()) {
        $row['options'] = []; // Initialize an empty options array
        $questions_map[$row['id']] = $row;
        $question_ids[] = $row['id'];
    }
    $stmt->close();

    // 3. If questions were found, fetch all their options in one go
    if (!empty($question_ids)) {
        $placeholders = implode(',', array_fill(0, count($question_ids), '?'));
        $types = str_repeat('i', count($question_ids));

        $opt_stmt = $conn->prepare("
            SELECT question_id, option_index, option_text, option_image_url 
            FROM question_options 
            WHERE question_id IN ($placeholders) 
            ORDER BY option_index ASC
        ");
        $opt_stmt->bind_param($types, ...$question_ids);
        $opt_stmt->execute();
        $options_result = $opt_stmt->get_result();

        while ($opt_row = $options_result->fetch_assoc()) {
            $questions_map[$opt_row['question_id']]['options'][] = $opt_row;
        }
        $opt_stmt->close();
    }

    // 4. Manually add options for 'truefalse' questions
    foreach ($questions_map as &$question) {
        if ($question['q_type'] === 'truefalse') {
            $question['options'] = [
                ["option_index" => 1, "option_text" => "True", "option_image_url" => null],
                ["option_index" => 0, "option_text" => "False", "option_image_url" => null]
            ];
        }
    }
    unset($question);

    // 5. THIS IS THE KEY: array_values() ensures the output is always an array `[...]`
    // even if there's only one question.
    echo json_encode(["status" => "success", "questions" => array_values($questions_map)]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "A server error occurred: " . $e->getMessage()]);
}

$conn->close();
?>