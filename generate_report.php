<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('/home/jaco/Downloads/fpdf/fpdf.php');
// Database credentials
include 'config.php';

// Display date range form if not submitted yet
if (!isset($_POST['start_date']) || !isset($_POST['end_date'])) {
?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Generate Attendance Report</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 40px;
                background-color: #f9f9f9;
            }
            form {
                background-color: #fff;
                padding: 20px;
                border: 1px solid #ccc;
                max-width: 400px;
                margin: auto;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            input[type="date"], input[type="submit"] {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                box-sizing: border-box;
            }
            h2 {
                text-align: center;
            }
        </style>
    </head>
    <body>
        <form method="POST">
            <h2>Attendance Report</h2>
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" required>
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" required>
            <input type="submit" value="Generate PDF">
				<a href="index.php" style="display: inline-block; text-align: center; width: 95%; padding: 10px; margin-top: 10px; background-color: #ddd; text-decoration: none; border-radius: 4px;">Home</a>
        </form>
    </body>
    </html>
<?php
    exit;
}

// Get form inputs
$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];

// Validate dates
if (!$startDate || !$endDate || $startDate > $endDate) {
    die("Invalid date range.");
}
// Query data from view
$sql = "SELECT employee_name, surname, 
        DATE_FORMAT(check_in, '%Y-%m-%d %H:%i') as check_in, 
        DATE_FORMAT(check_out, '%Y-%m-%d %H:%i') as check_out, 
        total_hours 
        FROM attendance_view 
        WHERE check_in BETWEEN ? AND ?
        ORDER BY check_in DESC";

$stmt = $conn->prepare($sql);
$startDateTime = $startDate . " 00:00:00";
$endDateTime = $endDate . " 23:59:59";
$stmt->bind_param("ss", $startDateTime, $endDateTime);
$stmt->execute();
$result = $stmt->get_result();

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Employee Attendance Report', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, "From $startDate to $endDate", 0, 1, 'C');
$pdf->Ln(5);
$pdf->Line(10,10,180,10);
$pdf->Line(35,20,180,20);
$pdf->Line(10,30,180,30);
$pdf->Line(10,290,180,290);
// Image
$pdf->Image('GoshawLogo.PNG', 11, 11, -300);


//Vertical Line
  $pdf->Line(10,10,10,290);
  $pdf->Line(35,10,35,30);
  $pdf->Line(180,10,180,290);

// Table header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(40, 10, 'Employee Name', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Surname', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Check-In', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Check-Out', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Hours', 1, 1, 'C', true);

// Table rows
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 8, $row['employee_name'], 1);
        $pdf->Cell(40, 8, $row['surname'], 1);
        $pdf->Cell(35, 8, $row['check_in'], 1);
        $pdf->Cell(35, 8, $row['check_out'], 1);
        $pdf->Cell(20, 8, $row['total_hours'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(170, 8, 'No records found for this date range.', 1, 1, 'C');
}

$pdf->Output('I', 'Attendance_Report_' . $startDate . '_to_' . $endDate . '.pdf');
?>