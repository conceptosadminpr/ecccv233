<?php
// recepcion/facturaciones.php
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
    <title>Nueva Facturación - Recepción</title>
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
            overflow-y: auto;
            height: 100vh;
        }
        
        .sidebar-header {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h2 {
            font-size: 1.5em;
            color: #fff;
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
            color: #f97316;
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
            cursor: pointer;
        }
        
        .menu-item:hover {
            background: rgba(249, 115, 22, 0.2);
            color: white;
        }
        
        .menu-item.active {
            background: linear-gradient(90deg, #f97316, #ea580c);
            color: white;
        }
        
        .menu-item .icon {
            margin-right: 12px;
            font-size: 1.2em;
            width: 24px;
        }
        
        .menu-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
            background: #f8fafc;
        }
        
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 16px 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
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
        
        .user-menu {
            position: absolute;
            top: 50px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 8px 0;
            min-width: 200px;
            border: 1px solid #e2e8f0;
        }
        
        .user-menu-item {
            padding: 12px 20px;
            cursor: pointer;
        }
        
        .user-menu-item:hover {
            background: #f1f5f9;
        }
        
        .user-menu-item.logout {
            color: #ef4444;
            border-top: 1px solid #e2e8f0;
        }
        
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            font-size: 2em;
            color: #1e293b;
        }
        
        .badge-facturacion {
            background: #f97316;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .filters-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            align-items: center;
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        
        .filter-badge {
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 0.95em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }
        
        .filter-badge.entregado {
            background: #d1fae5;
            color: #10b981;
            border-color: #10b981;
        }
        
        .filter-badge.entregado.active {
            background: #10b981;
            color: white;
        }
        
        .filter-badge.ruta {
            background: #e0f2fe;
            color: #0ea5e9;
            border-color: #0ea5e9;
        }
        
        .filter-badge.ruta.active {
            background: #0ea5e9;
            color: white;
        }
        
        .filter-badge.recepcion {
            background: #fff3e0;
            color: #f97316;
            border-color: #f97316;
        }
        
        .filter-badge.recepcion.active {
            background: #f97316;
            color: white;
        }
        
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            margin-bottom: 30px;
        }
        
        .pedidos-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .pedidos-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .pedidos-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .estado-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            display: inline-block;
        }
        
        .estado-entregado { background: #10b981; color: white; }
        .estado-ruta { background: #0ea5e9; color: white; }
        .estado-recepcion { background: #f97316; color: white; }
        
        .btn-select {
            background: #f97316;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-select:hover {
            background: #ea580c;
        }
        
        .btn-select:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .form-section {
            background: #f8fafc;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #e2e8f0;
        }
        
        .form-section h2 {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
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
            background: white;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        .selected-order-info {
            background: #e0e7ff;
            border-left: 4px solid #f97316;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .selected-order-badge {
            background: #f97316;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .btn-save {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(249, 115, 22, 0.3);
        }
        
        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .tipo-pago-options {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .tipo-pago-option {
            flex: 1;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .tipo-pago-option.selected {
            border-color: #f97316;
            background: #fff3e0;
        }
        
        .tipo-pago-option .icon {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .destino-options {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .destino-option {
            flex: 1;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .destino-option.selected {
            border-color: #f97316;
            background: #fff3e0;
        }
        
        .destino-option .icon {
            font-size: 2em;
            margin-bottom: 10px;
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
            max-width: 500px;
            padding: 30px;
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
        <div v-else-if="cargando" class="loading">Cargando...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Recepción</p>
                </div>
                <div class="sidebar-menu">
                    <div class="menu-section">
                        <div class="menu-section-title">PRINCIPAL</div>
                        <a href="/recepcion/dashboard.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📊</span> Dashboard
                            </div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">COTIZACIONES</div>
                        <a href="/recepcion/cotizaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">💰</span> Nueva cotización
                            </div>
                        </a>
                        <a href="/recepcion/cotizaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span> Cotizaciones ingresadas
                            </div>
                        </a>
                        <a href="/recepcion/historial.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📚</span> Historial
                            </div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">FACTURACIÓN</div>
                        <a href="/recepcion/facturaciones.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">🧾</span> Nueva facturación
                            </div>
                        </a>
                        <a href="/recepcion/facturaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span> Facturaciones pendientes
                            </div>
                        </a>
                        <a href="/recepcion/historial_facturaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📚</span> Historial facturaciones
                            </div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">CUENTA</div>
                        <div class="menu-item" @click="abrirModalPerfil">
                            <span class="icon">👤</span> Mi Perfil
                        </div>
                        <div class="menu-item" @click="cerrarSesion">
                            <span class="icon">🚪</span> Cerrar Sesión
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">🧾 <span>Nueva Facturación</span></div>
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

                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>
                <div v-if="errorMessage" class="error-message">@{{ errorMessage }}</div>

                <!-- Encabezado -->
                <div class="page-header">
                    <h1>Facturación de Pedidos</h1>
                    <span class="badge-facturacion">Selecciona un pedido para facturar</span>
                </div>

                <!-- Filtros de estado -->
                <div class="filters-bar">
                    <div class="filter-badge entregado" :class="{ active: filtroEstado === 'entregado' }" @click="filtroEstado = 'entregado'">
                        ✅ Entregados (@{{ conteos.entregado }})
                    </div>
                    <div class="filter-badge ruta" :class="{ active: filtroEstado === 'ruta' }" @click="filtroEstado = 'ruta'">
                        🚚 En ruta (@{{ conteos.ruta }})
                    </div>
                    <div class="filter-badge recepcion" :class="{ active: filtroEstado === 'recepcion' }" @click="filtroEstado = 'recepcion'">
                        📦 En recepción (@{{ conteos.recepcion }})
                    </div>
                    <div style="flex:1"></div>
                    <div class="search-box" style="max-width:300px;">
                        <input v-model="searchQuery" @input="buscarPedidos" placeholder="Buscar pedido..." style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px;">
                    </div>
                </div>

                <!-- Tabla de pedidos disponibles -->
                <div class="table-container">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>ID Pedido</th>
                                <th>Cliente</th>
                                <th>Arte</th>
                                <th>Máquina</th>
                                <th>Cantidad</th>
                                <th>Estado</th>
                                <th>Fecha Entrega</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in pedidosFiltrados" :key="p.id_pedido">
                                <td><strong>@{{ p.id_pedido }}</strong></td>
                                <td>@{{ p.cliente }}</td>
                                <td>@{{ p.arte }}</td>
                                <td>@{{ p.maquina }}</td>
                                <td>@{{ p.cantidad }}</td>
                                <td><span :class="'estado-badge estado-' + p.area_actual">@{{ p.area_actual }}</span></td>
                                <td>@{{ formatFecha(p.fecha_entrega) }}</td>
                                <td>
                                    <button class="btn-select" @click="seleccionarPedido(p)" :disabled="pedidoSeleccionado && pedidoSeleccionado.id_pedido === p.id_pedido">
                                        {{ pedidoSeleccionado && pedidoSeleccionado.id_pedido === p.id_pedido ? 'Seleccionado' : 'Seleccionar' }}
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="pedidosFiltrados.length === 0">
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    No hay pedidos disponibles para facturar
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Formulario de facturación -->
                <div v-if="pedidoSeleccionado" class="form-section">
                    <h2>Facturar Pedido: <span style="color:#f97316;">@{{ pedidoSeleccionado.id_pedido }}</span></h2>
                    
                    <div class="selected-order-info">
                        <div>
                            <strong>Cliente:</strong> @{{ pedidoSeleccionado.cliente }}<br>
                            <strong>Arte:</strong> @{{ pedidoSeleccionado.arte }} | <strong>Máquina:</strong> @{{ pedidoSeleccionado.maquina }}
                        </div>
                        <span class="selected-order-badge">@{{ pedidoSeleccionado.area_actual }}</span>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>ID de la orden *</label>
                            <input type="text" v-model="form.pedido_id" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label>Cantidad total MXN *</label>
                            <input type="number" v-model="form.total_mxn" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Tipo de pago *</label>
                            <div class="tipo-pago-options">
                                <div class="tipo-pago-option" :class="{ selected: form.tipo_pago === 'nota' }" @click="form.tipo_pago = 'nota'">
                                    <div class="icon">📝</div>
                                    <div class="label">Nota</div>
                                </div>
                                <div class="tipo-pago-option" :class="{ selected: form.tipo_pago === 'facturacion' }" @click="form.tipo_pago = 'facturacion'">
                                    <div class="icon">🧾</div>
                                    <div class="label">Facturación</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>ID de facturación (SAT)</label>
                            <input type="text" v-model="form.id_sat" placeholder="Ej: F-12345">
                        </div>
                        
                        <div class="form-group">
                            <label>Orden de compra</label>
                            <input type="text" v-model="form.orden_compra" placeholder="Ej: OC-2025-001">
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Destino *</label>
                            <div class="destino-options">
                                <div class="destino-option" :class="{ selected: form.destino === 'aprobacion' }" @click="form.destino = 'aprobacion'">
                                    <div class="icon">✅</div>
                                    <div class="label">Aprobación</div>
                                </div>
                                <div class="destino-option" :class="{ selected: form.destino === 'directa' }" @click="form.destino = 'directa'">
                                    <div class="icon">📋</div>
                                    <div class="label">Facturación directa</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Observaciones</label>
                            <textarea v-model="form.observaciones" rows="3" placeholder="Notas adicionales..."></textarea>
                        </div>
                    </div>
                    
                    <button class="btn-save" @click="guardarFacturacion" :disabled="guardando">
                        @{{ guardando ? 'Procesando...' : 'Generar Facturación' }}
                    </button>
                    <button class="btn-save" style="background: #6b7280; margin-top: 10px;" @click="cancelarSeleccion">
                        Cancelar
                    </button>
                </div>

                <!-- Mensaje cuando no hay pedido seleccionado -->
                <div v-else class="form-section" style="text-align: center; padding: 50px;">
                    <span style="font-size: 3em;">🧾</span>
                    <h3 style="color: #64748b; margin-top: 20px;">Selecciona un pedido de la lista para facturar</h3>
                    <p style="color: #94a3b8;">Puedes filtrar por estado para encontrar el pedido que necesitas</p>
                </div>
            </div>
        </div>

        <!-- Modal Perfil -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>👤 Mi Perfil</h2>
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
                    <input type="text" v-model="perfilForm.nuevo_nombre" placeholder="Nuevo nombre">
                </div>
                
                <hr style="margin: 20px 0;">
                
                <h3 style="margin-bottom: 15px;">Cambiar contraseña</h3>
                <div class="form-group">
                    <input type="password" v-model="perfilForm.contrasena_actual" placeholder="Contraseña actual">
                </div>
                <div class="form-group">
                    <input type="password" v-model="perfilForm.nueva_contrasena" placeholder="Nueva contraseña">
                </div>
                <div class="form-group">
                    <input type="password" v-model="perfilForm.confirmar_contrasena" placeholder="Confirmar contraseña">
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
                const errorMessage = ref('');
                const successMessage = ref('');
                const showUserMenu = ref(false);
                const guardando = ref(false);
                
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
                
                // Datos de pedidos
                const pedidos = ref([]);
                const filtroEstado = ref('');
                const searchQuery = ref('');
                const pedidoSeleccionado = ref(null);
                
                // Formulario de facturación
                const form = reactive({
                    pedido_id: '',
                    total_mxn: '',
                    tipo_pago: 'nota',
                    id_sat: '',
                    orden_compra: '',
                    destino: 'aprobacion',
                    observaciones: ''
                });
                
                // Conteos por estado
                const conteos = computed(() => {
                    const entregado = pedidos.value.filter(p => p.area_actual === 'entregado').length;
                    const ruta = pedidos.value.filter(p => p.area_actual === 'ruta').length;
                    const recepcion = pedidos.value.filter(p => p.area_actual === 'recepcion').length;
                    return { entregado, ruta, recepcion };
                });
                
                // Pedidos filtrados
                const pedidosFiltrados = computed(() => {
                    let filtrados = pedidos.value;
                    
                    if (filtroEstado.value) {
                        filtrados = filtrados.filter(p => p.area_actual === filtroEstado.value);
                    }
                    
                    if (searchQuery.value) {
                        const q = searchQuery.value.toLowerCase();
                        filtrados = filtrados.filter(p => 
                            p.id_pedido?.toLowerCase().includes(q) ||
                            p.cliente?.toLowerCase().includes(q) ||
                            p.arte?.toLowerCase().includes(q)
                        );
                    }
                    
                    return filtrados;
                });
                
                // Cargar datos iniciales
                onMounted(() => {
                    cargarPedidos();
                });
                
                const cargarPedidos = async () => {
                    try {
                        const response = await fetch('/api/pedidos_para_facturar.php');
                        if (!response.ok) throw new Error('Error al cargar pedidos');
                        pedidos.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
                    }
                };
                
                const buscarPedidos = async () => {
                    try {
                        const url = `/api/pedidos_para_facturar.php?search=${encodeURIComponent(searchQuery.value)}${filtroEstado.value ? '&estado=' + filtroEstado.value : ''}`;
                        const response = await fetch(url);
                        if (!response.ok) throw new Error('Error al buscar');
                        pedidos.value = await response.json();
                    } catch (err) {
                        errorMessage.value = err.message;
                    }
                };
                
                const seleccionarPedido = (pedido) => {
                    pedidoSeleccionado.value = pedido;
                    form.pedido_id = pedido.id_pedido;
                    form.total_mxn = '';
                    form.tipo_pago = 'nota';
                    form.id_sat = '';
                    form.orden_compra = '';
                    form.destino = 'aprobacion';
                    form.observaciones = '';
                };
                
                const cancelarSeleccion = () => {
                    pedidoSeleccionado.value = null;
                    form.pedido_id = '';
                };
                
                const guardarFacturacion = async () => {
                    // Validaciones
                    if (!form.total_mxn || form.total_mxn <= 0) {
                        errorMessage.value = 'Ingrese un monto válido';
                        return;
                    }
                    
                    guardando.value = true;
                    errorMessage.value = '';
                    
                    try {
                        const response = await fetch('/api/facturaciones.php?action=crear', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            credentials: 'include',
                            body: JSON.stringify(form)
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al guardar');
                        }
                        
                        successMessage.value = `✅ Factura ${data.id_factura} creada correctamente`;
                        cancelarSeleccion();
                        await cargarPedidos();
                        
                        setTimeout(() => successMessage.value = '', 5000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                    } finally {
                        guardando.value = false;
                    }
                };
                
                const formatFecha = (fecha) => {
                    if (!fecha) return '—';
                    return new Date(fecha).toLocaleDateString();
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
                
                const cerrarSesion = async () => {
                    await fetch('/api/logout.php', { method: 'POST' });
                    window.location.href = '/index.php';
                };
                
                return {
                    usuario,
                    cargando,
                    error,
                    errorMessage,
                    successMessage,
                    showUserMenu,
                    guardando,
                    
                    showModalPerfil,
                    guardandoPerfil,
                    errorPerfil,
                    successPerfil,
                    perfilForm,
                    
                    pedidos,
                    filtroEstado,
                    searchQuery,
                    pedidoSeleccionado,
                    form,
                    conteos,
                    pedidosFiltrados,
                    
                    buscarPedidos,
                    seleccionarPedido,
                    cancelarSeleccion,
                    guardarFacturacion,
                    formatFecha,
                    
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil,
                    toggleUserMenu,
                    cerrarSesion
                };
            }
        }).mount('#app');
    </script>
</body>
</html>