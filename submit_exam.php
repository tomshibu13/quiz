<?php
session_start();
require_once "db_config.php";

header("Content-Type: application/json; charset=UTF-8");

$user_id = $_SESSION['user_id'] ?? 0;
if ($user_id <= 0) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$exam_id = intval($_POST['exam_id'] ?? 0);
// Decode the JSON string of answers into a PHP array
$answers_json = $_POST['answers'] ?? '{}';
$answers = json_decode($answers_json, true);

if ($exam_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid exam ID"]);
    exit;
}

try {
    // 1. Check if the user has already submitted this exam (One Submission Rule)
    $stmt = $conn->prepare("SELECT id FROM user_results WHERE user_id = ? AND exam_id = ?");
    $stmt->bind_param("ii", $user_id, $exam_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "You have already submitted this exam."]);
        exit;
    }
    $stmt->close();

    // 2. Calculate the score
    $score = 0;
    // Begin a transaction to ensure all score calculations are atomic (optional, but good practice)
    $conn->begin_transaction();
    
    // Check answers only if there are any submitted
    if (!empty($answers) && is_array($answers)) {
        foreach ($answers as $question_id => $user_answer) {
            // Fetch the correct option for the given question
            $stmt = $conn->prepare("SELECT correct_option, q_type FROM questions WHERE id = ? AND exam_id = ?");
            $stmt->bind_param("ii", $question_id, $exam_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $q = $res->fetch_assoc();
            $stmt->close();
            
            if ($q) {
                // IMPORTANT: The comparison must handle the data types correctly.
                // $q['correct_option'] is an integer from the DB.
                // $user_answer is a string (from FormData/JSON)
                if ((string)$q['correct_option'] === (string)$user_answer) {
                    $score++;
                }
            }
        }
    }

    // 3. Save the result to the user_results table
        // 3. Save the result to the user_results table
    $stmt = $conn->prepare("INSERT INTO user_results (user_id, exam_id, score) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $exam_id, $score);
    if (!$stmt->execute()) {
        throw new Exception("Failed to save results to database.");
    }

    $result_id = $conn->insert_id;  // ✅ capture inserted result id
    $stmt->close();
    
    $conn->commit();
    
    echo json_encode([
        "status" => "success",
        "result_id" => $result_id,   // ✅ send back to JS
        "score" => $score,
        "message" => "Exam submitted successfully"
    ]);

} catch (Exception $e) {
    // Rollback the transaction if any step failed
    $conn->rollback(); 
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Server error: " . $e->getMessage()]);
}

$conn->close();
?>