<?php
$current_page = 'marca';
$current_action = 'index';
$page_title = 'Gestionar Marcas';
$content = '
<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}

.modal.show {
    display: block;
}

.modal-dialog {
    position: relative;
    width: auto;
    margin: 1.75rem auto;
    max-width: 500px;
    pointer-events: none;
}

.modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    pointer-events: auto;
    background-color: #fff;
    border: 1px solid rgba(0,0,0,.2);
    border-radius: 0.3rem;
    outline: 0;
    box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,.5);
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.modal-body {
    padding: 1rem;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 1rem;
    border-top: 1px solid #dee2e6;
}

.btn-close {
    background: transparent;
    border: 0;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    margin: 0;
    line-height: 1;
}

.btn-close:hover {
    opacity: 0.75;
}

/* Estilos específicos para botones */
.btn {
    padding: 0.375rem 0.75rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 1rem;
    line-height: 1.5;
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
}

.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5c636a;
    border-color: #565e64;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #bb2d3b;
    border-color: #b02a37;
}

@media (min-width: 576px) {
    .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }
}
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-tags-fill me-2"></i>
                Gestionar Marcas
            </h1>
            <p class="text-muted mb-0">Administra las marcas de productos del sistema</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                <i class="bi bi-plus-circle me-2"></i>
                Agregar Marca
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
                            <h4 class="mb-0">' . count($marcas) . '</h4>
                            <small>Total de Marcas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tags display-6"></i>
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
                            <h4 class="mb-0">' . $productos_por_marca . '</h4>
                            <small>Productos por Marca</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box-seam display-6"></i>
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
                            <h4 class="mb-0">' . $marcas_activas . '</h4>
                            <small>Marcas Activas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Marcas -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Listado de Marcas
            </h5>
        </div>
        <div class="card-body">
            ' . (empty($marcas) ? '
            <div class="text-center py-4">
                <i class="bi bi-tags display-4 text-muted"></i>
                <h5 class="mt-3 text-muted">No hay marcas registradas</h5>
                <p class="text-muted">Agrega la primera marca para comenzar.</p>
                <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                    <i class="bi bi-plus-circle me-2"></i>
                    Agregar Primera Marca
                </button>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover" id="tablaMarcas">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Productos</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($marca) {
                            return '
                            <tr>
                                <td><span class="badge bg-secondary">#' . $marca['id'] . '</span></td>
                                <td><strong>' . htmlspecialchars($marca['nombre']) . '</strong></td>
                                <td><span class="badge bg-info">' . ($marca['productos_count'] ?? 0) . ' productos</span></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="editarMarca(' . $marca['id'] . ', \'' . htmlspecialchars($marca['nombre']) . '\')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarMarca(' . $marca['id'] . ', \'' . htmlspecialchars($marca['nombre']) . '\')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>';
                        }, $marcas)) . '
                    </tbody>
                </table>
            </div>
            ') . '
        </div>
    </div>
</div>

<!-- Modal Agregar/Editar Marca -->
<div class="modal fade" id="modalAgregarMarca" tabindex="-1" aria-labelledby="modalAgregarMarcaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAgregarMarcaLabel">Agregar Nueva Marca</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formMarca">
                    <input type="hidden" id="marcaId" name="id">
                    <div class="mb-3">
                        <label for="nombreMarca" class="form-label">Nombre de la Marca</label>
                        <input type="text" class="form-control" id="nombreMarca" name="nombre" required>
                        <div class="form-text">Ingresa el nombre de la marca (ej: Coca-Cola, Nestlé, etc.)</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarMarca()">
                    <i class="bi bi-check-circle me-2"></i>
                    Guardar Marca
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-labelledby="modalConfirmarEliminarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarEliminarLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar la marca <strong id="nombreMarcaEliminar"></strong>?</p>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModalEliminar()">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminarMarca()">
                    <i class="bi bi-trash me-2"></i>
                    Eliminar Marca
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let marcaAEliminar = null;

// Función para mostrar el modal de agregar/editar
function mostrarModalAgregar() {
    console.log("Función mostrarModalAgregar ejecutada");
    
    // Limpiar el formulario
    document.getElementById("formMarca").reset();
    document.getElementById("marcaId").value = "";
    document.getElementById("modalAgregarMarcaLabel").textContent = "Agregar Nueva Marca";
    
    // Mostrar modal de forma simple
    const modal = document.getElementById("modalAgregarMarca");
    console.log("Modal encontrado:", modal);
    
    if (modal) {
        // Remover backdrop existente si hay uno
        const backdropExistente = document.getElementById("modalBackdrop");
        if (backdropExistente) {
            backdropExistente.remove();
        }
        
        modal.style.display = "block";
        modal.classList.add("show");
        document.body.classList.add("modal-open");
        
        console.log("Modal mostrado correctamente");
    } else {
        console.error("Modal no encontrado");
        alert("Error: No se pudo encontrar el modal");
    }
}

function editarMarca(id, nombre) {
    console.log("Función editarMarca ejecutada", id, nombre);
    
    document.getElementById("marcaId").value = id;
    document.getElementById("nombreMarca").value = nombre;
    document.getElementById("modalAgregarMarcaLabel").textContent = "Editar Marca";
    
    // Mostrar modal de forma simple
    const modal = document.getElementById("modalAgregarMarca");
    console.log("Modal encontrado:", modal);
    
    if (modal) {
        // Remover backdrop existente si hay uno
        const backdropExistente = document.getElementById("modalBackdrop");
        if (backdropExistente) {
            backdropExistente.remove();
        }
        
        modal.style.display = "block";
        modal.classList.add("show");
        document.body.classList.add("modal-open");
        
        console.log("Modal de edición mostrado correctamente");
    } else {
        console.error("Modal no encontrado");
        alert("Error: No se pudo encontrar el modal");
    }
}

function eliminarMarca(id, nombre) {
    console.log("Función eliminarMarca ejecutada", id, nombre);
    
    marcaAEliminar = id;
    document.getElementById("nombreMarcaEliminar").textContent = nombre;
    
    // Mostrar modal de forma simple
    const modal = document.getElementById("modalConfirmarEliminar");
    console.log("Modal de eliminación encontrado:", modal);
    
    if (modal) {
        // Remover backdrop existente si hay uno
        const backdropExistente = document.getElementById("modalBackdropEliminar");
        if (backdropExistente) {
            backdropExistente.remove();
        }
        
        modal.style.display = "block";
        modal.classList.add("show");
        document.body.classList.add("modal-open");
        
        console.log("Modal de eliminación mostrado correctamente");
    } else {
        console.error("Modal de eliminación no encontrado");
        alert("Error: No se pudo encontrar el modal de eliminación");
    }
}

function cerrarModal() {
    const modal = document.getElementById("modalAgregarMarca");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal cerrado");
}

function cerrarModalEliminar() {
    const modal = document.getElementById("modalConfirmarEliminar");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal de eliminación cerrado");
}

function confirmarEliminarMarca() {
    if (!marcaAEliminar) {
        alert("Error: No se ha seleccionado una marca para eliminar");
        return;
    }
    
    fetch("index.php?controlador=marca&accion=eliminar", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + marcaAEliminar
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModalEliminar();
            location.reload();
        } else {
            alert("Error al eliminar la marca: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al eliminar la marca");
    });
}

function guardarMarca() {
    const id = document.getElementById("marcaId").value;
    const nombre = document.getElementById("nombreMarca").value;
    
    if (!nombre.trim()) {
        alert("Por favor ingresa el nombre de la marca");
        return;
    }
    
    const url = id ? "index.php?controlador=marca&accion=actualizar" : "index.php?controlador=marca&accion=crear";
    
    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + id + "&nombre=" + encodeURIComponent(nombre)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModal();
            location.reload();
        } else {
            alert("Error al guardar la marca: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al guardar la marca");
    });
}

// Cerrar modal al hacer clic en el backdrop
document.addEventListener("click", function(event) {
    const modalAgregar = document.getElementById("modalAgregarMarca");
    const modalEliminar = document.getElementById("modalConfirmarEliminar");
    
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