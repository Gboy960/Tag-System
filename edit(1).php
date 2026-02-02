<?php 
include 'config.php'; // Include your database connection details

// Fetch existing record if ID is provided
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
} else {
    header("Location: attendance_view.php"); // Redirect if no ID
    exit;
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_name = $_POST['employee_name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $total_hours = $_POST['total_hours'] ?? '';
    $rfid_code = $_POST['rfid_code'] ?? '';

    // Update the record
    $sql = "UPDATE attendance SET employee_name=?, surname=?, check_in=?, check_out=?, total_hours=?, rfid_code=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssssssi", $employee_name, $surname, $check_in, $check_out, $total_hours, $rfid_code, $id);
    
    // Execute the statement
    if ($stmt->execute()) {
        header("Location: attendance_view.php"); // Redirect on successful update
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
                <label for="check_in">Check In:</label>
                <input type="datetime-local" class="form-control" id="check_in" name="check_in" value="<?php echo htmlspecialchars($record['check_in']); ?>" required>
            </div>
            <div class="form-group">
                <label for="check_out">Check Out:</label>
                <input type="datetime-local" class="form-control" id="check_out" name="check_out" value="<?php echo htmlspecialchars($record['check_out']); ?>" required>
            </div>
            <div class="form-group">
                <label for="total_hours">Total Hours:</label>
                <input type="text" class="form-control" id="total_hours" name="total_hours" value="<?php echo htmlspecialchars($record['total_hours']); ?>" required>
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