<?php
// api/generar_pdf_facturacion.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

session_start();
if (!isset($_SESSION['usuario'])) {
    die('No autorizado');
}

$id = $_GET['id'] ?? 0;

// Obtener datos de la factura
$stmt = $pdo->prepare("SELECT f.*, u.nombre_usuario as creador 
                       FROM facturaciones f 
                       LEFT JOIN usuarios u ON f.usuario_creador_id = u.id 
                       WHERE f.id = ?");
$stmt->execute([$id]);
$factura = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$factura) {
    die('Factura no encontrada');
}

// Obtener datos del pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
$stmt->execute([$factura['pedido_id']]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

// Generar HTML del PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura ' . $factura['id_factura'] . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .header { 
            text-align: center; 
            margin-bottom: 30px;
            border-bottom: 3px solid #f97316;
            padding-bottom: 20px;
        }
        .header h1 { 
            color: #f97316; 
            margin: 0;
            font-size: 28px;
        }
        .header h2 { 
            color: #333; 
            margin: 5px 0;
            font-size: 18px;
        }
        .info-box { 
            background: #f8fafc; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }
        .info-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 15px; 
        }
        .info-item { margin-bottom: 8px; }
        .info-label { 
            font-weight: bold; 
            color: #1e293b;
            display: inline-block;
            width: 120px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
        }
        th { 
            background: #f97316; 
            color: white; 
            padding: 12px; 
            text-align: left; 
        }
        td { 
            padding: 10px; 
            border-bottom: 1px solid #e2e8f0; 
        }
        .totals { 
            text-align: right; 
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #f97316;
            font-size: 15px;
        }
        .grand-total { 
            font-weight: bold; 
            font-size: 18px; 
            color: #f97316; 
            margin-top: 10px;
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
            background: ' . ($factura['estado'] == 'aprobado' ? '#10b981' : 
                            ($factura['estado'] == 'pendiente' ? '#f59e0b' : 
                            ($factura['estado'] == 'rechazado' ? '#ef4444' : '#6b7280'))) . ';
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FACTURA #' . $factura['id_factura'] . '</h1>
        <h2>Conceptos y Suministros Internacionales</h2>
        <p>Fecha de emisión: ' . date('d/m/Y H:i', strtotime($factura['fecha_creacion'])) . '</p>
        <p>Estado: <span class="estado-badge">' . strtoupper($factura['estado']) . '</span></p>
    </div>

    <div class="info-box">
        <h3 style="margin-top: 0; color: #1e293b;">📋 Información General</h3>
        <div class="info-grid">
            <div class="info-item"><span class="info-label">Cliente:</span> ' . htmlspecialchars($factura['cliente']) . '</div>
            <div class="info-item"><span class="info-label">Pedido:</span> ' . $factura['pedido_id'] . '</div>
            <div class="info-item"><span class="info-label">Tipo Pago:</span> ' . ($factura['tipo_pago'] == 'nota' ? 'Nota' : 'Facturación') . '</div>
            <div class="info-item"><span class="info-label">Orden Compra:</span> ' . ($factura['orden_compra'] ?? '—') . '</div>
            <div class="info-item"><span class="info-label">ID SAT:</span> ' . ($factura['id_sat'] ?? '—') . '</div>
            <div class="info-item"><span class="info-label">Destino:</span> ' . ($factura['destino'] == 'directa' ? 'Directa' : 'Aprobación') . '</div>
        </div>
    </div>';

if ($pedido) {
    $html .= '
    <h3 style="color: #1e293b;">📦 Detalle del Pedido</h3>
    <table>
        <thead>
            <tr>
                <th>Arte</th>
                <th>Material</th>
                <th>Medidas</th>
                <th>Cantidad</th>
                <th>Máquina</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>' . htmlspecialchars($pedido['arte']) . '</td>
                <td>' . htmlspecialchars($pedido['material']) . '</td>
                <td>' . htmlspecialchars($pedido['medidas']) . '</td>
                <td>' . $pedido['cantidad'] . '</td>
                <td>' . htmlspecialchars($pedido['maquina']) . '</td>
            </tr>
        </tbody>
    </table>';
}

$html .= '
    <div class="totals">
        <div class="grand-total"><strong>TOTAL:</strong> $' . number_format($factura['total_mxn'], 2) . ' MXN</div>
    </div>';

if (!empty($factura['observaciones'])) {
    $html .= '
    <div class="info-box" style="margin-top: 25px;">
        <h4 style="margin-top: 0; color: #1e293b;">📌 Observaciones</h4>
        <p style="margin-bottom: 0;">' . nl2br(htmlspecialchars($factura['observaciones'])) . '</p>
    </div>';
}

$html .= '
    <div class="footer">
        <p>Documento generado el ' . date('d/m/Y H:i:s') . ' por ' . $_SESSION['usuario']['nombre_usuario'] . '</p>
        <p>Este documento es una factura oficial de Conceptos y Suministros Internacionales</p>
    </div>
</body>
</html>';

// Configurar DOMPDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Enviar PDF al navegador
$dompdf->stream("factura_{$factura['id_factura']}.pdf", array("Attachment" => false));
?>