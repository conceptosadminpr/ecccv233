<?php
// api/mis-permisos.php
header('Content-Type: application/json');
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

$usuario = $_SESSION['usuario'];
$rol = $usuario['rol'];

// Si es administrador, devolver todos los permisos
if ($rol === 'administrador') {
    echo json_encode([
        'usuario' => $usuario,
        'permisos' => ['*'],
        'rol' => $rol
    ]);
    exit;
}

// Para otros roles, necesitamos consultar la base de datos
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("
        SELECT p.nombre FROM roles_permisos rp
        JOIN permisos p ON rp.permiso_id = p.id
        WHERE rp.rol = ?
    ");
    $stmt->execute([$rol]);
    $permisos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode([
        'usuario' => $usuario,
        'permisos' => $permisos,
        'rol' => $rol
    ]);
    
} catch (PDOException $e) {
    error_log("Error en permisos: " . $e->getMessage());
    echo json_encode([
        'usuario' => $usuario,
        'permisos' => [],
        'rol' => $rol
    ]);
}
?>