<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit;
}
include 'config.php';


// Initialize variables
$employee_id = null;
$rfid_code = isset($_POST['rfid_code']) ? trim($_POST['rfid_code']) : '';

// Function to get employee ID based on RFID code
function getEmployeeIdByRfid($rfid_code, $conn) {
    // Replace this query with your actual structure to link RFID codes to employees.
    // Assuming you have a 'rfid_code' field in your 'employees' table
    $sql = "SELECT id FROM employees WHERE rfid_code = '$rfid_code'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }
    
    return null;
}

// Check for RFID code submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($rfid_code)) {
    $employee_id = getEmployeeIdByRfid($rfid_code, $conn);

    if ($employee_id) {
        // Check if the employee has already checked in
        $sql = "SELECT * FROM attendance WHERE employee_id = $employee_id AND check_out IS NULL LIMIT 1";
        $result = $conn->query($sql);

        // If there's no ongoing attendance record, it's a check-in
        if ($result->num_rows === 0) {
            $sql = "INSERT INTO attendance (employee_id, check_in) VALUES ($employee_id, NOW())";
            if ($conn->query($sql) === TRUE) {
                echo "Check-in recorded for employee ID: $employee_id at " . date("Y-m-d H:i:s");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            // Otherwise, it's a check-out
            $attendance_entry = $result->fetch_assoc();
            $attendance_id = $attendance_entry['id'];
            $sql = "UPDATE attendance SET check_out = NOW() WHERE id = $attendance_id";
            if ($conn->query($sql) === TRUE) {
                echo "Check-out recorded for employee ID: $employee_id at " . date("Y-m-d H:i:s");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } else {
        echo "Invalid RFID code. No employee found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Attendance System</title>
</head>
<body>
    <div class="container my-5">
        <h1>RFID Attendance System</h1>
        <form action="attendance.php" method="POST">
            <div class="form-group">
                <label for="rfid_code">Enter RFID Code:</label>
                <input type="text" class="form-control" name="rfid_code" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="index.php" class="btn btn-secondary">Home</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>