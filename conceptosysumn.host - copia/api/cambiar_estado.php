<?php
// api/cambiar_estado.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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

require_once __DIR__ . '/../config/database.php';

$id_pedido = $_GET['id'] ?? '';

if (empty($id_pedido)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de pedido no proporcionado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$nuevo_estado = $data['estado'] ?? '';

if (empty($nuevo_estado)) {
    http_response_code(400);
    echo json_encode(['error' => 'Estado no especificado']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Obtener el estado actual para el historial
    $stmt = $pdo->prepare("SELECT area_actual FROM pedidos WHERE id_pedido = ?");
    $stmt->execute([$id_pedido]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$pedido) {
        throw new Exception('Pedido no encontrado');
    }
    
    // Actualizar el estado
    $stmt = $pdo->prepare("UPDATE pedidos SET area_actual = ? WHERE id_pedido = ?");
    $stmt->execute([$nuevo_estado, $id_pedido]);
    
    // Registrar en el historial (opcional)
    $stmt = $pdo->prepare("UPDATE pedidos SET historial_areas = CONCAT(
        IFNULL(historial_areas, ''),
        '\n[', NOW(), '] Cambió de ', area_actual, ' a ', ?
    ) WHERE id_pedido = ?");
    $stmt->execute([$nuevo_estado, $id_pedido]);
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Estado actualizado correctamente'
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Error al cambiar estado: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>