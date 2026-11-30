<?php
require(__DIR__ . "/../Common/fpdf/fpdf.php");
include_once(__DIR__ . "/../Common/db_connection.php");

$readingID = $_GET['readingID'] ?? 0;

// Fetch bill info
$sql = "SELECT MR.ReadingID, C.AccountNumber, C.Name, C.Address, M.MeterNumber,
               MR.ReadingDate, MR.PreviousReading, MR.CurrentReading, MR.PaidAmount, MR.Status,
               T.Rate, T.FixedCharges
        FROM MeterReading MR
        INNER JOIN Meter M ON MR.MeterID = M.MeterID
        INNER JOIN Customer C ON M.AccountNumber = C.AccountNumber
        INNER JOIN Tariff T ON (MR.CurrentReading-MR.PreviousReading) BETWEEN T.UnitFrom AND T.UnitTo
        WHERE MR.ReadingID = ?";
$stmt = sqlsrv_query($conn, $sql, [$readingID]);
$bill = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$bill) die("Bill not found!");

$units = $bill['CurrentReading'] - $bill['PreviousReading'];
$totalBill = ($units * $bill['Rate']) + $bill['FixedCharges'];
$balance = $totalBill - $bill['PaidAmount'];

// Create PDF
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// --- Header ---
$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(0,0,120);
$pdf->Cell(0,10,'Sri Lanka Electricity Board',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,6,'No.123, Main Street, Colombo, Sri Lanka',0,1,'C');
$pdf->Cell(0,6,'Tel: 011-1234567 | Email: info@slelectric.lk',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,8,'ELECTRICITY BILL',0,1,'C');
$pdf->Ln(5);

// --- Customer Info Box ---
$pdf->SetFillColor(230,230,250);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(0.3);
$pdf->Rect(10, 45, 190, 35, 'DF'); // Draw rectangle

$pdf->SetXY(12,47);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Account Number: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,$bill['AccountNumber'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Customer Name: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,$bill['Name'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Address: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$bill['Address']);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Meter Number: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,$bill['MeterNumber'],0,1);
$pdf->Ln(5);

// --- Reading Table ---
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200,200,255);
$pdf->Cell(35,8,'Reading Date',1,0,'C',true);
$pdf->Cell(30,8,'Prev Read',1,0,'C',true);
$pdf->Cell(30,8,'Curr Read',1,0,'C',true);
$pdf->Cell(25,8,'Units',1,0,'C',true);
$pdf->Cell(35,8,'Rate (LKR)',1,0,'C',true);
$pdf->Cell(35,8,'Fixed Charges',1,1,'C',true);

$pdf->SetFont('Arial','',12);
$pdf->Cell(35,8,$bill['ReadingDate']->format('Y-m-d'),1,0,'C');
$pdf->Cell(30,8,$bill['PreviousReading'],1,0,'C');
$pdf->Cell(30,8,$bill['CurrentReading'],1,0,'C');
$pdf->Cell(25,8,$units,1,0,'C');
$pdf->Cell(35,8,number_format($bill['Rate'],2),1,0,'C');
$pdf->Cell(35,8,number_format($bill['FixedCharges'],2),1,1,'C');
$pdf->Ln(5);

// --- Totals ---
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Total Amount: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'LKR '.number_format($totalBill,2),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Paid Amount: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'LKR '.number_format($bill['PaidAmount'],2),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,8,'Balance: ',0,0);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(255,0,0);
$pdf->Cell(0,8,'LKR '.number_format($balance,2),0,1);
$pdf->SetTextColor(0,0,0);
$pdf->Ln(10);

// --- Footer ---
$pdf->SetFont('Arial','I',10);
$pdf->MultiCell(0,5,"Note: This is a computer-generated bill. Please pay before due date to avoid disconnection.\nFor queries, contact SLEB support at 011-1234567.");
$pdf->Ln(10);

// --- Back to Dashboard Link (same page) ---
$pdf->SetFont('Arial','U',12);
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'← Back to Dashboard',0,1,'C', false, 'http://localhost/ElectricitySystem2/Backend/Customer/customer_dashboard.php');

// Output PDF
$pdf->Output('I','Electricity_Bill_'.$bill['AccountNumber'].'.pdf');
?>
