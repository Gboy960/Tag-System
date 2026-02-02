<?php
require('/home/jaco/Downloads/fpdf/fpdf.php');
// Database credentials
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
    sub.employee_id,
    sub.employee_name,
    sub.surname,
    sub.rfid_code,
    sub.id_number,

    MIN(TIME(sub.work_hour)) AS in_time,
    MAX(TIME(DATE_ADD(sub.work_hour, INTERVAL 1 HOUR))) AS out_time,

    DATE(MIN(sub.work_hour)) AS shift_start_date,
    DATE(MAX(sub.work_hour)) AS shift_end_date,

    COUNT(*) AS total_hours,

    SUM(CASE 
        WHEN ph.holiday_date IS NOT NULL THEN 1 
        ELSE 0 
    END) AS holiday_hours,

    SUM(CASE 
        WHEN ph.holiday_date IS NULL AND DAYOFWEEK(sub.work_hour) = 1 THEN 1 
        ELSE 0 
    END) AS sunday_hours,

    SUM(CASE 
        WHEN ph.holiday_date IS NULL AND DAYOFWEEK(sub.work_hour) NOT IN (1) THEN 1 
        ELSE 0 
    END) AS weekday_hours,

    SUM(CASE 
        WHEN ph.holiday_date IS NOT NULL THEN sub.amount * 2
        WHEN ph.holiday_date IS NULL AND DAYOFWEEK(sub.work_hour) = 1 THEN sub.amount * 1.5
        ELSE sub.amount
    END) AS amount

FROM (
    SELECT 
        a.employee_id,
        e.employee_name,
        e.surname,
        e.rfid_code,
        e.id_number,
        e.amount,
        DATE_ADD(a.check_in, INTERVAL n.n HOUR) AS work_hour
    FROM rfid.attendance a
    JOIN rfid.employees e ON e.id = a.employee_id
    JOIN numbers n ON DATE_ADD(a.check_in, INTERVAL n.n HOUR) < a.check_out
    $whereClause
) AS sub

LEFT JOIN public_holidays ph ON ph.holiday_date = DATE(sub.work_hour)

GROUP BY 
    sub.employee_id,
    sub.employee_name,
    sub.surname,
    sub.rfid_code,
    sub.id_number
ORDER BY 
    sub.employee_name,
    shift_start_date;

";

$stmt = $conn->prepare($sql);
if ($whereClause) {
    $stmt->bind_param("ss", $startDate, $endDate);
}
$stmt->execute();
$result = $stmt->get_result();

class PDF extends FPDF {
    public $dateRange = '';

    function Header() {
        $this->SetFont('Arial','B',12);
        $this->Cell(0,8,'Employee Timesheet Report',0,1,'C');
        if ($this->dateRange) {
            $this->SetFont('Arial','I',10);
            $this->Cell(0,8,"Date Range: {$this->dateRange}", 0, 1, 'C');
        }
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
       // $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();
if ($startDate && $endDate) {
    $pdf->dateRange = "$startDate to $endDate";
}
$pdf->AddPage('L');
$pdf->SetFont('Arial','',10);

// Image
$pdf->Image('GoshawLogo.PNG', 11, 11, -300);

$currentEmp = null;
$sundayTotal = 0;
$holidayTotal = 0;
$weekdayTotal = 0;
$totalHours = 0;
// $totalAmount = 0;

while ($row = $result->fetch_assoc()) {
    if ($currentEmp !== $row['employee_id']) {
        if ($currentEmp !== null) {
            // Subtotals for previous employee
            $pdf->SetFont('Arial','B',10);
            $pdf->Cell(140, 8, 'Subtotals', 1);
            $pdf->Cell(20, 8, $sundayTotal, 1, 0, 'C');
        	$pdf->Cell(20, 8, $holidayTotal, 1, 0, 'C');
            $pdf->Cell(20, 8, $weekdayTotal, 1, 0, 'C');
            $pdf->Cell(20, 8, $totalHours, 1, 0, 'C');
       //     $pdf->Cell(25, 8, number_format($totalAmount, 2), 1, 0, 'R');
            $pdf->Ln();
            $pdf->AddPage('L');
        }

        // Reset totals
        $sundayTotal = 0;
    	$holidayTotal = 0;
        $weekdayTotal = 0;
        $totalHours = 0;
   //     $totalAmount = 0;
        $currentEmp = $row['employee_id'];
    
   		// Image
		$pdf->Image('GoshawLogo.PNG', 11, 11, -300);

        // Employee Header
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(0,15,"{$row['employee_name']} {$row['surname']} - RFID: {$row['rfid_code']}",0,1);
        $pdf->Cell(0,7,"ID Number: {$row['id_number']}",0,1);
        $pdf->SetFont('Arial','B',9);
        $pdf->Cell(45,8,'Date In',1);
        $pdf->Cell(45,8,'Date Out',1);
        $pdf->Cell(25,8,'Time In',1);
        $pdf->Cell(25,8,'Time Out',1);
        $pdf->Cell(20,8,'Sunday',1);
    	$pdf->Cell(20,8,'Holiday',1);
        $pdf->Cell(20,8,'Weekday',1);
        $pdf->Cell(20,8,'Hours',1);
      //  $pdf->Cell(25,8,'Amount (ZAR)',1);
        $pdf->Cell(70,8,'Signature',1);
        $pdf->Ln();
    }

    $pdf->SetFont('Arial','',9);
	$formatted_date = date('l j F Y', strtotime($row['work_date']));
    // $pdf->Cell(30,8,$row['work_date'],1);
	$pdf->Cell(45, 8, $formatted_date, 1);
	$formatted_date_out = date('l j F Y', strtotime($row['work_date_out']));
    // $pdf->Cell(36,8,$row['work_date_out'],1);
	$pdf->Cell(45, 8, $formatted_date_out, 1);
    $pdf->Cell(25,8,$row['in_time'],1);
    $pdf->Cell(25,8,$row['out_time'],1);
    $pdf->Cell(20,8,$row['sunday_hours'],1,0,'C');
	$pdf->Cell(20,8,$row['holiday_hours'],1,0,'C');
    $pdf->Cell(20,8,$row['weekday_hours'],1,0,'C');
    $pdf->Cell(20,8,$row['total_hours'],1,0,'C');
  //  $pdf->Cell(25,8,number_format($row['amount'],2),1,0,'R');
    $pdf->Cell(70,8,'',1); // Empty for signature
    $pdf->Ln();

    // Totals per employee
    $sundayTotal += (int)$row['sunday_hours'];
	$holidayTotal += (int)$row['holiday_hours'];
    $weekdayTotal += (int)$row['weekday_hours'];
    $totalHours += (int)$row['total_hours'];
  //  $totalAmount += (float)$row['amount'];
}

// Last employee totals
if ($currentEmp !== null) {
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(140, 8, 'Subtotals', 1);
    $pdf->Cell(20, 8, $sundayTotal, 1, 0, 'C');
	$pdf->Cell(20, 8, $holidayTotal, 1, 0, 'C');
    $pdf->Cell(20, 8, $weekdayTotal, 1, 0, 'C');
    $pdf->Cell(20, 8, $totalHours, 1, 0, 'C');
 //   $pdf->Cell(25, 8, number_format($totalAmount, 2), 1, 0, 'R');
    $pdf->Ln();
}

$pdf->Output('D', 'employee_detailed_report.pdf');
?>
