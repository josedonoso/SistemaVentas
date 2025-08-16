<!DOCTYPE html>
<html>
<head>
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="container mt-4">
        <h1 class="mb-4">Editar Cliente</h1>
        <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($cli['id']) ?>">
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cli['nombre']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cli['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cli['telefono']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="?controlador=cliente&accion=indice" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>