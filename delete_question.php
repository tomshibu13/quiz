<?php
session_start();
require_once "db_config.php";
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION['admin_id'])) { http_response_code(403); exit; }

$question_id = intval($_POST['question_id'] ?? 0);
if ($question_id <= 0) { http_response_code(400); exit; }

// Your database foreign key should be set to ON DELETE CASCADE
$stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
$stmt->bind_param("i", $question_id);
if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Question deleted successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete question."]);
}
?>