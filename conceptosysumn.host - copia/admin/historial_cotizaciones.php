<?php
// admin/historial_cotizaciones.php
session_start();
require_once __DIR__ . '/../includes/auth.php';
verificar_acceso(['administrador']);

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Cotizaciones - Admin</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            height: 100vh;
            overflow: hidden;
        }
        #app { height: 100vh; display: flex; }
        
        /* Sidebar */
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
            background: #667eea;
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
            background: #764ba2;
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
            color: #667eea;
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
        
        /* Main Content */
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
        }
        
        .user-name {
            font-weight: 500;
            color: #1e293b;
        }
        
        .user-role {
            font-size: 0.7em;
            color: #667eea;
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
        
        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
        }
        
        .stat-card h3 {
            font-size: 2em;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #64748b;
            font-size: 0.9em;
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
        
        .date-range {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .date-range input {
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }
        
        .btn-excel {
            background: #10b981;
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
        
        .historial-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }
        
        .historial-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .historial-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .historial-table tbody tr:hover td {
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
        
        .estado-ingresado { background: #3b82f6; }
        .estado-pendiente { background: #f59e0b; }
        .estado-aprobada { background: #10b981; }
        .estado-rechazada { background: #ef4444; }
        .estado-completada { background: #8b5cf6; }
        
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1em;
            margin-right: 5px;
        }
        
        .btn-action:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-view:hover { background: #3b82f6; }
        .btn-pdf {
            background: #dc2626;
            color: white;
        }
        .btn-pdf:hover { background: #b91c1c; }
        .btn-eliminar {
            background: #6b7280;
            color: white;
        }
        .btn-eliminar:hover { background: #4b5563; }
        
        /* Paginación */
        .pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
        
        .pagination button {
            padding: 8px 16px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .pagination button:hover:not(:disabled) {
            background: #667eea;
            color: white;
        }
        
        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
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
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
            position: relative;
            animation: slideIn 0.3s ease-out;
        }
        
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
        
        .detalle-producto {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
        }
        
        .detalle-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .total-final {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
        }
        
        .profile-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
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
    </style>
</head>
<body>
    <div id="app">
        <div v-if="error" class="error-message">@{{ error }}</div>
        <div v-else-if="cargando" class="loading">Cargando historial...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar con menú actualizado -->
            <div class="sidebar" :class="{ collapsed: sidebarCollapsed }">
                <div class="sidebar-toggle" @click="toggleSidebar">
                    <span>{{ sidebarCollapsed ? '→' : '←' }}</span>
                </div>
                
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Administrador</p>
                </div>
                
                <div class="sidebar-menu">
                    <!-- SECCIÓN PRINCIPAL -->
                    <div class="menu-section">
                        <div class="menu-section-title">PRINCIPAL</div>
                        <a href="/admin/dashboard.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📊</span>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </div>
                    
                    <!-- SECCIÓN COTIZACIONES -->
                    <div class="menu-section">
                        <div class="menu-section-title">COTIZACIONES</div>
                        <a href="/admin/cotizaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">💰</span>
                                <span>Nueva Cotización</span>
                            </div>
                        </a>
                        <a href="/admin/cotizaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span>
                                <span>Pendientes</span>
                            </div>
                        </a>
                        <a href="/admin/historial_cotizaciones.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">📚</span>
                                <span>Historial</span>
                            </div>
                        </a>
                    </div>
                    
                    <!-- SECCIÓN ADMINISTRACIÓN -->
                    <div class="menu-section">
                        <div class="menu-section-title">ADMINISTRACIÓN</div>
                        <a href="/admin/configuracion.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">⚙️</span>
                                <span>Configuración</span>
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
                    <div class="breadcrumb">📚 <span>Historial de Cotizaciones</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name">@{{ usuario.nombre_usuario }}</div>
                            <div class="user-role">ADMINISTRADOR</div>
                        </div>
                        <div class="user-avatar">@{{ usuario.nombre_usuario.charAt(0).toUpperCase() }}</div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item" @click="abrirModalPerfil">👤 Mi Perfil</div>
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <h3>@{{ totalCotizaciones }}</h3>
                        <p>Total Cotizaciones</p>
                    </div>
                    <div class="stat-card">
                        <h3>@{{ totalAprobadas }}</h3>
                        <p>Aprobadas</p>
                    </div>
                    <div class="stat-card">
                        <h3>@{{ totalPendientes }}</h3>
                        <p>Pendientes</p>
                    </div>
                    <div class="stat-card">
                        <h3>$@{{ totalMonto }}</h3>
                        <p>Monto Total</p>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filters-bar">
                    <div class="search-box">
                        <input v-model="filtros.busqueda" placeholder="Buscar por ID, cliente o destino...">
                    </div>
                    <select class="filter-select" v-model="filtros.estado">
                        <option value="">Todos los estados</option>
                        <option value="ingresado">Ingresado</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobada">Aprobada</option>
                        <option value="rechazada">Rechazada</option>
                        <option value="completada">Completada</option>
                    </select>
                    <div class="date-range">
                        <input type="date" v-model="filtros.fecha_desde" placeholder="Desde">
                        <span>→</span>
                        <input type="date" v-model="filtros.fecha_hasta" placeholder="Hasta">
                    </div>
                    <button class="btn-excel" @click="exportarExcel">
                        <span>📊</span> Exportar
                    </button>
                </div>

                <!-- Tabla - SOLO AGREGAMOS EL BOTÓN ELIMINAR -->
                <div class="table-container">
                    <table class="historial-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Destino</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Creador</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="c in cotizacionesPaginadas" :key="c.id">
                                <td><strong>@{{ c.id_cotizacion }}</strong></td>
                                <td>@{{ c.cliente }}</td>
                                <td>@{{ c.destino }}</td>
                                <td>@{{ formatFecha(c.fecha_creacion) }}</td>
                                <td>$@{{ parseFloat(c.total).toFixed(2) }}</td>
                                <td>
                                    <span :class="'estado-badge estado-' + c.estado">
                                        @{{ c.estado }}
                                    </span>
                                </td>
                                <td>@{{ c.creador || 'Sistema' }}</td>
                                <td>
                                    <button class="btn-action btn-view" @click="verDetalle(c)" title="Ver detalle">👁️</button>
                                    <button v-if="c.estado === 'aprobada'" class="btn-action btn-pdf" @click="generarPDF(c)" title="PDF">📄</button>
                                    <!-- AGREGADO: Botón eliminar para TODAS las cotizaciones -->
                                    <button class="btn-action btn-eliminar" @click="eliminarCotizacion(c)" title="Eliminar">🗑️</button>
                                </td>
                            </tr>
                            <tr v-if="cotizacionesFiltradas.length === 0">
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    No hay cotizaciones en el historial
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Paginación -->
                    <div class="pagination" v-if="totalPaginas > 1">
                        <button @click="paginaActual--" :disabled="paginaActual === 1">Anterior</button>
                        <span>Página @{{ paginaActual }} de @{{ totalPaginas }}</span>
                        <button @click="paginaActual++" :disabled="paginaActual === totalPaginas">Siguiente</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: Detalle de Cotización -->
        <div class="modal" :class="{ show: showModalDetalle }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>📋 Detalle de Cotización</h2>
                    <span class="close-modal" @click="cerrarModalDetalle">×</span>
                </div>
                
                <div v-if="cotizacionSeleccionada">
                    <!-- Datos generales -->
                    <div style="margin-bottom: 20px;">
                        <p><strong>ID:</strong> @{{ cotizacionSeleccionada.id_cotizacion }}</p>
                        <p><strong>Cliente:</strong> @{{ cotizacionSeleccionada.cliente }}</p>
                        <p><strong>Destino:</strong> @{{ cotizacionSeleccionada.destino }}</p>
                        <p><strong>Fecha:</strong> @{{ formatFecha(cotizacionSeleccionada.fecha_creacion, true) }}</p>
                        <p><strong>Creador:</strong> @{{ cotizacionSeleccionada.creador || 'Sistema' }}</p>
                        <p><strong>Notas:</strong> @{{ cotizacionSeleccionada.notas || 'Sin notas' }}</p>
                    </div>
                    
                    <h4 style="margin-bottom: 15px;">Productos</h4>
                    <div v-for="detalle in cotizacionSeleccionada.detalles" :key="detalle.id" class="detalle-producto">
                        <div style="display: flex; justify-content: space-between;">
                            <span><strong>@{{ detalle.arte }}</strong></span>
                            <span>$@{{ (detalle.precio_unitario * detalle.cantidad).toFixed(2) }}</span>
                        </div>
                        <p style="margin: 5px 0; color: #334155;">
                            Material: @{{ detalle.material }} | Medidas: @{{ detalle.medidas }} | Máquina: @{{ detalle.maquina }}
                        </p>
                        <p style="margin: 5px 0; color: #64748b;">
                            Cantidad: @{{ detalle.cantidad }} | Precio Unit: $@{{ detalle.precio_unitario }}
                        </p>
                        <p v-if="detalle.acabados" style="color: #64748b;">Acabados: @{{ detalle.acabados }}</p>
                        <p v-if="detalle.observaciones" style="color: #64748b; margin-top: 5px;">
                            📝 @{{ detalle.observaciones }}
                        </p>
                    </div>
                    
                    <div class="total-final">
                        <div>Subtotal: $@{{ parseFloat(cotizacionSeleccionada.subtotal).toFixed(2) }}</div>
                        <div>IVA (16%): $@{{ parseFloat(cotizacionSeleccionada.impuestos).toFixed(2) }}</div>
                        <div style="font-size: 1.3em; color: #667eea;">TOTAL: $@{{ parseFloat(cotizacionSeleccionada.total).toFixed(2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: Perfil (FUNCIONAL) -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content" style="max-width: 500px;">
                <div class="modal-header">
                    <h2>👤 Mi Perfil</h2>
                    <span class="close-modal" @click="cerrarModalPerfil">×</span>
                </div>
                
                <div class="profile-info">
                    <p><strong>Usuario:</strong> @{{ usuario.nombre_usuario }}</p>
                    <p><strong>Rol:</strong> Administrador</p>
                </div>
                
                <div v-if="errorPerfil" class="error-message">@{{ errorPerfil }}</div>
                <div v-if="successPerfil" class="success-message">@{{ successPerfil }}</div>
                
                <h3 style="margin-bottom: 15px;">Cambiar nombre de usuario</h3>
                <div style="margin-bottom: 15px;">
                    <input type="text" v-model="perfilForm.nuevo_nombre" placeholder="Nuevo nombre" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px;">
                </div>
                
                <hr style="margin: 20px 0;">
                
                <h3 style="margin-bottom: 15px;">Cambiar contraseña</h3>
                <div style="margin-bottom: 15px;">
                    <input type="password" v-model="perfilForm.contrasena_actual" placeholder="Contraseña actual" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <input type="password" v-model="perfilForm.nueva_contrasena" placeholder="Nueva contraseña" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <input type="password" v-model="perfilForm.confirmar_contrasena" placeholder="Confirmar contraseña" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px;">
                </div>
                
                <button @click="guardarPerfil" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer;" :disabled="guardandoPerfil">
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
                const sidebarCollapsed = ref(false);
                
                // Datos
                const todasCotizaciones = ref([]);
                
                // Filtros
                const filtros = reactive({
                    busqueda: '',
                    estado: '',
                    fecha_desde: '',
                    fecha_hasta: ''
                });
                
                // Paginación
                const paginaActual = ref(1);
                const itemsPorPagina = 15;
                
                // Modal
                const showModalDetalle = ref(false);
                const cotizacionSeleccionada = ref(null);
                
                // Perfil
                const showModalPerfil = ref(false);
                const guardandoPerfil = ref(false);
                const errorPerfil = ref('');
                const successPerfil = ref('');
                const perfilForm = reactive({
                    nuevo_nombre: usuario.value.nombre_usuario,
                    contrasena_actual: '',
                    nueva_contrasena: '',
                    confirmar_contrasena: ''
                });
                
                // Estadísticas
                const totalCotizaciones = computed(() => todasCotizaciones.value.length);
                const totalAprobadas = computed(() => todasCotizaciones.value.filter(c => c.estado === 'aprobada' || c.estado === 'completada').length);
                const totalPendientes = computed(() => todasCotizaciones.value.filter(c => c.estado === 'ingresado' || c.estado === 'pendiente').length);
                const totalMonto = computed(() => {
                    const total = todasCotizaciones.value.reduce((sum, c) => sum + parseFloat(c.total || 0), 0);
                    return total.toFixed(2);
                });
                
                // Filtrado
                const cotizacionesFiltradas = computed(() => {
                    let filtradas = todasCotizaciones.value;
                    
                    if (filtros.busqueda) {
                        const q = filtros.busqueda.toLowerCase();
                        filtradas = filtradas.filter(c => 
                            (c.id_cotizacion && c.id_cotizacion.toLowerCase().includes(q)) ||
                            (c.cliente && c.cliente.toLowerCase().includes(q)) ||
                            (c.destino && c.destino.toLowerCase().includes(q))
                        );
                    }
                    
                    if (filtros.estado) {
                        filtradas = filtradas.filter(c => c.estado === filtros.estado);
                    }
                    
                    if (filtros.fecha_desde) {
                        const desde = new Date(filtros.fecha_desde);
                        desde.setHours(0,0,0,0);
                        filtradas = filtradas.filter(c => new Date(c.fecha_creacion) >= desde);
                    }
                    
                    if (filtros.fecha_hasta) {
                        const hasta = new Date(filtros.fecha_hasta);
                        hasta.setHours(23, 59, 59);
                        filtradas = filtradas.filter(c => new Date(c.fecha_creacion) <= hasta);
                    }
                    
                    return filtradas;
                });
                
                // Paginación
                const totalPaginas = computed(() => {
                    return Math.ceil(cotizacionesFiltradas.value.length / itemsPorPagina);
                });
                
                const cotizacionesPaginadas = computed(() => {
                    const inicio = (paginaActual.value - 1) * itemsPorPagina;
                    return cotizacionesFiltradas.value.slice(inicio, inicio + itemsPorPagina);
                });
                
                onMounted(() => {
                    cargarHistorial();
                });
                
                const cargarHistorial = async () => {
                    try {
                        const response = await fetch('/api/historial_cotizaciones.php');
                        if (!response.ok) throw new Error('Error al cargar historial');
                        todasCotizaciones.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
                    }
                };
                
                const verDetalle = async (cotizacion) => {
                    try {
                        const response = await fetch(`/api/cotizaciones.php?action=detalle&id=${cotizacion.id}`);
                        if (!response.ok) throw new Error('Error al cargar detalle');
                        cotizacionSeleccionada.value = await response.json();
                        showModalDetalle.value = true;
                    } catch (err) {
                        alert('Error: ' + err.message);
                    }
                };
                
                const cerrarModalDetalle = () => {
                    showModalDetalle.value = false;
                    cotizacionSeleccionada.value = null;
                };
                
                const generarPDF = (cotizacion) => {
                    window.open(`/api/generar_pdf_cotizacion.php?id=${cotizacion.id}`, '_blank');
                };
                
                // Función eliminar (YA EXISTE)
                const eliminarCotizacion = async (cotizacion) => {
                    if (!confirm(`¿Eliminar cotización ${cotizacion.id_cotizacion}?`)) return;
                    
                    try {
                        const response = await fetch(`/api/eliminar_cotizacion.php?id=${cotizacion.id}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.error);
                        
                        successMessage.value = '✅ Cotización eliminada';
                        await cargarHistorial();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        alert('Error: ' + err.message);
                    }
                };
                
                const exportarExcel = () => {
                    const headers = ['ID', 'Cliente', 'Destino', 'Fecha', 'Total', 'Estado', 'Creador'];
                    const rows = cotizacionesFiltradas.value.map(c => [
                        c.id_cotizacion,
                        c.cliente,
                        c.destino,
                        formatFecha(c.fecha_creacion),
                        c.total,
                        c.estado,
                        c.creador || ''
                    ]);
                    
                    const csv = [headers, ...rows].map(row => row.join(',')).join('\n');
                    const blob = new Blob([csv], { type: 'text/csv' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `historial_${new Date().toISOString().split('T')[0]}.csv`;
                    a.click();
                };
                
                // Funciones de perfil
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
                            credentials: 'include',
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
                
                const toggleUserMenu = () => {
                    showUserMenu.value = !showUserMenu.value;
                };
                
                const toggleSidebar = () => {
                    sidebarCollapsed.value = !sidebarCollapsed.value;
                };
                
                const cerrarSesion = async () => {
                    await fetch('/api/logout.php', { method: 'POST' });
                    window.location.href = '/index.php';
                };
                
                const formatFecha = (fecha, conHora = false) => {
                    if (!fecha) return '—';
                    try {
                        const d = new Date(fecha);
                        if (conHora) {
                            return d.toLocaleDateString() + ' ' + d.toLocaleTimeString();
                        }
                        return d.toLocaleDateString();
                    } catch (e) {
                        return fecha;
                    }
                };
                
                return {
                    usuario,
                    cargando,
                    error,
                    successMessage,
                    showUserMenu,
                    sidebarCollapsed,
                    filtros,
                    todasCotizaciones,
                    cotizacionesFiltradas,
                    cotizacionesPaginadas,
                    paginaActual,
                    totalPaginas,
                    totalCotizaciones,
                    totalAprobadas,
                    totalPendientes,
                    totalMonto,
                    showModalDetalle,
                    cotizacionSeleccionada,
                    showModalPerfil,
                    guardandoPerfil,
                    errorPerfil,
                    successPerfil,
                    perfilForm,
                    
                    verDetalle,
                    cerrarModalDetalle,
                    generarPDF,
                    eliminarCotizacion,
                    exportarExcel,
                    
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil,
                    
                    toggleUserMenu,
                    toggleSidebar,
                    cerrarSesion,
                    
                    formatFecha
                };
            }
        }).mount('#app');
    </script>
</body>
</html>