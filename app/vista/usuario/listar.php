<?php
$page_title = 'Gestionar Usuarios';

ob_start();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-people me-2"></i>
                Gestionar Usuarios
            </h1>
            <p class="text-muted mb-0">Administra los usuarios del sistema</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                <i class="bi bi-plus-circle me-2"></i>
                Agregar Usuario
            </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Listado de Usuarios
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Cargo</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?= $usuario['id'] ?></span></td>
                                <td><?= htmlspecialchars(ucfirst(strtolower($usuario['nombre']))) ?></td>
                                <td><?= htmlspecialchars(ucfirst(strtolower($usuario['apellido']))) ?></td>
                                <td><?= htmlspecialchars($usuario['nombre_usuario']) ?></td>
                                <td><?= htmlspecialchars($usuario['email']) ?></td>
                                <td>
                                    <span class="badge <?= $usuario['id_cargo'] == 2 ? 'bg-primary' : 'bg-info' ?>">
                                        <?= $usuario['id_cargo'] == 2 ? 'Administrador' : 'Vendedor' ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                            onclick="editarUsuario(<?= $usuario['id'] ?>, 
                                                               '<?= htmlspecialchars($usuario['nombre']) ?>', 
                                                               '<?= htmlspecialchars($usuario['apellido']) ?>', 
                                                               '<?= htmlspecialchars($usuario['nombre_usuario']) ?>', 
                                                               '<?= htmlspecialchars($usuario['email']) ?>', 
                                                               <?= $usuario['id_cargo'] ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="eliminarUsuario(<?= $usuario['id'] ?>, '<?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Agregar/Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUsuarioTitulo">Agregar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formUsuario">
                    <input type="hidden" id="usuarioId" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="apellido" name="apellido" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario</label>
                        <input type="text" class="form-control" id="nombreUsuario" name="nombre_usuario" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailUsuario" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="passwordUsuario" name="clave">
                        <small class="text-muted">Dejar en blanco para mantener la contraseña actual (en caso de edición)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Cargo</label>
                        <select class="form-select" id="cargoUsuario" name="id_cargo" required>
                            <option value="1">Vendedor</option>
                            <option value="2">Administrador</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarUsuario()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar al usuario <strong id="nombreUsuarioEliminar"></strong>?</p>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminarUsuario()">
                    <i class="bi bi-trash me-2"></i>
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let modalUsuario = new bootstrap.Modal(document.getElementById('modalUsuario'));
let modalConfirmarEliminar = new bootstrap.Modal(document.getElementById('modalConfirmarEliminar'));

function mostrarModalAgregar() {
    document.getElementById("formUsuario").reset();
    document.getElementById("usuarioId").value = "";
    document.getElementById("modalUsuarioTitulo").textContent = "Agregar Usuario";
    document.getElementById("passwordUsuario").required = true;
    modalUsuario.show();
}

function editarUsuario(id, nombre, apellido, nombreUsuario, email, cargo) {
    document.getElementById("usuarioId").value = id;
    document.getElementById("nombre").value = nombre;
    document.getElementById("apellido").value = apellido;
    document.getElementById("nombreUsuario").value = nombreUsuario;
    document.getElementById("emailUsuario").value = email;
    document.getElementById("cargoUsuario").value = cargo;
    document.getElementById("modalUsuarioTitulo").textContent = "Editar Usuario";
    document.getElementById("passwordUsuario").required = false;
    modalUsuario.show();
}

function guardarUsuario() {
    const formData = new FormData(document.getElementById("formUsuario"));
    const id = document.getElementById("usuarioId").value;
    const url = id ? "index.php?controlador=usuario&accion=actualizar" : "index.php?controlador=usuario&accion=crear";
    
    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || "Error al guardar el usuario");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al guardar el usuario");
    });
}

let usuarioAEliminar = null;

function eliminarUsuario(id, nombre) {
    usuarioAEliminar = id;
    document.getElementById("nombreUsuarioEliminar").textContent = nombre;
    modalConfirmarEliminar.show();
}

function confirmarEliminarUsuario() {
    if (!usuarioAEliminar) return;
    
    fetch("index.php?controlador=usuario&accion=eliminar", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + usuarioAEliminar
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || "Error al eliminar el usuario");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al eliminar el usuario");
    });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../partials/layout.php';
?>
