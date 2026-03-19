<?php
// api/generar_pedidos_desde_cotizacion.php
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(['error' => 'Solo administradores pueden generar pedidos']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['cotizacion_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de cotización requerido']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Obtener la cotización con el creador
    $stmt = $pdo->prepare("
        SELECT c.*, u.nombre_usuario as nombre_creador 
        FROM cotizaciones c 
        LEFT JOIN usuarios u ON c.usuario_creador_id = u.id 
        WHERE c.id = ?
    ");
    $stmt->execute([$data['cotizacion_id']]);
    $cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cotizacion) {
        throw new Exception('Cotización no encontrada');
    }
    
    // Verificar que esté aprobada
    if ($cotizacion['estado'] !== 'aprobada') {
        throw new Exception('La cotización debe estar aprobada para generar pedidos');
    }
    
    // Obtener los productos
    $stmt = $pdo->prepare("SELECT * FROM cotizacion_detalles WHERE cotizacion_id = ?");
    $stmt->execute([$data['cotizacion_id']]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($detalles)) {
        throw new Exception('La cotización no tiene productos');
    }
    
    $pedidos_creados = [];
    $creador_nombre = $cotizacion['nombre_creador'] ?? 'Sistema';
    
    foreach ($detalles as $detalle) {
        // Generar ID único para el pedido
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pedidos WHERE id_pedido LIKE ?");
        $fecha = date('ymd');
        $stmt->execute(["PED-{$fecha}-%"]);
        $count = $stmt->fetch()['total'] + 1;
        $id_pedido = "PED-{$fecha}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
        
        // Usar el tipo de orden del producto o el que se pasa al aprobar
        $tipo_orden = isset($data['urgente']) && $data['urgente'] ? 'Urgente' : ($detalle['tipo_orden'] ?? 'Normal');
        
        // Crear observaciones completas
        $observaciones = "📋 COTIZACIÓN ORIGINAL: {$cotizacion['id_cotizacion']}\n" .
                         "📦 PRODUCTO: {$detalle['arte']}\n" .
                         "🧵 MATERIAL: {$detalle['material']}\n" .
                         "📏 MEDIDAS: {$detalle['medidas']}\n" .
                         "⚙️ MÁQUINA: {$detalle['maquina']}\n" .
                         "🎯 ACABADOS: " . ($detalle['acabados'] ?? 'Ninguno') . "\n" .
                         "📝 OBSERVACIONES: " . ($detalle['observaciones'] ?? 'Ninguna') . "\n" .
                         "👤 CREADO POR: {$creador_nombre}";
        
        // Crear el pedido
        $stmt = $pdo->prepare("
            INSERT INTO pedidos (
                id_pedido, 
                cliente, 
                destino, 
                arte, 
                material, 
                medidas,
                acabados, 
                cantidad, 
                maquina, 
                fecha_entrega, 
                tipo_orden,
                observaciones, 
                area_actual, 
                usuario_creador_id,
                cotizacion_origen_id, 
                observaciones_cotizacion,
                creador
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $stmt->execute([
            $id_pedido,
            $cotizacion['cliente'],
            $cotizacion['destino'],
            $detalle['arte'],
            $detalle['material'],
            $detalle['medidas'],
            $detalle['acabados'] ?? '',
            $detalle['cantidad'],
            $detalle['maquina'],
            $detalle['fecha_entrega'],
            $tipo_orden,
            $observaciones,
            'ingresado',
            $_SESSION['usuario']['id'], // Quien aprobó
            $cotizacion['id'],
            $detalle['observaciones'] ?? null,
            $creador_nombre // Guardamos el nombre del creador original
        ]);
        
        if (!$result) {
            $errorInfo = $stmt->errorInfo();
            throw new Exception('Error al insertar pedido: ' . $errorInfo[2]);
        }
        
        $pedidos_creados[] = [
            'id_pedido' => $id_pedido,
            'producto' => $detalle['arte']
        ];
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Pedidos generados correctamente',
        'pedidos' => $pedidos_creados,
        'total' => count($pedidos_creados)
    ]);
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error al generar pedidos: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>