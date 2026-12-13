<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/health') {
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'healthy', 'servicio' => 'web']);
    exit;
}

$host = getenv('DB_HOST') ?: 'bd';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'inventario_db';
$user = getenv('DB_USER') ?: 'operador';
$pass = getenv('DB_PASSWORD') ?: 'op2026';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $equipos = $pdo->query("SELECT id, nombre, estado FROM equipos")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    http_response_code(500);
    echo "Error de conexión a BD: " . $e->getMessage();
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo "<h1>Examen Nube - Martínez & Campos</h1><ul>";
foreach ($equipos as $eq) {
    echo "<li>#{$eq['id']} - {$eq['nombre']} ({$eq['estado']})</li>";
}
echo "</ul>";
