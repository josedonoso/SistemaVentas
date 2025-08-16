<?php
$current_page = 'venta';
$current_action = 'crear';
$page_title = 'Nueva Venta';
$content = ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-cart-plus text-primary me-2"></i>
                    Nueva Venta
                </h1>
                <a href="index.php?controlador=venta&accion=index" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver
                </a>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <form id="formVenta" method="POST" action="index.php?controlador=venta&accion=crear">
        <div class="row">
            <!-- Columna izquierda - Información del cliente y productos -->
            <div class="col-lg-8">
                <!-- Información del Cliente -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Información del Cliente
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="rut_cliente" class="form-label">RUT del Cliente *</label>
                                <div class="input-group">
                                    <input type="text" 
                                           id="rut_cliente" 
                                           name="rut_cliente" 
                                           class="form-control" 
                                           placeholder="12.345.678-9"
                                           autocomplete="off"
                                           required>
                                    <button class="btn btn-outline-primary" type="button" id="btnBuscarCliente">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                                <div class="form-text">Ingrese el RUT y presione Enter o haga clic en buscar</div>
                            </div>
                            <div class="col-md-6">
                                <div id="infoCliente" class="d-none">
                                    <label class="form-label">Cliente Encontrado</label>
                                    <div class="alert alert-success mb-0">
                                        <strong id="nombreCliente"></strong><br>
                                        <small id="emailCliente"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Productos -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-box-seam me-2"></i>
                            Productos
                        </h5>
                        <button type="button" class="btn btn-primary btn-sm" id="btnAgregarProducto">
                            <i class="bi bi-plus-circle me-1"></i>
                            Agregar Producto
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="productosContainer">
                            <!-- Los productos se agregarán dinámicamente aquí -->
                        </div>
                        
                        <div id="mensajeSinProductos" class="text-center py-4">
                            <i class="bi bi-box text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No hay productos agregados</p>
                            <button type="button" class="btn btn-primary" id="btnAgregarPrimerProducto">
                                <i class="bi bi-plus-circle me-1"></i>
                                Agregar Primer Producto
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna derecha - Resumen y total -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 2rem;">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calculator me-2"></i>
                            Resumen de Venta
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Subtotal</label>
                                <div class="h5 text-muted" id="subtotal">$0</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">IVA (19%)</label>
                                <div class="h5 text-muted" id="iva">$0</div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-12">
                                <label class="form-label">Total</label>
                                <div class="h3 text-primary" id="total">$0</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago *</label>
                            <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                <option value="">Seleccione método de pago</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" 
                                      placeholder="Observaciones adicionales..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="btnFinalizarVenta" disabled>
                                <i class="bi bi-check-circle me-2"></i>
                                Finalizar Venta
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnGuardarBorrador">
                                <i class="bi bi-save me-2"></i>
                                Guardar Borrador
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal para seleccionar productos -->
<div class="modal fade" id="modalProductos" tabindex="-1" aria-labelledby="modalProductosLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProductosLabel">
                    <i class="bi bi-search me-2"></i>
                    Seleccionar Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
    <div class="mb-3">
                    <input type="text" class="form-control" id="buscarProducto" 
                           placeholder="Buscar producto por nombre o código...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaProductos">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($productos)): ?>
                                <?php foreach ($productos as $producto): ?>
                                <tr data-producto='<?= htmlspecialchars(json_encode($producto)) ?>'>
                                    <td><?= htmlspecialchars($producto['codigo_barra']) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($producto['nombre']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($producto['marca_nombre']) ?></small>
                                    </td>
                                    <td>$<?= number_format($producto['precio'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge <?= $producto['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $producto['stock'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm btn-seleccionar-producto">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No hay productos disponibles
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Template para fila de producto -->
<template id="templateProducto">
    <div class="row producto-item mb-3" data-producto-id="">
        <div class="col-md-4">
            <label class="form-label">Producto</label>
            <input type="text" class="form-control producto-nombre" readonly>
            <input type="hidden" class="producto-id" name="productos[]">
        </div>
        <div class="col-md-2">
            <label class="form-label">Precio</label>
            <input type="number" class="form-control producto-precio" readonly>
        </div>
        <div class="col-md-2">
            <label class="form-label">Cantidad</label>
            <input type="number" class="form-control producto-cantidad" name="cantidades[]" 
                   min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Subtotal</label>
            <input type="number" class="form-control producto-subtotal" readonly>
        </div>
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="button" class="btn btn-danger btn-eliminar-producto">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
</template>

<?php
$content = ob_get_clean();
include __DIR__ . '/../partials/layout.php';
?>

<script>
// Verificar que Bootstrap esté disponible
if (typeof bootstrap === 'undefined') {
    console.error('Bootstrap no está cargado');
    alert('Error: Bootstrap no está cargado. La página puede no funcionar correctamente.');
}

document.addEventListener('DOMContentLoaded', function() {
    let productos = [];
    let clienteEncontrado = null;

    // Elementos del DOM
    const rutCliente = document.getElementById('rut_cliente');
    const btnBuscarCliente = document.getElementById('btnBuscarCliente');
    const infoCliente = document.getElementById('infoCliente');
    const nombreCliente = document.getElementById('nombreCliente');
    const emailCliente = document.getElementById('emailCliente');
    const productosContainer = document.getElementById('productosContainer');
    const mensajeSinProductos = document.getElementById('mensajeSinProductos');
    const btnAgregarProducto = document.getElementById('btnAgregarProducto');
    const btnAgregarPrimerProducto = document.getElementById('btnAgregarPrimerProducto');
    const btnFinalizarVenta = document.getElementById('btnFinalizarVenta');
    const modalElement = document.getElementById('modalProductos');
    const modalProductos = modalElement ? new bootstrap.Modal(modalElement) : null;
    const buscarProducto = document.getElementById('buscarProducto');
    const tablaProductos = document.getElementById('tablaProductos');

    // Verificar que todos los elementos existen
    if (!modalElement) {
        console.error('Modal no encontrado');
        return;
    }
    
    if (!modalProductos) {
        console.error('Bootstrap Modal no inicializado');
        return;
    }

    // Búsqueda de cliente
    function buscarCliente() {
        const rut = rutCliente.value.trim();
        if (!rut) return;

        fetch(`index.php?controlador=cliente&accion=buscar&rut=${encodeURIComponent(rut)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    clienteEncontrado = data.cliente;
                    mostrarInfoCliente(data.cliente);
                } else {
                    mostrarError('Cliente no encontrado');
                    ocultarInfoCliente();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarError('Error al buscar cliente');
            });
    }

    function mostrarInfoCliente(cliente) {
        nombreCliente.textContent = `${cliente.nombre} ${cliente.apellido}`;
        emailCliente.textContent = cliente.email || 'Sin email';
        infoCliente.classList.remove('d-none');
    }

    function ocultarInfoCliente() {
        infoCliente.classList.add('d-none');
        clienteEncontrado = null;
    }

    function mostrarError(mensaje) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.row'));
    }

    // Gestión de productos
    function agregarProducto(producto) {
        console.log('Agregando producto:', producto);
        
        if (!producto || !producto.id) {
            console.error('Producto inválido:', producto);
            mostrarError('Producto inválido');
            return;
        }
        
        if (productos.find(p => p.id === producto.id)) {
            mostrarError('Este producto ya está en la venta');
            return;
        }

        productos.push(producto);
        console.log('Productos actuales:', productos);
        renderizarProductos();
        actualizarTotales();
        modalProductos.hide();
    }

    function eliminarProducto(productoId) {
        productos = productos.filter(p => p.id !== productoId);
        renderizarProductos();
        actualizarTotales();
    }

    function renderizarProductos() {
        if (productos.length === 0) {
            productosContainer.innerHTML = '';
            mensajeSinProductos.classList.remove('d-none');
            return;
        }

        mensajeSinProductos.classList.add('d-none');
        productosContainer.innerHTML = '';

        productos.forEach((producto, index) => {
            const template = document.getElementById('templateProducto');
            const clone = template.content.cloneNode(true);
            
            const row = clone.querySelector('.producto-item');
            row.dataset.productoId = producto.id;
            
            row.querySelector('.producto-nombre').value = producto.nombre;
            row.querySelector('.producto-id').value = producto.id;
            row.querySelector('.producto-precio').value = producto.precio;
            
            const cantidad = row.querySelector('.producto-cantidad');
            const subtotal = row.querySelector('.producto-subtotal');
            
            cantidad.addEventListener('input', () => {
                const cant = parseInt(cantidad.value) || 0;
                const precio = parseFloat(producto.precio);
                subtotal.value = (cant * precio).toFixed(0);
                actualizarTotales();
            });
            
            row.querySelector('.btn-eliminar-producto').addEventListener('click', () => {
                eliminarProducto(producto.id);
            });
            
            // Calcular subtotal inicial
            cantidad.dispatchEvent(new Event('input'));
            
            productosContainer.appendChild(clone);
        });
    }

    function actualizarTotales() {
        const subtotales = Array.from(document.querySelectorAll('.producto-subtotal'))
            .map(input => parseFloat(input.value) || 0);
        
        const subtotal = subtotales.reduce((sum, val) => sum + val, 0);
        const iva = Math.round(subtotal * 0.19);
        const total = subtotal + iva;
        
        document.getElementById('subtotal').textContent = `$${subtotal.toLocaleString()}`;
        document.getElementById('iva').textContent = `$${iva.toLocaleString()}`;
        document.getElementById('total').textContent = `$${total.toLocaleString()}`;
        
        // Habilitar/deshabilitar botón de finalizar
        btnFinalizarVenta.disabled = productos.length === 0 || !clienteEncontrado;
    }

    // Búsqueda de productos
    function filtrarProductos(termino) {
        const filas = tablaProductos.querySelectorAll('tbody tr');
        filas.forEach(fila => {
            const nombre = fila.cells[1].textContent.toLowerCase();
            const codigoBarra = fila.cells[0].textContent.toLowerCase();
            const coincide = nombre.includes(termino.toLowerCase()) || 
                           codigoBarra.includes(termino.toLowerCase());
            fila.style.display = coincide ? '' : 'none';
        });
    }

    // Event listeners
    rutCliente.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            buscarCliente();
        }
    });

    btnBuscarCliente.addEventListener('click', buscarCliente);
    btnAgregarProducto.addEventListener('click', () => {
        console.log('Abriendo modal...');
        if (modalProductos) {
            modalProductos.show();
        } else {
            console.error('Modal no disponible');
        }
    });
    
    btnAgregarPrimerProducto.addEventListener('click', () => {
        console.log('Abriendo modal desde primer producto...');
        if (modalProductos) {
            modalProductos.show();
        } else {
            console.error('Modal no disponible');
        }
    });

    buscarProducto.addEventListener('input', (e) => {
        filtrarProductos(e.target.value);
    });

    // Selección de productos en el modal
    tablaProductos.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-seleccionar-producto')) {
            const fila = e.target.closest('tr');
            console.log('Fila clickeada:', fila);
            console.log('Dataset producto:', fila.dataset.producto);
            
            try {
                const productoData = JSON.parse(fila.dataset.producto);
                console.log('Producto data:', productoData);
                agregarProducto(productoData);
            } catch (error) {
                console.error('Error al parsear producto:', error);
                mostrarError('Error al procesar el producto seleccionado');
            }
        }
    });

    // Validación del formulario
    document.getElementById('formVenta').addEventListener('submit', (e) => {
        if (!clienteEncontrado) {
            e.preventDefault();
            mostrarError('Debe seleccionar un cliente válido');
            return;
        }
        
        if (productos.length === 0) {
            e.preventDefault();
            mostrarError('Debe agregar al menos un producto');
            return;
        }
        
        const metodoPago = document.getElementById('metodo_pago').value;
        if (!metodoPago) {
            e.preventDefault();
            mostrarError('Debe seleccionar un método de pago');
            return;
        }
    });
});
</script>
