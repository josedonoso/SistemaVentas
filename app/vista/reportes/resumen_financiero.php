<?php
$page_title = 'Resumen Financiero';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-currency-dollar me-2"></i>Resumen Financiero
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
                                <label for="fecha_desde" class="form-label">Fecha Desde</label>
                                <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" 
                                       value="<?= htmlspecialchars($fecha_desde) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_hasta" class="form-label">Fecha Hasta</label>
                                <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" 
                                       value="<?= htmlspecialchars($fecha_hasta) ?>" required>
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
                <!-- Resumen General -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Ventas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($datos['resumen']['total_ventas']) ?></div>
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
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($datos['resumen']['total_ingresos'], 0, ',', '.') ?></div>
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
                                            Promedio por Venta
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($datos['resumen']['promedio_venta'], 0, ',', '.') ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-graph-up fa-2x text-gray-300"></i>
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
                                            Venta Máxima
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($datos['resumen']['venta_maxima'], 0, ',', '.') ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-arrow-up-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de tendencia de ventas -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tendencia de Ventas</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Ventas del Día</th>
                                        <th>Ingresos del Día</th>
                                        <th>Promedio por Venta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datos['por_dia'] as $fila): ?>
                                        <?php
                                        $fecha_obj = new DateTime($fila['fecha']);
                                        $promedio_dia = $fila['ventas_dia'] > 0 ? $fila['ingresos_dia'] / $fila['ventas_dia'] : 0;
                                        ?>
                                        <tr>
                                            <td><?= $fecha_obj->format('d/m/Y') ?></td>
                                            <td><?= number_format($fila['ventas_dia']) ?></td>
                                            <td>$<?= number_format($fila['ingresos_dia'], 0, ',', '.') ?></td>
                                            <td>$<?= number_format($promedio_dia, 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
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
                                <h6 class="m-0 font-weight-bold text-primary">Indicadores Clave</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Venta Mínima</h5>
                                                <p class="display-4 text-primary">$<?= number_format($datos['resumen']['venta_minima'], 0, ',', '.') ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Días con Ventas</h5>
                                                <p class="display-4 text-success"><?= count($datos['por_dia']) ?></p>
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
                                <h6 class="m-0 font-weight-bold text-primary">Comparativa</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h5>Resumen del Período</h5>
                                    <p>En el período seleccionado se registraron <strong><?= number_format($datos['resumen']['total_ventas']) ?></strong> ventas por un total de <strong>$<?= number_format($datos['resumen']['total_ingresos'], 0, ',', '.') ?></strong>.</p>
                                    <p>El ticket promedio fue de <strong>$<?= number_format($datos['resumen']['promedio_venta'], 0, ',', '.') ?></strong> por venta.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>No se encontraron ventas en el período seleccionado.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>
```
