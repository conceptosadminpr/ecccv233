<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body>
    <div id="app">
        <h1>Dashboard</h1>
        <p>Usuario: @{{ usuario?.nombre_usuario }}</p>
        <p>Rol: @{{ usuario?.rol }}</p>
        <p>Estado: @{{ estado }}</p>
        <button @click="cargarPermisos">Probar API</button>
        <pre>@{{ resultado }}</pre>
    </div>

    <script>
    const { createApp, ref } = Vue;
    
    createApp({
        setup() {
            const usuario = ref(<?php echo json_encode($usuario); ?>);
            const estado = ref('Listo');
            const resultado = ref(null);
            
            const cargarPermisos = async () => {
                try {
                    estado.value = 'Cargando...';
                    const res = await fetch('api/mis-permisos.php');
                    const data = await res.json();
                    resultado.value = data;
                    estado.value = 'Completado';
                } catch (err) {
                    estado.value = 'Error: ' + err.message;
                    resultado.value = err;
                }
            };
            
            return {
                usuario,
                estado,
                resultado,
                cargarPermisos
            };
        }
    }).mount('#app');
    </script>
</body>
</html>