<?php
require_once "db_connect.php";

$id = $_GET['id'] ?? '';

if ($id === '') {
    die("Missing application id");
}

$stmt = $conn->prepare("UPDATE adoption_applications SET status = 'rejected' WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

$conn->close();

header("Location: admin_applications.php");
exit;
?>