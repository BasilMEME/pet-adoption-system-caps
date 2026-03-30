<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db_connect.php";

$pet_id = $_POST['pet_id'] ?? '';
$user_id = $_POST['user_id'] ?? '';
$applicant_name = $_POST['applicant_name'] ?? '';
$message = $_POST['message'] ?? '';

if ($pet_id === '' || $user_id === '' || $applicant_name === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields"
    ]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO adoption_applications (pet_id, user_id, applicant_name, message)
    VALUES (?, ?, ?, ?)
");

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("iiss", $pet_id, $user_id, $applicant_name, $message);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Application submitted"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Insert failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>