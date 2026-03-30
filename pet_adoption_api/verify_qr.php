<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db_connect.php";

$qr_code = $_GET['qr_code'] ?? '';

if ($qr_code === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Missing qr_code"
    ]);
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        aa.id,
        aa.user_id,
        aa.pet_id,
        aa.applicant_name,
        aa.message,
        aa.status,
        aa.qr_code,
        aa.created_at,
        p.name AS pet_name,
        p.breed,
        p.age,
        p.gender
    FROM adoption_applications aa
    JOIN pets p ON aa.pet_id = p.id
    WHERE aa.qr_code = ?
    LIMIT 1
");

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $qr_code);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "application" => $row
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "QR code not found"
    ]);
}

$stmt->close();
$conn->close();
?>