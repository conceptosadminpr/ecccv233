<?php
// api/productos.php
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
        // Obtener todos los productos
        try {
            $stmt = $pdo->query("SELECT * FROM productos ORDER BY nombre");
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($productos);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al obtener productos']);
        }
        break;
        
    case 'POST':
        // Crear nuevo producto
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['nombre']) || empty($data['precio_base'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Nombre y precio base son requeridos']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO productos (nombre, precio_base, unidad, descripcion) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['nombre'],
                $data['precio_base'],
                $data['unidad'] ?? 'pieza',
                $data['descripcion'] ?? ''
            ]);
            
            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'message' => 'Producto creado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al crear producto: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear el producto']);
        }
        break;
        
    case 'PUT':
        // Actualizar producto
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        try {
            $stmt = $pdo->prepare("
                UPDATE productos SET 
                    nombre = ?,
                    precio_base = ?,
                    unidad = ?,
                    descripcion = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['nombre'],
                $data['precio_base'],
                $data['unidad'] ?? 'pieza',
                $data['descripcion'] ?? '',
                $id
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Producto actualizado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al actualizar producto: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el producto']);
        }
        break;
        
    case 'DELETE':
        // Eliminar producto
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['error' => 'Producto no encontrado']);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Producto eliminado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al eliminar producto: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar el producto']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
?>