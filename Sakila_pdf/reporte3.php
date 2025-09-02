<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Reporte de Ingresos</title>
</head>
<body>

    <h1>Generar Reporte de Ingresos por Alquiler</h1>

    <form action="reports/reporte_ingresos.php" method="POST">
        <label for="fecha_inicial">Fecha Inicial:</label>
        <input type="date" id="fecha_inicial" name="fecha_inicial" required>
        <br><br>

        <label for="fecha_final">Fecha Final:</label>
        <input type="date" id="fecha_final" name="fecha_final" required>
        <br><br>

        <input type="submit" value="Generar Reporte">
    </form>

</body>
</html>
