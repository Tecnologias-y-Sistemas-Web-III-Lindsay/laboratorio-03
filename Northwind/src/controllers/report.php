<?php
// Incluir conexión a la base de datos
require_once '../../config/db.php';
require('../../fpdf/fpdf.php');

// Obtener parámetros de la URL
$customerId = $_GET['customer_id'];
$startDate = $_GET['start_date'];
$endDate = $_GET['end_date'];

// Consulta SQL
$sql = "SELECT * FROM invoices WHERE customer_id = '$customerId' AND invoice_date BETWEEN '$startDate' AND '$endDate'";
$result = $conn->query($sql);

// Crear instancia de FPDF y configurar documento
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Agregar el logo
$pdf->Image('../../assets/potaxie.jpg', 10, 6, 30); // Ajusta la posición y tamaño según necesites

// Espacio para el logo
$pdf->Cell(40); // Mueve el siguiente contenido a la derecha para evitar superposición

// Encabezado del reporte
$pdf->Cell(190, 10, "Reporte de Facturas", 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 10, "Cliente ID: $customerId", 0, 1, 'L');
$pdf->Cell(190, 10, "Rango de Fechas: $startDate - $endDate", 0, 1, 'L');
$pdf->Ln(10);

// Encabezado de tabla
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(20, 10, "Factura # numero", 1);
$pdf->Cell(30, 10, "Fecha", 1);
$pdf->Cell(60, 10, "Empleado empleaado", 1);
$pdf->Cell(30, 10, "Total", 1);
$pdf->Ln();

// Datos de las facturas
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(20, 10, $row['invoice_id'], 1);
        $pdf->Cell(30, 10, $row['invoice_date'], 1);
        $pdf->Cell(60, 10, $row['employee'], 1);
        $pdf->Cell(30, 10, "$" . number_format($row['total_amount'], 2), 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(190, 10, "No se encontraron facturas en el rango especificado.", 1, 1, 'C');
}

// Total de compras
$totalComprasSql = "SELECT SUM(total_amount) as total_compras FROM invoices WHERE customer_id = '$customerId' AND invoice_date BETWEEN '$startDate' AND '$endDate'";
$totalResult = $conn->query($totalComprasSql);
$totalRow = $totalResult->fetch_assoc();
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, "Total de Compras Acumuladas: $" . number_format($totalRow['total_compras'], 2), 0, 1, 'C');

// Salida del PDF
$pdf->Output();
?>
