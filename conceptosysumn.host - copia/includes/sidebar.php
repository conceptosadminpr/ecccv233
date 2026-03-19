<?php
// includes/sidebar.php
if (!isset($usuario)) {
    $usuario = $_SESSION['usuario'];
}

// Detectar qué página estamos viendo
$pagina_actual = basename($_SERVER['PHP_SELF']);
$carpeta_actual = basename(dirname($_SERVER['PHP_SELF']));

// Definir qué items mostrar según la página
$mostrar_usuarios = ($carpeta_actual === 'admin' && $pagina_actual !== 'dashboard.php');
$mostrar_configuracion = ($carpeta_actual === 'admin');
?>
<div class="sidebar" :class="{ collapsed: sidebarCollapsed }">
    <div class="sidebar-toggle" @click="toggleSidebar">
        <span>{{ sidebarCollapsed ? '→' : '←' }}</span>
    </div>
    
    <div class="sidebar-header">
        <h2>Mi Aplicación</h2>
        <p><?php 
            $roles = [
                'administrador' => 'Administrador',
                'recepcion' => 'Recepción',
                'disenador' => 'Diseño',
                'impresion' => 'Impresión',
                'acabados' => 'Acabados',
                'ruta' => 'Ruta'
            ];
            echo $roles[$usuario['rol']] ?? ucfirst($usuario['rol']);
        ?></p>
    </div>
    
    <div class="sidebar-menu">
        <!-- SECCIÓN PRINCIPAL (siempre visible) -->
        <div class="menu-section">
            <div class="menu-section-title">PRINCIPAL</div>
            <?php if($usuario['rol'] === 'administrador'): ?>
                <a href="/admin/dashboard.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'dashboard.php' && $carpeta_actual === 'admin' ? 'active' : ''; ?>">
                        <span class="icon">📊</span>
                        <span>Dashboard</span>
                    </div>
                </a>
            <?php elseif($usuario['rol'] === 'recepcion'): ?>
                <a href="/recepcion/dashboard.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'dashboard.php' && $carpeta_actual === 'recepcion' ? 'active' : ''; ?>">
                        <span class="icon">📋</span>
                        <span>Dashboard</span>
                    </div>
                </a>
            <?php endif; ?>
        </div>
        
        <!-- SECCIÓN COTIZACIONES (solo admin y recepcion) -->
        <?php if(in_array($usuario['rol'], ['administrador', 'recepcion'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">COTIZACIONES</div>
            <?php if($usuario['rol'] === 'administrador'): ?>
                <a href="/admin/cotizaciones.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'cotizaciones.php' ? 'active' : ''; ?>">
                        <span class="icon">💰</span>
                        <span>Nueva Cotización</span>
                    </div>
                </a>
                <a href="/admin/cotizaciones_ingresadas.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'cotizaciones_ingresadas.php' ? 'active' : ''; ?>">
                        <span class="icon">📋</span>
                        <span>Pendientes</span>
                    </div>
                </a>
                <a href="/admin/historial_cotizaciones.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'historial_cotizaciones.php' ? 'active' : ''; ?>">
                        <span class="icon">📚</span>
                        <span>Historial</span>
                    </div>
                </a>
            <?php else: ?>
                <a href="/recepcion/cotizaciones.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'cotizaciones.php' ? 'active' : ''; ?>">
                        <span class="icon">💰</span>
                        <span>Nueva Cotización</span>
                    </div>
                </a>
                <a href="/recepcion/historial.php" class="menu-link">
                    <div class="menu-item <?php echo $pagina_actual === 'historial.php' ? 'active' : ''; ?>">
                        <span class="icon">📚</span>
                        <span>Historial</span>
                    </div>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- SECCIÓN FLUJO DE TRABAJO (para áreas de producción) -->
        <?php if(in_array($usuario['rol'], ['disenador', 'impresion', 'acabados', 'ruta'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">FLUJO DE TRABAJO</div>
            <?php if($usuario['rol'] === 'disenador'): ?>
                <a href="/diseno/dashboard.php" class="menu-link">
                    <div class="menu-item active">
                        <span class="icon">✏️</span>
                        <span>Diseño</span>
                    </div>
                </a>
            <?php elseif($usuario['rol'] === 'impresion'): ?>
                <a href="/impresion/dashboard.php" class="menu-link">
                    <div class="menu-item active">
                        <span class="icon">🖨️</span>
                        <span>Impresión</span>
                    </div>
                </a>
            <?php elseif($usuario['rol'] === 'acabados'): ?>
                <a href="/acabados/dashboard.php" class="menu-link">
                    <div class="menu-item active">
                        <span class="icon">🎨</span>
                        <span>Acabados</span>
                    </div>
                </a>
            <?php elseif($usuario['rol'] === 'ruta'): ?>
                <a href="/ruta/dashboard.php" class="menu-link">
                    <div class="menu-item active">
                        <span class="icon">🚚</span>
                        <span>Ruta</span>
                    </div>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- SECCIÓN ADMINISTRACIÓN (solo admin, con lógica condicional) -->
        <?php if($usuario['rol'] === 'administrador'): ?>
        <div class="menu-section">
            <div class="menu-section-title">ADMINISTRACIÓN</div>
            
            <!-- Usuarios: solo visible en páginas que NO son dashboard -->
            <?php if($pagina_actual !== 'dashboard.php'): ?>
            <a href="/admin/usuarios.php" class="menu-link">
                <div class="menu-item <?php echo $pagina_actual === 'usuarios.php' ? 'active' : ''; ?>">
                    <span class="icon">👥</span>
                    <span>Usuarios</span>
                </div>
            </a>
            <?php endif; ?>
            
            <!-- Configuración: visible en todas las páginas de admin -->
            <a href="/admin/configuracion.php" class="menu-link">
                <div class="menu-item <?php echo $pagina_actual === 'configuracion.php' ? 'active' : ''; ?>">
                    <span class="icon">⚙️</span>
                    <span>Configuración</span>
                </div>
            </a>
        </div>
        <?php endif; ?>
        
        <!-- SECCIÓN CUENTA (siempre visible) -->
        <div class="menu-section">
            <div class="menu-section-title">CUENTA</div>
            <div class="menu-item" onclick="abrirModalPerfil()">
                <span class="icon">👤</span>
                <span>Mi Perfil</span>
            </div>
            <div class="menu-item" onclick="cerrarSesion()">
                <span class="icon">🚪</span>
                <span>Cerrar Sesión</span>
            </div>
        </div>
    </div>
</div>

<script>
function cerrarSesion() {
    fetch('/api/logout.php', { method: 'POST' })
        .then(() => window.location.href = '/index.php');
}

function abrirModalPerfil() {
    if (typeof window.abrirModalPerfilGlobal === 'function') {
        window.abrirModalPerfilGlobal();
    } else {
        // Buscar el método en el componente Vue
        const app = document.querySelector('#app').__vue_app__;
        if (app && app._instance) {
            app._instance.proxy.abrirModalPerfil();
        }
    }
}
</script>