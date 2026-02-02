<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit;
}
include 'config.php';


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from form
    $employee_name = $_POST['employee_name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $id_number = $_POST['id_number'] ?? '';
    $hometown = $_POST['hometown'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $physical_address = $_POST['physical_address'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';
    $rfid_code = $_POST['rfid_code'] ?? '';
	$amount = $_POST['amount'] ?? '';
	
    // Prepare SQL for inserting a new record into employees table
    $sql = "INSERT INTO employees (employee_name, surname, id_number, hometown, contact_number, physical_address, postal_code, rfid_code, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssssssss", $employee_name, $surname, $id_number, $hometown, $contact_number, $physical_address, $postal_code, $rfid_code, $amount);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: index.php"); // Redirect after successful addition
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5">
        <h2>Add Employee Record</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="employee_name">Employee Name:</label>
                <input type="text" class="form-control" id="employee_name" name="employee_name" required>
            </div>
            <div class="form-group">
                <label for="surname">Surname:</label>
                <input type="text" class="form-control" id="surname" name="surname" required>
            </div>
            <div class="form-group">
                <label for="id_number">ID Number:</label>
                <input type="text" class="form-control" id="id_number" name="id_number" required>
            </div>
            <div class="form-group">
                <label for="hometown">Hometown:</label>
                <input type="text" class="form-control" id="hometown" name="hometown" required>
            </div>
            <div class="form-group">
                <label for="contact_number">Contact Number:</label>
                <input type="text" class="form-control" id="contact_number" name="contact_number" required>
            </div>
            <div class="form-group">
                <label for="physical_address">Physical Address:</label>
                <input type="text" class="form-control" id="physical_address" name="physical_address" required>
            </div>
            <div class="form-group">
                <label for="postal_code">Postal Code:</label>
                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
            </div>
            <div class="form-group">
                <label for="rfid_code">RFID Code:</label>
                <input type="text" class="form-control" id="rfid_code" name="rfid_code" required>
            </div>
			<div class="form-group">
                <label for="amount">Amount per Hour:</label>
                <input type="text" class="form-control" id="amount" name="amount" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Record</button>
            <a href="index.php" class="btn btn-secondary">Home</a>
        </form>
    </div>
</body>
</html>

<?php 
$stmt->close();
$conn->close(); 
?>