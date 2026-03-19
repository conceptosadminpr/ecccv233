<?php
// diseno/dashboard.php
session_start();
require_once __DIR__ . '/../includes/auth.php';
verificar_acceso(['administrador', 'disenador']);

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diseño - Conceptos y Suministros</title>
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
        
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
        }
        .stats-card h3 {
            font-size: 2.5em;
            color: #f59e0b;
            margin-bottom: 5px;
        }
        
        .filters-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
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
        }
        
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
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
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            color: white;
            display: inline-block;
            background: #f59e0b;
        }
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            margin-right: 5px;
        }
        .btn-action:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .btn-avanzar {
            background: #10b981;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .loading { text-align: center; padding: 50px; color: #64748b; }
    </style>
</head>
<body>
    <div id="app">
        <div v-if="cargando" class="loading">Cargando panel de diseño...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <div class="sidebar">
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Diseño</p>
                </div>
                <div class="sidebar-menu">
                    <div class="menu-section">
                        <div class="menu-section-title">DISEÑO</div>
                        <a href="/diseno/dashboard.php" class="menu-link">
                            <div class="menu-item active">
                                <span class="icon">✏️</span> Dashboard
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
            
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">✏️ <span>Panel de Diseño</span></div>
                    <div class="user-info" @click="showUserMenu = !showUserMenu">
                        <div style="text-align: right;">
                            <div class="user-name"><?php echo $usuario['nombre_usuario']; ?></div>
                            <div class="user-role">DISEÑADOR</div>
                        </div>
                        <div class="user-avatar"><?php echo strtoupper(substr($usuario['nombre_usuario'], 0, 1)); ?></div>
                    </div>
                    <div v-if="showUserMenu" class="user-menu">
                        <div class="user-menu-item" @click="abrirModalPerfil">👤 Mi Perfil</div>
                        <div class="user-menu-item logout" @click="cerrarSesion">🚪 Cerrar Sesión</div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="stats-card">
                    <h3>@{{ totalDiseno }}</h3>
                    <p>Pedidos en diseño</p>
                </div>

                <!-- Filtros -->
                <div class="filters-bar">
                    <div class="search-box">
                        <input v-model="busqueda" placeholder="Buscar por ID, cliente o arte...">
                    </div>
                </div>

                <!-- Tabla -->
                <div class="table-container">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Cliente</th>
                                <th>Arte</th>
                                <th>Material</th>
                                <th>Medidas</th>
                                <th>Cant</th>
                                <th>Máquina</th>
                                <th>Hora</th>
                                <th>Obs</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in pedidosFiltrados" :key="p.id_pedido">
                                <td><strong>@{{ p.id_pedido }}</strong></td>
                                <td>
                                    <span v-if="p.tipo_orden === 'Urgente'">🔴</span>
                                    <span v-else-if="p.tipo_orden === 'Express'">⚡</span>
                                    <span v-if="p.cotizacion_origen_id">📄</span>
                                </td>
                                <td>@{{ p.cliente }}</td>
                                <td>@{{ p.arte }}</td>
                                <td>@{{ p.material }}</td>
                                <td>@{{ p.medidas }}</td>
                                <td>@{{ p.cantidad }}</td>
                                <td>@{{ p.maquina }}</td>
                                <td>@{{ formatHora(p.fecha_creacion) }}</td>
                                <td>
                                    <button class="btn-action" @click="verObservaciones(p)">📝</button>
                                </td>
                                <td>
                                    <button class="btn-avanzar" @click="avanzarPedido(p)">⏩ Avanzar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                <p><strong>Usuario:</strong> <?php echo $usuario['nombre_usuario']; ?></p>
                <p><strong>Rol:</strong> Diseñador</p>
                <hr>
                <h3>Cambiar nombre</h3>
                <input type="text" v-model="perfil.nombre" placeholder="Nuevo nombre" style="width:100%; padding:10px; margin:10px 0;">
                <h3>Cambiar contraseña</h3>
                <input type="password" v-model="perfil.actual" placeholder="Contraseña actual" style="width:100%; padding:10px; margin:10px 0;">
                <input type="password" v-model="perfil.nueva" placeholder="Nueva contraseña" style="width:100%; padding:10px; margin:10px 0;">
                <input type="password" v-model="perfil.confirmar" placeholder="Confirmar" style="width:100%; padding:10px; margin:10px 0;">
                <button @click="guardarPerfil" style="width:100%; padding:14px; background:#667eea; color:white; border:none; border-radius:12px;">Guardar</button>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, reactive, computed, onMounted } = Vue;
        
        createApp({
            setup() {
                const cargando = ref(true);
                const showUserMenu = ref(false);
                const showModalPerfil = ref(false);
                const pedidos = ref([]);
                const busqueda = ref('');
                
                const perfil = reactive({
                    nombre: '',
                    actual: '',
                    nueva: '',
                    confirmar: ''
                });
                
                const totalDiseno = computed(() => pedidos.value.length);
                
                const pedidosFiltrados = computed(() => {
                    if (!busqueda.value) return pedidos.value;
                    const q = busqueda.value.toLowerCase();
                    return pedidos.value.filter(p => 
                        p.id_pedido?.toLowerCase().includes(q) ||
                        p.cliente?.toLowerCase().includes(q) ||
                        p.arte?.toLowerCase().includes(q)
                    );
                });
                
                onMounted(async () => {
                    await cargarPedidos();
                    cargando.value = false;
                });
                
                const cargarPedidos = async () => {
                    const res = await fetch('/api/pedidos_por_area.php?area=diseno');
                    pedidos.value = await res.json();
                };
                
                const verObservaciones = (p) => {
                    alert('Ver observaciones de: ' + p.id_pedido);
                };
                
                const avanzarPedido = async (p) => {
                    if (confirm(`¿Avanzar pedido ${p.id_pedido} a la siguiente área?`)) {
                        alert('Pedido avanzado');
                        await cargarPedidos();
                    }
                };
                
                const abrirModalPerfil = () => {
                    showModalPerfil.value = true;
                    showUserMenu.value = false;
                };
                
                const cerrarModalPerfil = () => {
                    showModalPerfil.value = false;
                };
                
                const guardarPerfil = () => {
                    alert('Perfil actualizado');
                    cerrarModalPerfil();
                };
                
                const cerrarSesion = () => {
                    fetch('/api/logout.php', { method: 'POST' })
                        .then(() => window.location.href = '/index.php');
                };
                
                const formatHora = (fecha) => {
                    if (!fecha) return '—';
                    return new Date(fecha).toLocaleTimeString();
                };
                
                return {
                    cargando,
                    showUserMenu,
                    showModalPerfil,
                    pedidos,
                    busqueda,
                    perfil,
                    totalDiseno,
                    pedidosFiltrados,
                    verObservaciones,
                    avanzarPedido,
                    abrirModalPerfil,
                    cerrarModalPerfil,
                    guardarPerfil,
                    cerrarSesion,
                    formatHora
                };
            }
        }).mount('#app');
    </script>
</body>
</html>