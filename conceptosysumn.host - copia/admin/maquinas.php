<?php
// admin/maquinas.php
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
    <title>Gestión de Máquinas - Admin</title>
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
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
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
        
        /* Header de la página */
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
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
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
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 5px;
        }
        
        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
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
        
        .maquinas-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .maquinas-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .maquinas-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .maquinas-table tbody tr:hover td {
            background: #f8fafc;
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
        <div v-else-if="cargando" class="loading">Cargando máquinas...</div>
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
                        <div class="menu-section-title">COTIZACIONES</div>
                        <a href="/admin/cotizaciones.php" class="menu-link">
                            <div class="menu-item"><span class="icon">💰</span> <span>Nueva Cotización</span></div>
                        </a>
                        <a href="/admin/cotizaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item"><span class="icon">📋</span> <span>Pendientes</span></div>
                        </a>
                        <a href="/admin/historial_cotizaciones.php" class="menu-link">
                            <div class="menu-item"><span class="icon">📚</span> <span>Historial</span></div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">FLUJO DE TRABAJO</div>
                        <a href="/admin/dashboard.php" class="menu-link">
                            <div class="menu-item"><span class="icon">📊</span> <span>Dashboard Admin</span></div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">ADMINISTRACIÓN</div>
                        <a href="/admin/usuarios.php" class="menu-link">
                            <div class="menu-item"><span class="icon">👥</span> <span>Usuarios</span></div>
                        </a>
                        <a href="/admin/maquinas.php" class="menu-link">
                            <div class="menu-item active"><span class="icon">⚙️</span> <span>Máquinas</span></div>
                        </a>
                        <a href="/admin/productos.php" class="menu-link">
                            <div class="menu-item"><span class="icon">📦</span> <span>Productos</span></div>
                        </a>
                        <a href="/admin/configuracion.php" class="menu-link">
                            <div class="menu-item"><span class="icon">🔧</span> <span>Configuración</span></div>
                        </a>
                    </div>
                    
                    <div class="menu-section">
                        <div class="menu-section-title">CUENTA</div>
                        <div class="menu-item" @click="cerrarSesion">
                            <span class="icon">🚪</span> <span>Cerrar Sesión</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">⚙️ <span>Gestión de Máquinas</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name">@{{ usuario.nombre_usuario }}</div>
                            <div class="user-role">ADMINISTRADOR</div>
                        </div>
                        <div class="user-avatar">@{{ usuario.nombre_usuario.charAt(0).toUpperCase() }}</div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>
                <div v-if="errorMessage" class="error-message">@{{ errorMessage }}</div>

                <!-- Header y botón nuevo -->
                <div class="page-header">
                    <h1>Máquinas</h1>
                    <button class="btn-primary" @click="abrirModalNueva()">
                        <span>+</span> Nueva Máquina
                    </button>
                </div>

                <!-- Tabla de máquinas -->
                <div class="table-container">
                    <table class="maquinas-table">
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
                                    <button class="btn-edit" @click="abrirModalEditar(m)">✏️ Editar</button>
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
        </div>

        <!-- MODAL: Nueva/Editar Máquina -->
        <div class="modal" :class="{ show: showModal }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>{{ modalTitulo }}</h2>
                    <span class="close-modal" @click="cerrarModal">×</span>
                </div>
                
                <form @submit.prevent="guardarMaquina">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" v-model="form.nombre" required placeholder="Ej: HP Latex 360">
                    </div>
                    
                    <div class="form-group">
                        <label>Tipo</label>
                        <input type="text" v-model="form.tipo" placeholder="Ej: Impresora, Cortadora">
                    </div>
                    
                    <div class="form-group">
                        <label>Costo Operativo *</label>
                        <input type="number" v-model="form.costo_operativo" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Estado</label>
                        <select v-model="form.estado">
                            <option value="activa">Activa</option>
                            <option value="inactiva">Inactiva</option>
                            <option value="mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea v-model="form.descripcion" rows="3" placeholder="Descripción de la máquina..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-save" :disabled="guardando">
                        @{{ guardando ? 'Guardando...' : 'Guardar Máquina' }}
                    </button>
                </form>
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
                
                // Datos
                const maquinas = ref([]);
                
                // Modal
                const showModal = ref(false);
                const modalTitulo = ref('Nueva Máquina');
                const guardando = ref(false);
                const modoEdicion = ref(false);
                const maquinaId = ref(null);
                
                const form = reactive({
                    nombre: '',
                    tipo: '',
                    costo_operativo: 0,
                    estado: 'activa',
                    descripcion: ''
                });
                
                // Cargar datos
                onMounted(() => {
                    cargarMaquinas();
                });
                
                const cargarMaquinas = async () => {
                    try {
                        const response = await fetch('/api/maquinas.php');
                        if (!response.ok) throw new Error('Error al cargar máquinas');
                        maquinas.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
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
                
                // Funciones del modal
                const abrirModalNueva = () => {
                    modalTitulo.value = 'Nueva Máquina';
                    modoEdicion.value = false;
                    maquinaId.value = null;
                    form.nombre = '';
                    form.tipo = '';
                    form.costo_operativo = 0;
                    form.estado = 'activa';
                    form.descripcion = '';
                    showModal.value = true;
                };
                
                const abrirModalEditar = (maquina) => {
                    modalTitulo.value = 'Editar Máquina';
                    modoEdicion.value = true;
                    maquinaId.value = maquina.id;
                    form.nombre = maquina.nombre;
                    form.tipo = maquina.tipo || '';
                    form.costo_operativo = parseFloat(maquina.costo_operativo);
                    form.estado = maquina.estado || 'activa';
                    form.descripcion = maquina.descripcion || '';
                    showModal.value = true;
                };
                
                const cerrarModal = () => {
                    showModal.value = false;
                };
                
                const guardarMaquina = async () => {
                    if (!form.nombre) {
                        errorMessage.value = 'El nombre es obligatorio';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    guardando.value = true;
                    
                    try {
                        const url = modoEdicion.value 
                            ? `/api/maquinas.php?id=${maquinaId.value}`
                            : '/api/maquinas.php';
                        
                        const method = modoEdicion.value ? 'PUT' : 'POST';
                        
                        const response = await fetch(url, {
                            method: method,
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nombre: form.nombre,
                                tipo: form.tipo,
                                costo_operativo: form.costo_operativo,
                                estado: form.estado,
                                descripcion: form.descripcion
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al guardar');
                        }
                        
                        successMessage.value = modoEdicion.value 
                            ? '✅ Máquina actualizada correctamente'
                            : '✅ Máquina creada correctamente';
                        
                        cerrarModal();
                        await cargarMaquinas();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    } finally {
                        guardando.value = false;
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
                
                return {
                    usuario,
                    cargando,
                    error,
                    errorMessage,
                    successMessage,
                    showUserMenu,
                    sidebarCollapsed,
                    maquinas,
                    showModal,
                    modalTitulo,
                    guardando,
                    form,
                    
                    toggleSidebar,
                    toggleUserMenu,
                    cerrarSesion,
                    abrirModalNueva,
                    abrirModalEditar,
                    cerrarModal,
                    guardarMaquina,
                    eliminarMaquina
                };
            }
        }).mount('#app');
    </script>
</body>
</html>