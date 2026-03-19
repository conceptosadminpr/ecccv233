<?php
// config/database.php
// Configuración de conexión a la base de datos MySQL
// Fecha: 2026-03-11
// Sistema: Conceptos y Suministros

// ============================================
// DATOS DE CONEXIÓN - ¡CAMBIA ESTOS VALORES!
// ============================================

// Host de la base de datos (siempre 'localhost' en cPanel)
$host = 'localhost';

// Nombre de la base de datos (el que creaste en cPanel, ej: 'concept_sistema_pedidos')
$dbname = 'concept_sistema_pedidos';

// Usuario de la base de datos (el que creaste en cPanel, ej: 'concept_sistema_user')
$username = 'concept_admin_pedidos';

// Contraseña del usuario (la que elegiste al crear el usuario)
$password = 'sistemaadmin99';

// ============================================
// CONEXIÓN CON PDO
// ============================================

try {
    // Opciones adicionales de PDO para seguridad y rendimiento
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // Lanza excepciones en errores
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Devuelve arrays asociativos
        PDO::ATTR_EMULATE_PREPARES => false,              // Usa consultas preparadas reales
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4" // Caracteres especiales
    ];
    
    // Crear la conexión
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    
    // Comentar en producción, útil para depuración
    // error_log("✅ Conexión a BD exitosa: $dbname");
    
} catch (PDOException $e) {
    // Registrar el error en el log del servidor
    error_log("❌ Error de conexión a BD: " . $e->getMessage());
    error_log("   Host: $host, DB: $dbname, User: $username");
    
    // Devolver error JSON para APIs
    header('Content-Type: application/json');
    http_response_code(500);
    
    // En producción, no des detalles del error al cliente
    echo json_encode([
        'error' => 'Error de conexión a la base de datos',
        'code' => 'DB_CONNECTION_ERROR'
    ]);
    
    // Terminar la ejecución
    exit;
}

// ============================================
// FUNCIÓN DE AYUDA PARA CONSULTAS
// ============================================

/**
 * Función helper para ejecutar consultas SQL de manera segura
 * Uso: $resultado = db_query("SELECT * FROM usuarios WHERE id = ?", [$id]);
 */
function db_query($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Error en consulta SQL: " . $e->getMessage());
        error_log("SQL: " . $sql);
        throw $e;
    }
}

/**
 * Función para obtener un solo registro
 */
function db_fetch_one($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetch();
}

/**
 * Función para obtener todos los registros
 */
function db_fetch_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Función para insertar y obtener el ID
 */
function db_insert($sql, $params = []) {
    global $pdo;
    db_query($sql, $params);
    return $pdo->lastInsertId();
}

/**
 * Función para verificar si la conexión está activa
 */
function db_check_connection() {
    global $pdo;
    try {
        $pdo->query("SELECT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// ============================================
// VERIFICACIÓN RÁPIDA (opcional - comentar en producción)
// ============================================

/*
if (db_check_connection()) {
    error_log("✅ Conexión a BD verificada correctamente");
} else {
    error_log("❌ No se pudo verificar la conexión a BD");
}
*/

?>