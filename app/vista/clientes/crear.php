<?php
$current_page = 'cliente';
$current_action = 'crearForm';
$page_title = 'Agregar Cliente';
$content = '
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-person-plus me-2"></i>
                Agregar Nuevo Cliente
            </h1>
            <p class="text-muted mb-0">Completa la información del cliente</p>
        </div>
        <div>
            <a href="index.php?controlador=cliente&accion=index" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Volver a Clientes
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person me-2"></i>
                        Información del Cliente
                    </h5>
                </div>
                <div class="card-body">
                    <form id="formCrearCliente" method="post" action="index.php?controlador=cliente&accion=crear">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="rut" class="form-label">RUT <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="rut" name="rut" required 
                                           placeholder="Ej: 12345678-9">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="cliente@ejemplo.com">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required 
                                           placeholder="Nombre del cliente">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="apellido" name="apellido" required 
                                           placeholder="Apellido del cliente">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="telefono" name="telefono" 
                                           placeholder="+56 9 1234 5678">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" 
                                           placeholder="Dirección del cliente">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controlador=cliente&accion=index" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>
                                Guardar Cliente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("formCrearCliente").addEventListener("submit", function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    // Validaciones
    if (!data.rut.trim()) {
        alert("El RUT es requerido");
        return;
    }
    
    if (!data.nombre.trim()) {
        alert("El nombre es requerido");
        return;
    }
    
    if (!data.apellido.trim()) {
        alert("El apellido es requerido");
        return;
    }
    
    // Enviar formulario
    fetch("index.php?controlador=cliente&accion=crear", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Cliente creado exitosamente");
            window.location.href = "index.php?controlador=cliente&accion=index";
        } else {
            alert("Error al crear el cliente: " + (data.message || "Error desconocido"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al crear el cliente");
    });
});
</script>';

require __DIR__ . '/../partials/layout.php';
?>