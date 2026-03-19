<?php
// admin/configuracion.php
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
    <title>Configuración - Admin</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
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
        
        /* ===== SIDEBAR ===== */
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
        
        /* ===== TABS ===== */
        .tabs-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }
        
        .tabs-header {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 25px;
        }
        
        .tab-btn {
            padding: 12px 24px;
            background: none;
            border: none;
            font-size: 1em;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }
        
        .tab-btn:hover {
            color: #667eea;
        }
        
        .tab-btn.active {
            color: #667eea;
        }
        
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .tab-content {
            min-height: 400px;
        }
        
        /* ===== TABLAS ===== */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            margin-top: 20px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .data-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .data-table tbody tr:hover td {
            background: #f8fafc;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .page-header h2 {
            font-size: 1.5em;
            color: #1e293b;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(102, 126, 234, 0.4);
        }
        
        .btn-edit {
            background: #3b82f6;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9em;
        }
        
        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
        }
        
        .estado-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
            display: inline-block;
        }
        
        .estado-activa {
            background: #10b981;
            color: white;
        }
        
        .estado-inactiva {
            background: #6b7280;
            color: white;
        }
        
        .estado-mantenimiento {
            background: #f59e0b;
            color: white;
        }
        
        /* ===== MODAL ===== */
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
        
        .modal-header h2 {
            font-size: 1.5em;
            color: #1e293b;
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
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(102, 126, 234, 0.4);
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
        <div v-else-if="cargando" class="loading">Cargando configuración...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar -->
            <div class="sidebar" :class="{ collapsed: sidebarCollapsed }">
                <div class="sidebar-toggle" @click="toggleSidebar">
                    <span>{{ sidebarCollapsed ? '→' : '←' }}</span>
                </div>
                
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Administrador</p>
                </div>
                
                <div class="sidebar-menu">
                    <div class="menu-section">
                        <div class="menu-section-title">PRINCIPAL</div>
                        <a href="/admin/dashboard.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📊</span>
                                <span>Dashboard</span>
                            </div>
                        </a>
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
                            <div class="menu-item">
                                <span class="icon">📚</span>
                                <span>Historial</span>
                            </div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">ADMINISTRACIÓN</div>
                        <a href="/admin/usuarios.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">👥</span>
                                <span>Usuarios</span>
                            </div>
                        </a>
                        <a href="/admin/configuracion.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">⚙️</span>
                                <span>Configuración</span>
                            </div>
                        </a>
                    </div>
                    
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
                    <div class="breadcrumb">⚙️ <span>Configuración</span></div>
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

                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>
                <div v-if="errorMessage" class="error-message">@{{ errorMessage }}</div>

                <!-- Tabs -->
                <div class="tabs-container">
                    <div class="tabs-header">
                        <button class="tab-btn" :class="{ active: tabActivo === 'maquinas' }" @click="tabActivo = 'maquinas'">
                            ⚙️ Máquinas
                        </button>
                        <button class="tab-btn" :class="{ active: tabActivo === 'productos' }" @click="tabActivo = 'productos'">
                            📦 Productos
                        </button>
                    </div>
                    
                    <div class="tab-content">
                        <!-- TAB MÁQUINAS -->
                        <div v-if="tabActivo === 'maquinas'">
                            <div class="page-header">
                                <h2>Máquinas</h2>
                                <button class="btn-primary" @click="abrirModalMaquina()">
                                    <span>+</span> Nueva Máquina
                                </button>
                            </div>
                            
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Tipo</th>
                                            <th>Costo Operativo</th>
                                            <th>Estado</th>
                                            <th>Descripción</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="m in maquinas" :key="m.id">
                                            <td><strong>@{{ m.id }}</strong></td>
                                            <td>@{{ m.nombre }}</td>
                                            <td>@{{ m.tipo || '—' }}</td>
                                            <td>$@{{ parseFloat(m.costo_operativo).toFixed(2) }}</td>
                                            <td>
                                                <span :class="'estado-badge estado-' + m.estado">
                                                    @{{ m.estado }}
                                                </span>
                                            </td>
                                            <td>@{{ m.descripcion || '—' }}</td>
                                            <td>
                                                <button class="btn-edit" @click="editarMaquina(m)">✏️ Editar</button>
                                                <button class="btn-delete" @click="eliminarMaquina(m)">🗑️ Eliminar</button>
                                            </td>
                                        </tr>
                                        <tr v-if="maquinas.length === 0">
                                            <td colspan="7" style="text-align: center; padding: 40px;">
                                                No hay máquinas registradas
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- TAB PRODUCTOS -->
                        <div v-if="tabActivo === 'productos'">
                            <div class="page-header">
                                <h2>Productos</h2>
                                <button class="btn-primary" @click="abrirModalProducto()">
                                    <span>+</span> Nuevo Producto
                                </button>
                            </div>
                            
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Precio Base</th>
                                            <th>Unidad</th>
                                            <th>Descripción</th>
                                            <th>Fecha Registro</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="p in productos" :key="p.id">
                                            <td><strong>@{{ p.id }}</strong></td>
                                            <td>@{{ p.nombre }}</td>
                                            <td>$@{{ parseFloat(p.precio_base).toFixed(2) }}</td>
                                            <td>@{{ p.unidad || 'pieza' }}</td>
                                            <td>@{{ p.descripcion || '—' }}</td>
                                            <td>@{{ formatFecha(p.fecha_registro) }}</td>
                                            <td>
                                                <button class="btn-edit" @click="editarProducto(p)">✏️ Editar</button>
                                                <button class="btn-delete" @click="eliminarProducto(p)">🗑️ Eliminar</button>
                                            </td>
                                        </tr>
                                        <tr v-if="productos.length === 0">
                                            <td colspan="7" style="text-align: center; padding: 40px;">
                                                No hay productos registrados
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: Máquina -->
        <div class="modal" :class="{ show: showModalMaquina }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>{{ modalMaquinaTitulo }}</h2>
                    <span class="close-modal" @click="cerrarModalMaquina">×</span>
                </div>
                
                <form @submit.prevent="guardarMaquina">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" v-model="maquinaForm.nombre" required placeholder="Ej: HP Latex 360">
                    </div>
                    
                    <div class="form-group">
                        <label>Tipo</label>
                        <input type="text" v-model="maquinaForm.tipo" placeholder="Ej: Impresora, Cortadora">
                    </div>
                    
                    <div class="form-group">
                        <label>Costo Operativo *</label>
                        <input type="number" v-model="maquinaForm.costo_operativo" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Estado</label>
                        <select v-model="maquinaForm.estado">
                            <option value="activa">Activa</option>
                            <option value="inactiva">Inactiva</option>
                            <option value="mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea v-model="maquinaForm.descripcion" rows="3" placeholder="Descripción de la máquina..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-save" :disabled="guardandoMaquina">
                        @{{ guardandoMaquina ? 'Guardando...' : 'Guardar Máquina' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- MODAL: Producto -->
        <div class="modal" :class="{ show: showModalProducto }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>{{ modalProductoTitulo }}</h2>
                    <span class="close-modal" @click="cerrarModalProducto">×</span>
                </div>
                
                <form @submit.prevent="guardarProducto">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" v-model="productoForm.nombre" required placeholder="Ej: Lona Impresa">
                    </div>
                    
                    <div class="form-group">
                        <label>Precio Base *</label>
                        <input type="number" v-model="productoForm.precio_base" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Unidad</label>
                        <input type="text" v-model="productoForm.unidad" placeholder="Ej: m², pieza, metro">
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea v-model="productoForm.descripcion" rows="3" placeholder="Descripción del producto..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-save" :disabled="guardandoProducto">
                        @{{ guardandoProducto ? 'Guardando...' : 'Guardar Producto' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- MODAL: Perfil -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>👤 Mi Perfil</h2>
                    <span class="close-modal" @click="cerrarModalPerfil">×</span>
                </div>
                
                <div style="background: #f8fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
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
                
                <button @click="guardarPerfil" class="btn-save" :disabled="guardandoPerfil">
                    @{{ guardandoPerfil ? 'Guardando...' : 'Guardar cambios' }}
                </button>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, reactive, onMounted } = Vue;
        
        createApp({
            setup() {
                const usuario = ref(<?php echo json_encode($usuario); ?>);
                
                const cargando = ref(true);
                const error = ref(null);
                const errorMessage = ref('');
                const successMessage = ref('');
                const showUserMenu = ref(false);
                const sidebarCollapsed = ref(false);
                const tabActivo = ref('maquinas');
                
                // Datos
                const maquinas = ref([]);
                const productos = ref([]);
                
                // Modales Máquina
                const showModalMaquina = ref(false);
                const modalMaquinaTitulo = ref('Nueva Máquina');
                const guardandoMaquina = ref(false);
                const modoEdicionMaquina = ref(false);
                const maquinaId = ref(null);
                const maquinaForm = reactive({
                    nombre: '',
                    tipo: '',
                    costo_operativo: 0,
                    estado: 'activa',
                    descripcion: ''
                });
                
                // Modales Producto
                const showModalProducto = ref(false);
                const modalProductoTitulo = ref('Nuevo Producto');
                const guardandoProducto = ref(false);
                const modoEdicionProducto = ref(false);
                const productoId = ref(null);
                const productoForm = reactive({
                    nombre: '',
                    precio_base: 0,
                    unidad: 'pieza',
                    descripcion: ''
                });
                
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
                
                // Cargar datos
                onMounted(() => {
                    cargarMaquinas();
                    cargarProductos();
                    cargando.value = false;
                });
                
                const cargarMaquinas = async () => {
                    try {
                        const response = await fetch('/api/maquinas.php');
                        if (!response.ok) throw new Error('Error al cargar máquinas');
                        maquinas.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    }
                };
                
                const cargarProductos = async () => {
                    try {
                        const response = await fetch('/api/productos.php');
                        if (!response.ok) throw new Error('Error al cargar productos');
                        productos.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    }
                };
                
                // Funciones de máquina
                const abrirModalMaquina = () => {
                    modalMaquinaTitulo.value = 'Nueva Máquina';
                    modoEdicionMaquina.value = false;
                    maquinaId.value = null;
                    maquinaForm.nombre = '';
                    maquinaForm.tipo = '';
                    maquinaForm.costo_operativo = 0;
                    maquinaForm.estado = 'activa';
                    maquinaForm.descripcion = '';
                    showModalMaquina.value = true;
                };
                
                const editarMaquina = (maquina) => {
                    modalMaquinaTitulo.value = 'Editar Máquina';
                    modoEdicionMaquina.value = true;
                    maquinaId.value = maquina.id;
                    maquinaForm.nombre = maquina.nombre;
                    maquinaForm.tipo = maquina.tipo || '';
                    maquinaForm.costo_operativo = parseFloat(maquina.costo_operativo);
                    maquinaForm.estado = maquina.estado || 'activa';
                    maquinaForm.descripcion = maquina.descripcion || '';
                    showModalMaquina.value = true;
                };
                
                const cerrarModalMaquina = () => {
                    showModalMaquina.value = false;
                };
                
                const guardarMaquina = async () => {
                    if (!maquinaForm.nombre) {
                        errorMessage.value = 'El nombre es obligatorio';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    guardandoMaquina.value = true;
                    
                    try {
                        const url = modoEdicionMaquina.value 
                            ? `/api/maquinas.php?id=${maquinaId.value}`
                            : '/api/maquinas.php';
                        
                        const method = modoEdicionMaquina.value ? 'PUT' : 'POST';
                        
                        const response = await fetch(url, {
                            method: method,
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nombre: maquinaForm.nombre,
                                tipo: maquinaForm.tipo,
                                costo_operativo: maquinaForm.costo_operativo,
                                estado: maquinaForm.estado,
                                descripcion: maquinaForm.descripcion
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al guardar');
                        }
                        
                        successMessage.value = modoEdicionMaquina.value 
                            ? '✅ Máquina actualizada correctamente'
                            : '✅ Máquina creada correctamente';
                        
                        cerrarModalMaquina();
                        await cargarMaquinas();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    } finally {
                        guardandoMaquina.value = false;
                    }
                };
                
                const eliminarMaquina = async (maquina) => {
                    if (!confirm(`¿Eliminar la máquina ${maquina.nombre}?`)) return;
                    
                    try {
                        const response = await fetch(`/api/maquinas.php?id=${maquina.id}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al eliminar');
                        }
                        
                        successMessage.value = '✅ Máquina eliminada correctamente';
                        await cargarMaquinas();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    }
                };
                
                // Funciones de producto
                const abrirModalProducto = () => {
                    modalProductoTitulo.value = 'Nuevo Producto';
                    modoEdicionProducto.value = false;
                    productoId.value = null;
                    productoForm.nombre = '';
                    productoForm.precio_base = 0;
                    productoForm.unidad = 'pieza';
                    productoForm.descripcion = '';
                    showModalProducto.value = true;
                };
                
                const editarProducto = (producto) => {
                    modalProductoTitulo.value = 'Editar Producto';
                    modoEdicionProducto.value = true;
                    productoId.value = producto.id;
                    productoForm.nombre = producto.nombre;
                    productoForm.precio_base = parseFloat(producto.precio_base);
                    productoForm.unidad = producto.unidad || 'pieza';
                    productoForm.descripcion = producto.descripcion || '';
                    showModalProducto.value = true;
                };
                
                const cerrarModalProducto = () => {
                    showModalProducto.value = false;
                };
                
                const guardarProducto = async () => {
                    if (!productoForm.nombre || productoForm.precio_base <= 0) {
                        errorMessage.value = 'Nombre y precio base son obligatorios';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    guardandoProducto.value = true;
                    
                    try {
                        const url = modoEdicionProducto.value 
                            ? `/api/productos.php?id=${productoId.value}`
                            : '/api/productos.php';
                        
                        const method = modoEdicionProducto.value ? 'PUT' : 'POST';
                        
                        const response = await fetch(url, {
                            method: method,
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nombre: productoForm.nombre,
                                precio_base: productoForm.precio_base,
                                unidad: productoForm.unidad,
                                descripcion: productoForm.descripcion
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al guardar');
                        }
                        
                        successMessage.value = modoEdicionProducto.value 
                            ? '✅ Producto actualizado correctamente'
                            : '✅ Producto creado correctamente';
                        
                        cerrarModalProducto();
                        await cargarProductos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    } finally {
                        guardandoProducto.value = false;
                    }
                };
                
                const eliminarProducto = async (producto) => {
                    if (!confirm(`¿Eliminar el producto ${producto.nombre}?`)) return;
                    
                    try {
                        const response = await fetch(`/api/productos.php?id=${producto.id}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al eliminar');
                        }
                        
                        successMessage.value = '✅ Producto eliminado correctamente';
                        await cargarProductos();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    }
                };
                
                // Funciones de perfil (igual que en dashboard)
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
                
                // Funciones generales
                const toggleSidebar = () => {
                    sidebarCollapsed.value = !sidebarCollapsed.value;
                };
                
                const toggleUserMenu = () => {
                    showUserMenu.value = !showUserMenu.value;
                };
                
                const cerrarSesion = async () => {
                    await fetch('/api/logout.php', { method: 'POST' });
                    window.location.href = '/index.php';
                };
                
                const formatFecha = (fecha) => {
                    if (!fecha) return '—';
                    const d = new Date(fecha);
                    return d.toLocaleDateString();
                };
                
                return {
                    usuario,
                    cargando,
                    error,
                    errorMessage,
                    successMessage,
                    showUserMenu,
                    sidebarCollapsed,
                    tabActivo,
                    maquinas,
                    productos,
                    
                    // Máquina
                    showModalMaquina,
                    modalMaquinaTitulo,
                    guardandoMaquina,
                    maquinaForm,
                    abrirModalMaquina,
                    editarMaquina,
                    cerrarModalMaquina,
                    guardarMaquina,
                    eliminarMaquina,
                    
                    // Producto
                    showModalProducto,
                    modalProductoTitulo,
                    guardandoProducto,
                    productoForm,
                    abrirModalProducto,
                    editarProducto,
                    cerrarModalProducto,
                    guardarProducto,
                    eliminarProducto,
                    
                    // Perfil
                    showModalPerfil,
                    guardandoPerfil,
                    errorPerfil,
                    successPerfil,
                    perfilForm,
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil,
                    
                    toggleSidebar,
                    toggleUserMenu,
                    cerrarSesion,
                    formatFecha
                };
            }
        }).mount('#app');
    </script>
</body>
</html>