<?php
$current_page = 'producto';
$current_action = 'crear';
$page_title = 'Agregar Producto';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                Agregar Nuevo Producto
            </h1>
            <p class="text-muted mb-0">Completa la información del producto</p>
        </div>
        <div>
            <a href="index.php?controlador=producto&accion=index" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Volver a Productos
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-box-seam me-2"></i>
                        Información del Producto
                    </h5>
                </div>
                <div class="card-body">
                    <form id="formCrearProducto" method="post" action="index.php?controlador=producto&accion=crear">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required 
                                           placeholder="Ej: Pan de Molde Blanco, 580 g">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_marca" class="form-label">Marca <span class="text-danger">*</span></label>
                                    <select class="form-select" id="id_marca" name="id_marca" required>
                                        <option value="">Seleccione una marca</option>
                                        ' . implode('', array_map(function($marca) {
                                            return '<option value="' . $marca['id'] . '">' . htmlspecialchars($marca['nombre']) . '</option>';
                                        }, $marcas)) . '
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                                      placeholder="Describe las características del producto..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" required 
                                               placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                                    <input type="number" min="0" class="form-control" id="stock" name="stock" required 
                                           placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="codigo_barra" class="form-label">Código de Barra</label>
                                    <input type="text" class="form-control" id="codigo_barra" name="codigo_barra" 
                                           placeholder="Opcional">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controlador=producto&accion=index" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>
                                Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("formCrearProducto").addEventListener("submit", function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    // Validaciones
    if (!data.nombre.trim()) {
        alert("El nombre del producto es requerido");
        return;
    }
    
    if (!data.id_marca) {
        alert("Debe seleccionar una marca");
        return;
    }
    
    if (!data.precio || data.precio <= 0) {
        alert("El precio debe ser mayor a 0");
        return;
    }
    
    if (!data.stock || data.stock < 0) {
        alert("El stock debe ser mayor o igual a 0");
        return;
    }
    
    // Enviar formulario
    fetch("index.php?controlador=producto&accion=crear", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Producto creado exitosamente");
            window.location.href = "index.php?controlador=producto&accion=index";
        } else {
            alert("Error al crear el producto: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al crear el producto");
    });
});
</script>';

require __DIR__ . '/../partials/layout.php';
?>
