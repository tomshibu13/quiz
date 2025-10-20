<?php
session_start();
require_once "db_config.php";
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION['admin_id'])) { http_response_code(403); exit; }

$question_id = intval($_GET['question_id'] ?? 0);
if ($question_id <= 0) { http_response_code(400); exit; }

$stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->bind_param("i", $question_id);
$stmt->execute();
$question = $stmt->get_result()->fetch_assoc();

if ($question) {
    $options = [];
    if (in_array($question['q_type'], ['mcq', 'audio', 'video', 'image'])) {
        $opt_stmt = $conn->prepare("SELECT * FROM question_options WHERE question_id = ? ORDER BY option_index ASC");
        $opt_stmt->bind_param("i", $question_id);
        $opt_stmt->execute();
        $options_result = $opt_stmt->get_result();
        while ($row = $options_result->fetch_assoc()) {
            $options[] = $row;
        }
    }
    $question['options'] = $options;
    echo json_encode(['status' => 'success', 'question' => $question]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Question not found.']);
}
?>