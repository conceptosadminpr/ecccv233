<?php
// api/editar_pedido.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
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

$data = json_decode(file_get_contents('php://input'), true);

try {
    $stmt = $pdo->prepare("
        UPDATE pedidos SET
            cliente = ?,
            destino = ?,
            arte = ?,
            material = ?,
            medidas = ?,
            acabados = ?,
            cantidad = ?,
            maquina = ?,
            fecha_entrega = ?,
            tipo_orden = ?,
            observaciones = ?
        WHERE id_pedido = ?
    ");
    
    $stmt->execute([
        $data['cliente'],
        $data['destino'],
        $data['arte'],
        $data['material'],
        $data['medidas'],
        $data['acabados'] ?? '',
        $data['cantidad'],
        $data['maquina'],
        $data['fecha_entrega'],
        $data['tipo_orden'] ?? 'Normal',
        $data['observaciones'] ?? '',
        $id_pedido
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Pedido actualizado correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al editar pedido: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al actualizar el pedido']);
}
?>