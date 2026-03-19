<?php
// api/pedidos_para_facturar.php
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

$estado = $_GET['estado'] ?? '';
$search = $_GET['search'] ?? '';

try {
    $sql = "SELECT id_pedido, cliente, arte, maquina, cantidad, fecha_entrega, area_actual 
            FROM pedidos 
            WHERE area_actual IN ('entregado', 'ruta', 'recepcion')";
    $params = [];
    
    if (!empty($estado)) {
        $sql .= " AND area_actual = ?";
        $params[] = $estado;
    }
    
    if (!empty($search)) {
        $sql .= " AND (id_pedido LIKE ? OR cliente LIKE ? OR arte LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $sql .= " ORDER BY fecha_creacion DESC LIMIT 50";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($pedidos);
    
} catch (PDOException $e) {
    error_log("Error en pedidos_para_facturar.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar pedidos']);
}
?>