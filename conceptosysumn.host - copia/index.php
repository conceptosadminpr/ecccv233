<?php
// index.php
session_start();

if (isset($_SESSION['usuario']) && isset($_SESSION['usuario']['id'])) {
    $rol = $_SESSION['usuario']['rol'] ?? null;
    $roles_validos = ['administrador', 'recepcion', 'disenador', 'impresion', 'acabados', 'ruta'];
    
    if (!in_array($rol, $roles_validos)) {
        session_destroy();
    } else {
        switch($rol) {
            case 'administrador':
                header('Location: admin/dashboard.php');
                break;
            case 'recepcion':
                header('Location: recepcion/dashboard.php');
                break;
            case 'disenador':
                header('Location: diseno/dashboard.php');
                break;
            case 'impresion':
                header('Location: impresion/dashboard.php');
                break;
            case 'acabados':
                header('Location: acabados/dashboard.php');
                break;
            case 'ruta':
                header('Location: ruta/dashboard.php');
                break;
            default:
                header('Location: dashboard_usuario.php');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conceptos y Suministros Internacionales</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGQ9Ik0zNiAxOGwxMiAxMi0xMiAxMi0xMi0xMiAxMi0xMnoiIHN0cm9rZT0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIgc3Ryb2tlLXdpZHRoPSIxLjUiLz48cGF0aCBkPSJNMjQgMzBsMTItMTIgMTIgMTItMTIgMTItMTItMTJ6IiBzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiIHN0cm9rZS13aWR0aD0iMS41Ii8+PC9nPjwvc3ZnPg==');
            opacity: 0.5;
            z-index: 1;
        }
        
        #app {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            padding: 20px;
        }
        
        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            padding: 48px 40px;
            animation: slideUp 0.5s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-img {
            max-width: 220px;
            max-height: 120px;
            object-fit: contain;
            border-radius: 12px;
        }

        .logo-placeholder {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 3em;
            font-weight: bold;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        h1 {
            text-align: center;
            color: #1a1e2b;
            margin-bottom: 8px;
            font-size: 2.2em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 40px;
            font-size: 1em;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
            font-size: 0.95em;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-group input::placeholder {
            color: #a0aec0;
            font-size: 14px;
        }

        .error-message {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 0.95em;
            border-left: 4px solid #ef4444;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .error-message::before {
            content: '⚠️';
            font-size: 1.2em;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 20px;
        }

        .login-btn {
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
            box-shadow: 0 10px 20px -5px rgba(102, 126, 234, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .login-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(102, 126, 234, 0.6);
        }

        .login-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .forgot-password {
            margin-top: 24px;
            text-align: center;
        }

        .forgot-password a {
            color: #64748b;
            text-decoration: none;
            font-size: 0.9em;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #667eea;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .version {
            text-align: center;
            margin-top: 32px;
            color: #94a3b8;
            font-size: 0.85em;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="login-card">
            <div class="logo-container">
                <img src="assets/img/logo.png" alt="Logo Conceptos y Suministros" class="logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="logo-placeholder" style="display: none;">🏭</div>
            </div>
            
            <h1>Bienvenido</h1>
            <p class="subtitle">Inicia sesión en tu cuenta</p>
            
            <form @submit.prevent="handleSubmit">
                <div v-if="error" class="error-message">@{{ error }}</div>
                
                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input 
                        type="text" 
                        id="usuario" 
                        v-model="nombre_usuario" 
                        placeholder="Ingresa tu usuario"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        v-model="contrasena" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div class="action-buttons">
                    <button type="submit" class="login-btn" :disabled="loading">
                        <span v-if="loading" class="loading-spinner"></span>
                        <span v-else>Iniciar sesión</span>
                    </button>
                </div>
            </form>
            
            <div class="forgot-password">
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>
            
            <div class="version">
                © 2026 Conceptos y Suministros Internacionales SA de CV
            </div>
        </div>
    </div>

    <script>
    const { createApp, ref } = Vue;

    createApp({
        setup() {
            const nombre_usuario = ref('');
            const contrasena = ref('');
            const error = ref('');
            const loading = ref(false);

            const handleSubmit = async () => {
                if (!nombre_usuario.value || !contrasena.value) {
                    error.value = 'Por favor ingresa usuario y contraseña';
                    return;
                }

                loading.value = true;
                error.value = '';

                try {
                    const response = await fetch('api/login.php', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            nombre_usuario: nombre_usuario.value,
                            contrasena: contrasena.value
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.error || 'Error al iniciar sesión');
                    }
                    
                    sessionStorage.setItem('usuario', JSON.stringify(data.usuario));
                    
                    // Redirección según el rol
                    switch(data.usuario.rol) {
                        case 'administrador':
                            window.location.href = 'admin/dashboard.php';
                            break;
                        case 'recepcion':
                            window.location.href = 'recepcion/dashboard.php';
                            break;
                        case 'disenador':
                            window.location.href = 'diseno/dashboard.php';
                            break;
                        case 'impresion':
                            window.location.href = 'impresion/dashboard.php';
                            break;
                        case 'acabados':
                            window.location.href = 'acabados/dashboard.php';
                            break;
                        case 'ruta':
                            window.location.href = 'ruta/dashboard.php';
                            break;
                        default:
                            window.location.href = 'dashboard_usuario.php';
                    }
                    
                } catch (err) {
                    error.value = err.message || 'Error de conexión con el servidor';
                } finally {
                    loading.value = false;
                }
            };

            return {
                nombre_usuario,
                contrasena,
                error,
                loading,
                handleSubmit
            };
        }
    }).mount('#app');
    </script>
</body>
</html>