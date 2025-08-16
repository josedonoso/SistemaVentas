<?php
$current_page = 'venta';
$current_action = 'listar';
$page_title = isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2 ? 'Historial de Ventas' : 'Mi Historial de Ventas';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-clock-history me-2"></i>
                ' . $page_title . '
            </h1>
            <p class="text-muted mb-0">Historial completo de ventas con filtros avanzados</p>
        </div>
        <div>
            <a href="?controlador=venta&accion=index" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-2"></i>
                Volver al Panel
            </a>
            <a href="?controlador=venta&accion=crear" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Nueva Venta
            </a>
        </div>
    </div>

    <!-- Filtros de Búsqueda -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-funnel me-2"></i>
                Filtros de Búsqueda
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="?controlador=venta&accion=listar">
                <input type="hidden" name="controlador" value="venta">
                <input type="hidden" name="accion" value="listar">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Buscar por Cliente</label>
                        <input type="text" name="buscar_cliente" class="form-control" 
                               value="' . (isset($_GET['buscar_cliente']) ? htmlspecialchars($_GET['buscar_cliente']) : '') . '" 
                               placeholder="Nombre del cliente...">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Fecha Desde</label>
                        <input type="date" name="fecha_desde" class="form-control" 
                               value="' . (isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '') . '">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Fecha Hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control" 
                               value="' . (isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '') . '">
                    </div>
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <div class="d-grid gap-2 w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>
                                Buscar
                            </button>
                            <a href="?controlador=venta&accion=listar" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>
                                Limpiar
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            ' . (empty($ventas) ? '
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3 text-muted">No hay ventas registradas</h4>
                <p class="text-muted">Cuando realices ventas, aparecerán aquí.</p>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            ' . (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2 ? '<th>Vendedor</th>' : '') . '
                            <th>Fecha</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($venta) {
                            $fecha = new DateTime($venta['fecha']);
                            $formattedFecha = $fecha->format('d/m/Y H:i');
                            $total = number_format($venta['total'], 0, ',', '.');
                            
                            return '
                            <tr style="cursor: pointer;" onclick="window.location.href=\'?controlador=venta&accion=ver&id=' . $venta['id'] . '\'">
                                <td><span class="badge bg-secondary">#' . $venta['id'] . '</span></td>
                                <td><strong>' . htmlspecialchars(ucwords(strtolower($venta['cliente']))) . '</strong></td>
                                ' . (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2 ? '<td>' . htmlspecialchars(ucwords(strtolower($venta['empleado']))) . '</td>' : '') . '
                                <td><small class="text-muted">' . $formattedFecha . '</small></td>
                                <td class="text-end">
                                    <strong>$' . $total . '</strong>
                                    <i class="bi bi-chevron-right ms-2 text-muted"></i>
                                </td>
                            </tr>';
                        }, $ventas)) . '
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 text-muted">
                <small>Total de ventas: <strong>' . count($ventas) . '</strong></small>
            </div>
            ') . '
        </div>
    </div>
</div>
';

require __DIR__ . '/../partials/layout.php';
?>