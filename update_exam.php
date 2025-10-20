<?php
require_once "db_config.php";
$admin = require_admin();

header("Content-Type: application/json; charset=UTF-8");

$exam_id = intval($_POST['exam_id'] ?? 0);
$event_id = intval($_POST['event_id'] ?? 0); 
$title = trim($_POST['title'] ?? '');
$exam_date = trim($_POST['exam_date'] ?? '');
$start_time = trim($_POST['start_time'] ?? '');
$end_time = trim($_POST['end_time'] ?? '');

// Validation
if ($exam_id <= 0 || $event_id <= 0 || $title === '' || $exam_date === '' || $start_time === '' || $end_time === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid or missing input data. Check Exam ID: " . $exam_id]);
    exit;
}

$stmt = $conn->prepare("UPDATE exams SET title=?, exam_date=?, start_time=?, end_time=? WHERE id=? AND event_id=?");
$stmt->bind_param("ssssii", $title, $exam_date, $start_time, $end_time, $exam_id, $event_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "exam_id" => $exam_id, "event_id" => $event_id]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database update failed."]);
}

$conn->close();
?>