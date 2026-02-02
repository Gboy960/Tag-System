<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require('/home/jaco/Downloads/fpdf/fpdf.php');
// Database credentials
include 'config.php';
// Handle date range filter
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
$generate_pdf = isset($_POST['generate_pdf']);

// Create base SQL query
$sql = "SELECT rfid_code, employee_name, surname, id_number, SUM(TIMESTAMPDIFF(HOUR, check_in, check_out)) AS total_hours
        FROM attendance_view
        WHERE 1=1";

$params = [];
if (!empty($start_date)) {
    $sql .= " AND DATE(check_in) >= ?";
    $params[] = $start_date;
}
if (!empty($end_date)) {
    $sql .= " AND DATE(check_out) <= ?";
    $params[] = $end_date;
}
$sql .= " GROUP BY rfid_code, employee_name, surname, id_number ORDER BY rfid_code";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL prepare failed: (" . $conn->errno . ") " . $conn->error);
}

if (!empty($params)) {
    $types = str_repeat('s', count($params));
    if (!$stmt->bind_param($types, ...$params)) {
        die("Parameter binding failed: (" . $stmt->errno . ") " . $stmt->error);
    }
}

if (!$stmt->execute()) {
    die("Execution failed: (" . $stmt->errno . ") " . $stmt->error);
}

$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

if ($generate_pdf) {
    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',14);
            $this->Cell(0,10,'Monthly Attendance Summary Report',0,1,'C');
            $this->Ln(5);
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,10,"Date Range: $start_date to $end_date",0,1);
    $pdf->Ln(5);

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(35,10,'RFID Code',1);
    $pdf->Cell(40,10,'Name',1);
    $pdf->Cell(40,10,'Surname',1);
    $pdf->Cell(35,10,'ID Number',1);
    $pdf->Cell(30,10,'Total Hours',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);
    foreach ($data as $row) {
        $pdf->Cell(35,10,$row['rfid_code'],1);
        $pdf->Cell(40,10,$row['employee_name'],1);
        $pdf->Cell(40,10,$row['surname'],1);
        $pdf->Cell(35,10,$row['id_number'],1);
        $pdf->Cell(30,10,$row['total_hours'],1);
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monthly Summary Report</title>
</head>
<body>
<h2>Attendance Monthly Summary</h2>
<form method="POST">
    <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
    <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
    <input type="submit" name="filter" value="View Report">
    <input type="submit" name="generate_pdf" value="Export to PDF">
</form>

<?php if (!empty($data)): ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>RFID Code</th>
            <th>Name</th>
            <th>Surname</th>
            <th>ID Number</th>
            <th>Total Hours</th>
        </tr>
        <?php foreach ($data as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['rfid_code']) ?></td>
            <td><?= htmlspecialchars($row['employee_name']) ?></td>
            <td><?= htmlspecialchars($row['surname']) ?></td>
            <td><?= htmlspecialchars($row['id_number']) ?></td>
            <td><?= htmlspecialchars($row['total_hours']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No data found for the selected date range.</p>
<?php endif; ?>

<p><a href="index.php">Home</a></p>
</body>
</html>