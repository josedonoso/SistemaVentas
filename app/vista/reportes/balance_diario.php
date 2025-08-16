<?php
$page_title = 'Balance Diario';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-graph-up me-2"></i>Balance Diario
                </h1>
                <a href="?controlador=reporte&accion=index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a Reportes
                </a>
            </div>

            <!-- Formulario de filtros -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros de Búsqueda</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" 
                                       value="<?= isset($fecha) ? htmlspecialchars($fecha) : date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>Generar Reporte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($datos)): ?>
                <!-- Totales generales -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Ventas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($datos['totales']['total_ventas']) ? number_format($datos['totales']['total_ventas']) : 0 ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-cart-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Ingresos Totales
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_ingresos']) ? number_format($datos['totales']['total_ingresos'], 0, ',', '.') : '0' ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-currency-dollar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Efectivo
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_efectivo_ingresos']) ? number_format($datos['totales']['total_efectivo_ingresos'], 0, ',', '.') : '0' ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-cash fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Tarjeta
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_tarjeta_ingresos']) ? number_format($datos['totales']['total_tarjeta_ingresos'], 0, ',', '.') : '0' ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-credit-card fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Transferencia
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_transferencia_ingresos']) ? number_format($datos['totales']['total_transferencia_ingresos'], 0, ',', '.') : '0' ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-credit-card fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detalle por método de pago -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Detalle por Método de Pago</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Método de Pago</th>
                                        <th>Ventas</th>
                                        <th>Monto</th>
                                        <th>Porcentaje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total_ingresos = isset($datos['totales']['total_ingresos']) ? $datos['totales']['total_ingresos'] : 0;
                                    $movimientos = isset($datos['movimientos_por_pago']) ? $datos['movimientos_por_pago'] : [];
                                    foreach ($movimientos as $fila):
                                        $porcentaje = $total_ingresos > 0 ? ($fila['total_monto'] / $total_ingresos) * 100 : 0;
                                    ?>
                                        <tr>
                                            <td>
                                                <?php if ($fila['metodo_pago'] == 'efectivo'): ?>
                                                    <span class="badge bg-success">Efectivo</span>
                                                <?php elseif ($fila['metodo_pago'] == 'tarjeta'): ?>
                                                    <span class="badge bg-primary">Tarjeta</span>
                                                <?php elseif ($fila['metodo_pago'] == 'transferencia'): ?>
                                                    <span class="badge bg-info">Transferencia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= isset($fila['total_ventas']) ? number_format($fila['total_ventas']) : 0 ?></td>
                                            <td>$<?= isset($fila['total_monto']) ? number_format($fila['total_monto'], 0, ',', '.') : '0' ?></td>
                                            <td><?= isset($porcentaje) ? number_format($porcentaje, 2) : '0.00' ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                    
                                    <!-- Total general -->
                                    <tr class="table-active">
                                        <td><strong>Total Ingresos</strong></td>
                                        <td><strong><?= isset($datos['totales']['total_ventas']) ? number_format($datos['totales']['total_ventas']) : 0 ?></strong></td>
                                        <td><strong>$<?= isset($datos['totales']['total_ingresos']) ? number_format($datos['totales']['total_ingresos'], 0, ',', '.') : '0' ?></strong></td>
                                        <td><strong>100.00%</strong></td>
                                    </tr>
                                    <tr class="table-danger">
                                        <td><strong>Total Egresos</strong></td>
                                        <td><strong><?= isset($datos['totales']['total_gastos']) ? number_format($datos['totales']['total_gastos']) : 0 ?></strong></td>
                                        <td><strong>$<?= isset($datos['totales']['total_egresos']) ? number_format($datos['totales']['total_egresos'], 0, ',', '.') : '0' ?></strong></td>
                                        <td><strong></strong></td>
                                    </tr>
                                    <tr class="table-success">
                                        <td><strong>Balance Neto</strong></td>
                                        <td><strong></strong></td>
                                        <td><strong>$<?= isset($datos['totales']['total_neto']) ? number_format($datos['totales']['total_neto'], 0, ',', '.') : '0' ?></strong></td>
                                        <td><strong></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Análisis adicional -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Comparativa de Métodos</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-success shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Efectivo Ingresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_efectivo_ingresos']) ? number_format($datos['totales']['total_efectivo_ingresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-cash text-success" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-danger shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Efectivo Egresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_efectivo_egresos']) ? number_format($datos['totales']['total_efectivo_egresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-cash text-danger" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-success shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tarjeta Ingresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_tarjeta_ingresos']) ? number_format($datos['totales']['total_tarjeta_ingresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-credit-card text-success" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-danger shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tarjeta Egresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_tarjeta_egresos']) ? number_format($datos['totales']['total_tarjeta_egresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-credit-card text-danger" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-success shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Transferencia Ingresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_transferencia_ingresos']) ? number_format($datos['totales']['total_transferencia_ingresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-arrow-left-right text-success" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-left-danger shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Transferencia Egresos</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= isset($datos['totales']['total_transferencia_egresos']) ? number_format($datos['totales']['total_transferencia_egresos'], 0, ',', '.') : '0' ?></div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <i class="bi bi-arrow-left-right text-danger" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Resumen del Día</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h5>Balance del <?= date('d/m/Y', strtotime($datos['fecha'])) ?></h5>
                                    <p>Se registraron <strong><?= isset($datos['totales']['total_ventas']) ? number_format($datos['totales']['total_ventas']) : 0 ?></strong> ventas por un total de <strong>$<?= isset($datos['totales']['total_ingresos']) ? number_format($datos['totales']['total_ingresos'], 0, ',', '.') : '0' ?></strong>.</p>
                                    <p>Se registraron <strong><?= isset($datos['totales']['total_gastos']) ? number_format($datos['totales']['total_gastos']) : 0 ?></strong> gastos por un total de <strong>$<?= isset($datos['totales']['total_egresos']) ? number_format($datos['totales']['total_egresos'], 0, ',', '.') : '0' ?></strong>.</p>
                                    <p><strong>Balance neto del día: $<?= isset($datos['totales']['total_neto']) ? number_format($datos['totales']['total_neto'], 0, ',', '.') : '0' ?></strong></p>
                                    <hr>
                                    <p><strong>Ingresos por método de pago:</strong></p>
                                    <ul>
                                        <li><strong>Efectivo:</strong> $<?= isset($datos['totales']['total_efectivo_ingresos']) ? number_format($datos['totales']['total_efectivo_ingresos'], 0, ',', '.') : '0' ?></li>
                                        <li><strong>Tarjeta:</strong> $<?= isset($datos['totales']['total_tarjeta_ingresos']) ? number_format($datos['totales']['total_tarjeta_ingresos'], 0, ',', '.') : '0' ?></li>
                                        <li><strong>Transferencia:</strong> $<?= isset($datos['totales']['total_transferencia_ingresos']) ? number_format($datos['totales']['total_transferencia_ingresos'], 0, ',', '.') : '0' ?></li>
                                    </ul>
                                    <p><strong>Egresos por método de pago:</strong></p>
                                    <ul>
                                        <li><strong>Efectivo:</strong> $<?= isset($datos['totales']['total_efectivo_egresos']) ? number_format($datos['totales']['total_efectivo_egresos'], 0, ',', '.') : '0' ?></li>
                                        <li><strong>Tarjeta:</strong> $<?= isset($datos['totales']['total_tarjeta_egresos']) ? number_format($datos['totales']['total_tarjeta_egresos'], 0, ',', '.') : '0' ?></li>
                                        <li><strong>Transferencia:</strong> $<?= isset($datos['totales']['total_transferencia_egresos']) ? number_format($datos['totales']['total_transferencia_egresos'], 0, ',', '.') : '0' ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>No se encontraron ventas para la fecha seleccionada.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>