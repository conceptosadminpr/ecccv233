<?php
// api/ver_cotizacion_origen.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

session_start();
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

// Solo admin y diseñador pueden ver cotizaciones
if (!in_array($_SESSION['usuario']['rol'], ['administrador', 'disenador'])) {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pedido_id = $_GET['pedido_id'] ?? '';

if (empty($pedido_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de pedido requerido']);
    exit;
}

try {
    // Obtener el pedido para conocer la cotización origen
    $stmt = $pdo->prepare("SELECT cotizacion_origen_id FROM pedidos WHERE id_pedido = ?");
    $stmt->execute([$pedido_id]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$pedido || !$pedido['cotizacion_origen_id']) {
        http_response_code(404);
        echo json_encode(['error' => 'Este pedido no tiene cotización origen']);
        exit;
    }
    
    // Obtener la cotización
    $stmt = $pdo->prepare("SELECT c.*, u1.nombre_usuario as creador, u2.nombre_usuario as aprobador 
                           FROM cotizaciones c 
                           LEFT JOIN usuarios u1 ON c.usuario_creador_id = u1.id 
                           LEFT JOIN usuarios u2 ON c.aprobado_por = u2.id 
                           WHERE c.id = ?");
    $stmt->execute([$pedido['cotizacion_origen_id']]);
    $cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cotizacion) {
        http_response_code(404);
        echo json_encode(['error' => 'Cotización no encontrada']);
        exit;
    }
    
    // Obtener detalles
    $stmt = $pdo->prepare("SELECT * FROM cotizacion_detalles WHERE cotizacion_id = ?");
    $stmt->execute([$pedido['cotizacion_origen_id']]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $cotizacion['detalles'] = $detalles;
    echo json_encode($cotizacion);
    
} catch (PDOException $e) {
    error_log("Error al obtener cotización origen: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener datos']);
}
?>