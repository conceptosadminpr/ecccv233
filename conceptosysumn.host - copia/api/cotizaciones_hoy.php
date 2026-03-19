<?php
// api/cotizaciones_hoy.php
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

try {
    $hoy = date('Y-m-d');
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM cotizaciones WHERE DATE(fecha_creacion) = ?");
    $stmt->execute([$hoy]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(['total' => $result['total']]);
    
} catch (PDOException $e) {
    error_log("Error en cotizaciones_hoy.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar cotizaciones']);
}
?>