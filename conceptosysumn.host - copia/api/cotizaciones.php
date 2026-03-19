<?php
// api/cotizaciones.php
ini_set('display_errors', 0); // Cambiar a 0 en producción
error_reporting(E_ALL);

// Limpiar cualquier salida previa
ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Iniciar sesión
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario']) || !isset($_SESSION['usuario']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

function generarIdCotizacion($pdo) {
    $prefijo = 'COT-' . date('Ymd') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM cotizaciones WHERE id_cotizacion LIKE ?");
    $stmt->execute([$prefijo . '%']);
    $result = $stmt->fetch();
    $numero = str_pad($result['total'] + 1, 3, '0', STR_PAD_LEFT);
    return $prefijo . $numero;
}

function enviarRespuesta($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

try {
    switch($method) {
        case 'GET':
            if ($action === 'pendientes') {
                $stmt = $pdo->prepare("SELECT c.*, u.nombre_usuario as creador 
                                       FROM cotizaciones c 
                                       LEFT JOIN usuarios u ON c.usuario_creador_id = u.id 
                                       WHERE c.estado IN ('ingresado', 'pendiente')
                                       ORDER BY c.fecha_creacion DESC");
                $stmt->execute();
                enviarRespuesta(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
            }
            elseif ($action === 'detalle' && isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT c.*, u1.nombre_usuario as creador, u2.nombre_usuario as aprobador 
                                       FROM cotizaciones c 
                                       LEFT JOIN usuarios u1 ON c.usuario_creador_id = u1.id 
                                       LEFT JOIN usuarios u2 ON c.aprobado_por = u2.id 
                                       WHERE c.id = ?");
                $stmt->execute([$_GET['id']]);
                $cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$cotizacion) {
                    enviarRespuesta(404, ['error' => 'Cotización no encontrada']);
                }
                
                $stmt = $pdo->prepare("SELECT * FROM cotizacion_detalles WHERE cotizacion_id = ?");
                $stmt->execute([$_GET['id']]);
                $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $cotizacion['detalles'] = $detalles;
                enviarRespuesta(200, $cotizacion);
            }
            break;
            
        case 'POST':
            if ($action === 'crear') {
                // Validar permisos
                if (!in_array($_SESSION['usuario']['rol'], ['administrador', 'recepcion'])) {
                    enviarRespuesta(403, ['error' => 'No tienes permiso para crear cotizaciones']);
                }
                
                $input = file_get_contents('php://input');
                if (!$input) {
                    enviarRespuesta(400, ['error' => 'No se recibieron datos']);
                }
                
                $data = json_decode($input, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    enviarRespuesta(400, ['error' => 'JSON inválido: ' . json_last_error_msg()]);
                }
                
                // Validar campos requeridos
                if (empty($data['cliente'])) {
                    enviarRespuesta(400, ['error' => 'El campo cliente es obligatorio']);
                }
                if (empty($data['destino'])) {
                    enviarRespuesta(400, ['error' => 'El campo destino es obligatorio']);
                }
                if (empty($data['productos']) || !is_array($data['productos'])) {
                    enviarRespuesta(400, ['error' => 'Debe incluir al menos un producto']);
                }
                
                // Validar cada producto
                foreach ($data['productos'] as $index => $producto) {
                    $required = ['arte', 'material', 'medidas', 'maquina', 'fecha_entrega'];
                    foreach ($required as $field) {
                        if (empty($producto[$field])) {
                            enviarRespuesta(400, ['error' => "Producto " . ($index + 1) . ": El campo $field es obligatorio"]);
                        }
                    }
                    if (!isset($producto['precio_unitario']) || $producto['precio_unitario'] <= 0) {
                        enviarRespuesta(400, ['error' => "Producto " . ($index + 1) . ": El precio unitario debe ser mayor a 0"]);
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
                
                enviarRespuesta(200, [
                    'success' => true,
                    'id' => $cotizacion_id,
                    'id_cotizacion' => $id_cotizacion,
                    'message' => 'Cotización creada correctamente'
                ]);
            }
            break;
            
        default:
            enviarRespuesta(405, ['error' => 'Método no permitido']);
    }
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error en cotizaciones.php: " . $e->getMessage());
    enviarRespuesta(500, ['error' => 'Error en la base de datos']);
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error en cotizaciones.php: " . $e->getMessage());
    enviarRespuesta(400, ['error' => $e->getMessage()]);
}
?>