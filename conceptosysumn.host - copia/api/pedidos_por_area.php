<?php
// api/pedidos_por_area.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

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

$area = $_GET['area'] ?? '';

if (empty($area)) {
    http_response_code(400);
    echo json_encode(['error' => 'Área no especificada']);
    exit;
}

try {
    // Validar que el área sea válida
    $areas_validas = ['ingresado', 'diseno', 'impresion', 'acabados', 'ruta', 'recepcion', 'entregado'];
    if (!in_array($area, $areas_validas)) {
        http_response_code(400);
        echo json_encode(['error' => 'Área no válida']);
        exit;
    }
    
    // Consultar pedidos por área
    $stmt = $pdo->prepare("SELECT 
                p.*,
                u.nombre_usuario as creador
            FROM pedidos p
            LEFT JOIN usuarios u ON p.usuario_creador_id = u.id
            WHERE p.area_actual = ?
            ORDER BY p.fecha_creacion DESC");
    
    $stmt->execute([$area]);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($pedidos);
    
} catch (PDOException $e) {
    error_log("Error en pedidos_por_area.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar pedidos: ' . $e->getMessage()]);
}
?>