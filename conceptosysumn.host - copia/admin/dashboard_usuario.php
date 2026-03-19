<?php
// dashboard_usuario.php
session_start();

if (!isset($_SESSION['usuario']) || !isset($_SESSION['usuario']['id'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];

if (in_array($usuario['rol'], ['administrador', 'disenador', 'encargado_impresion'])) {
    header('Location: dashboard.php');
    exit;
}

if ($usuario['rol'] !== 'usuario') {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Conceptos y Suministros</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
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
        
        .dashboard-layout {
            display: flex;
            width: 100%;
            height: 100vh;
        }
        
        /* Sidebar simplificado */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h2 {
            font-size: 1.5em;
            color: #fff;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .sidebar-header p {
            font-size: 0.85em;
            color: #94a3b8;
        }
        
        .sidebar-menu {
            flex: 1;
            padding: 24px 16px;
        }
        
        .menu-section {
            margin-bottom: 32px;
        }
        
        .menu-section-title {
            font-size: 0.7em;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 16px;
            padding-left: 12px;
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
            position: relative;
        }
        
        .menu-item:hover {
            background: rgba(102, 126, 234, 0.2);
            color: white;
        }
        
        .menu-item.active {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 8px 16px -4px rgba(102, 126, 234, 0.4);
        }
        
        .menu-item .icon {
            margin-right: 12px;
            font-size: 1.2em;
            width: 24px;
            text-align: center;
        }
        
        .menu-item .badge {
            position: absolute;
            right: 16px;
            background: #ef4444;
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7em;
            font-weight: 600;
        }
        
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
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
            background: linear-gradient(135deg, #667eea, #764ba2);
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
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .user-name {
            font-weight: 500;
            color: #1e293b;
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
        
        .filters-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            align-items: center;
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
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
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
        
        .estados-grid {
            display: flex;
            gap: 16px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .estado-card {
            flex: 1;
            min-width: 150px;
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .estado-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
        }
        
        .estado-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .estado-icon {
            font-size: 2em;
        }
        
        .estado-count {
            font-size: 1.5em;
            font-weight: 700;
            color: #1e293b;
        }
        
        .estado-label {
            color: #64748b;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .estado-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }
        
        .products-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .products-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .products-table tbody tr:hover td {
            background: #f8fafc;
        }
        
        .estado-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            color: white;
            display: inline-block;
        }
        
        .estado-ingresado-badge { background: #3b82f6; }
        .estado-diseno-badge { background: #f59e0b; }
        .estado-impresion-badge { background: #8b5cf6; }
        .estado-acabados-badge { background: #ec4899; }
        .estado-ruta-badge { background: #14b8a6; }
        .estado-entregado-badge { background: #10b981; }
        
        .id-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .urgente-indicator {
            font-size: 1.2em;
            animation: pulse 1.5s infinite;
        }
        
        .express-indicator {
            font-size: 1.2em;
            color: #f59e0b;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }
        
        .observaciones-preview {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #667eea;
            cursor: pointer;
        }
        
        .observaciones-count {
            background: #667eea;
            color: white;
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 0.7em;
        }
        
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
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        
        .modal-content.large { max-width: 800px; }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .modal-header h2 {
            color: #1e293b;
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 10px;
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
            margin-bottom: 15px;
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
            transition: all 0.2s ease;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .btn-save {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(102, 126, 234, 0.5);
        }
        
        .password-strength {
            display: flex;
            gap: 5px;
            margin-top: 5px;
            align-items: center;
        }
        
        .strength-bar {
            height: 4px;
            flex: 1;
            background: #e2e8f0;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .strength-bar.active:nth-child(1) { background: #ef4444; }
        .strength-bar.active:nth-child(2) { background: #f59e0b; }
        .strength-bar.active:nth-child(3) { background: #10b981; }
        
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
            font-size: 0.95em;
            border-left: 4px solid #ef4444;
        }
        
        .success-message {
            background-color: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.95em;
            border-left: 4px solid #10b981;
        }
        
        .profile-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 20px;
        }
        
        .profile-info p {
            margin: 10px 0;
            color: #334155;
        }
        
        .profile-info strong {
            color: #1e293b;
            width: 100px;
            display: inline-block;
        }
        
        .separator {
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }
        
        .observacion-item {
            background: #f8fafc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div id="app">
        <div v-if="error" class="error-message">@{{ error }}</div>
        <div v-else-if="cargando" class="loading">Cargando panel...</div>
        <div v-else class="dashboard-layout">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h2>Panel de Usuario</h2>
                    <p>Seguimiento de pedidos</p>
                </div>
                <div class="sidebar-menu">
                    <div class="menu-section">
                        <div class="menu-section-title">PEDIDOS</div>
                        <div class="menu-item" :class="{ active: vistaActual === 'urgentes' }" @click="cambiarVista('urgentes')">
                            <span class="icon">🔴</span> Urgentes
                            <span class="badge">@{{ urgentesCount }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'todos' }" @click="cambiarVista('todos')">
                            <span class="icon">📋</span> Todos
                            <span class="badge">@{{ contadores.total }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'ingresado' }" @click="cambiarVista('ingresado')">
                            <span class="icon">📥</span> Ingresados
                            <span class="badge">@{{ contadores.ingresado }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'diseno' }" @click="cambiarVista('diseno')">
                            <span class="icon">✏️</span> Diseño
                            <span class="badge">@{{ contadores.diseno }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'impresion' }" @click="cambiarVista('impresion')">
                            <span class="icon">🖨️</span> Impresión
                            <span class="badge">@{{ contadores.impresion }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'acabados' }" @click="cambiarVista('acabados')">
                            <span class="icon">🎨</span> Acabados
                            <span class="badge">@{{ contadores.acabados }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'ruta' }" @click="cambiarVista('ruta')">
                            <span class="icon">🚚</span> Ruta
                            <span class="badge">@{{ contadores.ruta }}</span>
                        </div>
                        <div class="menu-item" :class="{ active: vistaActual === 'entregado' }" @click="cambiarVista('entregado')">
                            <span class="icon">✅</span> Entregados
                            <span class="badge">@{{ contadores.entregado }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">📋 <span>@{{ breadcrumbTexto }}</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name">@{{ usuario.nombre_usuario }}</div>
                            <div class="user-role">Usuario</div>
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
                </div>
                
                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>
                
                <!-- Tabla -->
                <div class="table-container">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Destino</th>
                                <th>Arte</th>
                                <th>Máquina</th>
                                <th>Material</th>
                                <th>Cantidad</th>
                                <th>Estado</th>
                                <th>Obs</th>
                                <th>Entrega</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in pedidosFiltrados" :key="p.id_pedido">
                                <td>
                                    <div class="id-cell">
                                        <span v-if="p.tipo_orden === 'Urgente'" class="urgente-indicator" title="Urgente">🔴</span>
                                        <span v-else-if="p.tipo_orden === 'Express'" class="express-indicator" title="Express">⚡</span>
                                        <strong>@{{ p.id_pedido }}</strong>
                                    </div>
                                </td>
                                <td>@{{ p.cliente }}</td>
                                <td>@{{ p.destino }}</td>
                                <td>@{{ p.arte }}</td>
                                <td>@{{ p.maquina }}</td>
                                <td>@{{ p.material }}</td>
                                <td>@{{ p.cantidad }}</td>
                                <td>
                                    <span :class="'estado-badge estado-' + p.estado_pedido + '-badge'">
                                        @{{ p.estado_pedido }}
                                    </span>
                                </td>
                                <td>
                                    <div class="observaciones-preview" @click="verObservaciones(p)">
                                        <span>📝</span>
                                        <span class="observaciones-count">@{{ p.observaciones_count || 0 }}</span>
                                    </div>
                                </td>
                                <td>@{{ new Date(p.fecha_entrega).toLocaleDateString() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- MODAL: Observaciones -->
        <div class="modal" :class="{ show: showModalObservaciones }">
            <div class="modal-content large">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">📝</span> Observaciones</h2>
                    <span class="close-modal" @click="cerrarModalObservaciones">&times;</span>
                </div>
                
                <p><strong>Pedido:</strong> @{{ pedidoSeleccionado?.id_pedido }} - @{{ pedidoSeleccionado?.cliente }}</p>
                
                <div style="margin: 20px 0; max-height: 400px; overflow-y: auto;">
                    <div v-if="observaciones.length === 0" style="text-align: center; padding: 40px; color: #64748b;">
                        No hay observaciones para este pedido
                    </div>
                    
                    <div v-for="obs in observaciones" :key="obs.id" class="observacion-item">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="font-weight: bold; color: #1e293b;">@{{ obs.area }}</span>
                            <span style="color: #64748b; font-size: 0.85em;">
                                @{{ new Date(obs.fecha).toLocaleString() }}
                            </span>
                        </div>
                        
                        <p style="color: #334155; margin: 8px 0;">@{{ obs.texto }}</p>
                        
                        <div style="color: #64748b; font-size: 0.85em;">
                            Por: @{{ obs.nombre_usuario || 'Usuario desconocido' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- MODAL: Perfil -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><span style="font-size: 1.5em;">👤</span> Mi Perfil</h2>
                    <span class="close-modal" @click="cerrarModalPerfil">&times;</span>
                </div>
                
                <div class="profile-info">
                    <p><strong>Usuario:</strong> @{{ usuario.nombre_usuario }}</p>
                    <p><strong>Rol:</strong> Usuario</p>
                </div>
                
                <div v-if="errorPerfil" class="error-message">@{{ errorPerfil }}</div>
                <div v-if="successPerfil" class="success-message">@{{ successPerfil }}</div>
                
                <h3 style="margin-bottom: 15px;">Cambiar nombre de usuario</h3>
                <div class="form-group">
                    <label>Nuevo nombre de usuario</label>
                    <input type="text" v-model="perfilForm.nuevo_nombre" placeholder="Ingresa nuevo nombre">
                </div>
                
                <div class="separator"></div>
                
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
                
                <div class="password-strength" v-if="perfilForm.nueva_contrasena">
                    <div class="strength-bar" :class="{ active: perfilPasswordStrength >= 1 }"></div>
                    <div class="strength-bar" :class="{ active: perfilPasswordStrength >= 2 }"></div>
                    <div class="strength-bar" :class="{ active: perfilPasswordStrength >= 3 }"></div>
                    <span style="margin-left:10px; color:#64748b;">@{{ perfilPasswordStrengthText }}</span>
                </div>
                
                <button class="btn-save" @click="guardarPerfil" :disabled="guardandoPerfil">
                    @{{ guardandoPerfil ? 'Guardando...' : 'Guardar cambios' }}
                </button>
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
            const vistaActual = ref('todos');
            const searchQuery = ref('');
            const filterMaquina = ref('');
            
            const pedidos = ref([]);
            const maquinas = ref([]);
            
            // Observaciones
            const showModalObservaciones = ref(false);
            const pedidoSeleccionado = ref(null);
            const observaciones = ref([]);
            
            // Perfil
            const showModalPerfil = ref(false);
            const guardandoPerfil = ref(false);
            const errorPerfil = ref('');
            const successPerfil = ref('');
            const perfilForm = reactive({
                nuevo_nombre: '',
                contrasena_actual: '',
                nueva_contrasena: '',
                confirmar_contrasena: ''
            });

            const perfilPasswordStrength = computed(() => {
                const pwd = perfilForm.nueva_contrasena;
                if (!pwd) return 0;
                let strength = 0;
                if (pwd.length >= 6) strength++;
                if (/[A-Z]/.test(pwd)) strength++;
                if (/[0-9]/.test(pwd)) strength++;
                if (/[^A-Za-z0-9]/.test(pwd)) strength++;
                return Math.min(3, strength);
            });

            const perfilPasswordStrengthText = computed(() => {
                const strength = perfilPasswordStrength.value;
                if (strength === 0) return '';
                if (strength === 1) return 'Débil';
                if (strength === 2) return 'Media';
                return 'Fuerte';
            });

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
                    const response = await fetch('api/perfil.php', {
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

            // Funciones principales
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
                try {
                    const res = await fetch('api/pedidos.php');
                    if (!res.ok) throw new Error('Error al cargar pedidos');
                    pedidos.value = await res.json();
                } catch (err) {
                    console.error('Error cargando pedidos:', err);
                    error.value = 'Error al cargar los pedidos';
                }
            };

            const cargarMaquinas = async () => {
                try {
                    const res = await fetch('api/maquinas.php');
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

            const cambiarVista = (vista) => { vistaActual.value = vista; };

            const breadcrumbTexto = computed(() => {
                const map = {
                    todos: 'Todos los pedidos',
                    urgentes: 'Pedidos urgentes',
                    ingresado: 'Ingresados',
                    diseno: 'Diseño',
                    impresion: 'Impresión',
                    acabados: 'Acabados',
                    ruta: 'Ruta',
                    entregado: 'Entregados'
                };
                return map[vistaActual.value] || 'Pedidos';
            });

            const urgentesCount = computed(() => {
                return pedidos.value.filter(p => p.tipo_orden === 'Urgente' || p.tipo_orden === 'Express').length;
            });

            const pedidosFiltrados = computed(() => {
                let filtrados = pedidos.value;
                
                if (vistaActual.value === 'urgentes') {
                    filtrados = filtrados.filter(p => p.tipo_orden === 'Urgente' || p.tipo_orden === 'Express');
                } else if (vistaActual.value !== 'todos') {
                    filtrados = filtrados.filter(p => p.estado_pedido === vistaActual.value);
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

            const contadores = computed(() => {
                const total = pedidos.value.length;
                const ingresado = pedidos.value.filter(p => p.estado_pedido === 'ingresado').length;
                const diseno = pedidos.value.filter(p => p.estado_pedido === 'diseno').length;
                const impresion = pedidos.value.filter(p => p.estado_pedido === 'impresion').length;
                const acabados = pedidos.value.filter(p => p.estado_pedido === 'acabados').length;
                const ruta = pedidos.value.filter(p => p.estado_pedido === 'ruta').length;
                const entregado = pedidos.value.filter(p => p.estado_pedido === 'entregado').length;
                return { total, ingresado, diseno, impresion, acabados, ruta, entregado };
            });

            const toggleUserMenu = () => showUserMenu.value = !showUserMenu.value;
            
            const cerrarSesion = async () => {
                await fetch('api/logout.php', { method: 'POST' });
                window.location.href = 'index.php';
            };

            const verObservaciones = async (pedido) => {
                pedidoSeleccionado.value = pedido;
                try {
                    const res = await fetch(`api/observaciones.php?pedido_id=${pedido.id_pedido}`);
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
            };

            return {
                usuario,
                cargando,
                error,
                successMessage,
                showUserMenu,
                vistaActual,
                searchQuery,
                filterMaquina,
                pedidosFiltrados,
                contadores,
                urgentesCount,
                breadcrumbTexto,
                maquinas,
                
                showModalObservaciones,
                pedidoSeleccionado,
                observaciones,
                
                showModalPerfil,
                guardandoPerfil,
                errorPerfil,
                successPerfil,
                perfilForm,
                perfilPasswordStrength,
                perfilPasswordStrengthText,
                
                cambiarVista,
                toggleUserMenu,
                cerrarSesion,
                verObservaciones,
                cerrarModalObservaciones,
                
                abrirModalPerfil,
                cerrarModalPerfil,
                guardarPerfil
            };
        }
    }).mount('#app');
    </script>
</body>
</html>