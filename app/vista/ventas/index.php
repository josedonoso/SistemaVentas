<?php
$current_page = 'venta';
$current_action = 'index';
$page_title = 'Gestionar Ventas';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-cart-fill me-2"></i>
                Gestionar Ventas
            </h1>
            <p class="text-muted mb-0">Panel de control y estadísticas de ventas</p>
        </div>
        <div>
            <a href="?controlador=venta&accion=crear" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Nueva Venta
            </a>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $ventas_hoy . '</h4>
                            <small>Ventas Hoy</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-calendar-check display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">$' . number_format($total_hoy, 0, ',', '.') . '</h4>
                            <small>Total Hoy</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-currency-dollar display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $ventas_mes . '</h4>
                            <small>Ventas del Mes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-calendar-month display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">$' . number_format($total_mes, 0, ',', '.') . '</h4>
                            <small>Total del Mes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-graph-up display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning me-2"></i>
                        Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <a href="?controlador=venta&accion=crear" class="btn btn-outline-primary w-100">
                                <i class="bi bi-plus-circle me-2"></i>
                                Nueva Venta
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="?controlador=venta&accion=listar" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-clock-history me-2"></i>
                                Ver Historial
                            </a>
                        </div>';

// Acciones solo para administradores
if (isset($_SESSION['id_cargo']) && $_SESSION['id_cargo'] == 2) {
    $content .= '
                        <div class="col-6 mb-3">
                            <a href="?controlador=cliente&accion=listar" class="btn btn-outline-info w-100">
                                <i class="bi bi-people me-2"></i>
                                Gestionar Clientes
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="?controlador=producto&accion=index" class="btn btn-outline-success w-100">
                                <i class="bi bi-box-seam me-2"></i>
                                Gestionar Productos
                            </a>
                        </div>';
}

$content .= '
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-search me-2"></i>
                        Búsqueda Rápida
                    </h5>
                </div>
                <div class="card-body">
                    <form action="?controlador=venta&accion=listar" method="GET">
                        <input type="hidden" name="controlador" value="venta">
                        <input type="hidden" name="accion" value="listar">
                        <div class="mb-3">
                            <label class="form-label">Buscar por Cliente</label>
                            <input type="text" name="buscar_cliente" class="form-control" placeholder="Nombre del cliente...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha Desde</label>
                            <input type="date" name="fecha_desde" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha Hasta</label>
                            <input type="date" name="fecha_hasta" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>
                            Buscar Ventas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Ventas Recientes -->
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bi bi-clock me-2"></i>
                Ventas Recientes
            </h5>
            <a href="?controlador=venta&accion=listar" class="btn btn-sm btn-outline-primary">
                Ver Todas
            </a>
        </div>
        <div class="card-body">
            ' . (empty($ventas_recientes) ? '
            <div class="text-center py-4">
                <i class="bi bi-inbox display-4 text-muted"></i>
                <h5 class="mt-3 text-muted">No hay ventas recientes</h5>
                <p class="text-muted">Cuando se realicen ventas, aparecerán aquí.</p>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Fecha</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($venta) {
                            $fecha = new DateTime($venta['fecha']);
                            $formattedFecha = $fecha->format('d/m/Y H:i');
                            $total = number_format($venta['total'], 0, ',', '.');
                            
                            return '
                            <tr>
                                <td><span class="badge bg-secondary">#' . $venta['id'] . '</span></td>
                                <td><strong>' . htmlspecialchars(ucwords($venta['cliente'])) . '</strong></td>
                                <td>' . htmlspecialchars(ucwords($venta['empleado'])) . '</td>
                                <td><small class="text-muted">' . $formattedFecha . '</small></td>
                                <td class="text-end"><strong>$' . $total . '</strong></td>
                                <td class="text-center">
                                    <a href="?controlador=venta&accion=ver&id=' . $venta['id'] . '" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>';
                        }, $ventas_recientes)) . '
                    </tbody>
                </table>
            </div>
            ') . '
        </div>
    </div>
</div>
';

require __DIR__ . '/../partials/layout.php';
?>
