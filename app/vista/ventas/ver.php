<?php
$current_page = 'venta';
$current_action = 'ver';
$page_title = 'Detalle de Venta #' . $venta_info['id'];
$content = '
<div class="container-fluid">
    
      
    

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-receipt me-2"></i>
                Venta #' . $venta_info['id'] . '
            </h1>
            <p class="text-muted mb-0">Detalle completo de la venta</p>
        </div>
        <div>
            <a href="?controlador=venta&accion=listar" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-2"></i>
                Volver al Historial
            </a>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer me-2"></i>
                    Imprimir
                </button>
                
            </div>
        </div>
    </div>

  

    <div class="row">
        <!-- Información de la Venta -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Información de la Venta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        
                        <div class="col-6">
                            <small class="text-muted">Fecha</small>
                            <div class="fw-bold">' . date('d/m/Y H:i', strtotime($venta_info['fecha'])) . '</div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Vendedor</small>
                            <div class="fw-bold">' . htmlspecialchars(ucwords(mb_strtolower($venta_info['empleado'], 'UTF-8'))) . '</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Total</small>
                            <div class="fw-bold text-success fs-5">$' . number_format($venta_info['total'], 0, ',', '.') . '</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Método de Pago</small>
                            <div class="fw-bold">' . htmlspecialchars(ucfirst(strtolower(string: $venta_info['metodo_pago'] ?? 'Efectivo'))) . '</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Estado</small>
                            <div class="fw-bold text-success">Completada</div>
                        </div>
                    </div>
                    ' . (!empty($venta_info['observaciones']) ? '
                    <div class="mt-3">
                        <small class="text-muted">Observaciones</small>
                        <div class="fw-light">' . nl2br(htmlspecialchars($venta_info['observaciones'])) . '</div>
                    </div>
                    ' : '') . '
                </div>
            </div>
        </div>

        <!-- Información del Cliente -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person me-2"></i>
                        Información del Cliente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <small class="text-muted">Nombre Completo</small>
                            <div class="fw-bold">' . htmlspecialchars(ucwords(strtolower($venta_info['cliente']))) . '</div>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">RUT</small>
                            <div class="fw-bold">' . htmlspecialchars(preg_replace('/(\d)(?=(\d{3})+(?!\d))/', '$1.', rtrim(substr($venta_info['cliente_rut'], 0, -1), '-')) . '-' . substr($venta_info['cliente_rut'], -1)) . '</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Productos Vendidos -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="card-title mb-0">
                <i class="bi bi-cart-check me-2"></i>
                Productos Vendidos
            </h5>
        </div>
        <div class="card-body">
            ' . (empty($detalles) ? '
            <div class="text-center py-4">
                <i class="bi bi-exclamation-triangle display-4 text-warning"></i>
                <h5 class="mt-3 text-warning">No hay detalles de productos</h5>
                <p class="text-muted">Los productos vendidos no están registrados en el sistema.</p>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover print-table">
                    <thead class="table-light">
                        <tr>
                            <th>CANT</th>
                            <th>DESCRIPCIÓN</th>
                            <th class="text-end">PRECIO UN</th>
                            <th class="text-end">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($detalle, $index) {
                            $subtotal = $detalle['cantidad'] * $detalle['precio'];
                            // Separar el nombre del producto y el volumen si existe
                            $producto = $detalle['producto'];
                            if (preg_match('/^(.+?)(\s+\d+\s*ml)$/i', $producto, $matches)) {
                                $nombre = ucwords(strtolower($matches[1]));
                                $volumen = $matches[2];
                                $descripcion = htmlspecialchars($nombre . ' - ' . trim($volumen));
                            } else {
                                $descripcion = htmlspecialchars(ucwords(strtolower($detalle['producto'])));
                            }
                            if (!empty($detalle['marca'])) {
                                $descripcion .= ' ' . htmlspecialchars($detalle['marca']);
                            }
                            return '
                            <tr>
                                <td class="text-center">' . $detalle['cantidad'] . '</td>
                                <td>' . $descripcion . '</td>
                                <td class="text-end">$' . number_format($detalle['precio'], 0, ',', '.') . '</td>
                                <td class="text-end">$' . number_format($subtotal, 0, ',', '.') . '</td>
                            </tr>';
                        }, $detalles, array_keys($detalles))) . '
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6" class="text-end fw-bold">Total:</td>
                            <td class="text-end fw-bold fs-5 text-success">$' . number_format($venta_info['total'], 0, ',', '.') . '</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            
            ') . '
        </div>
    </div>

    <!-- Contenido solo visible en impresión -->
    <div class="print-content d-none">
        <!-- Encabezado de la boleta -->
        <div style="text-align: center; margin-bottom: 10px;">
            <h1 style="font-size: 16px; font-weight: bold; margin: 0;">MINIMARKET</h1>
            <p style="margin: 2px 0;">RUT: 77.XXX.XXX-X</p>
            <p style="margin: 2px 0;">DIRECCIÓN: Calle Principal #123, Ciudad</p>
            <p style="margin: 2px 0;">TELÉFONO: +56 9 1234 5678</p>
            <p style="margin: 2px 0;">GIRO: VENTA AL POR MENOR EN COMERCIOS</p>
            <h2 style="margin: 5px 0; font-size: 14px;">BOLETA ELECTRÓNICA N° ' . str_pad($venta_info['id'], 8, "0", STR_PAD_LEFT) . '</h2>
            <p style="margin: 2px 0;">S.I.I. - PROVIDENCIA</p>
            <p style="margin: 2px 0;">Fecha Emisión: ' . date('d/m/Y', strtotime($venta_info['fecha'])) . '</p>
        </div>
        
        <!-- Línea separadora -->
        <div style="border-top: 1px solid #000; margin: 5px 0;"></div>
        
        <!-- Tabla de productos -->
        <div style="margin: 10px 0;">
            <table style="width: 100%; font-size: 12px;">
                <tr style="border-bottom: 1px dashed #000;">
                    <td style="padding: 2px;">CODIGO</td>
                    <td style="padding: 2px;">DESCRIPCION</td>
                    <td style="padding: 2px;">CANTIDAD</td>
                    <td style="text-align: right; padding: 2px;">SUBTOTAL</td>
                </tr>
               
                ' . implode('', array_map(function($detalle, $index) {
                    $subtotal = $detalle['cantidad'] * $detalle['precio'];
                    $cantidad = $detalle['cantidad'];
                    $descripcion = htmlspecialchars(ucfirst(strtolower($detalle['producto'])));
                    if (!empty($detalle['marca'])) {
                        $descripcion .= ' ' . htmlspecialchars($detalle['marca']);
                    }
                    return '
                <tr>
                    <td style="padding: 2px;">' . str_pad($index + 1, 4, "0", STR_PAD_LEFT) . '</td>
                    <td style="padding: 2px;">' . $descripcion . '</td>
                    <td style="padding: 2px; text-align: center;">' . $cantidad . '</td>
                    <td style="text-align: right; padding: 2px;">' . number_format($subtotal, 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 2px;">' . 
                   // $detalle['cantidad'] . ' Und X $ ' . number_format($detalle['precio'], 0, ',', '.') . 
                    '</td>
                </tr>';
                }, $detalles, array_keys($detalles))) . '
            </table>
        </div>

        <!-- Línea separadora -->
        <div style="border-top: 1px solid #000; margin: 5px 0;"></div>

        <!-- Totales -->
        <div style="margin: 10px 0;">
            <table style="width: 100%; font-size: 12px;">
                <tr>
                    <td style="text-align: right; padding: 2px;">NETO $</td>
                    <td style="text-align: right; width: 100px; padding: 2px;">' . number_format(round($venta_info['total'] / 1.19), 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td style="text-align: right; padding: 2px;">IVA 19% $</td>
                    <td style="text-align: right; padding: 2px;">' . number_format($venta_info['total'] - round($venta_info['total'] / 1.19), 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td style="text-align: right; padding: 2px;">TOTAL $</td>
                    <td style="text-align: right; padding: 2px;"><strong>' . number_format($venta_info['total'], 0, ',', '.') . '</strong></td>
                </tr>
            </table>
        </div>

        <!-- Información adicional -->
        <div style="margin: 10px 0; font-size: 12px;">
            <p style="margin: 2px 0;">Cliente: ' . htmlspecialchars(ucwords($venta_info['cliente'])) . '</p>
            <p style="margin: 2px 0;">RUT: ' . htmlspecialchars(preg_replace('/(\d)(?=(\d{3})+(?!\d))/', '$1.', substr($venta_info['cliente_rut'], 0, -1)) . '-' . substr($venta_info['cliente_rut'], -1)) . '</p>
            <p style="margin: 2px 0;">Vendedor: ' . htmlspecialchars(ucwords($venta_info['empleado'])) . '</p>
        </div>

        <!-- Pie de página -->
        <div style="text-align: center; margin: 10px 0; font-size: 12px;">
            <p style="margin: 5px 0;">GRACIAS POR SU COMPRA</p>
            <small>Resolución SII N° XXX del XX/XX/XXXX</small>
        </div>
    </div>
</div>

<style>
@media print {
    /* Ocultar elementos de navegación */
    .btn, .sidebar, .sidebar-toggle, .navbar, .alert {
        display: none !important;
    }

    /* Configuración general */
    body {
        background: white !important;
        font-family: "Courier New", monospace !important;
        font-size: 10px !important;
        line-height: 1.1 !important;
        width: 80mm !important;
        margin: 0 auto !important;
    }

    /* Ajustes de página */
    @page {
        margin: 0mm;
        size: 80mm auto;  /* Ancho típico de boleta térmica */
    }

    /* Contenedor principal */
    #content {
        margin: 0 !important;
        padding: 5px !important;
        width: 80mm !important;
        max-width: 80mm !important;
    }

    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }

    /* Encabezado de boleta */
    .dashboard-header {
        text-align: center !important;
        border-bottom: 1px dashed #000 !important;
        margin-bottom: 10px !important;
        padding: 10px 0 !important;
    }

    /* Ocultar elementos innecesarios */
    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .card-header {
        display: none !important;
    }

    .card-body {
        padding: 5px 0 !important;
    }

    /* Ocultar vista normal en impresión */
    .container-fluid > .row,
    .container-fluid > .card,
    .container-fluid > .alert,
    .container-fluid > .d-flex {
        display: none !important;
    }

    /* Mostrar vista de impresión */
    .print-content {
        display: block !important;
        font-family: "Courier New", monospace !important;
    }

    /* Formato de tabla para boleta */
    table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 5px !important;
    }

    td {
        padding: 1px 2px !important;
        font-size: 12px !important;
        line-height: 1.2 !important;
    }

    /* Ajustes de texto y elementos */
    .text-end {
        text-align: right !important;
    }

    .text-center {
        text-align: center !important;
    }

    .badge {
        background: none !important;
        border: none !important;
        padding: 0 !important;
    }

    .text-muted {
        color: #000 !important;
    }

    .fw-bold {
        font-weight: normal !important;
    }

    /* Información de la empresa */
    .print-header {
        text-align: center !important;
        margin-bottom: 10px !important;
        border-bottom: 1px dashed #000 !important;
        padding-bottom: 10px !important;
        display: block !important;
    }

    /* Información de venta y cliente */
    .info-section {
        margin: 10px 0 !important;
        padding: 5px 0 !important;
        border-bottom: 1px dashed #000 !important;
    }

    /* Pie de página */
    .print-footer {
        text-align: center !important;
        margin-top: 20px !important;
        padding-top: 10px !important;
        border-top: 1px dashed #000 !important;
        font-size: 10px !important;
        display: block !important;
    }

    /* Elementos específicos para impresión */
    .print-only {
        display: block !important;
    }

    /* Títulos y subtítulos */
    h1, h2, h3, h4, h5 {
        margin: 5px 0 !important;
        font-size: 14px !important;
        text-align: center !important;
    }

    /* Información de totales */
    .total-section {
        border-top: 1px dashed #000 !important;
        border-bottom: 1px dashed #000 !important;
        margin: 10px 0 !important;
        padding: 5px 0 !important;
    }
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function generarPDF() {
    const element = document.querySelector(".container-fluid");
    const opt = {
        margin: 1,
        filename: "venta-' . $venta_info['id'] . '.pdf",
        image: { type: "jpeg", quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: "cm", format: "a4", orientation: "portrait" }
    };

    html2pdf().set(opt).from(element).save();
}

window.addEventListener("beforeprint", function(event) {
    if(!confirm("¿Desea imprimir el comprobante?")) {
        event.preventDefault();
    } else {
        // Mostrar elementos de impresión y ocultar el contenido normal
        document.querySelector(".print-content").classList.remove("d-none");
        document.querySelector(".container-fluid > .row").style.display = "none";
        document.querySelector(".container-fluid > .card").style.display = "none";
        document.querySelector(".container-fluid > .alert").style.display = "none";
        document.querySelector(".container-fluid > .d-flex").style.display = "none";
    }
});

// Restaurar la vista normal después de imprimir
window.addEventListener("afterprint", function() {
    document.querySelector(".print-content").classList.add("d-none");
    document.querySelector(".container-fluid > .row").style.display = "";
    document.querySelector(".container-fluid > .card").style.display = "";
    document.querySelector(".container-fluid > .alert").style.display = "";
    document.querySelector(".container-fluid > .d-flex").style.display = "";
});
</script>
';

require __DIR__ . '/../partials/layout.php';
?> 