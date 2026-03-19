<?php
// includes/auth.php
// Este archivo debe estar en TODAS las páginas para verificar permisos

function verificar_acceso($roles_permitidos = []) {
    // Verificar si hay sesión iniciada
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (!isset($_SESSION['usuario'])) {
        header('Location: /index.php');
        exit;
    }
    
    $usuario = $_SESSION['usuario'];
    
    // Admin tiene acceso a todo
    if ($usuario['rol'] === 'administrador') {
        return true;
    }
    
    // Si se especificaron roles permitidos
    if (!empty($roles_permitidos) && !in_array($usuario['rol'], $roles_permitidos)) {
        // Redirigir a página de error o al dashboard que le corresponda
        header('Location: /error_permiso.php');
        exit;
    }
    
    return true;
}

function obtener_sidebar_segun_rol($usuario) {
    $rol = $usuario['rol'];
    $menu = [];
    
    switch($rol) {
        case 'administrador':
            $menu = [
                ['url' => '/admin/dashboard.php', 'icono' => '📊', 'texto' => 'Dashboard Admin'],
                ['url' => '/admin/cotizaciones.php', 'icono' => '💰', 'texto' => 'Nueva Cotización'],
                ['url' => '/admin/cotizaciones_ingresadas.php', 'icono' => '📋', 'texto' => 'Pendientes'],
                ['url' => '/admin/historial_cotizaciones.php', 'icono' => '📚', 'texto' => 'Historial'],
                ['url' => '/admin/usuarios.php', 'icono' => '👥', 'texto' => 'Usuarios'],
                ['url' => '/admin/configuracion.php', 'icono' => '⚙️', 'texto' => 'Configuración']
            ];
            break;
            
        case 'recepcion':
            $menu = [
                ['url' => '/recepcion/dashboard.php', 'icono' => '📋', 'texto' => 'Dashboard'],
                ['url' => '/recepcion/cotizaciones.php', 'icono' => '💰', 'texto' => 'Nueva Cotización'],
                ['url' => '/recepcion/historial.php', 'icono' => '📚', 'texto' => 'Historial']
            ];
            break;
            
        case 'disenador':
            $menu = [
                ['url' => '/diseno/dashboard.php', 'icono' => '✏️', 'texto' => 'Dashboard Diseño']
            ];
            break;
            
        case 'impresion':
            $menu = [
                ['url' => '/impresion/dashboard.php', 'icono' => '🖨️', 'texto' => 'Dashboard Impresión']
            ];
            break;
            
        case 'acabados':
            $menu = [
                ['url' => '/acabados/dashboard.php', 'icono' => '🎨', 'texto' => 'Dashboard Acabados']
            ];
            break;
            
        case 'ruta':
            $menu = [
                ['url' => '/ruta/dashboard.php', 'icono' => '🚚', 'texto' => 'Dashboard Ruta']
            ];
            break;
    }
    
    return $menu;
}

function puede_editar_observaciones($usuario) {
    return in_array($usuario['rol'], ['administrador', 'recepcion', 'disenador', 'impresion', 'acabados', 'ruta']);
}

function puede_crear_cotizaciones($usuario) {
    return in_array($usuario['rol'], ['administrador', 'recepcion']);
}

function puede_aprobar_cotizaciones($usuario) {
    return $usuario['rol'] === 'administrador';
}
?>