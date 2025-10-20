<?php
require_once "db_config.php";
$admin = require_admin();

header("Content-Type: application/json; charset=UTF-8");

$exam_id = intval($_GET['exam_id'] ?? 0);

if ($exam_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Exam ID required."]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id, event_id, title, exam_date, start_time, end_time FROM exams WHERE id=?");
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $exam_data = $res->fetch_assoc();
    $stmt->close();

    if ($exam_data) {
        echo json_encode(["status" => "success", "exam" => $exam_data]);
    } else {
        echo json_encode(["status" => "error", "message" => "Exam not found."]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}

$conn->close();
?>