<?php
require 'database.php';
require 'fpdf/fpdf.php';

// Create a new PDF document in landscape orientation
$pdf = new FPDF('L');
$pdf->AddPage();

// Set font for the table header
$pdf->SetFont('Arial', 'B', 9); // Decreased font size

// Add a cell with the report title
$pdf->Cell(0, 7, 'MONTHLY SALES REPORT', 0, 1, 'C');
$pdf->Ln(3);

// Define table columns with adjusted widths for landscape mode
$pdf->Cell(7, 7, '#', 1); // Decreased cell width
$pdf->Cell(10, 7, 'Order', 1); // Decreased cell width
$pdf->Cell(20, 7, 'Last Name', 1); // Decreased cell width
$pdf->Cell(20, 7, 'First Name', 1); // Decreased cell width
$pdf->Cell(30, 7, 'Transaction Date', 1); // Decreased cell width
$pdf->Cell(18, 7, 'Quantity', 1); // Decreased cell width
$pdf->Cell(14, 7, 'Price', 1); // Decreased cell width
$pdf->Cell(35, 7, 'Contact Number', 1); // Decreased cell width
$pdf->Cell(35, 7, 'Street', 1); // Decreased cell width
$pdf->Cell(18, 7, 'Barangay', 1); // Decreased cell width
$pdf->Cell(25, 7, 'Municipality', 1); // Decreased cell width
$pdf->Cell(40, 7, 'Email', 1); // Decreased cell width for email
$pdf->Ln();

// Set font for table data
$pdf->SetFont('Arial', '', 8); // Decreased font size for data

$rows = mysqli_query($conn, "SELECT * FROM ordertransaction INNER JOIN users ON ordertransaction.UserID = users.UserID");
$i = 1;

// Loop through the data and add to the PDF
foreach ($rows as $row) {
    $pdf->Cell(7, 7, $i++, 1); // Decreased cell width
    $pdf->Cell(10, 7, $row['Order_ID'], 1); // Decreased cell width
    $pdf->Cell(20, 7, $row['lname'], 1); // Decreased cell width
    $pdf->Cell(20, 7, $row['fname'], 1); // Decreased cell width
    $pdf->Cell(30, 7, $row['TransactionDate'], 1); // Decreased cell width
    $pdf->Cell(18, 7, $row['Quantity'], 1); // Decreased cell width
    $pdf->Cell(14, 7, $row['TotalPrice'], 1); // Decreased cell width
    $pdf->Cell(35, 7, $row['ContNo'], 1); // Decreased cell width
    $pdf->Cell(35, 7, $row['Street'], 1); // Decreased cell width
    $pdf->Cell(18, 7, $row['barangay'], 1); // Decreased cell width
    $pdf->Cell(25, 7, $row['municipality'], 1); // Decreased cell width
    $pdf->Cell(40, 7, $row['email'], 1); // Decreased cell width for email
    $pdf->Ln();
}

// Output the PDF (force download)
$pdf->Output('MonthlySalesReport.pdf', 'I');
?>
