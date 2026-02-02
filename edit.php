<?php 
include 'config.php'; // Include your database connection details

// Fetch existing record if ID is provided
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
} else {
    header("Location: index.php"); // Redirect if no ID
    exit;
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_name = $_POST['employee_name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $id_number = $_POST['id_number'] ?? '';
    $hometown = $_POST['hometown'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
	$physical_address = $_POST['physical_address'] ?? '';
	$postal_code = $_POST['postal_code'] ?? '';
	$amount = $_POST['amount'] ?? '';
    $rfid_code = $_POST['rfid_code'] ?? '';

    // Update the record
    $sql = "UPDATE employees SET employee_name=?, surname=?, id_number=?, hometown=?, contact_number=?, physical_address=?, postal_code=?, amount=?, rfid_code=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssssssssi", $employee_name, $surname, $id_number, $hometown, $contact_number, $physical_address, $postal_code, $amount, $rfid_code, $id);
    
    // Execute the statement
    if ($stmt->execute()) {
        header("Location: index.php"); // Redirect on successful update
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
    <title>Edit Attendance Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5">
        <h2>Edit Attendance Record</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="employee_name">Employee Name:</label>
                <input type="text" class="form-control" id="employee_name" name="employee_name" value="<?php echo htmlspecialchars($record['employee_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="surname">Surname:</label>
                <input type="text" class="form-control" id="surname" name="surname" value="<?php echo htmlspecialchars($record['surname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="id_number">ID Number:</label>
                <input type="text" class="form-control" id="id_number" name="id_number" value="<?php echo htmlspecialchars($record['id_number']); ?>" required>
            </div>
            <div class="form-group">
                <label for="hometown">Home Town:</label>
                <input type="text" class="form-control" id="hometown" name="hometown" value="<?php echo htmlspecialchars($record['hometown']); ?>" required>
            </div>
            <div class="form-group">
                <label for="contact_number">Contact Nr:</label>
                <input type="text" class="form-control" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($record['contact_number']); ?>" required>
            </div>
			
            <div class="form-group">
                <label for="physical_address">Adress:</label>
                <input type="text" class="form-control" id="physical_address" name="physical_address" value="<?php echo htmlspecialchars($record['physical_address']); ?>" required>
            </div>
			<div class="form-group">
                <label for="postal_code">Postal Code:</label>
                <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($record['postal_code']); ?>" required>
            </div>
                
                <div class="form-group">
                <label for="amount">Hourly Rate:</label>
                <input type="text" class="form-control" id="amount" name="amount" value="<?php echo htmlspecialchars($record['amount']); ?>" required>
            </div>
                
            <div class="form-group">
                <label for="rfid_code">RFID Code:</label>
                <input type="text" class="form-control" id="rfid_code" name="rfid_code" value="<?php echo htmlspecialchars($record['rfid_code']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Record</button>
            <a href="index.php" class="btn btn-secondary">Home</a>
        </form>
    </div>
</body>
</html>

<?php 
$stmt->close();
$conn->close(); 
?>