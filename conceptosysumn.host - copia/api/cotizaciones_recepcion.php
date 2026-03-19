<?php
// api/cotizaciones_recepcion.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();

if (!isset($_SESSION['usuario']) || !isset($_SESSION['usuario']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

// Solo admin y recepción pueden crear cotizaciones
if (!in_array($_SESSION['usuario']['rol'], ['administrador', 'recepcion'])) {
    http_response_code(403);
    echo json_encode(['error' => 'No tienes permiso para crear cotizaciones']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

function generarIdCotizacion($pdo) {
    $prefijo = 'COT-' . date('Ymd') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM cotizaciones WHERE id_cotizacion LIKE ?");
    $stmt->execute([$prefijo . '%']);
    $result = $stmt->fetch();
    $numero = str_pad($result['total'] + 1, 3, '0', STR_PAD_LEFT);
    return $prefijo . $numero;
}

try {
    // Obtener datos del POST
    $input = file_get_contents('php://input');
    if (!$input) {
        throw new Exception('No se recibieron datos');
    }
    
    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg());
    }
    
    // Validar datos requeridos
    if (empty($data['cliente'])) {
        throw new Exception('El campo cliente es obligatorio');
    }
    if (empty($data['destino'])) {
        throw new Exception('El campo destino es obligatorio');
    }
    if (empty($data['productos']) || !is_array($data['productos'])) {
        throw new Exception('Debe incluir al menos un producto');
    }
    
    // Validar cada producto
    foreach ($data['productos'] as $index => $producto) {
        $required = ['arte', 'material', 'medidas', 'maquina', 'fecha_entrega'];
        foreach ($required as $field) {
            if (empty($producto[$field])) {
                throw new Exception("Producto " . ($index + 1) . ": El campo $field es obligatorio");
            }
        }
        if (!isset($producto['precio_unitario']) || $producto['precio_unitario'] <= 0) {
            throw new Exception("Producto " . ($index + 1) . ": El precio unitario debe ser mayor a 0");
        }
    }
    
    $pdo->beginTransaction();
    
    // Calcular totales
    $subtotal = 0;
    foreach ($data['productos'] as $producto) {
        $subtotal += floatval($producto['precio_unitario']) * intval($producto['cantidad']);
    }
    $impuestos = $subtotal * 0.16;
    $total = $subtotal + $impuestos;
    
    // Generar ID de cotización
    $id_cotizacion = generarIdCotizacion($pdo);
    
    // Insertar cotización
    $stmt = $pdo->prepare("INSERT INTO cotizaciones 
        (id_cotizacion, cliente, destino, subtotal, impuestos, total, usuario_creador_id, estado) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'ingresado')");
    
    $result = $stmt->execute([
        $id_cotizacion,
        $data['cliente'],
        $data['destino'],
        $subtotal,
        $impuestos,
        $total,
        $_SESSION['usuario']['id']
    ]);
    
    if (!$result) {
        throw new Exception('Error al insertar cotización');
    }
    
    $cotizacion_id = $pdo->lastInsertId();
    
    // Insertar productos
    foreach ($data['productos'] as $producto) {
        $stmt = $pdo->prepare("INSERT INTO cotizacion_detalles 
            (cotizacion_id, arte, material, medidas, cantidad, maquina, 
             precio_unitario, acabados, fecha_entrega, tipo_orden, observaciones, subtotal) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([
            $cotizacion_id,
            $producto['arte'],
            $producto['material'],
            $producto['medidas'],
            $producto['cantidad'],
            $producto['maquina'],
            $producto['precio_unitario'],
            $producto['acabados'] ?? null,
            $producto['fecha_entrega'],
            $producto['tipo_orden'] ?? 'Normal',
            $producto['observaciones'] ?? null,
            $producto['precio_unitario'] * $producto['cantidad']
        ]);
        
        if (!$result) {
            throw new Exception('Error al insertar producto');
        }
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'id' => $cotizacion_id,
        'id_cotizacion' => $id_cotizacion,
        'message' => 'Cotización creada correctamente'
    ]);
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    error_log("Error en cotizaciones_recepcion.php: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>