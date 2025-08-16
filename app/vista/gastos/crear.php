<?php
$page_title = 'Nuevo Gasto';
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-currency-dollar me-2"></i>Nuevo Gasto
                </h1>
                <a href="?controlador=gasto&accion=index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a Gastos
                </a>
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

            <!-- Formulario para nuevo gasto -->
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Registrar Nuevo Gasto</h6>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="descripcion" class="form-label">Descripción *</label>
                                <input type="text" class="form-control" id="descripcion" name="descripcion" 
                                       value="<?= htmlspecialchars($_POST['descripcion'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="monto" class="form-label">Monto *</label>
                                <input type="number" class="form-control" id="monto" name="monto" 
                                       value="<?= htmlspecialchars($_POST['monto'] ?? '') ?>" 
                                       step="0.01" min="0.01" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="datetime-local" class="form-control" id="fecha" name="fecha" 
                                       value="<?= htmlspecialchars($_POST['fecha'] ?? date('Y-m-d\TH:i')) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="categoria" class="form-label">Categoría</label>
                                <input type="text" class="form-control" id="categoria" name="categoria" 
                                       value="<?= htmlspecialchars($_POST['categoria'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metodo_pago" class="form-label">Método de Pago *</label>
                                <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                    <option value="efectivo" <?= (($_POST['metodo_pago'] ?? '') == 'efectivo') ? 'selected' : '' ?>>Efectivo</option>
                                    <option value="tarjeta" <?= (($_POST['metodo_pago'] ?? '') == 'tarjeta') ? 'selected' : '' ?>>Tarjeta</option>
                                    <option value="transferencia" <?= (($_POST['metodo_pago'] ?? '') == 'transferencia') ? 'selected' : '' ?>>Transferencia</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary me-md-2">
                                <i class="bi bi-save me-2"></i>Registrar Gasto
                            </button>
                            <a href="?controlador=gasto&accion=index" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>