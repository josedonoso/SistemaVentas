<!DOCTYPE html>
<html>

<head>
    <title>Lista de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        td {
            align: center;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="container mt-4">
        <h1 class="mb-4">Clientes</h1>
        <!-- Botón para abrir el modal -->
        <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#crearClienteModal">
            Agregar Cliente
        </button>
        <table class="table table-striped table-bordered" style="text-align: center;">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>RUT</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php require_once __DIR__ . '/../partials/helpers.php' ?>
                <?php foreach ($clientes as $cli): ?>
                    <tr>
                        <td><?= ucwords(htmlspecialchars($cli['nombre'])) ?></td>
                        <td><?= ucwords(htmlspecialchars($cli['apellido'])) ?></td>
                        <td><?= isset($cli['rut']) ? htmlspecialchars(formatearRut($cli['rut'])) : '' ?></td>
                        <td><?= strtolower(htmlspecialchars($cli['email'])) ?></td>
                        <td><?= isset($cli['telefono']) ? htmlspecialchars(formatearTelefono($cli['telefono'])) : '' ?></td>

                        <td>
                            <a href="?controlador=cliente&accion=editar&id=<?= $cli['id'] ?>"
                                class="btn btn-warning btn-sm">Editar</a>
                            <a href="?controlador=cliente&accion=eliminar&id=<?= $cli['id'] ?>"
                                class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal para crear cliente -->
    <div class="modal fade" id="crearClienteModal" tabindex="-1" aria-labelledby="crearClienteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="?controlador=cliente&accion=crear">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="crearClienteModalLabel">Agregar Cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">RUT</label>
                            <input type="text" name="rut" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>