<?php
// api/login.php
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

require_once __DIR__ . '/../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['nombre_usuario']) || empty($data['contrasena'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña requeridos']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ? AND activo = 1");
    $stmt->execute([$data['nombre_usuario']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Credenciales incorrectas']);
        exit;
    }

    // Comparar contraseña (texto plano por ahora)
    if ($usuario['contrasena'] !== $data['contrasena']) {
        http_response_code(401);
        echo json_encode(['error' => 'Credenciales incorrectas']);
        exit;
    }

    // INICIAR SESIÓN CORRECTAMENTE
    session_start();
    $_SESSION['usuario'] = [
        'id' => $usuario['id'],
        'nombre_usuario' => $usuario['nombre_usuario'],
        'rol' => $usuario['rol']
    ];
    session_write_close();

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'usuario' => [
            'id' => $usuario['id'],
            'nombre_usuario' => $usuario['nombre_usuario'],
            'rol' => $usuario['rol']
        ]
    ]);

} catch (PDOException $e) {
    error_log("Error en login: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error del servidor']);
}
?>