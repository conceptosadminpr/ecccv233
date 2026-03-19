<?php
// api/crear_pedido.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Validar campos requeridos
if (empty($data['cliente']) || empty($data['destino']) || empty($data['arte']) ||
    empty($data['material']) || empty($data['medidas']) || empty($data['cantidad']) ||
    empty($data['maquina']) || empty($data['fecha_entrega'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
    exit;
}

try {
    // Generar ID único para el pedido
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pedidos WHERE id_pedido LIKE ?");
    $fecha = date('ymd');
    $stmt->execute(["PED-{$fecha}-%"]);
    $result = $stmt->fetch();
    $count = $result['total'] + 1;
    $id_pedido = "PED-{$fecha}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
    
    // Obtener el nombre del usuario de la sesión
    $nombre_usuario = $_SESSION['usuario']['nombre_usuario'];
    
    // Insertar pedido - AHORA CON EL NOMBRE DEL USUARIO
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            id_pedido, cliente, destino, arte, material, medidas,
            acabados, cantidad, maquina, fecha_entrega, tipo_orden,
            observaciones, area_actual, usuario_creador_id, creador
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $id_pedido,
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
        'ingresado',
        $_SESSION['usuario']['id'],
        $nombre_usuario // Guardamos el nombre del creador
    ]);
    
    if (!$result) {
        $errorInfo = $stmt->errorInfo();
        throw new Exception('Error al insertar pedido: ' . $errorInfo[2]);
    }
    
    echo json_encode([
        'success' => true,
        'id_pedido' => $id_pedido,
        'message' => 'Pedido creado correctamente',
        'creador' => $nombre_usuario
    ]);
    
} catch (Exception $e) {
    error_log("Error al crear pedido: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>