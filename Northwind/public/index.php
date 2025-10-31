<html>
<head>
    <title>Generar Reporte de Facturas</title>
</head>
<body>
    <form action="/src/controllers/report.php" method="GET">
        <label for="customer_id">ID Cliente:</label>
        <input type="text" id="customer_id" name="customer_id" required><br><br>
        
        <label for="start_date">Fecha de Inicio (YYYY-MM-DD):</label>
        <input type="date" id="start_date" name="start_date" required><br><br>
        
        <label for="end_date">Fecha de Fin (YYYY-MM-DD):</label>
        <input type="date" id="end_date" name="end_date" required><br><br>
        
        <input type="submit" value="Generar PDF lindsay">
    </form>
</body>
</html>
