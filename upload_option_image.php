<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

// Only admins can upload
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

// Check if a file was uploaded
if (isset($_FILES['option_image']) && $_FILES['option_image']['error'] == 0) {
    $target_dir = "uploads/options/";
    
    // Create the directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file = $_FILES['option_image'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $safe_filename = uniqid('option_', true) . '.' . $file_extension;
    $target_file = $target_dir . $safe_filename;

    // Validate file type
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_extension, $allowed_types)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type. Only JPG, PNG, GIF are allowed."]);
        exit;
    }

    // Move the uploaded file to the target directory
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        echo json_encode(["status" => "success", "filePath" => $target_file]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to move uploaded file."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No file uploaded or upload error."]);
}
?>