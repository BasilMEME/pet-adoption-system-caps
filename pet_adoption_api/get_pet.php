<?php
require_once __DIR__ . "/db_connect.php";

header("Content-Type: application/json");

$pet_id = $_GET['pet_id'] ?? '';

if ($pet_id == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Missing pet_id"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "pet" => $row
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Pet not found"
    ]);
}

$conn->close();
?>