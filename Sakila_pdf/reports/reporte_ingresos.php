<?php
require('../fpdf/fpdf.php');
include('../includes/conexion.php'); // Incluir el archivo de conexión a la base de datos

// Verificar si se recibieron las fechas por POST
if (isset($_POST['fecha_inicial']) && isset($_POST['fecha_final'])) {
    $fecha_inicial = $_POST['fecha_inicial'];
    $fecha_final = $_POST['fecha_final'];
} else {
    die('Por favor, selecciona un rango de fechas válido.');
}

// Consulta SQL para obtener los ingresos por alquiler de películas filtrado por fechas
$query = "
    SELECT f.film_id AS id, f.title AS nombre, c.name AS genero, SUM(p.amount) AS monto, i.store_id AS almacen
    FROM rental r
    JOIN inventory i ON r.inventory_id = i.inventory_id
    JOIN film f ON i.film_id = f.film_id
    JOIN payment p ON r.rental_id = p.rental_id
    JOIN film_category fc ON f.film_id = fc.film_id
    JOIN category c ON fc.category_id = c.category_id
    WHERE r.rental_date BETWEEN '$fecha_inicial' AND '$fecha_final'
    GROUP BY f.film_id, i.store_id
    ORDER BY monto DESC"; // Ordenar por monto en orden descendente

$resultado = $conexion->query($query);

// Crear PDF con FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Encabezado
$pdf->Cell(0, 10, 'Sakila Entretenimientos', 0, 1, 'C');
$pdf->Cell(0, 10, 'Reporte de ingresos '.$fecha_inicial.' a '.$fecha_final, 0, 1, 'C');
$pdf->Ln(10);

// Almacén actual (para separar por almacén si se requiere)
$almacen_actual = '';
$total_acumulado = 0;

while ($fila = $resultado->fetch_assoc()) {
    // Cambiar el almacén si es diferente al anterior
    if ($almacen_actual != $fila['almacen']) {
        $almacen_actual = $fila['almacen'];
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Almacen: ' . $almacen_actual, 0, 1, 'L');
        $pdf->Ln(5);
        
        // Cabecera de la tabla
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 10, 'ID', 1);
        $pdf->Cell(80, 10, 'Nombre', 1);
        $pdf->Cell(40, 10, 'Genero', 1);
        $pdf->Cell(30, 10, 'Monto', 1);
        $pdf->Ln();
    }

    // Datos de cada película
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(20, 10, $fila['id'], 1);
    $pdf->Cell(80, 10, $fila['nombre'], 1);
    $pdf->Cell(40, 10, $fila['genero'], 1);
    $pdf->Cell(30, 10, number_format($fila['monto'], 2, ',', '.'), 1);
    $pdf->Ln();

    // Sumar al total acumulado
    $total_acumulado += $fila['monto'];
}

// Mostrar total acumulado
$pdf->SetFont('Arial', 'B', 12);
$pdf->Ln(10);
$pdf->Cell(0, 10, 'Total Alquiler Acumulado por Almacen: ' . number_format($total_acumulado, 2, ',', '.'), 0, 1, 'C');

// Guardar mostrar el PDF
$pdf->Output('I');  // Mostrar en navegador

?>
