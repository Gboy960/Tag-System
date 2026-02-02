<?php 
session_start();
if (!isset($_SESSION['admin_id'])) header("Location: login.php");
include 'config.php';
// require('/home/gosharhk/public_html/webrfid/fpdf/fpdf.php');
require('/home/jaco/Downloads/fpdf/fpdf.php');
// Get date range from request
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$whereClause = '';
$params = [];

if ($startDate && $endDate) {
    $whereClause = "WHERE a.check_in BETWEEN ? AND ?";
}

// Query
$sql = "
SELECT
    e.employee_name,
    e.surname,
    e.id_number,
    e.rfid_code,
    SUM(TIMESTAMPDIFF(HOUR, a.check_in, a.check_out)) AS total_hours,
    ROUND(SUM(TIMESTAMPDIFF(HOUR, a.check_in, a.check_out) * e.amount), 2) AS total_amount
FROM rfid.attendance a
JOIN rfid.employees e ON a.employee_id = e.id
$whereClause
GROUP BY e.id, e.employee_name, e.surname, e.id_number, e.rfid_code
ORDER BY e.employee_name ASC
";

$stmt = $conn->prepare($sql);
if ($whereClause) {
    $stmt->bind_param("ss", $startDate, $endDate);
}
$stmt->execute();
$result = $stmt->get_result();

// Create PDF
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Employee Work Totals Report', 0, 1, 'C');
        $this->Ln(4);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().' / {nb}',0,0,'C');
    }

    function FancyTableHeader() {
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200,220,255);
        $this->Cell(40, 10, 'Name', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Surname', 1, 0, 'C', true);
        $this->Cell(35, 10, 'ID Number', 1, 0, 'C', true);
        $this->Cell(30, 10, 'RFID Code', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Hours', 1, 0, 'C', true);
        $this->Cell(25, 10, 'Amount (ZAR)', 1, 1, 'C', true);
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// Image
$pdf->Image('GoshawLogo.PNG', 11, 11, -300);

// Add date range
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, 'Date Range: ' . $startDate . ' to ' . $endDate, 0, 1, 'L');
$pdf->Ln(4);

// Table headers
$pdf->FancyTableHeader();

// Output rows
$pdf->SetFont('Arial', '', 9);
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(40, 8, $row['employee_name'], 1);
    $pdf->Cell(40, 8, $row['surname'], 1);
    $pdf->Cell(35, 8, $row['id_number'], 1);
    $pdf->Cell(30, 8, $row['rfid_code'], 1);
    $pdf->Cell(20, 8, $row['total_hours'], 1, 0, 'C');
    $pdf->Cell(25, 8, number_format($row['total_amount'], 2), 1, 1, 'R');
}

$pdf->Output('I', 'Employee_Report_' . $startDate . '_to_' . $endDate . '.pdf');
$stmt->close();
$conn->close();
?>