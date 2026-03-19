<?php
// api/test_error.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';

echo "✅ Configuración cargada correctamente";
echo "<br>Conectando a BD...";

try {
    $stmt = $pdo->query("SELECT 1");
    echo "<br>✅ Conexión a BD exitosa";
    
    $stmt = $pdo->query("SELECT * FROM usuarios LIMIT 1");
    $usuario = $stmt->fetch();
    echo "<br>✅ Consulta a usuarios exitosa";
    echo "<br>Usuario encontrado: " . ($usuario ? $usuario['nombre_usuario'] : 'ninguno');
    
} catch (PDOException $e) {
    echo "<br>❌ Error en BD: " . $e->getMessage();
}
?>