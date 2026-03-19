<?php
// recepcion/cotizaciones_ingresadas.php
session_start();
require_once __DIR__ . '/../includes/auth.php';
verificar_acceso(['administrador', 'recepcion']);

$usuario = $_SESSION['usuario'];
$es_admin = ($usuario['rol'] === 'administrador');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotizaciones Ingresadas - Recepción</title>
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
            color: #f97316;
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
            background: white;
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
        
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }
        
        .cotizaciones-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }
        
        .cotizaciones-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .cotizaciones-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .cotizaciones-table tbody tr:hover td {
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
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-view:hover { background: #3b82f6; }
        .btn-pdf {
            background: #dc2626;
            color: white;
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
            border-left: 4px solid #f97316;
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
            background: #f97316;
            color: white;
        }
        
        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
        <div v-else-if="cargando" class="loading">Cargando cotizaciones...</div>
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
                            <div class="menu-item active">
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
                    <div class="breadcrumb">📋 <span>Cotizaciones Ingresadas</span></div>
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

                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <h3>@{{ totalCotizaciones }}</h3>
                        <p>Total Cotizaciones</p>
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
                        <input v-model="searchQuery" placeholder="Buscar por ID o cliente...">
                    </div>
                    <select class="filter-select" v-model="filterEstado">
                        <option value="">Todos los estados</option>
                        <option value="ingresado">Ingresado</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobada">Aprobada</option>
                        <option value="rechazada">Rechazada</option>
                        <option value="completada">Completada</option>
                    </select>
                </div>

                <!-- Tabla -->
                <div class="table-container">
                    <table class="cotizaciones-table">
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
                            <tr v-for="c in cotizacionesFiltradas" :key="c.id">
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
                                    <button class="btn-action btn-pdf" @click="generarPDF(c)" title="PDF">📄</button>
                                </td>
                            </tr>
                            <tr v-if="cotizacionesFiltradas.length === 0">
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    No hay cotizaciones ingresadas
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                        <p v-if="detalle.observaciones">📝 @{{ detalle.observaciones }}</p>
                    </div>
                    
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                        <p><strong>Subtotal:</strong> $@{{ parseFloat(cotizacionSeleccionada.subtotal).toFixed(2) }}</p>
                        <p><strong>IVA:</strong> $@{{ parseFloat(cotizacionSeleccionada.impuestos).toFixed(2) }}</p>
                        <p><strong>TOTAL:</strong> $@{{ parseFloat(cotizacionSeleccionada.total).toFixed(2) }}</p>
                    </div>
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
                    <p><strong>Rol:</strong> Recepción</p>
                </div>
                
                <div v-if="errorPerfil" class="error-message">@{{ errorPerfil }}</div>
                <div v-if="successPerfil" class="success-message">@{{ successPerfil }}</div>
                
                <h3>Cambiar nombre</h3>
                <input type="text" v-model="perfilForm.nuevo_nombre" placeholder="Nuevo nombre">
                
                <hr>
                
                <h3>Cambiar contraseña</h3>
                <input type="password" v-model="perfilForm.contrasena_actual" placeholder="Contraseña actual">
                <input type="password" v-model="perfilForm.nueva_contrasena" placeholder="Nueva contraseña">
                <input type="password" v-model="perfilForm.confirmar_contrasena" placeholder="Confirmar">
                
                <button @click="guardarPerfil">Guardar</button>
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
                
                // Datos
                const cotizaciones = ref([]);
                const searchQuery = ref('');
                const filterEstado = ref('');
                
                // Modal detalle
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
                const totalCotizaciones = computed(() => cotizaciones.value.length);
                const totalPendientes = computed(() => cotizaciones.value.filter(c => c.estado === 'pendiente' || c.estado === 'ingresado').length);
                const totalMonto = computed(() => {
                    const total = cotizaciones.value.reduce((sum, c) => sum + parseFloat(c.total || 0), 0);
                    return total.toFixed(2);
                });
                
                // Cotizaciones filtradas
                const cotizacionesFiltradas = computed(() => {
                    let filtradas = cotizaciones.value;
                    
                    if (searchQuery.value) {
                        const q = searchQuery.value.toLowerCase();
                        filtradas = filtradas.filter(c => 
                            c.id_cotizacion?.toLowerCase().includes(q) ||
                            c.cliente?.toLowerCase().includes(q)
                        );
                    }
                    
                    if (filterEstado.value) {
                        filtradas = filtradas.filter(c => c.estado === filterEstado.value);
                    }
                    
                    return filtradas;
                });
                
                onMounted(() => {
                    cargarCotizaciones();
                });
                
                const cargarCotizaciones = async () => {
                    try {
                        const response = await fetch('/api/cotizaciones.php?action=pendientes');
                        if (!response.ok) throw new Error('Error al cargar');
                        cotizaciones.value = await response.json();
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
                
                const formatFecha = (fecha, conHora = false) => {
                    if (!fecha) return '—';
                    const d = new Date(fecha);
                    if (conHora) {
                        return d.toLocaleDateString() + ' ' + d.toLocaleTimeString();
                    }
                    return d.toLocaleDateString();
                };
                
                // Perfil functions
                const abrirModalPerfil = () => {
                    showModalPerfil.value = true;
                    showUserMenu.value = false;
                };
                
                const cerrarModalPerfil = () => {
                    showModalPerfil.value = false;
                };
                
                const guardarPerfil = async () => {
                    // Validaciones
                    guardandoPerfil.value = true;
                    try {
                        const response = await fetch('/api/perfil.php', {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                nuevo_nombre: perfilForm.nuevo_nombre,
                                contrasena_actual: perfilForm.contrasena_actual,
                                nueva_contrasena: perfilForm.nueva_contrasena
                            })
                        });
                        const data = await response.json();
                        if (data.success) {
                            successPerfil.value = 'Perfil actualizado';
                            setTimeout(() => cerrarModalPerfil(), 2000);
                        }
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
                    successMessage,
                    showUserMenu,
                    cotizaciones,
                    cotizacionesFiltradas,
                    searchQuery,
                    filterEstado,
                    totalCotizaciones,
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