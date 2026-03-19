<?php
// test_conexion.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Prueba de conexión a base de datos</h2>";

// Tus datos - REEMPLÁZALOS CON LOS CORRECTOS
$host = 'localhost';
$dbname = 'concept_sistema_pedidos';      // EL QUE VISTE EN CPANEL
$username = 'concept_sistema_user';         // EL USUARIO EXACTO
$password = 'LA_CONTRASEÑA_QUE_PUSISTE';    // LA CONTRASEÑA

echo "<h3>📊 Datos configurados:</h3>";
echo "<pre>";
echo "Host: $host\n";
echo "Base de datos: $dbname\n";
echo "Usuario: $username\n";
echo "Contraseña: " . str_repeat('*', strlen($password)) . "\n";
echo "</pre>";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "<p style='color:green; font-weight:bold;'>✅ ¡Conexión exitosa!</p>";
    
    // Probar consulta simple
    $stmt = $pdo->query("SHOW TABLES");
    $tablas = $stmt->fetchAll();
    
    echo "<h3>📋 Tablas encontradas:</h3>";
    if (count($tablas) > 0) {
        echo "<ul>";
        foreach ($tablas as $tabla) {
            echo "<li>" . current($tabla) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No hay tablas en la base de datos</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red; font-weight:bold;'>❌ Error de conexión:</p>";
    echo "<p>" . $e->getMessage() . "</p>";
    
    // Ayuda adicional según el error
    $errorMsg = $e->getMessage();
    if (strpos($errorMsg, 'Access denied') !== false) {
        echo "<p style='color:orange;'>🔐 Posible causa: Usuario o contraseña incorrectos</p>";
    } elseif (strpos($errorMsg, 'Unknown database') !== false) {
        echo "<p style='color:orange;'>🗄️ Posible causa: El nombre de la base de datos es incorrecto</p>";
    } elseif (strpos($errorMsg, 'Connection refused') !== false) {
        echo "<p style='color:orange;'>🌐 Posible causa: El host no es 'localhost' (prueba con 127.0.0.1)</p>";
    }
}
?>