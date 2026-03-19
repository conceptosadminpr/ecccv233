<?php
// api/perfil.php
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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
$usuario_id = $_SESSION['usuario']['id'];

try {
    $pdo->beginTransaction();
    
    // CAMBIAR NOMBRE
    if (!empty($data['nuevo_nombre']) && $data['nuevo_nombre'] !== $_SESSION['usuario']['nombre_usuario']) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ? AND id != ?");
        $stmt->execute([$data['nuevo_nombre'], $usuario_id]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'El nombre de usuario ya existe']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre_usuario = ? WHERE id = ?");
        $stmt->execute([$data['nuevo_nombre'], $usuario_id]);
        $_SESSION['usuario']['nombre_usuario'] = $data['nuevo_nombre'];
    }
    
    // CAMBIAR CONTRASEÑA
    if (!empty($data['nueva_contrasena'])) {
        if (empty($data['contrasena_actual'])) {
            http_response_code(400);
            echo json_encode(['error' => 'La contraseña actual es requerida']);
            exit;
        }
        
        $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
        $stmt->execute([$usuario_id]);
        $usuario = $stmt->fetch();
        
        if ($usuario['contrasena'] !== $data['contrasena_actual']) {
            http_response_code(400);
            echo json_encode(['error' => 'La contraseña actual es incorrecta']);
            exit;
        }
        
        if (strlen($data['nueva_contrasena']) < 6) {
            http_response_code(400);
            echo json_encode(['error' => 'La nueva contraseña debe tener al menos 6 caracteres']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
        $stmt->execute([$data['nueva_contrasena'], $usuario_id]);
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Perfil actualizado correctamente'
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error en perfil.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error del servidor']);
}
?>