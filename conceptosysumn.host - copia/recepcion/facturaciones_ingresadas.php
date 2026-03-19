<?php
// recepcion/facturaciones_ingresadas.php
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
    <title>Facturaciones Pendientes - Recepción</title>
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
        
        .facturas-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }
        
        .facturas-table th {
            text-align: left;
            padding: 16px 12px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .facturas-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .facturas-table tbody tr:hover td {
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
        
        .estado-pendiente { background: #f59e0b; }
        .estado-aprobado { background: #10b981; }
        .estado-rechazado { background: #ef4444; }
        
        .tipo-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7em;
            font-weight: 600;
            display: inline-block;
        }
        
        .tipo-nota { background: #667eea; color: white; }
        .tipo-factura { background: #f97316; color: white; }
        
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
        
        .btn-approve:hover { background: #10b981; }
        .btn-reject:hover { background: #ef4444; }
        .btn-view:hover { background: #3b82f6; }
        .btn-pdf { background: #dc2626; color: white; }
        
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
        <div v-else-if="cargando" class="loading">Cargando facturaciones...</div>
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
                            <div class="menu-item">
                                <span class="icon">🧾</span> Nueva facturación
                            </div>
                        </a>
                        <a href="/recepcion/facturaciones_ingresadas.php" class="menu-link">
                            <div class="menu-item active">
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
                    <div class="breadcrumb">📋 <span>Facturaciones Pendientes</span></div>
                    <div class="user-info" @click="toggleUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name"><?php echo $usuario['nombre_usuario']; ?></div>
                            <div class="user-role">RECEPCIÓN</div>
                        </div>
                        <div class="user-avatar"><?php echo strtoupper(substr($usuario['nombre_usuario'], 0, 1)); ?></div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item" @click="abrirModalPerfil">👤 Mi Perfil</div>
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <h3>@{{ totalPendientes }}</h3>
                        <p>Pendientes</p>
                    </div>
                    <div class="stat-card">
                        <h3>$@{{ totalMonto.toFixed(2) }}</h3>
                        <p>Monto pendiente</p>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filters-bar">
                    <div class="search-box">
                        <input v-model="searchQuery" placeholder="Buscar por ID o cliente...">
                    </div>
                    <select class="filter-select" v-model="filterTipo">
                        <option value="">Todos los tipos</option>
                        <option value="nota">Nota</option>
                        <option value="facturacion">Facturación</option>
                    </select>
                </div>

                <!-- Tabla -->
                <div class="table-container">
                    <table class="facturas-table">
                        <thead>
                            <tr>
                                <th>ID Factura</th>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Tipo</th>
                                <th>ID SAT</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="f in facturasFiltradas" :key="f.id">
                                <td><strong>@{{ f.id_factura }}</strong></td>
                                <td>@{{ f.pedido_id }}</td>
                                <td>@{{ f.cliente }}</td>
                                <td>$@{{ parseFloat(f.total_mxn).toFixed(2) }}</td>
                                <td>
                                    <span :class="'tipo-badge ' + (f.tipo_pago === 'nota' ? 'tipo-nota' : 'tipo-factura')">
                                        {{ f.tipo_pago === 'nota' ? 'Nota' : 'Factura' }}
                                    </span>
                                </td>
                                <td>@{{ f.id_sat || '—' }}</td>
                                <td>@{{ formatFecha(f.fecha_creacion) }}</td>
                                <td>
                                    <span :class="'estado-badge estado-' + f.estado">
                                        @{{ f.estado }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-action btn-view" @click="verDetalle(f)" title="Ver">👁️</button>
                                    <button v-if="esAdmin && f.estado === 'pendiente'" class="btn-action btn-approve" @click="aprobarFactura(f, true)" title="Aprobar">✅</button>
                                    <button v-if="esAdmin && f.estado === 'pendiente'" class="btn-action btn-reject" @click="aprobarFactura(f, false)" title="Rechazar">❌</button>
                                    <button class="btn-action btn-pdf" @click="generarPDF(f)" title="PDF">📄</button>
                                </td>
                            </tr>
                            <tr v-if="facturasFiltradas.length === 0">
                                <td colspan="9" style="text-align: center; padding: 40px;">
                                    No hay facturaciones pendientes
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, computed, onMounted } = Vue;
        
        createApp({
            setup() {
                const cargando = ref(true);
                const error = ref(null);
                const successMessage = ref('');
                const showUserMenu = ref(false);
                const esAdmin = ref(<?php echo json_encode($es_admin); ?>);
                
                // Datos
                const facturas = ref([]);
                const searchQuery = ref('');
                const filterTipo = ref('');
                
                // Estadísticas
                const totalPendientes = computed(() => {
                    return facturas.value.filter(f => f.estado === 'pendiente').length;
                });
                
                const totalMonto = computed(() => {
                    return facturas.value
                        .filter(f => f.estado === 'pendiente')
                        .reduce((sum, f) => sum + parseFloat(f.total_mxn || 0), 0);
                });
                
                // Facturas filtradas
                const facturasFiltradas = computed(() => {
                    let filtradas = facturas.value;
                    
                    if (searchQuery.value) {
                        const q = searchQuery.value.toLowerCase();
                        filtradas = filtradas.filter(f => 
                            (f.id_factura && f.id_factura.toLowerCase().includes(q)) ||
                            (f.cliente && f.cliente.toLowerCase().includes(q))
                        );
                    }
                    
                    if (filterTipo.value) {
                        filtradas = filtradas.filter(f => f.tipo_pago === filterTipo.value);
                    }
                    
                    return filtradas;
                });
                
                onMounted(() => {
                    cargarFacturas();
                });
                
                const cargarFacturas = async () => {
                    try {
                        const response = await fetch('/api/facturaciones.php?action=pendientes');
                        if (!response.ok) throw new Error('Error al cargar');
                        const data = await response.json();
                        facturas.value = data;
                    } catch (err) {
                        error.value = err.message;
                    } finally {
                        cargando.value = false;
                    }
                };
                
                const verDetalle = (factura) => {
                    alert('Ver detalle de ' + factura.id_factura);
                };
                
                const aprobarFactura = async (factura, aprobar) => {
                    if (!esAdmin.value) return;
                    alert(aprobar ? 'Aprobando...' : 'Rechazando...');
                };
                
                const generarPDF = (factura) => {
                    alert('Generando PDF...');
                };
                
                const formatFecha = (fecha) => {
                    if (!fecha) return '—';
                    return new Date(fecha).toLocaleDateString();
                };
                
                const toggleUserMenu = () => {
                    showUserMenu.value = !showUserMenu.value;
                };
                
                const cerrarSesion = async () => {
                    await fetch('/api/logout.php', { method: 'POST' });
                    window.location.href = '/index.php';
                };
                
                const abrirModalPerfil = () => {
                    alert('Perfil');
                };
                
                return {
                    cargando,
                    error,
                    successMessage,
                    showUserMenu,
                    esAdmin,
                    facturas,
                    facturasFiltradas,
                    searchQuery,
                    filterTipo,
                    totalPendientes,
                    totalMonto,
                    verDetalle,
                    aprobarFactura,
                    generarPDF,
                    formatFecha,
                    toggleUserMenu,
                    cerrarSesion,
                    abrirModalPerfil
                };
            }
        }).mount('#app');
    </script>
</body>
</html>