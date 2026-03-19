<?php
// api/observaciones.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pedido_id = $_GET['pedido_id'] ?? '';

if (empty($pedido_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de pedido no proporcionado']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT o.*, u.nombre_usuario 
                          FROM observaciones o
                          LEFT JOIN usuarios u ON o.usuario_id = u.id
                          WHERE o.pedido_id = ?
                          ORDER BY o.fecha DESC");
    $stmt->execute([$pedido_id]);
    $observaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($observaciones);
    
} catch (PDOException $e) {
    error_log("Error en observaciones.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar observaciones']);
}
?>