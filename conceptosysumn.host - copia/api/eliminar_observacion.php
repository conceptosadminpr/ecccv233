<?php
// api/eliminar_observacion.php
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

$id = $_GET['id'] ?? '';
if (empty($id)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de observación no proporcionado']);
    exit;
}

try {
    // Verificar que el usuario puede eliminar esta observación
    $stmt = $pdo->prepare("
        SELECT usuario_id FROM observaciones WHERE id = ?
    ");
    $stmt->execute([$id]);
    $obs = $stmt->fetch();
    
    if (!$obs) {
        http_response_code(404);
        echo json_encode(['error' => 'Observación no encontrada']);
        exit;
    }
    
    // Solo el creador o un admin pueden eliminar
    if ($obs['usuario_id'] != $_SESSION['usuario']['id'] && $_SESSION['usuario']['rol'] !== 'administrador') {
        http_response_code(403);
        echo json_encode(['error' => 'No tienes permiso para eliminar esta observación']);
        exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM observaciones WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Observación eliminada correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al eliminar observación: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al eliminar la observación']);
}
?>