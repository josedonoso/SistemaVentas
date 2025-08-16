<?php
$page_title = 'Gastos';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-currency-dollar me-2"></i>Gastos
                </h1>
                <a href="?controlador=gasto&accion=crear" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Gasto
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
                                       value="<?= htmlspecialchars($fecha) ?>" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>Buscar Gastos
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

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Lista de gastos -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Listado de Gastos</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Categoría</th>
                                    <th>Método de Pago</th>
                                    <th>Monto</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($gastos)): ?>
                                    <?php foreach ($gastos as $gasto): ?>
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($gasto['fecha'])) ?></td>
                                            <td><?= htmlspecialchars(ucwords($gasto['descripcion'])) ?></td>
                                            <td><?= htmlspecialchars($gasto['categoria'] ?? 'Sin categoría') ?></td>
                                            <td>
                                                <?php if ($gasto['metodo_pago'] == 'efectivo'): ?>
                                                    <span class="badge bg-success">Efectivo</span>
                                                <?php elseif ($gasto['metodo_pago'] == 'tarjeta'): ?>
                                                    <span class="badge bg-primary">Tarjeta</span>
                                                <?php elseif ($gasto['metodo_pago'] == 'transferencia'): ?>
                                                    <span class="badge bg-info">Transferencia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>$<?= number_format($gasto['monto'], 0, ',', '.') ?></td>
                                            <td>
                                                <a href="?controlador=gasto&accion=editar&id=<?= $gasto['id'] ?>" 
                                                   class="btn btn-warning btn-sm me-1">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?controlador=gasto&accion=eliminar&id=<?= $gasto['id'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('¿Está seguro de eliminar este gasto?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No se encontraron gastos para la fecha seleccionada</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>