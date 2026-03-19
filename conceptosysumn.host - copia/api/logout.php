<?php
// api/logout.php
// Endpoint para cerrar sesión

// Permitir peticiones desde cualquier origen (para desarrollo)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Si es una petición OPTIONS (preflight), terminar aquí
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Iniciar sesión
session_start();

// Registrar quién está cerrando sesión (opcional, para logs)
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario']['nombre_usuario'];
    error_log("🔓 Cerrando sesión para: $usuario");
}

// Destruir la sesión
session_destroy();

// Devolver respuesta exitosa
echo json_encode([
    'success' => true,
    'message' => 'Sesión cerrada correctamente'
]);
?><?php
// api/logout.php
// Endpoint para cerrar sesión

// Permitir peticiones desde cualquier origen (para desarrollo)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Si es una petición OPTIONS (preflight), terminar aquí
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Iniciar sesión
session_start();

// Registrar quién está cerrando sesión (opcional, para logs)
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario']['nombre_usuario'];
    error_log("🔓 Cerrando sesión para: $usuario");
}

// Destruir la sesión
session_destroy();

// Devolver respuesta exitosa
echo json_encode([
    'success' => true,
    'message' => 'Sesión cerrada correctamente'
]);
?>