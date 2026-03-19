<?php
// api/test_historial.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔍 Diagnóstico del Historial de Cotizaciones</h2>";

try {
    require_once __DIR__ . '/../config/database.php';
    
    // 1. Verificar conexión
    echo "<p>✅ Conexión a BD exitosa</p>";
    
    // 2. Verificar tabla cotizaciones
    $stmt = $pdo->query("SHOW TABLES LIKE 'cotizaciones'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Tabla 'cotizaciones' existe</p>";
        
        // Mostrar estructura
        $stmt = $pdo->query("DESCRIBE cotizaciones");
        echo "<h3>Estructura de cotizaciones:</h3>";
        echo "<pre>";
        print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
        echo "</pre>";
        
        // Mostrar datos
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM cotizaciones");
        $total = $stmt->fetch()['total'];
        echo "<p>Total de cotizaciones: $total</p>";
        
        if ($total > 0) {
            $stmt = $pdo->query("SELECT * FROM cotizaciones LIMIT 5");
            echo "<h3>Primeras 5 cotizaciones:</h3>";
            echo "<pre>";
            print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
            echo "</pre>";
        }
    } else {
        echo "<p style='color:red'>❌ Tabla 'cotizaciones' NO existe</p>";
    }
    
    // 3. Verificar tabla cotizacion_detalles
    $stmt = $pdo->query("SHOW TABLES LIKE 'cotizacion_detalles'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Tabla 'cotizacion_detalles' existe</p>";
        
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM cotizacion_detalles");
        $total = $stmt->fetch()['total'];
        echo "<p>Total de productos cotizados: $total</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}
?>