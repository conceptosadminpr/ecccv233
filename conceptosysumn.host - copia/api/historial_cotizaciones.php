<?php
// api/historial_cotizaciones.php
// Este archivo DEBE devolver SOLO JSON. NADA de HTML.

// --- Configuración inicial para depuración (QUITAR en producción si no hay errores) ---
// Con estas líneas, cualquier error PHP se convertirá en JSON, no en HTML.
ini_set('display_errors', 1); // Cambiar a 0 en producción
ini_set('display_startup_errors', 1); // Cambiar a 0 en producción
error_reporting(E_ALL);

// --- Cabeceras HTTP ---
// Es CRITICAL que estas sean las primeras en enviarse.
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

// --- Manejo de solicitud OPTIONS (Preflight) ---
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// --- Inicio de sesión y autenticación ---
session_start();
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

// --- Conexión a la base de datos ---
require_once __DIR__ . '/../config/database.php';

// --- Lógica principal: Obtener datos ---
try {
    // Esta es la consulta que YA FUNCIONA según tu test
    $sql = "SELECT 
                c.*,
                u.nombre_usuario as creador,
                u2.nombre_usuario as aprobador,
                (SELECT COUNT(*) FROM cotizacion_detalles WHERE cotizacion_id = c.id) as total_productos
            FROM cotizaciones c
            LEFT JOIN usuarios u ON c.usuario_creador_id = u.id
            LEFT JOIN usuarios u2 ON c.aprobado_por = u2.id
            ORDER BY c.fecha_creacion DESC";
    
    $stmt = $pdo->query($sql);
    $cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Asegurar que sea un array, incluso si está vacío
    if (!$cotizaciones) {
        $cotizaciones = [];
    }
    
    // --- Devolver los datos como JSON ---
    echo json_encode($cotizaciones);
    // IMPORTANTE: No debe haber NADA después de esto, ni siquiera un espacio en blanco.
    exit; 

} catch (PDOException $e) {
    // --- Manejo de errores de BD ---
    error_log("Error en historial_cotizaciones.php: " . $e->getMessage());
    http_response_code(500);
    // Devolvemos el error como JSON, para que el frontend pueda entenderlo
    echo json_encode(['error' => 'Error al cargar el historial: ' . $e->getMessage()]);
    exit;
} catch (Exception $e) {
    // --- Manejo de cualquier otro error ---
    error_log("Error genérico en historial_cotizaciones.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error inesperado del servidor.']);
    exit;
}
?>