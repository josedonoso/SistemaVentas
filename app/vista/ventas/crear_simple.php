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
                <div class="card" id="cardProductos" style="display: none;">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-box-seam me-2"></i>
                            Productos
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Lista de productos disponibles -->
                        <div class="mb-4">
                            <h6>Productos Disponibles</h6>
                            <small class="text-muted">* Los precios mostrados ya incluyen IVA</small>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Stock</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($productos as $producto): ?>
                                        <tr>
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
                                                <button type="button" class="btn btn-primary btn-sm btn-agregar-producto" 
                                                        data-producto='<?= htmlspecialchars(json_encode($producto)) ?>'>
                                                    <i class="bi bi-plus"></i> Agregar
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Productos seleccionados -->
                        <div id="productosContainer">
                            <!-- Los productos se agregarán dinámicamente aquí -->
                        </div>
                        
                        <div id="mensajeSinProductos" class="text-center py-4">
                            <i class="bi bi-box text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No hay productos agregados</p>
                        </div>
                    </div>
                </div>

                <!-- Mensaje cuando no hay cliente seleccionado -->
                <div class="card" id="cardSinCliente">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-person-x text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Cliente Requerido</h5>
                        <p class="text-muted">Debe seleccionar un cliente válido para continuar con la venta</p>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Paso 1:</strong> Ingrese el RUT del cliente y presione Enter o haga clic en buscar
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
                                <label class="form-label">Subtotal Neto</label>
                                <div class="h5 text-muted" id="subtotal">$0</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">IVA Incluido</label>
                                <div class="h5 text-muted" id="iva">$0</div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-12">
                                <label class="form-label">Total</label>
                                <div class="h3 text-primary" id="total">$0</div>
                                <small class="text-muted">* Los precios ya incluyen IVA</small>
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
                        </div>
                        
                        <!-- Mensaje informativo -->
                        <div id="mensajeResumen" class="mt-3">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Pasos para completar la venta:</strong>
                                <ol class="mb-0 mt-2">
                                    <li>Seleccionar cliente por RUT</li>
                                    <li>Agregar productos</li>
                                    <li>Seleccionar método de pago</li>
                                    <li>Finalizar venta</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
    const btnFinalizarVenta = document.getElementById('btnFinalizarVenta');
    const cardProductos = document.getElementById('cardProductos');
    const cardSinCliente = document.getElementById('cardSinCliente');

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
        
        // Mostrar sección de productos y ocultar mensaje de cliente requerido
        cardProductos.style.display = 'block';
        cardSinCliente.style.display = 'none';
    }

    function ocultarInfoCliente() {
        infoCliente.classList.add('d-none');
        clienteEncontrado = null;
        
        // Ocultar sección de productos y mostrar mensaje de cliente requerido
        cardProductos.style.display = 'none';
        cardSinCliente.style.display = 'block';
        
        // Limpiar productos seleccionados
        productos = [];
        renderizarProductos();
        actualizarTotales();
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
        console.log('=== FUNCIÓN AGREGAR PRODUCTO ===');
        console.log('Producto recibido:', producto);
        console.log('Cliente encontrado:', clienteEncontrado);
        console.log('Productos actuales:', productos);
        
        // Verificar que hay un cliente seleccionado
        if (!clienteEncontrado) {
            console.log('ERROR: No hay cliente seleccionado');
            mostrarError('Debe seleccionar un cliente antes de agregar productos');
            return;
        }
        
        if (!producto || !producto.id) {
            console.error('ERROR: Producto inválido:', producto);
            mostrarError('Producto inválido');
            return;
        }
        
        if (productos.find(p => p.id === producto.id)) {
            console.log('ERROR: Producto ya existe en la lista');
            mostrarError('Este producto ya está en la venta');
            return;
        }

        console.log('Agregando producto a la lista...');
        productos.push(producto);
        console.log('Productos actuales después de agregar:', productos);
        
        console.log('Renderizando productos...');
        renderizarProductos();
        
        console.log('Actualizando totales...');
        actualizarTotales();
        
        console.log('=== FIN FUNCIÓN AGREGAR PRODUCTO ===');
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
        productosContainer.innerHTML = '<h6 class="mb-3">Productos Seleccionados</h6>';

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
        
        const total = subtotales.reduce((sum, val) => sum + val, 0);
        
        // Si el precio ya incluye IVA, calculamos el desglose
        const subtotalNeto = Math.round(total / 1.19); // Precio sin IVA
        const iva = total - subtotalNeto; // IVA incluido
        
        document.getElementById('subtotal').textContent = `$${subtotalNeto.toLocaleString()}`;
        document.getElementById('iva').textContent = `$${iva.toLocaleString()}`;
        document.getElementById('total').textContent = `$${total.toLocaleString()}`;
        
        // Habilitar/deshabilitar botón de finalizar
        btnFinalizarVenta.disabled = productos.length === 0 || !clienteEncontrado;
    }

    // Event listeners
    rutCliente.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            buscarCliente();
        }
    });

    rutCliente.addEventListener('input', () => {
        // Si el usuario cambia el RUT, limpiar la información del cliente
        if (clienteEncontrado) {
            ocultarInfoCliente();
        }
    });

    btnBuscarCliente.addEventListener('click', buscarCliente);

    // Event listeners para botones de agregar producto
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-agregar-producto') || 
            e.target.closest('.btn-agregar-producto')) {
            const button = e.target.classList.contains('btn-agregar-producto') ? 
                          e.target : e.target.closest('.btn-agregar-producto');
            
            console.log('Botón agregar clickeado:', button);
            console.log('Data producto:', button.dataset.producto);
            
            try {
                const producto = JSON.parse(button.dataset.producto);
                console.log('Producto parseado:', producto);
                agregarProducto(producto);
            } catch (error) {
                console.error('Error al parsear producto:', error);
                mostrarError('Error al procesar el producto');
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