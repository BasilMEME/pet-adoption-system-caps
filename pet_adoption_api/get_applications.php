<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db_connect.php";

$user_id = $_GET['user_id'] ?? '';

if ($user_id === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Missing user_id"
    ]);
    exit;
}

$stmt = $conn->prepare("
    SELECT id, pet_id, user_id, applicant_name, message, status, qr_code, created_at
    FROM adoption_applications
    WHERE user_id = ?
    ORDER BY id DESC
");

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    echo json_encode([
        "status" => "error",
        "message" => "Execute failed: " . $stmt->error
    ]);
    exit;
}

$result = $stmt->get_result();
$applications = [];

while ($row = $result->fetch_assoc()) {
    $applications[] = $row;
}

echo json_encode([
    "status" => "success",
    "applications" => $applications
]);

$stmt->close();
$conn->close();
?>