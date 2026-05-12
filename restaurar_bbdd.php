<?php
/**
 * RESTAURADOR DEFINITIVO (God Mode)
 */
require_once "includes/idioma.php";
require_once "includes/bbdd/bbdd.php";

echo "<h1>🛠️ Restaurador Final</h1>";

$host   = $_ENV['DB_HOST'] ?? 'localhost';
$user   = $_ENV['DB_USERNAME'] ?? 'root';
$pass   = $_ENV['DB_PASSWORD'] ?? '';
$dbName = $_ENV['DB_DATABASE'] ?? 'lanzarote_database';

$conn = new mysqli($host, $user, $pass);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbName");
$conn->select_db($dbName);

// Desactivar restricciones de claves foráneas para permitir el borrado
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

$sqlFiles = [
    'tablas/creates_tables_calendario.sql',
    'tablas/creates_tables_biblioteca.sql',
    'tablas/create_table_usuarios.sql',
    'tablas/create_table_profesor.sql'
];

foreach ($sqlFiles as $file) {
    echo "<h3>Procesando: $file</h3>";
    $content = file_get_contents($file);
    
    // El secreto: Solo dividimos por ";" seguido de un salto de línea
    // Esto evita romper subconsultas pero separa bien las principales.
    $queries = preg_split("/;[\r\n]+/", $content);

    foreach ($queries as $q) {
        $q = trim($q);
        if (empty($q)) continue;
        
        // Quitamos cualquier ";" sobrante al final para mysqli::query
        $q = rtrim($q, ";");

        if (!$conn->query($q)) {
            echo "<p style='color:red'>❌ Error: " . $conn->error . "<br>Query: " . htmlspecialchars(substr($q, 0, 100)) . "</p>";
        } else {
            echo "<p style='color:green'>✅ OK</p>";
        }
    }
}
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "<h2>✅ TODO FINALIZADO</h2>";
