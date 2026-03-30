<?php
require_once "db_connect.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $application_id = $_POST["application_id"] ?? "";
    $status = trim($_POST["status"] ?? "");

    if ($application_id === "" || $status === "") {
        echo json_encode([
            "status" => "error",
            "message" => "application_id and status are required"
        ]);
        exit;
    }

    if ($status !== "approved" && $status !== "rejected") {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid status value"
        ]);
        exit;
    }

    // update application status
    $stmt = $conn->prepare("UPDATE adoption_applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $application_id);

    if ($stmt->execute()) {

        // if approved, mark pet as adopted
        if ($status === "approved") {
            $petStmt = $conn->prepare("
                UPDATE pets 
                SET status = 'adopted' 
                WHERE id = (
                    SELECT pet_id FROM adoption_applications WHERE id = ?
                )
            ");
            $petStmt->bind_param("i", $application_id);
            $petStmt->execute();
            $petStmt->close();
        }

        echo json_encode([
            "status" => "success",
            "message" => "Application status updated"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to update status"
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
}

$conn->close();
?>