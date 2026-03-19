<?php
// api/maquinas.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Obtener todas las máquinas
        try {
            $stmt = $pdo->query("SELECT * FROM maquinas ORDER BY nombre");
            $maquinas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($maquinas);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al obtener máquinas']);
        }
        break;
        
    case 'POST':
        // Crear nueva máquina
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['nombre'])) {
            http_response_code(400);
            echo json_encode(['error' => 'El nombre es requerido']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO maquinas (nombre, tipo, costo_operativo, estado) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['nombre'],
                $data['tipo'] ?? '',
                $data['costo_operativo'] ?? 0,
                $data['estado'] ?? 'activa'
            ]);
            
            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'message' => 'Máquina creada correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al crear máquina: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear la máquina']);
        }
        break;
        
    case 'PUT':
        // Actualizar máquina
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        try {
            $stmt = $pdo->prepare("
                UPDATE maquinas SET 
                    nombre = ?,
                    tipo = ?,
                    costo_operativo = ?,
                    estado = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['nombre'],
                $data['tipo'] ?? '',
                $data['costo_operativo'] ?? 0,
                $data['estado'] ?? 'activa',
                $id
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Máquina actualizada correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al actualizar máquina: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar la máquina']);
        }
        break;
        
    case 'DELETE':
        // Eliminar máquina
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM maquinas WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['error' => 'Máquina no encontrada']);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Máquina eliminada correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al eliminar máquina: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar la máquina']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
?>