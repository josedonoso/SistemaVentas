<?php
$page_title = 'Productos Más Vendidos';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-trophy me-2"></i>Productos Más Vendidos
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
                <!-- Resumen -->
                <?php
                $total_cantidad = array_sum(array_column($datos, 'cantidad_vendida'));
                $total_ingresos = array_sum(array_column($datos, 'total_ingresos'));
                $producto_estrella = !empty($datos) ? $datos[0] : null;
                ?>
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Productos Diferentes
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($datos) ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-box-seam fa-2x text-gray-300"></i>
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
                                            Total Ingresos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($total_ingresos, 0, ',', '.') ?></div>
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
                                            Unidades Vendidas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_cantidad) ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-cart-check fa-2x text-gray-300"></i>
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
                                            Producto Estrella
                                        </div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <?= $producto_estrella ? htmlspecialchars($producto_estrella['producto']) : 'N/A' ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-star fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top 5 Productos -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Top 5 Productos Más Vendidos</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php foreach (array_slice($datos, 0, 5) as $index => $producto): ?>
                                        <?php
                                        $porcentaje = $total_cantidad > 0 ? ($producto['cantidad_vendida'] / $total_cantidad) * 100 : 0;
                                        $posicion = $index + 1;
                                        $colores = ['primary', 'success', 'info', 'warning', 'secondary'];
                                        $color = $colores[$index] ?? 'secondary';
                                        ?>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card border-left-<?= $color ?> h-100">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <span class="badge bg-<?= $color ?>">#<?= $posicion ?></span>
                                                        <i class="bi bi-trophy text-warning"></i>
                                                    </div>
                                                    <h6 class="card-title"><?= htmlspecialchars($producto['producto']) ?></h6>
                                                    <p class="card-text text-muted small">
                                                        <?= htmlspecialchars($producto['marca'] ?? 'Sin marca') ?>
                                                    </p>
                                                    <div class="row text-center">
                                                        <div class="col-6">
                                                            <div class="text-xs font-weight-bold text-<?= $color ?> text-uppercase mb-1">
                                                                Vendidas
                                                            </div>
                                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($producto['cantidad_vendida']) ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="text-xs font-weight-bold text-<?= $color ?> text-uppercase mb-1">
                                                                Ingresos
                                                            </div>
                                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                                $<?= number_format($producto['total_ingresos'], 0, ',', '.') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla completa de resultados -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Ranking Completo de Productos</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Posición</th>
                                        <th>Producto</th>
                                        <th>Marca</th>
                                        <th>Cantidad Vendida</th>
                                        <th>Total Ingresos</th>
                                        <th>Nº Ventas</th>
                                        <th>% del Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datos as $index => $fila): ?>
                                        <?php
                                        $porcentaje = $total_cantidad > 0 ? ($fila['cantidad_vendida'] / $total_cantidad) * 100 : 0;
                                        $posicion = $index + 1;
                                        $clase_fila = '';
                                        if ($posicion == 1) $clase_fila = 'table-success';
                                        elseif ($posicion == 2) $clase_fila = 'table-warning';
                                        elseif ($posicion == 3) $clase_fila = 'table-info';
                                        ?>
                                        <tr class="<?= $clase_fila ?>">
                                            <td>
                                                <?php if ($posicion <= 3): ?>
                                                    <i class="bi bi-trophy text-warning me-1"></i>
                                                <?php endif; ?>
                                                <?= $posicion ?>°
                                            </td>
                                            <td><?= htmlspecialchars($fila['producto']) ?></td>
                                            <td><?= htmlspecialchars($fila['marca'] ?? 'Sin marca') ?></td>
                                            <td><?= number_format($fila['cantidad_vendida']) ?></td>
                                            <td>$<?= number_format($fila['total_ingresos'], 0, ',', '.') ?></td>
                                            <td><?= number_format($fila['num_ventas']) ?></td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: <?= max($porcentaje, 2) ?>%" 
                                                         aria-valuenow="<?= $porcentaje ?>" 
                                                         aria-valuemin="0" aria-valuemax="100">
                                                        <?= number_format($porcentaje, 1) ?>%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>No se encontraron productos vendidos en el período seleccionado.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>
