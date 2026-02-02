<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit;
}
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Employee Management</title>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center">RFID Attendance System</h1>
        <div class="mb-4 text-left">
            <a href="add.php" class="btn btn-primary">Add New Employee</a>
 			<a href="attendance_view.php" class="btn btn-success">View Attendance</a>
			<a href="view_by_date.php" class="btn btn-success">View By Date</a>
			<a href="employee_daily_report.php" class="btn btn-success">Daily Report</a>
			<a href="export_detail.html" class="btn btn-success">Export Detail Report</a>
			 <a href="sendrfid.html" class="btn btn-success">Add Test RFID</a>
				<a href="generate_report.php" class="btn btn-success">Pdf Report</a>
				<a href="manage_users.php" class="btn btn-success">Manage Admin Users</a>
				<a href="logout.php" class="btn btn-success">Logout</a>
        </div>

       <form method="POST">
    <select name="search_by">
        <option value="employee_name">Search by Name</option>
        <option value="id_number">Search by ID Number</option>
        <option value="rfid_code">Search by RFID Number</option>
    </select>
    <input type="text" name="search" placeholder="Enter search term">
    <input type="submit" value="Search">
</form>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Surname</th>
                    <th>ID Number</th>
                    <th>Hometown</th>
                    <th>Contact Number</th>
                    <th>Physical Address</th>
                    <th>Postal Code</th>
                    <th>Date Added</th>
					<th>RFID Code</th>
					<th>Hourly Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $search_by = isset($_POST['search_by']) ? $_POST['search_by'] : 'employee_name';
			$search = isset($_POST['search']) ? $_POST['search'] : '';

			$allowed_columns = ['employee_name', 'id_number', 'rfid_code'];
			if (!in_array($search_by, $allowed_columns)) {
   			 $search_by = 'employee_name'; // fallback for security
}

$sql = "SELECT * FROM employees WHERE $search_by LIKE ?";
$stmt = $conn->prepare($sql);
$search_term = "%$search%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['id']."</td>
                            <td>".$row['employee_name']."</td>
                            <td>".$row['surname']."</td>
                            <td>".$row['id_number']."</td>
                            <td>".$row['hometown']."</td>
                            <td>".$row['contact_number']."</td>
                            <td>".$row['physical_address']."</td>
                            <td>".$row['postal_code']."</td>
                            <td>".$row['date_added']."</td>
                            <td>".$row['rfid_code']."</td>
                            <td>".$row['amount']."</td>
                            <td>
                                <a href='edit.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>