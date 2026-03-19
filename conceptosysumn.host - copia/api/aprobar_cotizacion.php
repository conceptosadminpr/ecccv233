<?php
// api/aprobar_cotizacion.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(['error' => 'Solo administradores pueden aprobar cotizaciones']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id']) || empty($data['estado'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
    exit;
}

// Permitir solo aprobada o rechazada
if (!in_array($data['estado'], ['aprobada', 'rechazada'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Estado no válido']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE cotizaciones 
                           SET estado = ?, aprobado_por = ?, fecha_aprobacion = NOW() 
                           WHERE id = ?");
    $stmt->execute([
        $data['estado'],
        $_SESSION['usuario']['id'],
        $data['id']
    ]);
    
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Cotización no encontrada']);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Cotización ' . ($data['estado'] === 'aprobada' ? 'aprobada' : 'rechazada') . ' correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al aprobar cotización: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al procesar la solicitud']);
}
?>