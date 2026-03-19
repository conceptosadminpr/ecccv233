<?php
// includes/funciones.php
// Funciones auxiliares para toda la aplicación

/**
 * Sanitiza una cadena para evitar inyección XSS
 */
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica si el usuario está autenticado
 */
function estaAutenticado() {
    return isset($_SESSION['usuario']);
}

/**
 * Redirige a una URL si no está autenticado
 */
function requiereAutenticacion() {
    if (!estaAutenticado()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Obtiene el usuario actual de la sesión
 */
function usuarioActual() {
    return $_SESSION['usuario'] ?? null;
}

/**
 * Genera una respuesta JSON y termina la ejecución
 */
function respuestaJSON($datos, $codigo = 200) {
    http_response_code($codigo);
    header('Content-Type: application/json');
    echo json_encode($datos);
    exit;
}

/**
 * Registra un mensaje en el archivo de log
 */
function logError($mensaje) {
    error_log(date('[Y-m-d H:i:s] ') . $mensaje . PHP_EOL, 3, __DIR__ . '/../logs/error.log');
}
?>