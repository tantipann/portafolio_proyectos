<?php
// index.php - prueba de PHP y conexión MySQL
header('Content-Type: text/html; charset=utf-8');

echo "<h1>Prueba LAMP en Docker</h1>";
echo "<p>PHP version: " . phpversion() . "</p>";

// Datos de conexión (deben coincidir con docker-compose.yml)
$dbHost = 'db';           // NOTA: 'db' es el nombre del servicio en docker-compose
$dbUser = 'ejemplo_user';
$dbPass = 'ejemplo_pass';
$dbName = 'ejemplo_db';
$dbPort = 3306;

echo "<p>Intentando conectar a MySQL en <strong>$dbHost:$dbPort</strong> ...</p>";

$mysqli = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($mysqli->connect_errno) {
    echo "<p style='color:red;'>Conexión MySQL fallida: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>Conexión MySQL exitosa. Cliente: " . $mysqli->client_info . "</p>";
    // Ejemplo: mostrar versión del servidor
    $result = $mysqli->query("SELECT VERSION() AS ver");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>MySQL server version: " . htmlspecialchars($row['ver']) . "</p>";
        $result->free();
    }
    $mysqli->close();
}

