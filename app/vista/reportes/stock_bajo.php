<?php
$page_title = 'Stock Bajo';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-exclamation-triangle me-2"></i>Reporte de Stock Bajo
                </h1>
                <a href="?controlador=reporte&accion=index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a Reportes
                </a>
            </div>

            <!-- Formulario de filtros -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Configuración del Reporte</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="limite_stock" class="form-label">Límite de Stock Bajo</label>
                                <input type="number" class="form-control" id="limite_stock" name="limite_stock" 
                                       value="<?= htmlspecialchars($limite_stock) ?>" min="0" required>
                                <div class="form-text">Mostrar productos con stock igual o menor a este valor</div>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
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
                <div class="row mb-4">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Productos con Stock Bajo
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($datos) ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Límite de Stock Configurado
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $limite_stock ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-sliders fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Valor Total Estimado
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            $<?= number_format(array_sum(array_column($datos, 'stock')) * array_sum(array_column($datos, 'precio')) / max(1, count($datos)), 0, ',', '.') ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-currency-dollar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de resultados -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Productos con Stock Bajo</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Marca</th>
                                        <th>Stock Actual</th>
                                        <th>Precio Unitario</th>
                                        <th>Valor Total</th>
                                        <th>Código de Barra</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datos as $fila): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($fila['producto']) ?></td>
                                            <td><?= htmlspecialchars($fila['marca'] ?? 'Sin marca') ?></td>
                                            <td>
                                                <span class="badge bg-danger"><?= $fila['stock'] ?></span>
                                            </td>
                                            <td>$<?= number_format($fila['precio'], 0, ',', '.') ?></td>
                                            <td>$<?= number_format($fila['stock'] * $fila['precio'], 0, ',', '.') ?></td>
                                            <td><?= htmlspecialchars($fila['codigo_barra']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de barras simple -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Distribución de Stock</h6>
                    </div>
                    <div class="card-body">
                        <?php foreach (array_slice($datos, 0, 10) as $fila): ?>
                            <?php
                            $porcentaje = $limite_stock > 0 ? ($fila['stock'] / $limite_stock) * 100 : 0;
                            $ancho = min($porcentaje, 100);
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="font-weight-bold"><?= htmlspecialchars($fila['producto']) ?></span>
                                    <span class="text-muted"><?= $fila['stock'] ?> unidades</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-warning" role="progressbar" 
                                         style="width: <?= $ancho ?>%" 
                                         aria-valuenow="<?= $fila['stock'] ?>" 
                                         aria-valuemin="0" aria-valuemax="<?= $limite_stock ?>">
                                        <?= $fila['stock'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>No se encontraron productos con stock bajo según el límite configurado.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>

<a href="?controlador=reporte&accion=stockBajo" class="list-group-item list-group-item-action">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Stock Bajo</strong>
    <small class="text-muted d-block">Productos que necesitan reposición</small>
</a>