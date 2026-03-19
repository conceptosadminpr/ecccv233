<?php
// api/crear_observacion.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['pedido_id']) || empty($data['texto'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
    exit;
}

$area = $data['area'] ?? 'general';
$texto = trim($data['texto']);

try {
    $stmt = $pdo->prepare("
        INSERT INTO observaciones (pedido_id, area, texto, usuario_id)
        VALUES (?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $data['pedido_id'],
        $area,
        $texto,
        $_SESSION['usuario']['id']
    ]);
    
    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId(),
        'message' => 'Observación agregada correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al crear observación: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al crear la observación']);
}
?>