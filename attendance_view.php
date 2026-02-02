<?php 
include 'config.php'; // Include your database connection details

session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit;
}
include 'config.php';

// Fetch records
$sql = "SELECT * FROM attendance_view";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

</head>
<body>
    <div class="container my-5">
        <h2>Attendance Records</h2>
	   <a href="index.php" class="btn btn-primary">Home</a>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Employee Name</th>
                    <th>Surname</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Total Hours</th>
                    <th>RFID Code</th>
                    <th>Total Pay</th>
					<th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['attendance_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['employee_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['surname']); ?></td>
                            <td><?php echo htmlspecialchars($row['check_in']); ?></td>
                            <td><?php echo htmlspecialchars($row['check_out']); ?></td>
                            <td><?php echo htmlspecialchars($row['total_hours']); ?></td>
                            <td><?php echo htmlspecialchars($row['rfid_code']); ?></td>
                            <td><?php echo htmlspecialchars($row['total_amount']); ?></td>
							<td>
                                <a href="editview.php?attendance_id=<?php echo $row['attendance_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete.php?id=<?php echo $row['attendance_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No records found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
    </div>
</body>
</html>

<?php 
$conn->close(); 
?>