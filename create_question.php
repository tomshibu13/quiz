<?php
session_start();
require_once "db_config.php";
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

function handleFileUpload($fileKey, $uploadDir, $index = null) {
    $file = null;
    if ($index !== null) { // Handle array of files
        if (isset($_FILES[$fileKey]['name'][$index]) && $_FILES[$fileKey]['error'][$index] == 0) {
            $file = [
                'name' => $_FILES[$fileKey]['name'][$index],
                'tmp_name' => $_FILES[$fileKey]['tmp_name'][$index]
            ];
        }
    } else { // Handle single file
        if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] == 0) {
            $file = $_FILES[$fileKey];
        }
    }

    if ($file) {
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $safe_filename = uniqid() . '.' . $file_ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $safe_filename)) {
            return $uploadDir . $safe_filename;
        }
    }
    return null;
}

// --- Main Logic ---
try {
    $exam_id = intval($_POST['exam_id']);
    $q_type = $_POST['q_type'];
    $question_text = trim($_POST['question_text']);

    // Handle main media upload
    $media_url = handleFileUpload('media_file', 'uploads/media/');
    
    // Insert the question
    $stmt = $conn->prepare("INSERT INTO questions (exam_id, q_type, question_text, media_url, correct_option, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    $correct_option = ($q_type === 'truefalse') ? intval($_POST['correct_option_tf']) : intval($_POST['correct_option']);
    $stmt->bind_param("isssii", $exam_id, $q_type, $question_text, $media_url, $correct_option, $_SESSION['admin_id']);
    $stmt->execute();
    $qid = $stmt->insert_id;

    // Handle options for MCQ types
    if (in_array($q_type, ['mcq', 'audio', 'video', 'image'])) {
        $options_text = $_POST['options_text'];
        $optStmt = $conn->prepare("INSERT INTO question_options (question_id, option_index, option_text, option_image_url) VALUES (?, ?, ?, ?)");
        
        foreach ($options_text as $i => $text) {
            $idx = $i + 1;
            $img_url = handleFileUpload('options_images', 'uploads/options/', $i);
            $optStmt->bind_param("iiss", $qid, $idx, $text, $img_url);
            $optStmt->execute();
        }
    }

    echo json_encode(["status" => "success", "message" => "Question created successfully!"]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Server Error: " . $e->getMessage()]);
}
?>