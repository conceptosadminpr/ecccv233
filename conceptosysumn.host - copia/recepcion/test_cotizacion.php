<!DOCTYPE html>
<html>
<head>
    <title>Test Cotización</title>
</head>
<body>
    <h2>Prueba de creación de cotización</h2>
    <button onclick="testCrear()">Crear cotización de prueba</button>
    <pre id="resultado"></pre>

    <script>
    async function testCrear() {
        const resultado = document.getElementById('resultado');
        resultado.textContent = 'Enviando...';
        
        const datos = {
            cliente: 'Cliente Test',
            destino: 'Destino Test',
            productos: [{
                arte: 'Arte Test',
                material: 'Material Test',
                medidas: '2x3',
                cantidad: 1,
                maquina: 'HP Latex 360',
                precio_unitario: 100,
                acabados: 'Test',
                fecha_entrega: '2026-03-20',
                tipo_orden: 'Normal',
                observaciones: 'Test'
            }]
        };
        
        try {
            const response = await fetch('/api/cotizaciones_recepcion.php?action=crear', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(datos)
            });
            
            const text = await response.text();
            resultado.textContent = `Status: ${response.status}\n\nRespuesta:\n${text}`;
            
        } catch (err) {
            resultado.textContent = 'Error: ' + err.message;
        }
    }
    </script>
</body>
</html>