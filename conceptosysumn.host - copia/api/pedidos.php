<?php
// api/pedidos.php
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
    // Obtener todos los pedidos con información del creador
    $stmt = $pdo->query("
        SELECT p.*, 
               COALESCE(p.creador, u.nombre_usuario, 'Sistema') as nombre_creador
        FROM pedidos p
        LEFT JOIN usuarios u ON p.usuario_creador_id = u.id
        ORDER BY p.fecha_creacion DESC
    ");
    
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Renombrar la columna para usarla en el frontend
    foreach ($pedidos as &$pedido) {
        $pedido['creador'] = $pedido['nombre_creador'];
        unset($pedido['nombre_creador']);
    }
    
    echo json_encode($pedidos);
    
} catch (PDOException $e) {
    error_log("Error en pedidos.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar pedidos']);
}
?>