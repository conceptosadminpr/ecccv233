<?php
// api/facturaciones.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

function generarIdFactura($pdo) {
    $prefijo = 'FAC-' . date('Ymd') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM facturaciones WHERE id_factura LIKE ?");
    $stmt->execute([$prefijo . '%']);
    $result = $stmt->fetch();
    $numero = str_pad($result['total'] + 1, 3, '0', STR_PAD_LEFT);
    return $prefijo . $numero;
}

function registrarHistorial($pdo, $factura_id, $estado_anterior, $estado_nuevo, $observaciones = null) {
    $stmt = $pdo->prepare("INSERT INTO facturaciones_historial (factura_id, estado_anterior, estado_nuevo, observaciones, usuario_id) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$factura_id, $estado_anterior, $estado_nuevo, $observaciones, $_SESSION['usuario']['id']]);
}

switch($method) {
    case 'GET':
        if ($action === 'pendientes') {
            try {
                $stmt = $pdo->prepare("SELECT f.*, u.nombre_usuario as creador 
                                       FROM facturaciones f 
                                       LEFT JOIN usuarios u ON f.usuario_creador_id = u.id 
                                       WHERE f.estado IN ('pendiente')
                                       ORDER BY f.fecha_creacion DESC");
                $stmt->execute();
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Error al obtener facturaciones']);
            }
        }
        elseif ($action === 'historial') {
            try {
                $sql = "SELECT f.*, u.nombre_usuario as creador, u2.nombre_usuario as aprobador
                        FROM facturaciones f 
                        LEFT JOIN usuarios u ON f.usuario_creador_id = u.id 
                        LEFT JOIN usuarios u2 ON f.aprobado_por = u2.id 
                        WHERE 1=1";
                $params = [];
                
                if (!empty($_GET['estado'])) {
                    $sql .= " AND f.estado = ?";
                    $params[] = $_GET['estado'];
                }
                if (!empty($_GET['fecha_desde'])) {
                    $sql .= " AND DATE(f.fecha_creacion) >= ?";
                    $params[] = $_GET['fecha_desde'];
                }
                if (!empty($_GET['fecha_hasta'])) {
                    $sql .= " AND DATE(f.fecha_creacion) <= ?";
                    $params[] = $_GET['fecha_hasta'];
                }
                
                $sql .= " ORDER BY f.fecha_creacion DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
                
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Error al cargar historial']);
            }
        }
        elseif ($action === 'detalle' && isset($_GET['id'])) {
            try {
                $stmt = $pdo->prepare("SELECT f.*, u1.nombre_usuario as creador, u2.nombre_usuario as aprobador 
                                       FROM facturaciones f 
                                       LEFT JOIN usuarios u1 ON f.usuario_creador_id = u1.id 
                                       LEFT JOIN usuarios u2 ON f.aprobado_por = u2.id 
                                       WHERE f.id = ?");
                $stmt->execute([$_GET['id']]);
                $factura = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$factura) {
                    http_response_code(404);
                    echo json_encode(['error' => 'Factura no encontrada']);
                    exit;
                }
                
                echo json_encode($factura);
                
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Error al obtener detalle']);
            }
        }
        break;
        
    case 'POST':
        if ($action === 'crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar datos requeridos
            if (empty($data['pedido_id']) || empty($data['total_mxn']) || empty($data['tipo_pago'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Faltan datos requeridos']);
                exit;
            }
            
            try {
                $pdo->beginTransaction();
                
                // Verificar que el pedido existe
                $stmt = $pdo->prepare("SELECT cliente FROM pedidos WHERE id_pedido = ?");
                $stmt->execute([$data['pedido_id']]);
                $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$pedido) {
                    throw new Exception('Pedido no encontrado');
                }
                
                // Generar ID de factura
                $id_factura = generarIdFactura($pdo);
                
                // Insertar factura
                $stmt = $pdo->prepare("INSERT INTO facturaciones 
                                       (id_factura, pedido_id, cliente, total_mxn, tipo_pago, id_sat, orden_compra, destino, observaciones, usuario_creador_id, estado) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $estado_inicial = ($data['destino'] === 'directa') ? 'aprobado' : 'pendiente';
                
                $stmt->execute([
                    $id_factura,
                    $data['pedido_id'],
                    $pedido['cliente'],
                    $data['total_mxn'],
                    $data['tipo_pago'],
                    $data['id_sat'] ?? null,
                    $data['orden_compra'] ?? null,
                    $data['destino'] ?? 'aprobacion',
                    $data['observaciones'] ?? null,
                    $_SESSION['usuario']['id'],
                    $estado_inicial
                ]);
                
                $factura_id = $pdo->lastInsertId();
                
                // Registrar en historial
                registrarHistorial($pdo, $factura_id, null, $estado_inicial, 'Factura creada');
                
                $pdo->commit();
                
                echo json_encode([
                    'success' => true,
                    'id' => $factura_id,
                    'id_factura' => $id_factura,
                    'message' => 'Factura creada correctamente'
                ]);
                
            } catch (Exception $e) {
                $pdo->rollBack();
                error_log("Error al crear factura: " . $e->getMessage());
                http_response_code(500);
                echo json_encode(['error' => $e->getMessage()]);
            }
        }
        break;
        
    case 'PUT':
        if ($action === 'aprobar') {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id']) || empty($data['estado'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Faltan datos requeridos']);
                exit;
            }
            
            if (!in_array($data['estado'], ['aprobado', 'rechazado'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Estado no válido']);
                exit;
            }
            
            try {
                $pdo->beginTransaction();
                
                // Obtener estado actual
                $stmt = $pdo->prepare("SELECT estado FROM facturaciones WHERE id = ?");
                $stmt->execute([$data['id']]);
                $actual = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$actual) {
                    throw new Exception('Factura no encontrada');
                }
                
                // Actualizar estado
                $stmt = $pdo->prepare("UPDATE facturaciones SET estado = ?, aprobado_por = ?, fecha_aprobacion = NOW() WHERE id = ?");
                $stmt->execute([
                    $data['estado'],
                    $_SESSION['usuario']['id'],
                    $data['id']
                ]);
                
                // Registrar en historial
                registrarHistorial($pdo, $data['id'], $actual['estado'], $data['estado'], $data['observaciones'] ?? null);
                
                $pdo->commit();
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Factura ' . ($data['estado'] === 'aprobado' ? 'aprobada' : 'rechazada') . ' correctamente'
                ]);
                
            } catch (Exception $e) {
                $pdo->rollBack();
                error_log("Error al aprobar factura: " . $e->getMessage());
                http_response_code(500);
                echo json_encode(['error' => $e->getMessage()]);
            }
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
?>