<?php
// api/test_cotizacion.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔍 Prueba de creación de cotización</h2>";

try {
    require_once __DIR__ . '/../config/database.php';
    echo "✅ Conexión a BD exitosa<br>";
    
    // Verificar tablas
    $tables = ['cotizaciones', 'cotizacion_detalles'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabla '$table' existe<br>";
        } else {
            echo "❌ Tabla '$table' NO existe<br>";
        }
    }
    
    // Probar inserción simple
    echo "<h3>Probando inserción de prueba:</h3>";
    $test_id = 'TEST-' . date('YmdHis');
    $stmt = $pdo->prepare("INSERT INTO cotizaciones (id_cotizacion, cliente, destino, subtotal, impuestos, total, usuario_creador_id, estado) VALUES (?, 'Test', 'Test', 0, 0, 0, 1, 'ingresado')");
    $result = $stmt->execute([$test_id]);
    
    if ($result) {
        echo "✅ Inserción de prueba exitosa<br>";
        $id = $pdo->lastInsertId();
        echo "ID generado: $id<br>";
        
        // Limpiar
        $pdo->prepare("DELETE FROM cotizaciones WHERE id = ?")->execute([$id]);
        echo "✅ Registro de prueba eliminado<br>";
    } else {
        echo "❌ Error en inserción de prueba<br>";
        print_r($stmt->errorInfo());
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>