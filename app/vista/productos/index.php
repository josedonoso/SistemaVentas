<?php
$current_page = 'producto';
$current_action = 'index';
$page_title = 'Gestionar Productos';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Gestionar Productos
            </h1>
            <p class="text-muted mb-0">Administra los productos del sistema</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                <i class="bi bi-plus-circle me-2"></i>
                Agregar Producto
            </button>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . count($productos) . '</h4>
                            <small>Total de Productos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box-seam display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $stock_total . '</h4>
                            <small>Stock Total</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-archive display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . count($marcas) . '</h4>
                            <small>Marcas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tags display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">' . $productos_bajo_stock . '</h4>
                            <small>Bajo Stock</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Productos -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Listado de Productos
            </h5>
        </div>
        <div class="card-body">
            ' . (empty($productos) ? '
            <div class="text-center py-4">
                <i class="bi bi-box-seam display-4 text-muted"></i>
                <h5 class="mt-3 text-muted">No hay productos registrados</h5>
                <p class="text-muted">Agrega el primer producto para comenzar.</p>
                <button type="button" class="btn btn-primary" onclick="mostrarModalAgregar()">
                    <i class="bi bi-plus-circle me-2"></i>
                    Agregar Primer Producto
                </button>
            </div>
            ' : '
            <div class="table-responsive">
                <table class="table table-hover" id="tablaProductos">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Código</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . implode('', array_map(function($producto) {
                            $stock_class = $producto['stock'] <= 10 ? 'text-danger' : ($producto['stock'] <= 50 ? 'text-warning' : 'text-success');
                            return '
                            <tr>
                                <td><span class="badge bg-secondary">#' . $producto['id'] . '</span></td>
                                <td><strong>' . htmlspecialchars($producto['nombre']) . '</strong></td>
                                <td><span class="badge bg-info">' . htmlspecialchars($producto['marca_nombre']) . '</span></td>
                                <td><strong>$' . number_format($producto['precio'], 2, ',', '.') . '</strong></td>
                                <td><span class="' . $stock_class . '"><strong>' . $producto['stock'] . '</strong></span></td>
                                <td><small class="text-muted">' . htmlspecialchars($producto['codigo_barra']) . '</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="editarProducto(' . $producto['id'] . ', \'' . htmlspecialchars($producto['nombre']) . '\', \'' . htmlspecialchars($producto['descripcion']) . '\', ' . $producto['precio'] . ', ' . $producto['stock'] . ', \'' . htmlspecialchars($producto['codigo_barra']) . '\', ' . $producto['id_marca'] . ')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarProducto(' . $producto['id'] . ', \'' . htmlspecialchars($producto['nombre']) . '\')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>';
                        }, $productos)) . '
                    </tbody>
                </table>
            </div>
            ') . '
        </div>
    </div>
</div>

<!-- Modal Agregar/Editar Producto -->
<div class="modal fade" id="modalAgregarProducto" tabindex="-1" aria-labelledby="modalAgregarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAgregarProductoLabel">Agregar Nuevo Producto</h5>
                <button type="button" class="btn-close" onclick="cerrarModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formProducto">
                    <input type="hidden" id="productoId" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombreProducto" class="form-label">Nombre del Producto</label>
                                <input type="text" class="form-control" id="nombreProducto" name="nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="marcaProducto" class="form-label">Marca</label>
                                <select class="form-select" id="marcaProducto" name="id_marca" required>
                                    <option value="">Seleccione una marca</option>
                                    ' . implode('', array_map(function($marca) {
                                        return '<option value="' . $marca['id'] . '">' . htmlspecialchars($marca['nombre']) . '</option>';
                                    }, $marcas)) . '
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcionProducto" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcionProducto" name="descripcion" rows="3" placeholder="Descripción del producto..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="precioProducto" class="form-label">Precio</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" class="form-control" id="precioProducto" name="precio" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="stockProducto" class="form-label">Stock</label>
                                <input type="number" min="0" class="form-control" id="stockProducto" name="stock" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="codigoBarraProducto" class="form-label">Código de Barra</label>
                                <input type="text" class="form-control" id="codigoBarraProducto" name="codigo_barra" placeholder="Opcional">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarProducto()">
                    <i class="bi bi-check-circle me-2"></i>
                    Guardar Producto
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalConfirmarEliminarProducto" tabindex="-1" aria-labelledby="modalConfirmarEliminarProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarEliminarProductoLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" onclick="cerrarModalEliminar()">&times;</button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar el producto <strong id="nombreProductoEliminar"></strong>?</p>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModalEliminar()">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminarProducto()">
                    <i class="bi bi-trash me-2"></i>
                    Eliminar Producto
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let productoAEliminar = null;

function mostrarModalAgregar() {
    console.log("Función mostrarModalAgregar ejecutada");
    
    // Limpiar el formulario
    document.getElementById("formProducto").reset();
    document.getElementById("productoId").value = "";
    document.getElementById("modalAgregarProductoLabel").textContent = "Agregar Nuevo Producto";
    
    // Mostrar modal
    const modal = document.getElementById("modalAgregarProducto");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
    
    console.log("Modal mostrado correctamente");
}

function editarProducto(id, nombre, descripcion, precio, stock, codigo_barra, id_marca) {
    console.log("Función editarProducto ejecutada", id, nombre);
    
    document.getElementById("productoId").value = id;
    document.getElementById("nombreProducto").value = nombre;
    document.getElementById("descripcionProducto").value = descripcion;
    document.getElementById("precioProducto").value = precio;
    document.getElementById("stockProducto").value = stock;
    document.getElementById("codigoBarraProducto").value = codigo_barra;
    document.getElementById("marcaProducto").value = id_marca;
    document.getElementById("modalAgregarProductoLabel").textContent = "Editar Producto";
    
    // Mostrar modal
    const modal = document.getElementById("modalAgregarProducto");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
    
    console.log("Modal de edición mostrado correctamente");
}

function eliminarProducto(id, nombre) {
    productoAEliminar = id;
    document.getElementById("nombreProductoEliminar").textContent = nombre;
    
    // Mostrar modal de confirmación
    const modal = document.getElementById("modalConfirmarEliminarProducto");
    modal.style.display = "block";
    modal.classList.add("show");
    document.body.classList.add("modal-open");
}

function cerrarModal() {
    const modal = document.getElementById("modalAgregarProducto");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal cerrado");
}

function cerrarModalEliminar() {
    const modal = document.getElementById("modalConfirmarEliminarProducto");
    modal.style.display = "none";
    modal.classList.remove("show");
    document.body.classList.remove("modal-open");
    
    console.log("Modal de eliminación cerrado");
}

function confirmarEliminarProducto() {
    if (!productoAEliminar) {
        alert("Error: No se ha seleccionado un producto para eliminar");
        return;
    }
    
    fetch("index.php?controlador=producto&accion=eliminar", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + productoAEliminar
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModalEliminar();
            location.reload();
        } else {
            alert("Error al eliminar el producto: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al eliminar el producto");
    });
}

function guardarProducto() {
    const id = document.getElementById("productoId").value;
    const nombre = document.getElementById("nombreProducto").value;
    const descripcion = document.getElementById("descripcionProducto").value;
    const precio = document.getElementById("precioProducto").value;
    const stock = document.getElementById("stockProducto").value;
    const codigo_barra = document.getElementById("codigoBarraProducto").value;
    const id_marca = document.getElementById("marcaProducto").value;
    
    if (!nombre.trim() || !precio || !stock || !id_marca) {
        alert("Por favor completa todos los campos requeridos");
        return;
    }
    
    const url = id ? "index.php?controlador=producto&accion=actualizar" : "index.php?controlador=producto&accion=crear";
    
    fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + id + "&nombre=" + encodeURIComponent(nombre) + "&descripcion=" + encodeURIComponent(descripcion) + "&precio=" + precio + "&stock=" + stock + "&codigo_barra=" + encodeURIComponent(codigo_barra) + "&id_marca=" + id_marca
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cerrarModal();
            location.reload();
        } else {
            alert("Error al guardar el producto: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al guardar el producto");
    });
}

// Cerrar modal al hacer clic en el backdrop
document.addEventListener("click", function(event) {
    const modalAgregar = document.getElementById("modalAgregarProducto");
    const modalEliminar = document.getElementById("modalConfirmarEliminarProducto");
    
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