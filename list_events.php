<?php
require_once "db_config.php";
$admin = require_admin(); // $admin should be the current admin's ID

$sql = "SELECT e.*, a.name AS created_by_name 
        FROM events e 
        LEFT JOIN admins a ON e.created_by=a.id 
        WHERE e.created_by = ? 
        ORDER BY start_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin['id']); // assuming $admin['id'] is admin's ID
$stmt->execute();
$res = $stmt->get_result();

$events = [];
while($r = $res->fetch_assoc()) $events[] = $r;

echo json_encode(["status" => "success", "events" => $events]);

?>