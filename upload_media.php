<?php
require_once "db_config.php"; // Assuming this handles session start and connection
$admin = require_admin(); // Ensure only admins can upload files

header("Content-Type: application/json; charset=UTF-8");

// Define a directory for uploads relative to the script's location
$upload_dir = 'media_uploads/'; 

// Create the directory if it doesn't exist
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (!isset($_FILES['media_file'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "No file uploaded."]);
    exit;
}

$file = $_FILES['media_file'];

// Basic file validation
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "File upload error code: " . $file['error']]);
    exit;
}

// Generate a unique filename to prevent conflicts
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$safe_filename = uniqid('media_', true) . '.' . $ext;
$target_file = $upload_dir . $safe_filename;

// Move the uploaded file to the target directory
if (move_uploaded_file($file['tmp_name'], $target_file)) {
    // Return the URL path to be saved in the database
    $file_path = $target_file; 
    
    echo json_encode(["status" => "success", "file_path" => $file_path, "message" => "File uploaded successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to move uploaded file."]);
}

$conn->close();
?>