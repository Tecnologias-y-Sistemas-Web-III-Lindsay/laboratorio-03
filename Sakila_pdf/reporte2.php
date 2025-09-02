<?php
// index.php
require('fpdf/fpdf.php');
include('includes/conexion.php'); // Incluir la conexión a la base de datos

// Consulta SQL
$query = "
    SELECT category.name AS categoria, film.film_id AS id, film.title AS titulo, inventory.store_id AS almacen,
           COUNT(inventory.inventory_id) AS existencias, film.release_year AS año
    FROM film
    JOIN film_category ON film.film_id = film_category.film_id
    JOIN category ON film_category.category_id = category.category_id
    JOIN inventory ON film.film_id = inventory.film_id
    GROUP BY category.name, inventory.store_id, film.title
    ORDER BY category.name ASC, film.title ASC";

$resultado = $conexion->query($query);

// Crear PDF con FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Encabezado
$pdf->Cell(0, 10, 'Sakila Entretenimientos', 0, 1, 'C');
$pdf->Cell(0, 10, 'Listado de Peliculas por Categoria y Almacen', 0, 1, 'C');
$pdf->Ln(10);

$categoria_actual = '';

while ($fila = $resultado->fetch_assoc()) {
    if ($categoria_actual != $fila['categoria']) {
        // Nueva categoría
        $categoria_actual = $fila['categoria'];
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Categoria: ' . $fila['categoria'], 0, 1, 'L');
        $pdf->Ln(5);
        
        // Cabecera de la tabla
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 10, 'ID', 1);
        $pdf->Cell(80, 10, 'Nombre', 1);
        $pdf->Cell(30, 10, 'Existencias', 1);
        $pdf->Cell(30, 10, 'Año', 1);
        $pdf->Ln();
    }
    
    // Datos de cada película
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(20, 10, $fila['id'], 1);
    $pdf->Cell(80, 10, $fila['titulo'], 1);
    $pdf->Cell(30, 10, $fila['existencias'], 1);
    $pdf->Cell(30, 10, $fila['año'], 1);
    $pdf->Ln();
}

// Salida del PDF 
$pdf->Output('I'); 
?>
