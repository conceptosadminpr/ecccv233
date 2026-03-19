<?php
// buscar_cotizaciones.php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];
$es_admin = ($usuario['rol'] === 'administrador');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Búsqueda Avanzada - Conceptos y Suministros</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        /* Mismos estilos que cotizaciones_ingresadas.php */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            height: 100vh;
            overflow: hidden;
        }
        #app { height: 100vh; display: flex; }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header h2 {
            font-size: 1.5em;
            color: #fff;
            font-weight: 600;
        }
        .sidebar-header p {
            font-size: 0.85em;
            color: #94a3b8;
        }
        .sidebar-menu {
            flex: 1;
            padding: 24px 16px;
        }
        .menu-section { margin-bottom: 32px; }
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
        }
        .menu-item:hover {
            background: rgba(102, 126, 234, 0.2);
            color: white;
        }
        .menu-item.active {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
        }
        .menu-item .icon { margin-right: 12px; font-size: 1.2em; width: 24px; }
        .menu-link { text-decoration: none; color: inherit; display: block; width: 100%; }
        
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
        .user-name { font-weight: 500; color: #1e293b; }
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
        .user-menu-item:hover { background: #f1f5f9; }
        .user-menu-item.logout {
            color: #ef4444;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Estilos de búsqueda */
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }
        .search-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 15px; }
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
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        .search-btn {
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
            width: 100%;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(102, 126, 234, 0.5);
        }
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }
        .results-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }
        .results-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        .results-table tbody tr:hover td {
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
        .detalle-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .detalle-maquina {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 10px;
        }
        .error-message {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #ef4444;
        }
        .loading { text-align: center; padding: 50px; color: #64748b; }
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
                    <p>Panel de producción</p>
                </div>
                <div class="sidebar-menu">
                    <div class="menu-section">
                        <div class="menu-section-title">COTIZACIONES</div>
                        <a href="cotizaciones.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">💰</span> Nueva Cotización
                            </div>
                        </a>
                        <a href="cotizaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📋</span> Cotizaciones Ingresadas
                            </div>
                        </a>
                        <a href="buscar_cotizaciones.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">🔍</span> Búsqueda Avanzada
                            </div>
                        </a>
                    </div>
                    <div class="menu-section">
                        <div class="menu-section-title">PEDIDOS</div>
                        <a href="dashboard.php" class="menu-link">
                            <div class="menu-item">
                                <span class="icon">📦</span> Dashboard
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="menu-section">
    <div class="menu-section-title">COTIZACIONES</div>
    <a href="cotizaciones.php" class="menu-link">
        <div class="menu-item active">
            <span class="icon">💰</span> Nueva Cotización
        </div>
    </a>
    <a href="cotizaciones_ingresadas.php" class="menu-link">
        <div class="menu-item">
            <span class="icon">📋</span> Cotizaciones Ingresadas
        </div>
    </a>
    <!-- NUEVO ENLACE AL HISTORIAL -->
    <a href="historial_cotizaciones.php" class="menu-link">
        <div class="menu-item">
            <span class="icon">📚</span> Historial de Cotizaciones
        </div>
    </a>
</div>
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">🔍 <span>Búsqueda Avanzada de Cotizaciones</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name">@{{ usuario.nombre_usuario }}</div>
                            <div class="user-role">@{{ usuario.rol }}</div>
                        </div>
                        <div class="user-avatar">@{{ usuario.nombre_usuario.charAt(0).toUpperCase() }}</div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Formulario de búsqueda -->
                <div class="search-card">
                    <h3 style="margin-bottom: 20px;">Filtros de búsqueda</h3>
                    <div class="search-grid">
                        <div class="form-group">
                            <label>ID Cotización</label>
                            <input type="text" v-model="filtros.id_cotizacion" placeholder="Ej: COT-20260312-001">
                        </div>
                        <div class="form-group">
                            <label>Cliente</label>
                            <input type="text" v-model="filtros.cliente" placeholder="Nombre del cliente">
                        </div>
                        <div class="form-group">
                            <label>Fecha desde</label>
                            <input type="date" v-model="filtros.fecha_desde">
                        </div>
                        <div class="form-group">
                            <label>Fecha hasta</label>
                            <input type="date" v-model="filtros.fecha_hasta">
                        </div>
                        <div class="form-group">
                            <label>Estado</label>
                            <select v-model="filtros.estado">
                                <option value="">Todos</option>
                                <option value="ingresado">Ingresado</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="aprobada">Aprobada</option>
                                <option value="rechazada">Rechazada</option>
                                <option value="completada">Completada</option>
                            </select>
                        </div>
                    </div>
                    <button class="search-btn" @click="buscar" :disabled="buscando">
                        @{{ buscando ? 'Buscando...' : '🔍 Buscar Cotizaciones' }}
                    </button>
                </div>

                <!-- Resultados -->
                <div v-if="resultados.length > 0" class="table-container">
                    <h3 style="margin-bottom: 20px;">Resultados: @{{ resultados.length }} encontradas</h3>
                    <table class="results-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Destino</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Creador</th>
                                <th>Aprobador</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="c in resultados" :key="c.id">
                                <td><strong>@{{ c.id_cotizacion }}</strong></td>
                                <td>@{{ c.cliente }}</td>
                                <td>@{{ c.destino }}</td>
                                <td>@{{ new Date(c.fecha_creacion).toLocaleDateString() }}</td>
                                <td>$@{{ parseFloat(c.total).toFixed(2) }}</td>
                                <td>
                                    <span :class="'estado-badge estado-' + c.estado">
                                        @{{ c.estado }}
                                    </span>
                                </td>
                                <td>@{{ c.creador || 'Sistema' }}</td>
                                <td>@{{ c.aprobador || '—' }}</td>
                                <td>
                                    <button class="btn-action" @click="verDetalle(c)" title="Ver detalle">👁️</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else-if="buscado" class="search-card" style="text-align: center; padding: 40px;">
                    <p style="color: #64748b; font-size: 1.1em;">No se encontraron cotizaciones con los filtros especificados</p>
                </div>
            </div>
        </div>

        <!-- Modal Detalle -->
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
                        <p><strong>Fecha:</strong> @{{ new Date(cotizacionSeleccionada.fecha_creacion).toLocaleString() }}</p>
                        <p><strong>Creador:</strong> @{{ cotizacionSeleccionada.creador || 'Sistema' }}</p>
                        <p v-if="cotizacionSeleccionada.aprobador"><strong>Aprobador:</strong> @{{ cotizacionSeleccionada.aprobador }}</p>
                        <p v-if="cotizacionSeleccionada.fecha_aprobacion"><strong>Fecha aprobación:</strong> @{{ new Date(cotizacionSeleccionada.fecha_aprobacion).toLocaleString() }}</p>
                        <p><strong>Notas:</strong> @{{ cotizacionSeleccionada.notas || 'Sin notas' }}</p>
                    </div>
                    
                    <h4 style="margin-bottom: 15px;">Máquinas</h4>
                    <div v-for="detalle in cotizacionSeleccionada.detalles" :key="detalle.id" class="detalle-maquina">
                        <div style="display: flex; justify-content: space-between;">
                            <span><strong>@{{ detalle.maquina_nombre }}</strong> x @{{ detalle.cantidad }}</span>
                            <span>$@{{ (detalle.costo_operativo * detalle.cantidad).toFixed(2) }}</span>
                        </div>
                        <p v-if="detalle.observaciones" style="color: #64748b; margin-top: 5px;">
                            📝 @{{ detalle.observaciones }}
                        </p>
                    </div>
                    
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                        <div class="detalle-row">
                            <span>Subtotal:</span>
                            <span>$@{{ parseFloat(cotizacionSeleccionada.subtotal).toFixed(2) }}</span>
                        </div>
                        <div class="detalle-row">
                            <span>IVA:</span>
                            <span>$@{{ parseFloat(cotizacionSeleccionada.impuestos).toFixed(2) }}</span>
                        </div>
                        <div class="detalle-row" style="font-weight: bold;">
                            <span>TOTAL:</span>
                            <span>$@{{ parseFloat(cotizacionSeleccionada.total).toFixed(2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, reactive, onMounted } = Vue;
        
        createApp({
            setup() {
                const usuario = ref(<?php echo json_encode($usuario); ?>);
                const cargando = ref(false);
                const error = ref(null);
                const showUserMenu = ref(false);
                
                const filtros = reactive({
                    id_cotizacion: '',
                    cliente: '',
                    fecha_desde: '',
                    fecha_hasta: '',
                    estado: ''
                });
                
                const buscando = ref(false);
                const buscado = ref(false);
                const resultados = ref([]);
                
                const showModalDetalle = ref(false);
                const cotizacionSeleccionada = ref(null);
                
                const buscar = async () => {
                    buscando.value = true;
                    buscado.value = true;
                    error.value = null;
                    
                    try {
                        // Construir URL con parámetros
                        const params = new URLSearchParams();
                        params.append('action', 'todas');
                        if (filtros.id_cotizacion) params.append('id_cotizacion', filtros.id_cotizacion);
                        if (filtros.cliente) params.append('cliente', filtros.cliente);
                        if (filtros.fecha_desde) params.append('fecha_desde', filtros.fecha_desde);
                        if (filtros.fecha_hasta) params.append('fecha_hasta', filtros.fecha_hasta);
                        if (filtros.estado) params.append('estado', filtros.estado);
                        
                        const response = await fetch(`api/cotizaciones.php?${params.toString()}`);
                        if (!response.ok) throw new Error('Error en la búsqueda');
                        
                        resultados.value = await response.json();
                        
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        buscando.value = false;
                    }
                };
                
                const verDetalle = async (cotizacion) => {
                    try {
                        const response = await fetch(`api/cotizaciones.php?action=detalle&id=${cotizacion.id}`);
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
                
                const toggleUserMenu = () => {
                    showUserMenu.value = !showUserMenu.value;
                };
                
                const cerrarSesion = async () => {
                    await fetch('api/logout.php', { method: 'POST' });
                    window.location.href = 'index.php';
                };
                
                return {
                    usuario,
                    cargando,
                    error,
                    showUserMenu,
                    filtros,
                    buscando,
                    buscado,
                    resultados,
                    showModalDetalle,
                    cotizacionSeleccionada,
                    buscar,
                    verDetalle,
                    cerrarModalDetalle,
                    toggleUserMenu,
                    cerrarSesion
                };
            }
        }).mount('#app');
    </script>
</body>
</html>