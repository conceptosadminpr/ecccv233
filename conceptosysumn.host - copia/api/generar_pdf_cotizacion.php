<?php
// api/generar_pdf_cotizacion.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Cargar DOMPDF desde la carpeta vendor que ya subiste
require_once __DIR__ . '/../vendor/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

session_start();
if (!isset($_SESSION['usuario'])) {
    die('No autorizado');
}

$id = $_GET['id'] ?? 0;
if (!$id) {
    die('ID no proporcionado');
}

// Obtener datos de la cotización
$stmt = $pdo->prepare("SELECT c.*, u.nombre_usuario as creador 
                       FROM cotizaciones c 
                       LEFT JOIN usuarios u ON c.usuario_creador_id = u.id 
                       WHERE c.id = ?");
$stmt->execute([$id]);
$cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cotizacion) {
    die('Cotización no encontrada');
}

// Obtener productos
$stmt = $pdo->prepare("SELECT * FROM cotizacion_detalles WHERE cotizacion_id = ?");
$stmt->execute([$id]);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Determinar color según estado
$color_estado = '#3b82f6'; // azul para ingresado
if ($cotizacion['estado'] == 'aprobada') $color_estado = '#10b981';
if ($cotizacion['estado'] == 'rechazada') $color_estado = '#ef4444';
if ($cotizacion['estado'] == 'completada') $color_estado = '#8b5cf6';

// Generar HTML del PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cotización ' . $cotizacion['id_cotizacion'] . '</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 30px;
            color: #333;
            line-height: 1.5;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }
        .header h1 { 
            color: #667eea; 
            margin: 0;
            font-size: 32px;
            font-weight: bold;
        }
        .header h2 { 
            color: #333; 
            margin: 5px 0;
            font-size: 20px;
            font-weight: normal;
        }
        .header p {
            color: #64748b;
            margin: 5px 0;
        }
        .info-box { 
            background: #f8fafc; 
            padding: 20px; 
            border-radius: 10px; 
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }
        .info-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 15px; 
        }
        .info-item { 
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-label { 
            font-weight: bold; 
            color: #1e293b;
            display: inline-block;
            width: 100px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
            font-size: 13px;
        }
        th { 
            background: #667eea; 
            color: white; 
            padding: 12px; 
            text-align: left; 
            font-weight: 600;
        }
        td { 
            padding: 10px; 
            border-bottom: 1px solid #e2e8f0; 
        }
        .totals { 
            text-align: right; 
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
            font-size: 15px;
        }
        .total-row { 
            padding: 5px 0; 
        }
        .grand-total { 
            font-weight: bold; 
            font-size: 18px; 
            color: #667eea; 
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
        }
        .footer { 
            text-align: center; 
            margin-top: 40px; 
            color: #64748b; 
            font-size: 11px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
        .estado-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 25px;
            color: white;
            font-size: 13px;
            font-weight: bold;
            background: ' . $color_estado . ';
            text-transform: uppercase;
        }
        .observacion {
            background: #f8fafc;
            padding: 8px 12px;
            font-style: italic;
            color: #64748b;
            font-size: 12px;
            border-left: 4px solid #667eea;
            margin: 5px 0;
        }
        .notas-generales {
            background: #fff7ed;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #f59e0b;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>COTIZACIÓN #' . $cotizacion['id_cotizacion'] . '</h1>
        <h2>Conceptos y Suministros Internacionales</h2>
        <p>Fecha de emisión: ' . date('d/m/Y H:i', strtotime($cotizacion['fecha_creacion'])) . '</p>
        <p>Estado: <span class="estado-badge">' . strtoupper($cotizacion['estado']) . '</span></p>
    </div>

    <div class="info-box">
        <h3 style="margin-top: 0; color: #1e293b; margin-bottom: 15px;">📋 Datos del Cliente</h3>
        <div class="info-grid">
            <div class="info-item"><span class="info-label">Cliente:</span> ' . htmlspecialchars($cotizacion['cliente']) . '</div>
            <div class="info-item"><span class="info-label">Destino:</span> ' . htmlspecialchars($cotizacion['destino']) . '</div>
            <div class="info-item"><span class="info-label">Creador:</span> ' . ($cotizacion['creador'] ?? 'Sistema') . '</div>
            <div class="info-item"><span class="info-label">Fecha Entrega:</span> ' . ($cotizacion['fecha_entrega'] ? date('d/m/Y', strtotime($cotizacion['fecha_entrega'])) : 'No especificada') . '</div>
        </div>
    </div>

    <h3 style="color: #1e293b; margin-bottom: 15px;">📦 Productos</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Arte</th>
                <th>Material</th>
                <th>Medidas</th>
                <th>Cant</th>
                <th>Máquina</th>
                <th>Precio Unit.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>';

$contador = 1;
foreach ($productos as $p) {
    $html .= '
            <tr>
                <td>' . $contador++ . '</td>
                <td>' . htmlspecialchars($p['arte']) . '</td>
                <td>' . htmlspecialchars($p['material']) . '</td>
                <td>' . htmlspecialchars($p['medidas']) . '</td>
                <td style="text-align: center;">' . $p['cantidad'] . '</td>
                <td>' . htmlspecialchars($p['maquina']) . '</td>
                <td style="text-align: right;">$' . number_format($p['precio_unitario'], 2) . '</td>
                <td style="text-align: right;">$' . number_format($p['subtotal'], 2) . '</td>
            </tr>';
    
    if (!empty($p['observaciones'])) {
        $html .= '
            <tr>
                <td colspan="8" class="observacion">
                    <strong>📝 Observación:</strong> ' . htmlspecialchars($p['observaciones']) . '
                </td>
            </tr>';
    }
}

$html .= '
        </tbody>
    </table>

    <div class="totals">
        <div class="total-row"><strong>Subtotal:</strong> $' . number_format($cotizacion['subtotal'], 2) . '</div>
        <div class="total-row"><strong>IVA (16%):</strong> $' . number_format($cotizacion['impuestos'], 2) . '</div>
        <div class="total-row grand-total"><strong>TOTAL:</strong> $' . number_format($cotizacion['total'], 2) . '</div>
    </div>';

if (!empty($cotizacion['notas'])) {
    $html .= '
    <div class="notas-generales">
        <h4 style="margin-top: 0; color: #f59e0b; margin-bottom: 10px;">📌 Notas Generales</h4>
        <p style="margin-bottom: 0; color: #1e293b;">' . nl2br(htmlspecialchars($cotizacion['notas'])) . '</p>
    </div>';
}

$html .= '
    <div class="footer">
        <p>Documento generado el ' . date('d/m/Y H:i:s') . ' por ' . htmlspecialchars($_SESSION['usuario']['nombre_usuario']) . '</p>
        <p>Este documento es una cotización oficial de Conceptos y Suministros Internacionales</p>
        <p>Los precios incluyen IVA y están sujetos a cambios sin previo aviso</p>
    </div>
</body>
</html>';

// Configurar DOMPDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'Arial');
$options->set('isPhpEnabled', false);
$options->set('isJavascriptEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Enviar PDF al navegador
$dompdf->stream("cotizacion_{$cotizacion['id_cotizacion']}.pdf", array(
    "Attachment" => false, // false = ver en navegador, true = descargar
    "compress" => true
));
?>