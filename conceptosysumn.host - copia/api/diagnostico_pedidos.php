<?php
// api/diagnostico_pedidos.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔍 Diagnóstico de la tabla pedidos</h2>";

try {
    require_once __DIR__ . '/../config/database.php';
    echo "✅ Conexión a BD exitosa<br><br>";
    
    // Mostrar estructura de la tabla pedidos
    echo "<h3>Estructura de la tabla 'pedidos':</h3>";
    $stmt = $pdo->query("DESCRIBE pedidos");
    $columnas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr><th>Columna</th><th>Tipo</th><th>Nulo</th><th>Default</th></tr>";
    foreach ($columnas as $col) {
        echo "<tr>";
        echo "<td><strong>" . $col['Field'] . "</strong></td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar específicamente las columnas que necesitamos
    echo "<h3>Verificación de columnas críticas:</h3>";
    $columnas_necesarias = [
        'id_pedido', 'cliente', 'destino', 'arte', 'material', 'medidas',
        'acabados', 'cantidad', 'maquina', 'fecha_entrega', 'tipo_orden',
        'observaciones', 'area_actual', 'usuario_creador_id',
        'cotizacion_origen_id', 'observaciones_cotizacion'
    ];
    
    $columnas_existentes = array_column($columnas, 'Field');
    
    echo "<ul>";
    foreach ($columnas_necesarias as $col) {
        if (in_array($col, $columnas_existentes)) {
            echo "<li style='color:green'>✅ Columna '$col' EXISTE</li>";
        } else {
            echo "<li style='color:red'>❌ Columna '$col' NO EXISTE</li>";
        }
    }
    echo "</ul>";
    
    // Mostrar las columnas que sobran (posibles nombres antiguos)
    echo "<h3>Columnas con nombres antiguos (posibles causas del error):</h3>";
    $nombres_antiguos = ['estado_pedido', 'estado', 'area'];
    foreach ($nombres_antiguos as $antiguo) {
        if (in_array($antiguo, $columnas_existentes)) {
            echo "<p style='color:orange'>⚠️ Encontrada columna antigua: <strong>$antiguo</strong></p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}
?>