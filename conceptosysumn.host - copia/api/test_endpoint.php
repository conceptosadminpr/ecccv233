<?php
// api/test_endpoint.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔍 Diagnóstico de API</h2>";

try {
    require_once __DIR__ . '/../config/database.php';
    echo "✅ Conexión a BD exitosa<br>";
    
    // Verificar tabla cotizaciones
    $stmt = $pdo->query("SHOW TABLES LIKE 'cotizaciones'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'cotizaciones' existe<br>";
    } else {
        echo "❌ Tabla 'cotizaciones' NO existe<br>";
    }
    
    // Verificar tabla cotizacion_detalles
    $stmt = $pdo->query("SHOW TABLES LIKE 'cotizacion_detalles'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'cotizacion_detalles' existe<br>";
        
        // Mostrar estructura
        $stmt = $pdo->query("DESCRIBE cotizacion_detalles");
        echo "<h3>Estructura de cotizacion_detalles:</h3>";
        echo "<pre>";
        print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
        echo "</pre>";
    } else {
        echo "❌ Tabla 'cotizacion_detalles' NO existe<br>";
    }
    
    // Probar inserción de prueba
    echo "<h3>Prueba de inserción:</h3>";
    $test_id = 'TEST-' . date('YmdHis');
    $stmt = $pdo->prepare("INSERT INTO cotizaciones (id_cotizacion, cliente, destino, subtotal, impuestos, total, usuario_creador_id, estado) VALUES (?, 'Test', 'Test', 0, 0, 0, 1, 'ingresado')");
    $result = $stmt->execute([$test_id]);
    
    if ($result) {
        echo "✅ Inserción de prueba exitosa<br>";
        $id = $pdo->lastInsertId();
        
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