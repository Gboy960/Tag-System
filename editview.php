<?php 
include 'config.php'; // Include your database connection details

$error_message = ''; // Variable to hold error messages

// Fetch existing record if attendance_id is provided
$attendance_id = $_GET['attendance_id'] ?? null;

if ($attendance_id) {
    $stmt = $conn->prepare("SELECT * FROM attendance_view WHERE attendance_id = ?");
    if (!$stmt) {
        $error_message = "Database error: " . $conn->error;
    } else {
        $stmt->bind_param("i", $attendance_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if record exists
        if ($result->num_rows > 0) {
            $record = $result->fetch_assoc();
        } else {
            $error_message = "Record not found!";
        }
    }
} else {
    // header("Location: attendance_view.php"); // Redirect if no ID is provided
    echo $error_message;
	exit;
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $employee_name = $_POST['employee_name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $total_hours = $_POST['total_hours'] ?? '';
    $rfid_code = $_POST['rfid_code'] ?? '';

    // Validate required fields
    if (empty($employee_name) || empty($surname) || empty($check_in) ||
        empty($check_out) || empty($total_hours) || empty($rfid_code)) {
        $error_message = "All fields are required.";
    } else {
        // Update the record
        $sql = "UPDATE attendance_view SET employee_name=?, surname=?, check_in=?, check_out=?, total_hours=?, rfid_code=? WHERE attendance_id=?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $error_message = "Prepare failed: " . $conn->error;
        } else {
            // Bind parameters
            $stmt->bind_param("ssssssi", $employee_name, $surname, $check_in, $check_out, $total_hours, $rfid_code, $attendance_id);
            
            // Execute the statement
            if (!$stmt->execute()) {
                $error_message = "Execution failed: " . $stmt->error;
            } else {
                header("Location: attendance_view.php"); // Redirect on successful update
                exit;
            }
        }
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
        <?php if ($error_message): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="employee_name">Employee Name:</label>
                <input type="text" class="form-control" id="employee_name" name="employee_name" value="<?php echo htmlspecialchars($record['employee_name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="surname">Surname:</label>
                <input type="text" class="form-control" id="surname" name="surname" value="<?php echo htmlspecialchars($record['surname'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="check_in">Check In:</label>
                <input type="datetime-local" class="form-control" id="check_in" name="check_in" value="<?php echo date('Y-m-d\TH:i', strtotime($record['check_in'] ?? '')); ?>" required>
            </div>
            <div class="form-group">
                <label for="check_out">Check Out:</label>
                <input type="datetime-local" class="form-control" id="check_out" name="check_out" value="<?php echo date('Y-m-d\TH:i', strtotime($record['check_out'] ?? '')); ?>" required>
            </div>
            <div class="form-group">
                <label for="total_hours">Total Hours:</label>
                <input type="text" class="form-control" id="total_hours" name="total_hours" value="<?php echo htmlspecialchars($record['total_hours'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="rfid_code">RFID Code:</label>
                <input type="text" class="form-control" id="rfid_code" name="rfid_code" value="<?php echo htmlspecialchars($record['rfid_code'] ?? ''); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Record</button>
            <a href="attendance_view.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>

<?php 
$stmt->close();
$conn->close(); 
?>