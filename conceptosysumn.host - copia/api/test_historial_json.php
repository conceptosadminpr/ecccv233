<?php
// api/test_historial_json.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔍 Prueba del endpoint historial_cotizaciones.php</h2>";

try {
    require_once __DIR__ . '/../config/database.php';
    
    echo "<p>✅ Conexión a BD exitosa</p>";
    
    // Hacer la misma consulta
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
    
    echo "<p>✅ Consulta exitosa</p>";
    echo "<p>Total de cotizaciones: <strong>" . count($cotizaciones) . "</strong></p>";
    
    if (count($cotizaciones) > 0) {
        echo "<h3>Primeras 3 cotizaciones:</h3>";
        echo "<pre>";
        print_r(array_slice($cotizaciones, 0, 3));
        echo "</pre>";
        
        echo "<h3>Probando json_encode:</h3>";
        $json = json_encode($cotizaciones);
        if ($json === false) {
            echo "<p style='color:red'>❌ Error al generar JSON: " . json_last_error_msg() . "</p>";
        } else {
            echo "<p style='color:green'>✅ JSON generado correctamente (" . strlen($json) . " caracteres)</p>";
            echo "<textarea rows='15' cols='100' style='font-family: monospace;'>" . htmlspecialchars(substr($json, 0, 2000)) . "...</textarea>";
        }
    } else {
        echo "<p style='color:orange'>⚠️ No hay cotizaciones en la base de datos</p>";
    }
    
    // Probar el endpoint directamente
    echo "<h3>Probando el endpoint historial_cotizaciones.php</h3>";
    echo "<p>Haz clic en este enlace: <a href='historial_cotizaciones.php' target='_blank'>ver historial_cotizaciones.php</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>