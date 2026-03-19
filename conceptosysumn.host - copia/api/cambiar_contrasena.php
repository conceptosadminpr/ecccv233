<?php
// api/cambiar_contrasena.php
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

if (empty($data['contrasena_actual']) || empty($data['nueva_contrasena'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
    exit;
}

if (strlen($data['nueva_contrasena']) < 6) {
    http_response_code(400);
    echo json_encode(['error' => 'La nueva contraseña debe tener al menos 6 caracteres']);
    exit;
}

try {
    // Obtener usuario actual
    $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario']['id']]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        http_response_code(404);
        echo json_encode(['error' => 'Usuario no encontrado']);
        exit;
    }

    // Verificar contraseña actual
    if ($usuario['contrasena'] !== $data['contrasena_actual']) {
        http_response_code(401);
        echo json_encode(['error' => 'Contraseña actual incorrecta']);
        exit;
    }

    // Actualizar contraseña
    $stmt = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
    $stmt->execute([$data['nueva_contrasena'], $_SESSION['usuario']['id']]);

    echo json_encode([
        'success' => true,
        'message' => 'Contraseña actualizada correctamente'
    ]);

} catch (PDOException $e) {
    error_log("Error al cambiar contraseña: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al cambiar la contraseña']);
}
?>