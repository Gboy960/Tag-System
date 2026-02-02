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
    e.employee_name,
    e.surname,
    e.rfid_code,
    e.id_number,
    DATE_FORMAT(a.check_in, '%W, %M %e, %Y') AS work_date,
    DATE_FORMAT(a.check_out, '%W, %M %e, %Y') AS work_date_out,
    TIME(a.check_in) AS in_time,
    TIME(a.check_out) AS out_time,
    
    -- Total hours worked
    TIMESTAMPDIFF(HOUR, a.check_in, a.check_out) AS gtotal_hours,

    -- Sunday hours
    CASE 
        WHEN DATE(a.check_in) = DATE(a.check_out) AND DAYOFWEEK(a.check_in) = 1 THEN
            TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)
        WHEN DATE(a.check_in) <> DATE(a.check_out) THEN
            CASE 
                WHEN DAYOFWEEK(a.check_out) = 1 THEN 
                    TIMESTAMPDIFF(HOUR, CONCAT(DATE(a.check_out), ' 00:00:00'), a.check_out)
                ELSE 0
            END
        ELSE 0
    END AS sunday_hours,

    -- Weekday hours (total - sunday_hours)
    CASE 
        WHEN DATE(a.check_in) = DATE(a.check_out) AND DAYOFWEEK(a.check_in) <> 1 THEN
            TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)
        WHEN DATE(a.check_in) <> DATE(a.check_out) THEN
            CASE 
                WHEN DAYOFWEEK(a.check_in) <> 1 THEN
                    TIMESTAMPDIFF(HOUR, a.check_in, CONCAT(DATE(a.check_in), ' 23:59:59'))
                ELSE 0
            END
        ELSE 0
    END AS weekday_hours,

    -- Total calculated amount based on Sunday rate (1.5x)
    (
        -- Sunday part
        (
            CASE 
                WHEN DATE(a.check_in) = DATE(a.check_out) AND DAYOFWEEK(a.check_in) = 1 THEN
                    TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)
                WHEN DATE(a.check_in) <> DATE(a.check_out) AND DAYOFWEEK(a.check_out) = 1 THEN
                    TIMESTAMPDIFF(HOUR, CONCAT(DATE(a.check_out), ' 00:00:00'), a.check_out)
                ELSE 0
            END
        ) * e.amount * 1.5
        +
        -- Weekday part
        (
            CASE 
                WHEN DATE(a.check_in) = DATE(a.check_out) AND DAYOFWEEK(a.check_in) <> 1 THEN
                    TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)
                WHEN DATE(a.check_in) <> DATE(a.check_out) AND DAYOFWEEK(a.check_in) <> 1 THEN
                    TIMESTAMPDIFF(HOUR, a.check_in, CONCAT(DATE(a.check_in), ' 23:59:59'))
                ELSE 0
            END
        ) * e.amount
    ) AS amount

FROM rfid.attendance a
JOIN rfid.employees e ON e.id = a.employee_id
$whereClause
ORDER BY e.employee_name, work_date, work_date_out, a.check_in;
";

$stmt = $conn->prepare($sql);
if ($whereClause) {
    $stmt->bind_param("ss", $startDate, $endDate);
}
$stmt->execute();
$result = $stmt->get_result();

$employees = [];
while ($row = $result->fetch_assoc()) {
    $empID = $row['employee_id'];
    if (!isset($employees[$empID])) {
        $employees[$empID] = [
            'name' => $row['employee_name'],
            'surname' => $row['surname'],
            'rfid_code' => $row['rfid_code'],
            'id_number' => $row['id_number'],
            'days' => [],
            'total_hours' => 0,
            'total_amount' => 0
        ];
    }

    $employees[$empID]['days'][] = [
        'date' => $row['work_date'],
		'dateout' => $row['work_date_out'],
        'in' => $row['in_time'],
        'out' => $row['out_time'],
		'sunday' => $row['sunday_hours'],
		'weekday' => $row['weekday_hours'],
        'hours' => (int)$row['gtotal_hours'],
        'amount' => (float)$row['amount']
    ];
    $employees[$empID]['total_hours'] += (int)$row['gtotal_hours'];
    $employees[$empID]['total_amount'] += (float)$row['amount'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Daily Detailed Report</title>
</head>
<body>
<div class="container my-5">
<h2 class="text-center">Employee Daily Work Report</h2>


<div class="text-center">
<a href="index.php" class="btn btn-success">Back</a>
</div>
</div>    
    
<div class="filter">
    <form method="GET">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>"></label>
        <button type="submit">Filter</button>
    </form>
    <form method="GET" action="export_detailed_pdf.php" target="_blank">
        <input type="hidden" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
        <input type="hidden" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
        <button type="submit">Export to PDF</button>
    </form>
</div>

<?php if (count($employees) > 0): ?>
<?php
$grandSunday = 0;
$grandWeekday = 0;
$grandHours = 0;
$grandAmount = 0;
?>
    <?php foreach ($employees as $emp): ?>
        <div class="employee-section">
            <h3><?= htmlspecialchars($emp['name'] . ' ' . $emp['surname']) ?> (RFID: <?= htmlspecialchars($emp['rfid_code']) ?>)</h3>
            <p><strong>ID Number:</strong> <?= htmlspecialchars($emp['id_number']) ?></p>
            <table class="table table-bordered table-striped">
            	<thead class="thead-dark">
                <tr>
                    <th>Date In</th>
					<th>Date Out</th>
                    <th>Time-In</th>
                    <th>Time-Out</th>
					<th>Sunday Hours</th>
					<th>Weekday Hours</th>
                    <th>Total Hours</th>
                    <th>Amount (ZAR)</th>
                </tr>
            </thead>
             <tbody>
                <?php foreach ($emp['days'] as $day): ?>
                    <tr>
                        <td><?= htmlspecialchars($day['date']) ?></td>
						<td><?= htmlspecialchars($day['dateout']) ?></td>
                        <td><?= htmlspecialchars($day['in']) ?></td>
                        <td><?= htmlspecialchars($day['out']) ?></td>
						<td><?= htmlspecialchars($day['sunday']) ?></td>
						<td><?= htmlspecialchars($day['weekday']) ?></td>
                        <td><?= $day['hours'] ?></td>
                        <td><?= number_format($day['amount'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
				<?php
foreach ($emp['days'] as $day) {
    $grandSunday += (int)$day['sunday'];
    $grandWeekday += (int)$day['weekday'];
    $grandHours += (int)$day['hours'];
    $grandAmount += (float)$day['amount'];
}
?>


                <tr>
    <th colspan="4" class="text-right">Subtotals:</th>
    <th><?= $sundayTotal ?></th>
    <th><?= $weekdayTotal ?></th>
    <th><?= $emp['total_hours'] ?></th>
    <th><?= number_format($emp['total_amount'], 2) ?></th>
</tr>
            </table>
        </div>
        <div class="page-break"></div>
    <?php endforeach; ?>
	<div class="container my-5">
    <h3 class="text-center">GRAND TOTALS</h3>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Total Sunday Hours</th>
                <th>Total Weekday Hours</th>
                <th>Total Hours</th>
                <th>Total Amount (ZAR)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="table-success font-weight-bold">
                <td><?= $grandSunday ?></td>
                <td><?= $grandWeekday ?></td>
                <td><?= $grandHours ?></td>
                <td><?= number_format($grandAmount, 2) ?></td>
            </tr>
        </tbody>
    </table>
</div>
<?php else: ?>
    <p>No data found for the selected date range.</p>
<?php endif; ?>
 </tbody>
</table>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>