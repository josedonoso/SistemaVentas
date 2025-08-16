<?php
$current_page = 'cliente';
$current_action = 'index';
$page_title = 'Gestionar Clientes';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-people me-2"></i>
                Gestionar Clientes
            </h1>
            <p class="text-muted mb-0">Administra los clientes del sistema</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                <i class="bi bi-plus-circle me-2"></i>
                Agregar Cliente
            </button>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $total_clientes . '</h4>
                            <small>Total de Clientes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $clientes_activos . '</h4>
                            <small>Clientes Activos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-person-check display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . ($total_clientes - $clientes_activos) . '</h4>
                            <small>Clientes Inactivos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-person-x display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Clientes -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Listado de Clientes
            </h5>
        </div>
        <div class="card-body">
            ' . (empty($clientes) ? '
            <div class="text-center py-4">
                <i class="bi bi-people display-4 text-muted"></i>
                <h5 class="mt-3 text-muted">No hay clientes registrados</h5>
                <p class="text-muted">Agrega el primer cliente para comenzar.</p>
                <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                    <i class="bi bi-plus-circle me-2"></i>
                    Agregar Primer Cliente
                </button>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover" id="tablaClientes">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>RUT</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($cliente) {
                            return '
                            <tr>
                                <td><span class="badge bg-secondary">#' . $cliente['id'] . '</span></td>
                                
                                <td><strong>' . htmlspecialchars(preg_replace('/(\d)(?=(\d{3})+(?!\d))/', '$1.', rtrim(substr($cliente['rut'], 0, -1), '-')) . '-' . substr($cliente['rut'], -1)) . '</strong></td>

                                <td><strong>' . htmlspecialchars(ucwords(strtolower($cliente['nombre'] . ' ' . $cliente['apellido']))) . '</strong></td>
                                <td><small>' . htmlspecialchars($cliente['email']) . '</small></td>
                                <td><small>' . htmlspecialchars($cliente['telefono']) . '</small></td>
                                <td><small>' . (!empty($cliente['direccion']) ? htmlspecialchars($cliente['direccion']) : 'No especificada') . '</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="editarCliente(' . $cliente['id'] . ', \'' . htmlspecialchars($cliente['rut']) . '\', \'' . htmlspecialchars($cliente['nombre']) . '\', \'' . htmlspecialchars($cliente['apellido']) . '\', \'' . htmlspecialchars($cliente['email']) . '\', \'' . htmlspecialchars($cliente['telefono']) . '\', \'' . htmlspecialchars($cliente['direccion']) . '\')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarCliente(' . $cliente['id'] . ', \'' . htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']) . '\')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>';
                        }, $clientes)) . '
                    </tbody>
                </table>
            </div>
            ') . '
        </div>
    </div>
</div>

<!-- Modal Agregar/Editar Cliente -->
<div class="modal fade" id="modalAgregarCliente" tabindex="-1" aria-labelledby="modalAgregarClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAgregarClienteLabel">Agregar Nuevo Cliente</h5>
                <button type="button" class="btn-close" onclick="cerrarModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formCliente">
                    <input type="hidden" id="clienteId" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rutCliente" class="form-label">RUT <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="rutCliente" name="rut" required 
                                       placeholder="Ej: 12345678-9">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="emailCliente" class="form-label">Email</label>
                                <input type="email" class="form-control" id="emailCliente" name="email" 
                                       placeholder="cliente@ejemplo.com">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombreCliente" class="form-label">Nombre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombreCliente" name="nombre" required 
                                       placeholder="Nombre del cliente">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellidoCliente" class="form-label">Apellido <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="apellidoCliente" name="apellido" required 
                                       placeholder="Apellido del cliente">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefonoCliente" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefonoCliente" name="telefono" 
                                       placeholder="+56 9 1234 5678">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="direccionCliente" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccionCliente" name="direccion" 
                                       placeholder="Dirección del cliente">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarCliente()">
                    <i class="bi bi-check-circle me-2"></i>
                    Guardar Cliente
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalConfirmarEliminarCliente" tabindex="-1" aria-labelledby="modalConfirmarEliminarClienteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarEliminarClienteLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" onclick="cerrarModalEliminar()">&times;</button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar al cliente <strong id="nombreClienteEliminar"></strong>?</p>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModalEliminar()">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminarCliente()">
                    <i class="bi bi-trash me-2"></i>
                    Eliminar Cliente
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let clienteAEliminar = null;

function mostrarModalAgregar() {
    console.log("Función mostrarModalAgregar ejecutada");
    
    // Limpiar el formulario
    document.getElementById("formCliente").reset();
    document.getElementById("clienteId").value = "";
    document.getElementById("modalAgregarClienteLabel").textContent = "Agregar Nuevo Cliente";
    
    // Mostrar modal
    const modal = document.getElementById("modalAgregarCliente");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
    
    console.log("Modal mostrado correctamente");
}

function editarCliente(id, rut, nombre, apellido, email, telefono, direccion) {
    console.log("Función editarCliente ejecutada", id, nombre);
    
    document.getElementById("clienteId").value = id;
    document.getElementById("rutCliente").value = rut;
    document.getElementById("nombreCliente").value = nombre;
    document.getElementById("apellidoCliente").value = apellido;
    document.getElementById("emailCliente").value = email;
    document.getElementById("telefonoCliente").value = telefono;
    document.getElementById("direccionCliente").value = direccion;
    document.getElementById("modalAgregarClienteLabel").textContent = "Editar Cliente";
    
    // Mostrar modal
    const modal = document.getElementById("modalAgregarCliente");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
    
    console.log("Modal de edición mostrado correctamente");
}

function eliminarCliente(id, nombre) {
    clienteAEliminar = id;
    document.getElementById("nombreClienteEliminar").textContent = nombre;
    
    // Mostrar modal de confirmación
    const modal = document.getElementById("modalConfirmarEliminarCliente");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
}

function cerrarModal() {
    const modal = document.getElementById("modalAgregarCliente");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal cerrado");
}

function cerrarModalEliminar() {
    const modal = document.getElementById("modalConfirmarEliminarCliente");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal de eliminación cerrado");
}

function confirmarEliminarCliente() {
    if (!clienteAEliminar) {
        alert("Error: No se ha seleccionado un cliente para eliminar");
        return;
    }
    
    fetch("index.php?controlador=cliente&accion=eliminar", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + clienteAEliminar
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModalEliminar();
            location.reload();
        } else {
            alert("Error al eliminar el cliente: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al eliminar el cliente");
    });
}

function guardarCliente() {
    const id = document.getElementById("clienteId").value;
    const rut = document.getElementById("rutCliente").value;
    const nombre = document.getElementById("nombreCliente").value;
    const apellido = document.getElementById("apellidoCliente").value;
    const email = document.getElementById("emailCliente").value;
    const telefono = document.getElementById("telefonoCliente").value;
    const direccion = document.getElementById("direccionCliente").value;
    
    if (!rut.trim() || !nombre.trim() || !apellido.trim()) {
        alert("Por favor completa todos los campos requeridos");
        return;
    }
    
    const url = id ? "index.php?controlador=cliente&accion=actualizar" : "index.php?controlador=cliente&accion=crear";
    
    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + id + "&rut=" + encodeURIComponent(rut) + "&nombre=" + encodeURIComponent(nombre) + "&apellido=" + encodeURIComponent(apellido) + "&email=" + encodeURIComponent(email) + "&telefono=" + encodeURIComponent(telefono) + "&direccion=" + encodeURIComponent(direccion)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModal();
            location.reload();
        } else {
            alert("Error al guardar el cliente: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al guardar el cliente");
    });
}

// Cerrar modal al hacer clic en el backdrop
document.addEventListener("click", function(event) {
    const modalAgregar = document.getElementById("modalAgregarCliente");
    const modalEliminar = document.getElementById("modalConfirmarEliminarCliente");
    
    if (event.target === modalAgregar) {
        cerrarModal();
    }
    
    if (event.target === modalEliminar) {
        cerrarModalEliminar();
    }
});

// Cerrar modal con ESC
document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        cerrarModal();
        cerrarModalEliminar();
    }
});
</script>';

require __DIR__ . '/../partials/layout.php';
?>