<?php
// recepcion/cotizaciones.php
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
    <title>Nueva Cotización - Recepción</title>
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
        
        /* Sidebar (mismos estilos que antes) */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1e2b 0%, #2d3345 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            height: 100vh;
            position: relative;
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
        
        /* Formulario */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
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
            border-left: 4px solid #f97316;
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
        }
        
        .add-btn {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 20px;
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
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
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
        <div v-else-if="cargando" class="loading">Cargando...</div>
        <div v-else class="dashboard-layout" style="display: flex; width: 100%; height: 100vh;">
            
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h2>Mi Aplicación</h2>
                    <p>Recepción</p>
                </div>
                <div class="sidebar-menu">
                    <div class="menu-section-title">RECEPCIÓN</div>
                    <a href="/recepcion/dashboard.php" class="menu-link">
                        <div class="menu-item">
                            <span class="icon">📋</span> Dashboard
                        </div>
                    </a>
                    <a href="/recepcion/cotizaciones.php" class="menu-link">
                        <div class="menu-item active">
                            <span class="icon">💰</span> Nueva Cotización
                        </div>
                    </a>
                    <a href="/recepcion/historial.php" class="menu-link">
                        <div class="menu-item">
                            <span class="icon">📚</span> Historial
                        </div>
                    </a>
                    
                    <div class="menu-section-title" style="margin-top: 30px;">CUENTA</div>
                    <div class="menu-item" @click="abrirModalPerfil">
                        <span class="icon">👤</span> Mi Perfil
                    </div>
                    <div class="menu-item" @click="cerrarSesion">
                        <span class="icon">🚪</span> Cerrar Sesión
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="top-nav">
                    <div class="breadcrumb">💰 <span>Nueva Cotización</span></div>
                    <div class="user-info" @click="showUserMenu = !showUserMenu">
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

                <!-- Mensajes -->
                <div v-if="successMessage" class="success-message">@{{ successMessage }}</div>
                <div v-if="formError" class="error-message">@{{ formError }}</div>

                <!-- Formulario -->
                <div class="content-card">
                    <h2 style="margin-bottom: 20px;">Crear Nueva Cotización</h2>
                    
                    <!-- Datos del Cliente -->
                    <div class="cliente-section">
                        <h3>📋 Datos del Cliente</h3>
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
                    
                    <!-- Productos -->
                    <h3>📦 Productos</h3>
                    
                    <div v-for="(producto, index) in cotizacion.productos" :key="index" class="producto-item">
                        <button class="remove-btn" @click="eliminarProducto(index)" type="button" v-if="cotizacion.productos.length > 1">×</button>
                        
                        <div style="margin-bottom: 15px;">
                            <strong>Producto #{{ index + 1 }}</strong>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Arte</label>
                                <input type="text" v-model="producto.arte" placeholder="Nombre del diseño">
                            </div>
                            <div class="form-group">
                                <label>Material</label>
                                <input type="text" v-model="producto.material" placeholder="Tipo de material">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Medidas</label>
                                <input type="text" v-model="producto.medidas" placeholder="Ej: 2m x 3m">
                            </div>
                            <div class="form-group">
                                <label>Cantidad</label>
                                <input type="number" v-model="producto.cantidad" min="1">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Máquina</label>
                                <input type="text" v-model="producto.maquina" placeholder="Máquina a utilizar">
                            </div>
                            <div class="form-group">
                                <label>Precio Unitario</label>
                                <input type="number" v-model="producto.precio_unitario" min="0" step="0.01">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Acabados</label>
                                <input type="text" v-model="producto.acabados" placeholder="Ojillos, dobladillo, etc">
                            </div>
                            <div class="form-group">
                                <label>Fecha Entrega</label>
                                <input type="date" v-model="producto.fecha_entrega">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tipo de Orden</label>
                                <select v-model="producto.tipo_orden">
                                    <option value="Normal">Normal</option>
                                    <option value="Urgente">Urgente</option>
                                    <option value="Express">Express</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Observaciones</label>
                            <textarea v-model="producto.observaciones" rows="2" placeholder="Notas..."></textarea>
                        </div>
                    </div>
                    
                    <button class="add-btn" @click="agregarProducto">
                        + Agregar Producto
                    </button>
                    
                    <!-- Totales -->
                    <div class="total-card">
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span>$@{{ subtotal.toFixed(2) }}</span>
                        </div>
                        <div class="total-row">
                            <span>IVA (16%):</span>
                            <span>$@{{ impuestos.toFixed(2) }}</span>
                        </div>
                        <div class="total-row" style="font-weight: bold;">
                            <span>TOTAL:</span>
                            <span>$@{{ total.toFixed(2) }}</span>
                        </div>
                    </div>
                    
                    <button class="btn-save" @click="guardarCotizacion" :disabled="guardando">
                        @{{ guardando ? 'Guardando...' : 'Guardar Cotización' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Perfil (simplificado) -->
        <div class="modal" v-if="showModalPerfil" style="display: flex; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
            <div style="background:white; padding:30px; border-radius:24px; max-width:500px;">
                <h2>👤 Mi Perfil</h2>
                <p><strong>Usuario:</strong> <?php echo $usuario['nombre_usuario']; ?></p>
                <p><strong>Rol:</strong> Recepción</p>
                <hr>
                <button @click="showModalPerfil = false" style="padding:10px 20px; background:#64748b; color:white; border:none; border-radius:8px;">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, reactive, computed } = Vue;
        
        createApp({
            setup() {
                const cargando = ref(false);
                const error = ref(null);
                const successMessage = ref('');
                const formError = ref('');
                const showUserMenu = ref(false);
                const guardando = ref(false);
                const showModalPerfil = ref(false);
                
                const cotizacion = reactive({
                    cliente: '',
                    destino: '',
                    productos: [{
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
                    }]
                });
                
                const subtotal = computed(() => {
                    return cotizacion.productos.reduce((sum, p) => {
                        return sum + (parseFloat(p.precio_unitario || 0) * parseInt(p.cantidad || 1));
                    }, 0);
                });
                
                const impuestos = computed(() => subtotal.value * 0.16);
                const total = computed(() => subtotal.value + impuestos.value);
                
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
                
                const guardarCotizacion = async () => {
                    // Validaciones básicas
                    if (!cotizacion.cliente || !cotizacion.destino) {
                        formError.value = 'Cliente y destino son obligatorios';
                        return;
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
                        cotizacion.productos = [{
                            arte: '', material: '', medidas: '', cantidad: 1,
                            maquina: '', precio_unitario: 0, acabados: '',
                            fecha_entrega: '', tipo_orden: 'Normal', observaciones: ''
                        }];
                        
                        setTimeout(() => successMessage.value = '', 5000);
                        
                    } catch (err) {
                        console.error('Error:', err);
                        formError.value = err.message;
                    } finally {
                        guardando.value = false;
                    }
                };
                
                const cerrarSesion = () => {
                    fetch('/api/logout.php', { method: 'POST' })
                        .then(() => window.location.href = '/index.php');
                };
                
                const abrirModalPerfil = () => {
                    showModalPerfil.value = true;
                    showUserMenu.value = false;
                };
                
                return {
                    cargando,
                    error,
                    successMessage,
                    formError,
                    showUserMenu,
                    guardando,
                    showModalPerfil,
                    cotizacion,
                    subtotal,
                    impuestos,
                    total,
                    agregarProducto,
                    eliminarProducto,
                    guardarCotizacion,
                    cerrarSesion,
                    abrirModalPerfil
                };
            }
        }).mount('#app');
    </script>
</body>
</html>