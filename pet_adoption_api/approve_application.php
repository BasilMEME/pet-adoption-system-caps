<?php
require_once "db_connect.php";

$id = $_GET['id'] ?? '';

if ($id === '') {
    die("Missing application id");
}

$qr_code = "ANIPET-" . strtoupper(uniqid());

$stmt = $conn->prepare("
    UPDATE adoption_applications
    SET status = 'approved', qr_code = ?
    WHERE id = ?
");

$stmt->bind_param("si", $qr_code, $id);
$stmt->execute();
$stmt->close();

$conn->close();

header("Location: admin_applications.php");
exit;
?>