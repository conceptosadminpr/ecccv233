<?php
// admin/usuarios.php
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
    <title>Gestión de Usuarios - Admin</title>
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
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
        }
        
        .stat-card.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #f5f7ff, #ffffff);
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
        
        .btn-reset {
            background: #f59e0b;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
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
        
        .usuarios-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .usuarios-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .usuarios-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .usuarios-table tbody tr:hover td {
            background: #f8fafc;
        }
        
        /* Badge de estado */
        .estado-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            display: inline-block;
        }
        
        .estado-activo {
            background: #10b981;
            color: white;
        }
        
        .estado-inactivo {
            background: #6b7280;
            color: white;
        }
        
        /* Fila inactiva con opacidad */
        .row-inactivo {
            opacity: 0.7;
            background-color: #f8fafc;
        }
        
        .row-inactivo:hover td {
            background-color: #f1f5f9 !important;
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
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus {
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
        
        .warning-message {
            background-color: #fff3e0;
            color: #f59e0b;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #f59e0b;
        }
    </style>
</head>
<body>
    <div id="app">
        <div v-if="error" class="error-message">@{{ error }}</div>
        <div v-else-if="cargando" class="loading">Cargando usuarios...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar -->
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">👥 <span>Gestión de Usuarios</span></div>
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
                <div v-if="warningMessage" class="warning-message">@{{ warningMessage }}</div>

                <!-- Stats Cards (filtros) -->
                <div class="stats-cards">
                    <div class="stat-card" :class="{ active: filtroEstado === 'todos' }" @click="filtroEstado = 'todos'">
                        <h3>@{{ totalUsuarios }}</h3>
                        <p>Total Usuarios</p>
                    </div>
                    <div class="stat-card" :class="{ active: filtroEstado === 'activos' }" @click="filtroEstado = 'activos'">
                        <h3>@{{ totalActivos }}</h3>
                        <p>Activos</p>
                    </div>
                    <div class="stat-card" :class="{ active: filtroEstado === 'inactivos' }" @click="filtroEstado = 'inactivos'">
                        <h3>@{{ totalInactivos }}</h3>
                        <p>Inactivos</p>
                    </div>
                </div>

                <!-- Header y botón nuevo -->
                <div class="page-header">
                    <h1>Usuarios del Sistema</h1>
                    <button class="btn-primary" @click="abrirModalNuevo()">
                        <span>+</span> Nuevo Usuario
                    </button>
                </div>

                <!-- Tabla de usuarios -->
                <div class="table-container">
                    <table class="usuarios-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Último Acceso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="u in usuariosFiltrados" :key="u.id" :class="{ 'row-inactivo': !u.activo }">
                                <td><strong>@{{ u.id }}</strong></td>
                                <td>@{{ u.nombre_usuario }}</td>
                                <td>
                                    <span v-if="u.rol === 'administrador'">👑 Administrador</span>
                                    <span v-else-if="u.rol === 'recepcion'">📋 Recepción</span>
                                    <span v-else-if="u.rol === 'disenador'">✏️ Diseñador</span>
                                    <span v-else-if="u.rol === 'impresion'">🖨️ Impresión</span>
                                    <span v-else-if="u.rol === 'acabados'">🎨 Acabados</span>
                                    <span v-else-if="u.rol === 'ruta'">🚚 Ruta</span>
                                    <span v-else>@{{ u.rol }}</span>
                                </td>
                                <td>
                                    <span :class="'estado-badge ' + (u.activo ? 'estado-activo' : 'estado-inactivo')">
                                        {{ u.activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>@{{ formatFecha(u.fecha_registro) }}</td>
                                <td>@{{ formatFecha(u.ultimo_acceso) || '—' }}</td>
                                <td>
                                    <button class="btn-edit" @click="abrirModalEditar(u)">✏️ Editar</button>
                                    <button class="btn-reset" @click="resetearPassword(u)">🔑 Resetear</button>
                                    <button class="btn-delete" @click="toggleEstadoUsuario(u)">
                                        {{ u.activo ? '❌ Desactivar' : '✅ Activar' }}
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL: Nuevo/Editar Usuario -->
        <div class="modal" :class="{ show: showModal }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>{{ modalTitulo }}</h2>
                    <span class="close-modal" @click="cerrarModal">×</span>
                </div>
                
                <form @submit.prevent="guardarUsuario">
                    <div class="form-group">
                        <label>Nombre de usuario *</label>
                        <input type="text" v-model="form.nombre_usuario" required placeholder="Ej: jperez">
                    </div>
                    
                    <div class="form-group">
                        <label>Contraseña {{ modoEdicion ? '(dejar en blanco para no cambiar)' : '*' }}</label>
                        <input type="password" v-model="form.contrasena" :required="!modoEdicion" placeholder="Mínimo 6 caracteres">
                    </div>
                    
                    <div class="form-group">
                        <label>Rol *</label>
                        <select v-model="form.rol" required>
                            <option value="">Seleccionar rol</option>
                            <option value="administrador">👑 Administrador</option>
                            <option value="recepcion">📋 Recepción</option>
                            <option value="disenador">✏️ Diseñador</option>
                            <option value="impresion">🖨️ Impresión</option>
                            <option value="acabados">🎨 Acabados</option>
                            <option value="ruta">🚚 Ruta</option>
                        </select>
                    </div>
                    
                    <div class="form-group" v-if="modoEdicion">
                        <label>Estado</label>
                        <select v-model="form.activo">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-save" :disabled="guardando">
                        @{{ guardando ? 'Guardando...' : 'Guardar Usuario' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- MODAL: Resetear Password -->
        <div class="modal" :class="{ show: showModalReset }">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>🔑 Resetear Contraseña</h2>
                    <span class="close-modal" @click="cerrarModalReset">×</span>
                </div>
                
                <p><strong>Usuario:</strong> @{{ usuarioSeleccionado?.nombre_usuario }}</p>
                <p><strong>Rol:</strong> @{{ usuarioSeleccionado?.rol }}</p>
                
                <hr style="margin: 20px 0;">
                
                <div class="form-group">
                    <label>Nueva contraseña *</label>
                    <input type="password" v-model="resetPassword" placeholder="Mínimo 6 caracteres">
                </div>
                
                <div class="form-group">
                    <label>Confirmar contraseña *</label>
                    <input type="password" v-model="resetConfirmar" placeholder="Repite la contraseña">
                </div>
                
                <button class="btn-save" @click="confirmarReset" :disabled="!resetPassword || guardando">
                    @{{ guardando ? 'Guardando...' : 'Cambiar Contraseña' }}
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
                const warningMessage = ref('');
                const showUserMenu = ref(false);
                
                // Datos
                const usuarios = ref([]);
                
                // Filtro de estado
                const filtroEstado = ref('todos');
                
                // Estadísticas
                const totalUsuarios = computed(() => usuarios.value.length);
                const totalActivos = computed(() => usuarios.value.filter(u => u.activo).length);
                const totalInactivos = computed(() => usuarios.value.filter(u => !u.activo).length);
                
                // Usuarios filtrados
                const usuariosFiltrados = computed(() => {
                    if (filtroEstado.value === 'activos') {
                        return usuarios.value.filter(u => u.activo);
                    } else if (filtroEstado.value === 'inactivos') {
                        return usuarios.value.filter(u => !u.activo);
                    }
                    return usuarios.value;
                });
                
                // Modal usuario
                const showModal = ref(false);
                const modalTitulo = ref('Nuevo Usuario');
                const guardando = ref(false);
                const modoEdicion = ref(false);
                const usuarioId = ref(null);
                
                const form = reactive({
                    nombre_usuario: '',
                    contrasena: '',
                    rol: '',
                    activo: 1
                });
                
                // Modal reset
                const showModalReset = ref(false);
                const usuarioSeleccionado = ref(null);
                const resetPassword = ref('');
                const resetConfirmar = ref('');
                
                // Cargar datos
                onMounted(() => {
                    cargarUsuarios();
                });
                
                const cargarUsuarios = async () => {
                    try {
                        const response = await fetch('/api/usuarios.php');
                        if (!response.ok) throw new Error('Error al cargar usuarios');
                        usuarios.value = await response.json();
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
                    }
                };
                
                // Funciones del modal de usuario
                const abrirModalNuevo = () => {
                    modalTitulo.value = 'Nuevo Usuario';
                    modoEdicion.value = false;
                    usuarioId.value = null;
                    form.nombre_usuario = '';
                    form.contrasena = '';
                    form.rol = '';
                    form.activo = 1;
                    showModal.value = true;
                };
                
                const abrirModalEditar = (user) => {
                    modalTitulo.value = 'Editar Usuario';
                    modoEdicion.value = true;
                    usuarioId.value = user.id;
                    form.nombre_usuario = user.nombre_usuario;
                    form.contrasena = ''; // No mostrar contraseña
                    form.rol = user.rol;
                    form.activo = user.activo;
                    showModal.value = true;
                };
                
                const cerrarModal = () => {
                    showModal.value = false;
                };
                
                const guardarUsuario = async () => {
                    // Validaciones
                    if (!form.nombre_usuario) {
                        errorMessage.value = 'El nombre de usuario es obligatorio';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    if (!modoEdicion && !form.contrasena) {
                        errorMessage.value = 'La contraseña es obligatoria para nuevos usuarios';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    if (form.contrasena && form.contrasena.length < 6) {
                        errorMessage.value = 'La contraseña debe tener al menos 6 caracteres';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    if (!form.rol) {
                        errorMessage.value = 'Debe seleccionar un rol';
                        setTimeout(() => errorMessage.value = '', 3000);
                        return;
                    }
                    
                    guardando.value = true;
                    
                    try {
                        const url = modoEdicion.value 
                            ? `/api/usuarios.php?id=${usuarioId.value}`
                            : '/api/usuarios.php';
                        
                        const method = modoEdicion.value ? 'PUT' : 'POST';
                        
                        const response = await fetch(url, {
                            method: method,
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nombre_usuario: form.nombre_usuario,
                                contrasena: form.contrasena || null,
                                rol: form.rol,
                                activo: form.activo
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al guardar');
                        }
                        
                        successMessage.value = modoEdicion.value 
                            ? '✅ Usuario actualizado correctamente'
                            : '✅ Usuario creado correctamente';
                        
                        cerrarModal();
                        await cargarUsuarios();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    } finally {
                        guardando.value = false;
                    }
                };
                
                // Funciones de reset de contraseña
                const resetearPassword = (user) => {
                    if (user.id === usuario.value.id) {
                        warningMessage.value = '⚠️ No puedes resetear tu propia contraseña desde aquí. Usa Mi Perfil.';
                        setTimeout(() => warningMessage.value = '', 5000);
                        return;
                    }
                    
                    usuarioSeleccionado.value = user;
                    resetPassword.value = '';
                    resetConfirmar.value = '';
                    showModalReset.value = true;
                };
                
                const cerrarModalReset = () => {
                    showModalReset.value = false;
                    usuarioSeleccionado.value = null;
                    resetPassword.value = '';
                    resetConfirmar.value = '';
                };
                
                const confirmarReset = async () => {
                    if (!resetPassword.value) {
                        errorMessage.value = 'La contraseña es obligatoria';
                        return;
                    }
                    
                    if (resetPassword.value.length < 6) {
                        errorMessage.value = 'La contraseña debe tener al menos 6 caracteres';
                        return;
                    }
                    
                    if (resetPassword.value !== resetConfirmar.value) {
                        errorMessage.value = 'Las contraseñas no coinciden';
                        return;
                    }
                    
                    guardando.value = true;
                    
                    try {
                        const response = await fetch(`/api/usuarios.php?id=${usuarioSeleccionado.value.id}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                contrasena: resetPassword.value
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al cambiar contraseña');
                        }
                        
                        successMessage.value = `✅ Contraseña de ${usuarioSeleccionado.value.nombre_usuario} actualizada`;
                        cerrarModalReset();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    } finally {
                        guardando.value = false;
                    }
                };
                
                // Activar/Desactivar usuario
                const toggleEstadoUsuario = async (user) => {
                    if (user.id === usuario.value.id) {
                        warningMessage.value = '⚠️ No puedes desactivar tu propio usuario';
                        setTimeout(() => warningMessage.value = '', 5000);
                        return;
                    }
                    
                    const nuevoEstado = user.activo ? 0 : 1;
                    const accion = user.activo ? 'desactivar' : 'activar';
                    
                    if (!confirm(`¿Estás seguro de ${accion} al usuario ${user.nombre_usuario}?`)) return;
                    
                    try {
                        const response = await fetch(`/api/usuarios.php?id=${user.id}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                activo: nuevoEstado
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.error || 'Error al cambiar estado');
                        }
                        
                        successMessage.value = `✅ Usuario ${user.activo ? 'desactivado' : 'activado'} correctamente`;
                        await cargarUsuarios();
                        
                        setTimeout(() => successMessage.value = '', 3000);
                        
                    } catch (err) {
                        errorMessage.value = err.message;
                        setTimeout(() => errorMessage.value = '', 3000);
                    }
                };
                
                // Funciones generales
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
                    warningMessage,
                    showUserMenu,
                    usuarios,
                    filtroEstado,
                    totalUsuarios,
                    totalActivos,
                    totalInactivos,
                    usuariosFiltrados,
                    
                    showModal,
                    modalTitulo,
                    guardando,
                    modoEdicion,
                    form,
                    
                    showModalReset,
                    usuarioSeleccionado,
                    resetPassword,
                    resetConfirmar,
                    
                    abrirModalNuevo,
                    abrirModalEditar,
                    cerrarModal,
                    guardarUsuario,
                    
                    resetearPassword,
                    cerrarModalReset,
                    confirmarReset,
                    
                    toggleEstadoUsuario,
                    
                    toggleUserMenu,
                    cerrarSesion,
                    formatFecha
                };
            }
        }).mount('#app');
    </script>
</body>
</html>