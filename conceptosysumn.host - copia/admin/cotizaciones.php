<?php
// admin/cotizaciones.php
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
    <title>Nueva Cotización - Admin</title>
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
        
        /* Estilos del formulario */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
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
        
        .cliente-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }
        
        .producto-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
            border-left: 4px solid #667eea;
        }
        
        .remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #fee2e2;
            color: #ef4444;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            transition: all 0.2s ease;
        }
        
        .remove-btn:hover {
            background: #ef4444;
            color: white;
        }
        
        .add-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 16px -4px rgba(102, 126, 234, 0.4);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(102, 126, 234, 0.5);
        }
        
        .btn-save {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(102, 126, 234, 0.5);
        }
        
        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .total-card {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .total-row:last-child {
            border-bottom: none;
            font-size: 1.2em;
            font-weight: 700;
            color: #1e293b;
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
        
        .loading {
            text-align: center;
            padding: 50px;
            color: #64748b;
        }
        
        .maquina-selector {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-size: 14px;
            cursor: pointer;
        }
        
        .maquina-selector:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        /* Modal perfil */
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
            
            <!-- Sidebar con menú sin Usuarios -->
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
                            <div class="menu-item active">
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
                    
                    <!-- SECCIÓN ADMINISTRACIÓN (SIN USUARIOS) -->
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
                    <div class="breadcrumb">💰 <span>Nueva Cotización</span></div>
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
                <div v-if="formError" class="error-message">@{{ formError }}</div>

                <!-- Formulario de Cotización -->
                <div class="content-card">
                    <h2 style="margin-bottom: 20px; color: #1e293b;">Crear Nueva Cotización</h2>
                    
                    <!-- DATOS FIJOS DEL CLIENTE -->
                    <div class="cliente-section">
                        <h3 style="margin-bottom: 15px; color: #1e293b;">📋 Datos del Cliente</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Cliente *</label>
                                <input type="text" v-model="cotizacion.cliente" placeholder="Nombre del cliente">
                            </div>
                            <div class="form-group">
                                <label>Destino *</label>
                                <input type="text" v-model="cotizacion.destino" placeholder="Ciudad, Estado">
                            </div>
                        </div>
                    </div>
                    
                    <!-- PRODUCTOS -->
                    <h3 style="margin-bottom: 20px; color: #1e293b;">📦 Productos a Cotizar</h3>
                    
                    <div v-for="(producto, index) in cotizacion.productos" :key="index" class="producto-item">
                        <button class="remove-btn" @click="eliminarProducto(index)" type="button" :disabled="cotizacion.productos.length === 1">×</button>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <h4>Producto #{{ index + 1 }}</h4>
                            <span style="background: #667eea; color: white; padding: 4px 10px; border-radius: 20px;">
                                Subtotal: ${{ (producto.precio_unitario * producto.cantidad).toFixed(2) }}
                            </span>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Arte *</label>
                                <input type="text" v-model="producto.arte" placeholder="Nombre del diseño">
                            </div>
                            <div class="form-group">
                                <label>Material *</label>
                                <input type="text" v-model="producto.material" placeholder="Tipo de material">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Medidas *</label>
                                <input type="text" v-model="producto.medidas" placeholder="Ej: 2m x 3m">
                            </div>
                            <div class="form-group">
                                <label>Cantidad *</label>
                                <input type="number" v-model="producto.cantidad" min="1" @input="calcularTotales">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Máquina *</label>
                                <select v-model="producto.maquina" class="maquina-selector" @change="actualizarPrecioMaquina(index)">
                                    <option value="">Seleccionar máquina...</option>
                                    <option v-for="m in maquinas" :key="m.id" :value="m.nombre">
                                        {{ m.nombre }} - ${{ m.costo_operativo }}/día
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Precio Unitario *</label>
                                <input type="number" v-model="producto.precio_unitario" min="0" step="0.01" @input="calcularTotales">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Acabados</label>
                                <input type="text" v-model="producto.acabados" placeholder="Ojillos, dobladillo, etc">
                            </div>
                            <div class="form-group">
                                <label>Fecha Entrega *</label>
                                <input type="date" v-model="producto.fecha_entrega">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group" style="grid-column: span 2;">
                                <label>Tipo de Orden</label>
                                <select v-model="producto.tipo_orden">
                                    <option value="Normal">Normal</option>
                                    <option value="Urgente">Urgente</option>
                                    <option value="Express">Express</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Observaciones del Producto</label>
                            <textarea v-model="producto.observaciones" rows="2" placeholder="Notas específicas para este producto..."></textarea>
                        </div>
                    </div>
                    
                    <button class="add-btn" @click="agregarProducto" type="button">
                        <span>+</span> Agregar Otro Producto
                    </button>
                    
                    <!-- Totales -->
                    <div class="total-card">
                        <h4 style="margin-bottom: 15px;">Totales de la Cotización</h4>
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span>$@{{ subtotal.toFixed(2) }}</span>
                        </div>
                        <div class="total-row">
                            <span>IVA (16%):</span>
                            <span>$@{{ impuestos.toFixed(2) }}</span>
                        </div>
                        <div class="total-row">
                            <span><strong>TOTAL:</strong></span>
                            <span><strong>$@{{ total.toFixed(2) }}</strong></span>
                        </div>
                    </div>
                    
                    <button class="btn-save" @click="guardarCotizacion" :disabled="guardando">
                        @{{ guardando ? 'Guardando...' : 'Guardar Cotización' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL: Perfil -->
        <div class="modal" :class="{ show: showModalPerfil }">
            <div class="modal-content">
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
                const successMessage = ref('');
                const formError = ref('');
                const showUserMenu = ref(false);
                const guardando = ref(false);
                const sidebarCollapsed = ref(false);
                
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
                
                // Máquinas
                const maquinas = ref([]);
                
                // Cotización
                const cotizacion = reactive({
                    cliente: '',
                    destino: '',
                    productos: []
                });
                
                const subtotal = computed(() => {
                    return cotizacion.productos.reduce((sum, p) => {
                        return sum + (parseFloat(p.precio_unitario || 0) * parseInt(p.cantidad || 1));
                    }, 0);
                });
                
                const impuestos = computed(() => subtotal.value * 0.16);
                const total = computed(() => subtotal.value + impuestos.value);
                
                // Cargar máquinas
                onMounted(async () => {
                    await cargarMaquinas();
                    agregarProducto();
                    cargando.value = false;
                });
                
                const cargarMaquinas = async () => {
                    try {
                        const response = await fetch('/api/maquinas.php');
                        if (!response.ok) throw new Error('Error al cargar máquinas');
                        const data = await response.json();
                        maquinas.value = data.filter(m => m.estado === 'activa');
                    } catch (err) {
                        console.error('Error cargando máquinas:', err);
                        maquinas.value = [
                            { id: 1, nombre: 'HP Latex 360', costo_operativo: 150, estado: 'activa' },
                            { id: 2, nombre: 'Roland XR-640', costo_operativo: 200, estado: 'activa' },
                            { id: 3, nombre: 'Zünd G3', costo_operativo: 300, estado: 'activa' }
                        ];
                    }
                };
                
                const agregarProducto = () => {
                    cotizacion.productos.push({
                        arte: '',
                        material: '',
                        medidas: '',
                        cantidad: 1,
                        maquina: '',
                        precio_unitario: 0,
                        acabados: '',
                        fecha_entrega: '',
                        tipo_orden: 'Normal',
                        observaciones: ''
                    });
                };
                
                const eliminarProducto = (index) => {
                    if (cotizacion.productos.length > 1) {
                        cotizacion.productos.splice(index, 1);
                    }
                };
                
                const actualizarPrecioMaquina = (index) => {
                    const producto = cotizacion.productos[index];
                    const maquinaSeleccionada = maquinas.value.find(m => m.nombre === producto.maquina);
                    if (maquinaSeleccionada) {
                        producto.precio_unitario = maquinaSeleccionada.costo_operativo;
                    }
                };
                
                const calcularTotales = () => {};
                
                const guardarCotizacion = async () => {
                    // Validar cliente
                    if (!cotizacion.cliente || !cotizacion.destino) {
                        formError.value = 'Cliente y destino son obligatorios';
                        return;
                    }
                    
                    // Validar productos
                    if (cotizacion.productos.length === 0) {
                        formError.value = 'Debe agregar al menos un producto';
                        return;
                    }
                    
                    for (let i = 0; i < cotizacion.productos.length; i++) {
                        const p = cotizacion.productos[i];
                        if (!p.arte || !p.material || !p.medidas || !p.maquina || !p.fecha_entrega || p.precio_unitario <= 0) {
                            formError.value = `Producto #${i+1}: Complete todos los campos obligatorios`;
                            return;
                        }
                    }
                    
                    formError.value = '';
                    guardando.value = true;
                    
                    try {
                        const response = await fetch('/api/cotizaciones.php?action=crear', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            credentials: 'include',
                            body: JSON.stringify({
                                cliente: cotizacion.cliente,
                                destino: cotizacion.destino,
                                productos: cotizacion.productos
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || data.message || 'Error al guardar');
                        }
                        
                        successMessage.value = `✅ Cotización ${data.id_cotizacion} creada correctamente`;
                        
                        // Limpiar formulario
                        cotizacion.cliente = '';
                        cotizacion.destino = '';
                        cotizacion.productos = [];
                        agregarProducto();
                        
                        setTimeout(() => {
                            successMessage.value = '';
                        }, 5000);
                        
                    } catch (err) {
                        console.error('Error:', err);
                        formError.value = err.message;
                    } finally {
                        guardando.value = false;
                    }
                };
                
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
                
                return {
                    usuario,
                    cargando,
                    error,
                    successMessage,
                    formError,
                    showUserMenu,
                    guardando,
                    sidebarCollapsed,
                    maquinas,
                    cotizacion,
                    subtotal,
                    impuestos,
                    total,
                    showModalPerfil,
                    guardandoPerfil,
                    errorPerfil,
                    successPerfil,
                    perfilForm,
                    
                    agregarProducto,
                    eliminarProducto,
                    actualizarPrecioMaquina,
                    calcularTotales,
                    guardarCotizacion,
                    
                    toggleSidebar,
                    toggleUserMenu,
                    cerrarSesion,
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil
                };
            }
        }).mount('#app');
    </script>
</body>
</html>