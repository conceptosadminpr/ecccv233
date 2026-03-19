<?php
// recepcion/dashboard.php
session_start();
require_once __DIR__ . '/../includes/auth.php';
verificar_acceso(['administrador', 'recepcion']);

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Recepción - Conceptos y Suministros</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <?php include __DIR__ . '/../includes/sidebar-styles.php'; ?>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            height: 100vh;
            overflow: hidden;
        }
        
        #app {
            height: 100vh;
            display: flex;
        }
        
        /* ===== SIDEBAR RETRÁCTIL ===== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow-y: auto;
            height: 100vh;
            position: relative;
            z-index: 10;
        }
        
        .sidebar.collapsed {
            width: 80px;
        }
        
        .sidebar.collapsed .sidebar-header h2,
        .sidebar.collapsed .sidebar-header p,
        .sidebar.collapsed .menu-item span:not(.icon),
        .sidebar.collapsed .menu-section-title {
            display: none;
        }
        
        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 12px 0;
        }
        
        .sidebar.collapsed .menu-item .icon {
            margin-right: 0;
            font-size: 1.5em;
        }
        
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            right: -12px;
            width: 24px;
            height: 24px;
            background: #f97316;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            background: #ea580c;
            transform: scale(1.1);
        }
        
        .sidebar-toggle span {
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        
        .sidebar-header {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed .sidebar-header {
            padding: 30px 0;
            text-align: center;
        }
        
        .sidebar-header h2 {
            font-size: 1.5em;
            color: #fff;
            font-weight: 600;
            margin-bottom: 4px;
            white-space: nowrap;
        }
        
        .sidebar-header p {
            font-size: 0.85em;
            color: #94a3b8;
            white-space: nowrap;
        }
        
        .sidebar-menu {
            flex: 1;
            padding: 24px 16px;
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed .sidebar-menu {
            padding: 24px 0;
        }
        
        .menu-section {
            margin-bottom: 32px;
        }
        
        .menu-section-title {
            font-size: 0.7em;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #f97316;
            font-weight: 600;
            margin-bottom: 16px;
            padding-left: 12px;
            transition: all 0.3s ease;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #cbd5e0;
            font-size: 0.95em;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        
        .menu-item:hover {
            background: rgba(249, 115, 22, 0.2);
            color: white;
        }
        
        .menu-item.active {
            background: linear-gradient(90deg, #f97316, #ea580c);
            color: white;
            box-shadow: 0 8px 16px -4px rgba(249, 115, 22, 0.4);
        }
        
        .menu-item .icon {
            margin-right: 12px;
            font-size: 1.2em;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed .menu-item .icon {
            margin-right: 0;
        }
        
        .menu-link {
            text-decoration: none;
            color: inherit;
            display: block;
            width: 100%;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }
        
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 16px 24px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }
        
        .breadcrumb {
            color: #64748b;
            font-size: 1em;
            font-weight: 500;
        }
        
        .breadcrumb span {
            color: #1e293b;
            font-weight: 600;
            background: linear-gradient(135deg, #f97316, #ea580c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            position: relative;
        }
        
        .user-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .user-name {
            font-weight: 500;
            color: #1e293b;
        }
        
        .user-role {
            font-size: 0.7em;
            color: #f97316;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .user-menu {
            position: absolute;
            top: 50px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 8px 0;
            min-width: 200px;
            z-index: 1000;
            border: 1px solid #e2e8f0;
        }
        
        .user-menu-item {
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .user-menu-item:hover {
            background: #f1f5f9;
        }
        
        .user-menu-item.logout {
            color: #ef4444;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Estados Grid - FLUJO COMPLETO */
        .estados-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }
        
        .estado-card {
            background: white;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .estado-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.1);
            border-color: #f97316;
        }
        
        .estado-card.active {
            border-color: #f97316;
            background: linear-gradient(135deg, #fff7ed, #ffffff);
        }
        
        .estado-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .estado-icon {
            font-size: 1.8em;
        }
        
        .estado-count {
            font-size: 1.5em;
            font-weight: 700;
            color: #1e293b;
        }
        
        .estado-label {
            color: #64748b;
            font-size: 0.85em;
            font-weight: 500;
        }
        
        .estado-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        
        /* Filtros */
        .filters-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            align-items: center;
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-box::before {
            content: '🔍';
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.5;
        }
        
        .search-box input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.2s ease;
            background: white;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }
        
        .filter-select {
            padding: 14px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            min-width: 180px;
            cursor: pointer;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Tabla */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }
        
        .pedidos-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1300px;
        }
        
        .pedidos-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .pedidos-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .pedidos-table tbody tr:hover td {
            background: #f8fafc;
        }
        
        /* Badges de estado */
        .estado-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            color: white;
            display: inline-block;
        }
        
        .estado-ingresado { background: #3b82f6; }
        .estado-diseno { background: #f59e0b; }
        .estado-impresion { background: #8b5cf6; }
        .estado-acabados { background: #ec4899; }
        .estado-ruta { background: #14b8a6; }
        .estado-recepcion { background: #f97316; }
        .estado-entregado { background: #10b981; }
        
        /* Badges de tipo */
        .id-cell {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .tipo-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7em;
            font-weight: 600;
            display: inline-block;
        }
        
        .tipo-cot { 
            background: #667eea; 
            color: white; 
        }
        
        .tipo-urgente { 
            background: #ef4444; 
            color: white; 
            animation: pulse 1.5s infinite;
        }
        
        .tipo-express { 
            background: #f59e0b; 
            color: white; 
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1em;
        }
        
        .btn-action:hover {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-avanzar:hover { background: #10b981; }
        .btn-editar:hover { background: #3b82f6; }
        .btn-eliminar:hover { background: #ef4444; }
        
        /* Celda de creación */
        .creacion-cell {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }
        
        .creacion-hora {
            font-weight: 600;
            color: #1e293b;
        }
        
        .creacion-usuario {
            font-size: 0.85em;
            color: #f97316;
            font-style: italic;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            align-items: center;
            justify-content: center;
        }
        
        .modal.show { display: flex; }
        
        .modal-content {
            background: white;
            border-radius: 24px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
            position: relative;
            animation: slideIn 0.3s ease-out;
        }
        
        .modal-content.large { max-width: 800px; }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .close-modal {
            font-size: 28px;
            cursor: pointer;
            color: #64748b;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
        }
        
        .close-modal:hover {
            background: #fee2e2;
            color: #ef4444;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }
        
        .btn-save {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(249, 115, 22, 0.5);
        }
        
        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group.full-width { grid-column: span 2; }
        
        .loading {
            text-align: center;
            padding: 50px;
            color: #64748b;
        }
        
        .error-message {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #ef4444;
        }
        
        .success-message {
            background-color: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }
        
        .observacion-item {
            background: #f8fafc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 12px;
            border-left: 4px solid #f97316;
        }
        
        .profile-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div id="app">
        <div v-if="error" class="error-message">@{{ error }}</div>
        <div v-else-if="cargando" class="loading">Cargando dashboard...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar con toggle retráctil y nueva sección de facturación -->
            <div class="sidebar" :class="{ collapsed: sidebarCollapsed }">
                <div class="sidebar-toggle" @click="toggleSidebar">
                    <span>{{ sidebarCollapsed ? '→' : '←' }}</span>
                </div>
                
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Recepción</p>
                </div>
                
                <div class="sidebar-menu">
                    <!-- SECCIÓN PRINCIPAL -->
                    <div class="menu-section">
                        <div class="menu-section-title">PRINCIPAL</div>
                        <a href="/recepcion/dashboard.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">📊</span>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </div>
                    
                    <!-- SECCIÓN COTIZACIONES -->
                    <div class="menu-section">
                        <div class="menu-section-title">COTIZACIONES</div>
                        <a href="/recepcion/cotizaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">💰</span>
                                <span>Nueva cotización</span>
                            </div>
                        </a>
                        <a href="/recepcion/cotizaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span>
                                <span>Cotizaciones ingresadas</span>
                            </div>
                        </a>
                        <a href="/recepcion/historial.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📚</span>
                                <span>Historial</span>
                            </div>
                        </a>
                    </div>
                    
                    <!-- SECCIÓN FACTURACIÓN (NUEVA) -->
                    <div class="menu-section">
                        <div class="menu-section-title">FACTURACIÓN</div>
                        <a href="/recepcion/facturaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">🧾</span>
                                <span>Nueva facturación</span>
                            </div>
                        </a>
                        <a href="/recepcion/facturaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span>
                                <span>Facturaciones pendientes</span>
                            </div>
                        </a>
                        <a href="/recepcion/historial_facturaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📚</span>
                                <span>Historial facturaciones</span>
                            </div>
                        </a>
                    </div>
                    
                    <!-- SECCIÓN CUENTA -->
                    <div class="menu-section">
                        <div class="menu-section-title">CUENTA</div>
                        <div class="menu-item" @click="abrirModalPerfil">
                            <span class="icon">👤</span>
                            <span>Mi Perfil</span>
                        </div>
                        <div class="menu-item" @click="cerrarSesion">
                            <span class="icon">🚪</span>
                            <span>Cerrar Sesión</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">📊 <span>Dashboard Recepción</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name">@{{ usuario.nombre_usuario }}</div>
                            <div class="user-role">RECEPCIÓN</div>
                        </div>
                        <div class="user-avatar">@{{ usuario.nombre_usuario.charAt(0).toUpperCase() }}</div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item" @click="abrirModalPerfil">👤 Mi Perfil</div>
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Estados Cards -->
                <div class="estados-grid">
                    <div class="estado-card" :class="{ active: vistaActual === 'ingresado' }" @click="cambiarVista('ingresado')">
                        <div class="estado-header">
                            <span class="estado-icon">📥</span>
                            <span class="estado-count">@{{ contadores.ingresado }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#3b82f6;"></span> Ingresados
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'diseno' }" @click="cambiarVista('diseno')">
                        <div class="estado-header">
                            <span class="estado-icon">✏️</span>
                            <span class="estado-count">@{{ contadores.diseno }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#f59e0b;"></span> Diseño
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'impresion' }" @click="cambiarVista('impresion')">
                        <div class="estado-header">
                            <span class="estado-icon">🖨️</span>
                            <span class="estado-count">@{{ contadores.impresion }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#8b5cf6;"></span> Impresión
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'acabados' }" @click="cambiarVista('acabados')">
                        <div class="estado-header">
                            <span class="estado-icon">🎨</span>
                            <span class="estado-count">@{{ contadores.acabados }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#ec4899;"></span> Acabados
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'ruta' }" @click="cambiarVista('ruta')">
                        <div class="estado-header">
                            <span class="estado-icon">🚚</span>
                            <span class="estado-count">@{{ contadores.ruta }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#14b8a6;"></span> Ruta
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'recepcion' }" @click="cambiarVista('recepcion')">
                        <div class="estado-header">
                            <span class="estado-icon">📦</span>
                            <span class="estado-count">@{{ contadores.recepcion }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#f97316;"></span> Recepción
                        </div>
                    </div>
                    <div class="estado-card" :class="{ active: vistaActual === 'entregado' }" @click="cambiarVista('entregado')">
                        <div class="estado-header">
                            <span class="estado-icon">✅</span>
                            <span class="estado-count">@{{ contadores.entregado }}</span>
                        </div>
                        <div class="estado-label">
                            <span class="estado-indicator" style="background:#10b981;"></span> Entregados
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filters-bar">
                    <div class="search-box">
                        <input v-model="searchQuery" placeholder="Buscar por ID, cliente o arte...">
                    </div>
                    <select class="filter-select" v-model="filterMaquina">
                        <option value="">Todas las máquinas</option>
                        <option v-for="m in maquinas" :key="m.id" :value="m.nombre">@{{ m.nombre }}</option>
                    </select>
                    <button class="btn-add" @click="abrirModalNuevoPedido">
                        <span>+</span> Nuevo Pedido
                    </button>
                </div>

                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>

                <!-- Tabla Principal -->
                <div class="table-container">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Cliente</th>
                                <th>Destino</th>
                                <th>Arte</th>
                                <th>Máquina</th>
                                <th>Material</th>
                                <th>Medidas</th>
                                <th>Cant</th>
                                <th>Área</th>
                                <th>Obs</th>
                                <th>Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in pedidosFiltrados" :key="p.id_pedido">
                                <td>
                                    <div class="id-cell">
                                        <span v-if="p.tipo_orden === 'Urgente'" class="tipo-badge tipo-urgente">🔴</span>
                                        <span v-else-if="p.tipo_orden === 'Express'" class="tipo-badge tipo-express">⚡</span>
                                        <span v-if="p.cotizacion_origen_id" class="tipo-badge tipo-cot">COT</span>
                                        <strong>@{{ p.id_pedido }}</strong>
                                    </div>
                                </td>
                                <td>@{{ p.tipo_orden }}</td>
                                <td>@{{ p.cliente }}</td>
                                <td>@{{ p.destino }}</td>
                                <td>@{{ p.arte }}</td>
                                <td>@{{ p.maquina }}</td>
                                <td>@{{ p.material }}</td>
                                <td>@{{ p.medidas }}</td>
                                <td>@{{ p.cantidad }}</td>
                                <td>
                                    <span :class="'estado-badge estado-' + p.area_actual">
                                        @{{ p.area_actual }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-action" @click="verObservaciones(p)" title="Observaciones">📝</button>
                                </td>
                                <td>
                                    <div class="creacion-cell">
                                        <span class="creacion-hora">@{{ formatHora(p.fecha_creacion) }}</span>
                                        <span class="creacion-usuario">@{{ p.creador || 'Sistema' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-avanzar" @click="abrirModalAvance(p)" title="Avanzar">⏩</button>
                                        <button class="btn-action btn-editar" @click="abrirModalEditarPedido(p)" title="Editar">✏️</button>
                                        <button class="btn-action btn-eliminar" @click="eliminarPedido(p.id_pedido)" title="Eliminar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL: Perfil -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">👤</span> Mi Perfil</h2>
                    <span class="close-modal" @click="cerrarModalPerfil">×</span>
                </div>
                
                <div class="profile-info">
                    <p><strong>Usuario:</strong> @{{ usuario.nombre_usuario }}</p>
                    <p><strong>Rol:</strong> Recepción</p>
                </div>
                
                <div v-if="errorPerfil" class="error-message">@{{ errorPerfil }}</div>
                <div v-if="successPerfil" class="success-message">@{{ successPerfil }}</div>
                
                <h3 style="margin-bottom: 15px;">Cambiar nombre de usuario</h3>
                <div class="form-group">
                    <label>Nuevo nombre</label>
                    <input type="text" v-model="perfilForm.nuevo_nombre" placeholder="Ingresa nuevo nombre">
                </div>
                
                <hr style="margin: 20px 0;">
                
                <h3 style="margin-bottom: 15px;">Cambiar contraseña</h3>
                <div class="form-group">
                    <label>Contraseña actual</label>
                    <input type="password" v-model="perfilForm.contrasena_actual" placeholder="Ingresa tu contraseña actual">
                </div>
                <div class="form-group">
                    <label>Nueva contraseña</label>
                    <input type="password" v-model="perfilForm.nueva_contrasena" placeholder="Mínimo 6 caracteres">
                </div>
                <div class="form-group">
                    <label>Confirmar nueva contraseña</label>
                    <input type="password" v-model="perfilForm.confirmar_contrasena" placeholder="Repite la nueva contraseña">
                </div>
                
                <button class="btn-save" @click="guardarPerfil" :disabled="guardandoPerfil">
                    @{{ guardandoPerfil ? 'Guardando...' : 'Guardar cambios' }}
                </button>
            </div>
        </div>

        <!-- MODAL: Nuevo Pedido -->
        <div class="modal" :class="{ show: showModalNuevoPedido }">
            <div class="modal-content large">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">📦</span> Crear Nuevo Pedido</h2>
                    <span class="close-modal" @click="cerrarModalNuevoPedido">×</span>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Cliente *</label>
                        <input type="text" v-model="nuevoPedido.cliente" placeholder="Nombre del cliente">
                    </div>
                    <div class="form-group">
                        <label>Destino *</label>
                        <input type="text" v-model="nuevoPedido.destino" placeholder="Ciudad, Estado">
                    </div>
                    <div class="form-group">
                        <label>Arte *</label>
                        <input type="text" v-model="nuevoPedido.arte" placeholder="Nombre del diseño">
                    </div>
                    <div class="form-group">
                        <label>Material *</label>
                        <input type="text" v-model="nuevoPedido.material" placeholder="Tipo de material">
                    </div>
                    <div class="form-group">
                        <label>Medidas *</label>
                        <input type="text" v-model="nuevoPedido.medidas" placeholder="Ej: 2m x 3m">
                    </div>
                    <div class="form-group">
                        <label>Cantidad *</label>
                        <input type="number" v-model="nuevoPedido.cantidad" min="1">
                    </div>
                    <div class="form-group">
                        <label>Máquina *</label>
                        <select v-model="nuevoPedido.maquina">
                            <option value="">Seleccionar máquina</option>
                            <option v-for="m in maquinas" :key="m.id" :value="m.nombre">@{{ m.nombre }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha Entrega *</label>
                        <input type="date" v-model="nuevoPedido.fecha_entrega">
                    </div>
                    <div class="form-group">
                        <label>Acabados</label>
                        <input type="text" v-model="nuevoPedido.acabados" placeholder="Ojillos, dobladillo, etc">
                    </div>
                    <div class="form-group">
                        <label>Tipo de Orden</label>
                        <select v-model="nuevoPedido.tipo_orden">
                            <option value="Normal">Normal</option>
                            <option value="Urgente">Urgente</option>
                            <option value="Express">Express</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label>Observaciones</label>
                        <textarea v-model="nuevoPedido.observaciones" rows="3" placeholder="Notas adicionales..."></textarea>
                    </div>
                </div>
                
                <button class="btn-save" @click="guardarNuevoPedido" :disabled="guardando">
                    @{{ guardando ? 'Guardando...' : 'Crear Pedido' }}
                </button>
            </div>
        </div>

        <!-- MODAL: Editar Pedido -->
        <div class="modal" :class="{ show: showModalEditarPedido }">
            <div class="modal-content large">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">✏️</span> Editar Pedido</h2>
                    <span class="close-modal" @click="cerrarModalEditarPedido">×</span>
                </div>
                
                <div class="form-grid">
                    <div class="form-group"><label>Cliente</label><input type="text" v-model="pedidoEditando.cliente"></div>
                    <div class="form-group"><label>Destino</label><input type="text" v-model="pedidoEditando.destino"></div>
                    <div class="form-group"><label>Arte</label><input type="text" v-model="pedidoEditando.arte"></div>
                    <div class="form-group"><label>Material</label><input type="text" v-model="pedidoEditando.material"></div>
                    <div class="form-group"><label>Medidas</label><input type="text" v-model="pedidoEditando.medidas"></div>
                    <div class="form-group"><label>Cantidad</label><input type="number" v-model="pedidoEditando.cantidad" min="1"></div>
                    <div class="form-group"><label>Máquina</label>
                        <select v-model="pedidoEditando.maquina">
                            <option v-for="m in maquinas" :key="m.id" :value="m.nombre">@{{ m.nombre }}</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Fecha Entrega</label><input type="date" v-model="pedidoEditando.fecha_entrega"></div>
                    <div class="form-group"><label>Acabados</label><input type="text" v-model="pedidoEditando.acabados"></div>
                    <div class="form-group"><label>Tipo</label>
                        <select v-model="pedidoEditando.tipo_orden">
                            <option value="Normal">Normal</option>
                            <option value="Urgente">Urgente</option>
                            <option value="Express">Express</option>
                        </select>
                    </div>
                    <div class="form-group full-width"><label>Observaciones</label><textarea v-model="pedidoEditando.observaciones" rows="3"></textarea></div>
                </div>
                
                <button class="btn-save" @click="guardarEdicionPedido" :disabled="guardando">
                    @{{ guardando ? 'Guardando...' : 'Actualizar Pedido' }}
                </button>
            </div>
        </div>

        <!-- MODAL: Avanzar Estado -->
        <div class="modal" :class="{ show: showModalAvance }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">⏩</span> Avanzar Pedido</h2>
                    <span class="close-modal" @click="cerrarModalAvance">×</span>
                </div>
                
                <p><strong>Pedido:</strong> @{{ pedidoSeleccionado?.id_pedido }}</p>
                
                <div class="form-group">
                    <label>Nuevo estado</label>
                    <select v-model="nuevoEstado">
                        <option value="ingresado">📥 Ingresado</option>
                        <option value="diseno">✏️ Diseño</option>
                        <option value="impresion">🖨️ Impresión</option>
                        <option value="acabados">🎨 Acabados</option>
                        <option value="ruta">🚚 Ruta</option>
                        <option value="recepcion">📦 Recepción</option>
                        <option value="entregado">✅ Entregado</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Observación (opcional)</label>
                    <textarea v-model="observacionAvance" rows="3" placeholder="Agregar nota..."></textarea>
                </div>
                
                <button class="btn-save" @click="procesarAvance" :disabled="!nuevoEstado || avanzando">
                    @{{ avanzando ? 'Procesando...' : 'Actualizar Estado' }}
                </button>
            </div>
        </div>

        <!-- MODAL: Observaciones -->
        <div class="modal" :class="{ show: showModalObservaciones }">
            <div class="modal-content large">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">📝</span> Observaciones</h2>
                    <span class="close-modal" @click="cerrarModalObservaciones">×</span>
                </div>
                
                <p><strong>Pedido:</strong> @{{ pedidoSeleccionado?.id_pedido }} - @{{ pedidoSeleccionado?.cliente }}</p>
                
                <div style="margin: 20px 0; max-height: 400px; overflow-y: auto;">
                    <div v-if="observaciones.length === 0" style="text-align: center; padding: 40px; color: #64748b;">
                        No hay observaciones para este pedido
                    </div>
                    
                    <div v-for="obs in observaciones" :key="obs.id" class="observacion-item">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <div>
                                <span style="font-weight: bold; color: #1e293b;">@{{ obs.area }}</span>
                                <span style="color: #64748b; font-size: 0.85em; margin-left: 10px;">
                                    @{{ formatFecha(obs.fecha) }}
                                </span>
                            </div>
                            <button v-if="obs.usuario_id === usuario?.id || usuario?.rol === 'administrador'" 
                                    class="btn-action" 
                                    style="width: 30px; height: 30px; background: #fee2e2; color: #ef4444;"
                                    @click="eliminarObservacion(obs.id)">
                                🗑️
                            </button>
                        </div>
                        
                        <p style="color: #334155; margin: 8px 0;">@{{ obs.texto }}</p>
                        
                        <div style="color: #64748b; font-size: 0.85em;">
                            Por: @{{ obs.nombre_usuario || 'Usuario desconocido' }}
                        </div>
                    </div>
                </div>
                
                <div style="border-top: 2px solid #e2e8f0; padding-top: 20px;">
                    <h3 style="margin-bottom: 15px;">Agregar nueva observación</h3>
                    
                    <div class="form-group">
                        <label>Área</label>
                        <select v-model="nuevaObservacion.area">
                            <option value="general">📌 General</option>
                            <option value="ingresado">📥 Ingresado</option>
                            <option value="diseno">✏️ Diseño</option>
                            <option value="impresion">🖨️ Impresión</option>
                            <option value="acabados">🎨 Acabados</option>
                            <option value="ruta">🚚 Ruta</option>
                            <option value="recepcion">📦 Recepción</option>
                            <option value="entregado">✅ Entregado</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Observación *</label>
                        <textarea v-model="nuevaObservacion.texto" rows="3" placeholder="Escribe tu observación aquí..."></textarea>
                    </div>
                    
                    <button class="btn-save" @click="agregarObservacion" :disabled="!nuevaObservacion.texto || agregandoObservacion">
                        @{{ agregandoObservacion ? 'Agregando...' : 'Agregar Observación' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, reactive, computed, onMounted } = Vue;
        
        createApp({
            setup() {
                const usuario = ref(<?php echo json_encode($usuario); ?>);
                
                const cargando = ref(true);
                const error = ref(null);
                const successMessage = ref('');
                const showUserMenu = ref(false);
                const sidebarCollapsed = ref(false);
                
                // Variables del dashboard
                const vistaActual = ref('todos');
                const searchQuery = ref('');
                const filterMaquina = ref('');
                
                const pedidos = ref([]);
                const maquinas = ref([]);
                
                // Modales
                const showModalNuevoPedido = ref(false);
                const showModalEditarPedido = ref(false);
                const showModalAvance = ref(false);
                const showModalObservaciones = ref(false);
                const showModalPerfil = ref(false);
                
                // Estados de carga
                const guardando = ref(false);
                const avanzando = ref(false);
                const agregandoObservacion = ref(false);
                const guardandoPerfil = ref(false);
                
                // Formularios
                const nuevoPedido = reactive({
                    cliente: '', destino: '', arte: '', material: '', medidas: '',
                    acabados: '', cantidad: 1, maquina: '', fecha_entrega: '',
                    tipo_orden: 'Normal', observaciones: ''
                });
                
                const pedidoEditando = reactive({
                    id_pedido: '', cliente: '', destino: '', arte: '', material: '', medidas: '',
                    acabados: '', cantidad: 1, maquina: '', fecha_entrega: '',
                    tipo_orden: 'Normal', observaciones: ''
                });
                
                const pedidoSeleccionado = ref(null);
                const nuevoEstado = ref('');
                const observacionAvance = ref('');
                
                // Observaciones
                const observaciones = ref([]);
                const nuevaObservacion = reactive({
                    area: 'general',
                    texto: ''
                });
                
                // Perfil
                const errorPerfil = ref('');
                const successPerfil = ref('');
                const perfilForm = reactive({
                    nuevo_nombre: usuario.value.nombre_usuario,
                    contrasena_actual: '',
                    nueva_contrasena: '',
                    confirmar_contrasena: ''
                });
                
                // Contadores
                const contadores = computed(() => {
                    const total = pedidos.value.length;
                    const ingresado = pedidos.value.filter(p => p.area_actual === 'ingresado').length;
                    const diseno = pedidos.value.filter(p => p.area_actual === 'diseno').length;
                    const impresion = pedidos.value.filter(p => p.area_actual === 'impresion').length;
                    const acabados = pedidos.value.filter(p => p.area_actual === 'acabados').length;
                    const ruta = pedidos.value.filter(p => p.area_actual === 'ruta').length;
                    const recepcion = pedidos.value.filter(p => p.area_actual === 'recepcion').length;
                    const entregado = pedidos.value.filter(p => p.area_actual === 'entregado').length;
                    return { total, ingresado, diseno, impresion, acabados, ruta, recepcion, entregado };
                });
                
                // Pedidos filtrados
                const pedidosFiltrados = computed(() => {
                    let filtrados = pedidos.value;
                    
                    if (vistaActual.value !== 'todos') {
                        filtrados = filtrados.filter(p => p.area_actual === vistaActual.value);
                    }
                    
                    if (searchQuery.value) {
                        const q = searchQuery.value.toLowerCase();
                        filtrados = filtrados.filter(p =>
                            p.id_pedido?.toLowerCase().includes(q) ||
                            p.cliente?.toLowerCase().includes(q) ||
                            p.arte?.toLowerCase().includes(q)
                        );
                    }
                    
                    if (filterMaquina.value) {
                        filtrados = filtrados.filter(p => p.maquina === filterMaquina.value);
                    }
                    
                    return filtrados;
                });
                
                // Cargar datos iniciales
                onMounted(async () => {
                    try {
                        await Promise.all([cargarPedidos(), cargarMaquinas()]);
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
                    }
                });
                
                const cargarPedidos = async () => {
                    const res = await fetch('/api/pedidos.php');
                    if (!res.ok) throw new Error('Error al cargar pedidos');
                    const data = await res.json();
                    pedidos.value = data;
                };
                
                const cargarMaquinas = async () => {
                    try {
                        const res = await fetch('/api/maquinas.php');
                        if (!res.ok) throw new Error('Error al cargar máquinas');
                        maquinas.value = await res.json();
                    } catch (err) {
                        console.error('Error cargando máquinas:', err);
                        maquinas.value = [
                            { id: 1, nombre: 'HP Latex 360' },
                            { id: 2, nombre: 'Roland XR-640' },
                            { id: 3, nombre: 'Zünd G3' }
                        ];
                    }
                };
                
                // Funciones del sidebar
                const toggleSidebar = () => {
                    sidebarCollapsed.value = !sidebarCollapsed.value;
                };
                
                // Funciones del dashboard
                const cambiarVista = (vista) => {
                    vistaActual.value = vista;
                };
                
                const toggleUserMenu = () => {
                    showUserMenu.value = !showUserMenu.value;
                };
                
                const cerrarSesion = async () => {
                    await fetch('/api/logout.php', { method: 'POST' });
                    window.location.href = '/index.php';
                };
                
                // CRUD Pedidos
                const abrirModalNuevoPedido = () => {
                    Object.assign(nuevoPedido, {
                        cliente: '', destino: '', arte: '', material: '', medidas: '',
                        acabados: '', cantidad: 1, maquina: '', fecha_entrega: '',
                        tipo_orden: 'Normal', observaciones: ''
                    });
                    showModalNuevoPedido.value = true;
                };
                
                const cerrarModalNuevoPedido = () => {
                    showModalNuevoPedido.value = false;
                };
                
                const guardarNuevoPedido = async () => {
                    if (!nuevoPedido.cliente || !nuevoPedido.destino || !nuevoPedido.arte ||
                        !nuevoPedido.material || !nuevoPedido.medidas || !nuevoPedido.cantidad ||
                        !nuevoPedido.maquina || !nuevoPedido.fecha_entrega) {
                        alert('❌ Todos los campos obligatorios deben estar llenos');
                        return;
                    }
                    
                    guardando.value = true;
                    try {
                        const res = await fetch('/api/crear_pedido.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(nuevoPedido)
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al crear pedido');
                        
                        successMessage.value = '✅ Pedido creado correctamente';
                        cerrarModalNuevoPedido();
                        await cargarPedidos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    } finally {
                        guardando.value = false;
                    }
                };
                
                const abrirModalEditarPedido = (pedido) => {
                    pedidoSeleccionado.value = pedido;
                    
                    pedidoEditando.id_pedido = pedido.id_pedido;
                    pedidoEditando.cliente = pedido.cliente;
                    pedidoEditando.destino = pedido.destino;
                    pedidoEditando.arte = pedido.arte;
                    pedidoEditando.material = pedido.material;
                    pedidoEditando.medidas = pedido.medidas;
                    pedidoEditando.acabados = pedido.acabados || '';
                    pedidoEditando.cantidad = pedido.cantidad;
                    pedidoEditando.maquina = pedido.maquina;
                    pedidoEditando.fecha_entrega = pedido.fecha_entrega ? pedido.fecha_entrega.split('T')[0] : '';
                    pedidoEditando.tipo_orden = pedido.tipo_orden || 'Normal';
                    pedidoEditando.observaciones = pedido.observaciones || '';
                    
                    showModalEditarPedido.value = true;
                };
                
                const cerrarModalEditarPedido = () => {
                    showModalEditarPedido.value = false;
                    pedidoSeleccionado.value = null;
                };
                
                const guardarEdicionPedido = async () => {
                    guardando.value = true;
                    try {
                        const res = await fetch(`/api/editar_pedido.php?id=${pedidoEditando.id_pedido}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(pedidoEditando)
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al editar');
                        
                        successMessage.value = '✅ Pedido actualizado';
                        cerrarModalEditarPedido();
                        await cargarPedidos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    } finally {
                        guardando.value = false;
                    }
                };
                
                const eliminarPedido = async (id) => {
                    if (!confirm('¿Estás seguro de eliminar este pedido?')) return;
                    try {
                        const res = await fetch(`/api/eliminar_pedido.php?id=${id}`, { method: 'DELETE' });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al eliminar');
                        
                        successMessage.value = '✅ Pedido eliminado';
                        await cargarPedidos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    }
                };
                
                const abrirModalAvance = (pedido) => {
                    pedidoSeleccionado.value = pedido;
                    nuevoEstado.value = '';
                    observacionAvance.value = '';
                    showModalAvance.value = true;
                };
                
                const cerrarModalAvance = () => {
                    showModalAvance.value = false;
                    pedidoSeleccionado.value = null;
                };
                
                const procesarAvance = async () => {
                    if (!nuevoEstado.value) {
                        alert('Selecciona un nuevo estado');
                        return;
                    }
                    avanzando.value = true;
                    try {
                        const res = await fetch(`/api/cambiar_estado.php?id=${pedidoSeleccionado.value.id_pedido}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ estado: nuevoEstado.value })
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al cambiar estado');
                        
                        successMessage.value = '✅ Estado actualizado';
                        cerrarModalAvance();
                        await cargarPedidos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    } finally {
                        avanzando.value = false;
                    }
                };
                
                const verObservaciones = async (pedido) => {
                    pedidoSeleccionado.value = pedido;
                    try {
                        const res = await fetch(`/api/observaciones.php?pedido_id=${pedido.id_pedido}`);
                        if (!res.ok) throw new Error('Error al cargar observaciones');
                        observaciones.value = await res.json();
                        showModalObservaciones.value = true;
                    } catch (err) {
                        alert('Error al cargar observaciones: ' + err.message);
                    }
                };
                
                const cerrarModalObservaciones = () => {
                    showModalObservaciones.value = false;
                    pedidoSeleccionado.value = null;
                    observaciones.value = [];
                    nuevaObservacion.area = 'general';
                    nuevaObservacion.texto = '';
                };
                
                const agregarObservacion = async () => {
                    if (!nuevaObservacion.texto.trim()) {
                        alert('La observación no puede estar vacía');
                        return;
                    }
                    
                    agregandoObservacion.value = true;
                    try {
                        const res = await fetch('/api/crear_observacion.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                pedido_id: pedidoSeleccionado.value.id_pedido,
                                area: nuevaObservacion.area,
                                texto: nuevaObservacion.texto
                            })
                        });
                        
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al agregar observación');
                        
                        await verObservaciones(pedidoSeleccionado.value);
                        
                        nuevaObservacion.texto = '';
                        nuevaObservacion.area = 'general';
                        
                        successMessage.value = '✅ Observación agregada';
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    } finally {
                        agregandoObservacion.value = false;
                    }
                };
                
                const eliminarObservacion = async (id) => {
                    if (!confirm('¿Eliminar esta observación?')) return;
                    
                    try {
                        const res = await fetch(`/api/eliminar_observacion.php?id=${id}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.error || 'Error al eliminar');
                        
                        await verObservaciones(pedidoSeleccionado.value);
                        
                        successMessage.value = '✅ Observación eliminada';
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    }
                };
                
                const abrirModalPerfil = () => {
                    perfilForm.nuevo_nombre = usuario.value.nombre_usuario;
                    perfilForm.contrasena_actual = '';
                    perfilForm.nueva_contrasena = '';
                    perfilForm.confirmar_contrasena = '';
                    errorPerfil.value = '';
                    successPerfil.value = '';
                    showModalPerfil.value = true;
                    showUserMenu.value = false;
                };
                
                const cerrarModalPerfil = () => {
                    showModalPerfil.value = false;
                };
                
                const guardarPerfil = async () => {
                    if (perfilForm.nueva_contrasena || perfilForm.contrasena_actual || perfilForm.confirmar_contrasena) {
                        if (!perfilForm.contrasena_actual || !perfilForm.nueva_contrasena || !perfilForm.confirmar_contrasena) {
                            errorPerfil.value = 'Para cambiar contraseña, todos los campos son requeridos';
                            return;
                        }
                        
                        if (perfilForm.nueva_contrasena !== perfilForm.confirmar_contrasena) {
                            errorPerfil.value = 'Las contraseñas no coinciden';
                            return;
                        }
                        
                        if (perfilForm.nueva_contrasena.length < 6) {
                            errorPerfil.value = 'La nueva contraseña debe tener al menos 6 caracteres';
                            return;
                        }
                    }
                    
                    guardandoPerfil.value = true;
                    errorPerfil.value = '';
                    successPerfil.value = '';
                    
                    try {
                        const response = await fetch('/api/perfil.php', {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nuevo_nombre: perfilForm.nuevo_nombre !== usuario.value.nombre_usuario ? perfilForm.nuevo_nombre : null,
                                contrasena_actual: perfilForm.contrasena_actual || null,
                                nueva_contrasena: perfilForm.nueva_contrasena || null
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al actualizar perfil');
                        }
                        
                        if (perfilForm.nuevo_nombre !== usuario.value.nombre_usuario) {
                            usuario.value.nombre_usuario = perfilForm.nuevo_nombre;
                        }
                        
                        successPerfil.value = '✅ Perfil actualizado correctamente';
                        
                        setTimeout(() => {
                            cerrarModalPerfil();
                        }, 2000);
                        
                    } catch (err) {
                        errorPerfil.value = err.message;
                    } finally {
                        guardandoPerfil.value = false;
                    }
                };
                
                const formatHora = (fecha) => {
                    if (!fecha) return '—';
                    return new Date(fecha).toLocaleTimeString();
                };
                
                const formatFecha = (fecha) => {
                    if (!fecha) return '—';
                    const d = new Date(fecha);
                    return d.toLocaleDateString() + ' ' + d.toLocaleTimeString();
                };
                
                return {
                    usuario,
                    cargando,
                    error,
                    successMessage,
                    showUserMenu,
                    sidebarCollapsed,
                    vistaActual,
                    searchQuery,
                    filterMaquina,
                    pedidosFiltrados,
                    contadores,
                    maquinas,
                    
                    showModalNuevoPedido,
                    showModalEditarPedido,
                    showModalAvance,
                    showModalObservaciones,
                    showModalPerfil,
                    
                    guardando,
                    avanzando,
                    agregandoObservacion,
                    guardandoPerfil,
                    
                    nuevoPedido,
                    pedidoEditando,
                    pedidoSeleccionado,
                    nuevoEstado,
                    observacionAvance,
                    observaciones,
                    nuevaObservacion,
                    
                    errorPerfil,
                    successPerfil,
                    perfilForm,
                    
                    toggleSidebar,
                    cambiarVista,
                    toggleUserMenu,
                    cerrarSesion,
                    
                    abrirModalNuevoPedido,
                    cerrarModalNuevoPedido,
                    guardarNuevoPedido,
                    
                    abrirModalEditarPedido,
                    cerrarModalEditarPedido,
                    guardarEdicionPedido,
                    
                    eliminarPedido,
                    
                    abrirModalAvance,
                    cerrarModalAvance,
                    procesarAvance,
                    
                    verObservaciones,
                    cerrarModalObservaciones,
                    agregarObservacion,
                    eliminarObservacion,
                    
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil,
                    
                    formatHora,
                    formatFecha
                };
            }
        }).mount('#app');
    </script>
</body>
</html>