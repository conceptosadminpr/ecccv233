<?php
// api/eliminar_pedido.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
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

$id_pedido = $_GET['id'] ?? null;
if (!$id_pedido) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de pedido no proporcionado']);
    exit;
}

// Verificar que el pedido existe
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
$stmt->execute([$id_pedido]);
$pedido = $stmt->fetch();

if (!$pedido) {
    http_response_code(404);
    echo json_encode(['error' => 'Pedido no encontrado']);
    exit;
}

// Verificar permisos (admin o creador)
if ($_SESSION['usuario']['rol'] !== 'administrador' && $pedido['usuario_creador_id'] != $_SESSION['usuario']['id']) {
    http_response_code(403);
    echo json_encode(['error' => 'No tienes permiso para eliminar este pedido']);
    exit;
}

try {
    // Primero eliminar observaciones relacionadas
    $stmt = $pdo->prepare("DELETE FROM observaciones WHERE pedido_id = ?");
    $stmt->execute([$id_pedido]);
    
    // Luego eliminar el pedido
    $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
    $stmt->execute([$id_pedido]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Pedido eliminado correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al eliminar pedido: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al eliminar el pedido']);
}
?>