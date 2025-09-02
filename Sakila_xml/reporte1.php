<?php
// Conectar a la base de datos
$pdo = new PDO('mysql:host=localhost;dbname=sakila', 'usuario', 'contraseña');

// Consulta
$query = "SELECT f.film_id AS codigo, f.title AS nombre, COUNT(r.rental_id) AS veces_alquilada, SUM(p.amount) AS total_generado 
          FROM rental r 
          JOIN inventory i ON r.inventory_id = i.inventory_id 
          JOIN film f ON i.film_id = f.film_id 
          JOIN payment p ON r.rental_id = p.rental_id 
          WHERE r.rental_date BETWEEN :fecha_inicio AND :fecha_final 
          GROUP BY f.film_id 
          ORDER BY veces_alquilada DESC 
          LIMIT 10";
$stmt = $pdo->prepare($query);
$stmt->execute(['fecha_inicio' => '2024-01-01', 'fecha_final' => '2024-12-31']);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Crear XML
$xml = new SimpleXMLElement('<films></films>');
$gran_total = 0;

foreach ($results as $row) {
    $film = $xml->addChild('film');
    $film->addChild('codigo', $row['codigo']);
    $film->addChild('nombre', htmlspecialchars($row['nombre']));
    $film->addChild('veces_alquilada', $row['veces_alquilada']);
    $film->addChild('total_generado', $row['total_generado']);
    $gran_total += $row['total_generado'];
}

// Añadir gran total
$xml->addChild('gran_total', $gran_total);

// Guardar XML
$xml->asXML('peliculas_mas_solicitadas.xml');
