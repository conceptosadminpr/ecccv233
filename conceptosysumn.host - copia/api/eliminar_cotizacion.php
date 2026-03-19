<?php
// api/eliminar_cotizacion.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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

// Solo admin puede eliminar cotizaciones
if ($_SESSION['usuario']['rol'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(['error' => 'No tienes permiso para eliminar cotizaciones']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

try {
    // Verificar que la cotización existe
    $stmt = $pdo->prepare("SELECT id FROM cotizaciones WHERE id = ?");
    $stmt->execute([$id]);
    $cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cotizacion) {
        http_response_code(404);
        echo json_encode(['error' => 'Cotización no encontrada']);
        exit;
    }
    
    // ELIMINAMOS LA RESTRICCIÓN DE ESTADO - Ahora se puede eliminar cualquier cotización
    // Solo verificamos que exista, sin importar el estado
    
    // Eliminar la cotización (los detalles se eliminan en cascada por la FK)
    $stmt = $pdo->prepare("DELETE FROM cotizaciones WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Cotización eliminada correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al eliminar cotización: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al eliminar la cotización']);
}
?>