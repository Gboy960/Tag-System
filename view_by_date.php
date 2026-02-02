<?php 
session_start();
if (!isset($_SESSION['admin_id'])) header("Location: login.php");
include 'config.php';

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$whereClause = '';
$params = [];

if ($startDate && $endDate) {
    $whereClause = "WHERE a.check_in BETWEEN ? AND ?";
}

$sql = "
SELECT
    e.id AS employee_id,
    e.rfid_code,
    e.employee_name,
    e.surname,
    e.id_number,
    SUM(TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)) AS total_hours,
    ROUND(SUM(TIMESTAMPDIFF(HOUR, a.check_in, a.check_out) * e.amount), 2) AS total_amount
FROM
    rfid.attendance a
JOIN
    rfid.employees e ON a.employee_id = e.id
$whereClause
GROUP BY
    e.id, e.rfid_code, e.employee_name, e.surname, e.id_number
ORDER BY
    e.employee_name ASC
";

$stmt = $conn->prepare($sql);
if ($whereClause) {
    $stmt->bind_param("ss", $startDate, $endDate);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Totals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Employee Work Totals</h2>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="form-inline justify-content-center">
                    <label class="mr-2">Start Date:</label>
                    <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>" class="form-control mr-4">
                    <label class="mr-2">End Date:</label>
                    <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>" class="form-control mr-4">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
                <form method="GET" action="export_pdf.php" class="mt-3 text-center" target="_blank">
                    <input type="hidden" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                    <input type="hidden" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                    <button type="submit" class="btn btn-danger">Export to PDF</button>
                </form>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Employee Name</th>
                            <th>Surname</th>
                            <th>ID Number</th>
                            <th>RFID Code</th>
                            <th>Total Hours</th>
                            <th>Total Amount (ZAR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['employee_name']) ?></td>
                                <td><?= htmlspecialchars($row['surname']) ?></td>
                                <td><?= htmlspecialchars($row['id_number']) ?></td>
                                <td><?= htmlspecialchars($row['rfid_code']) ?></td>
                                <td><?= (int)$row['total_hours'] ?></td>
                                <td><?= number_format((float)$row['total_amount'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                No records found for the selected date range.
            </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
