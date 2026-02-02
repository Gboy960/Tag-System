<?php 
include 'config.php'; // Include your database connection details

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirect to attendance view after deletion
header("Location: attendance_view.php");
exit;

$stmt->close();
$conn->close(); 
?>