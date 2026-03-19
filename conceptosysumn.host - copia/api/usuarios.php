<?php
// api/usuarios.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        try {
            $stmt = $pdo->query("SELECT id, nombre_usuario, rol, activo, fecha_registro, ultimo_acceso FROM usuarios ORDER BY id");
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($usuarios);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al obtener usuarios']);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['nombre_usuario']) || empty($data['contrasena']) || empty($data['rol'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan datos requeridos']);
            exit;
        }
        
        if (strlen($data['contrasena']) < 6) {
            http_response_code(400);
            echo json_encode(['error' => 'La contraseña debe tener al menos 6 caracteres']);
            exit;
        }
        
        try {
            // Verificar si el usuario ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ?");
            $stmt->execute([$data['nombre_usuario']]);
            if ($stmt->fetch()) {
                http_response_code(400);
                echo json_encode(['error' => 'El nombre de usuario ya existe']);
                exit;
            }
            
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, contrasena, rol, activo) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $data['nombre_usuario'],
                $data['contrasena'],
                $data['rol'],
                $data['activo'] ?? 1
            ]);
            
            echo json_encode([
                'success' => true,
                'id' => $pdo->lastInsertId(),
                'message' => 'Usuario creado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear el usuario']);
        }
        break;
        
    case 'PUT':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        try {
            $updates = [];
            $params = [];
            
            if (!empty($data['nombre_usuario'])) {
                // Verificar que el nombre no exista ya
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ? AND id != ?");
                $stmt->execute([$data['nombre_usuario'], $id]);
                if ($stmt->fetch()) {
                    http_response_code(400);
                    echo json_encode(['error' => 'El nombre de usuario ya existe']);
                    exit;
                }
                $updates[] = "nombre_usuario = ?";
                $params[] = $data['nombre_usuario'];
            }
            
            if (!empty($data['contrasena'])) {
                if (strlen($data['contrasena']) < 6) {
                    http_response_code(400);
                    echo json_encode(['error' => 'La contraseña debe tener al menos 6 caracteres']);
                    exit;
                }
                $updates[] = "contrasena = ?";
                $params[] = $data['contrasena'];
            }
            
            if (!empty($data['rol'])) {
                $updates[] = "rol = ?";
                $params[] = $data['rol'];
            }
            
            if (isset($data['activo'])) {
                $updates[] = "activo = ?";
                $params[] = $data['activo'] ? 1 : 0;
            }
            
            if (empty($updates)) {
                http_response_code(400);
                echo json_encode(['error' => 'No hay datos para actualizar']);
                exit;
            }
            
            $params[] = $id;
            $sql = "UPDATE usuarios SET " . implode(', ', $updates) . " WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            echo json_encode([
                'success' => true,
                'message' => 'Usuario actualizado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al actualizar usuario: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el usuario']);
        }
        break;
        
    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID no proporcionado']);
            exit;
        }
        
        // No permitir eliminar al propio usuario
        if ($id == $_SESSION['usuario']['id']) {
            http_response_code(400);
            echo json_encode(['error' => 'No puedes eliminarte a ti mismo']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['error' => 'Usuario no encontrado']);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Usuario eliminado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error al eliminar usuario: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar el usuario']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
?>