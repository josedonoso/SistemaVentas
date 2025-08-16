document.addEventListener('DOMContentLoaded', () => {
  const productosContainer = document.getElementById('formProductosContainer');
  let productosList = [];

  // Función para crear las opciones <option> de productos
  function crearOptionsProductos() {
    return productosList.map(prod => `<option value="${prod.id}">${prod.nombre}</option>`).join('');
  }

  productosContainer.addEventListener('rutValido', async (e) => {
    const { rut, nombreCliente } = e.detail;

    // Obtener productos desde backend
    try {
      const res = await fetch('/sistema/index.php?controlador=producto&accion=listarProductosJson');
      const data = await res.json();
      if (!data.success) throw new Error(data.mensaje || 'Error al cargar productos');
      productosList = data.productos;
    } catch (err) {
      alert('Error cargando productos: ' + err.message);
      return;
    }

    productosContainer.innerHTML = `
      <form id="formProductos" method="post" action="/index.php?controlador=venta&accion=guardar" autocomplete="off">
        <input type="hidden" name="rut_cliente" value="${rut}">
        <div class="mb-3">
          <label class="form-label">Cliente</label>
          <input type="text" class="form-control" value="${nombreCliente}" disabled>
        </div>

        <div id="productos">
          <div class="row mb-2 align-items-center">
            <div class="col">
              <select name="productos[]" class="form-control" required>
                <option value="">Seleccione Producto</option>
                ${crearOptionsProductos()}
              </select>
            </div>
            <div class="col">
              <input type="number" name="cantidades[]" class="form-control" placeholder="Cantidad" min="1" required>
            </div>
            <div class="col">
              <input type="number" name="precios[]" class="form-control" placeholder="Precio" min="0" step="0.01" required>
            </div>
            <div class="col">
              <button type="button" class="btn btn-danger btn-remove">Quitar</button>
            </div>
          </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="btnAgregarProducto">Agregar otro producto</button>

        <div class="mb-3">
          <label class="form-label">Total</label>
          <input type="number" id="total" name="total" class="form-control" min="0" step="0.01" readonly required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Venta</button>
      </form>
    `;

    // Seleccionar elementos
    const btnAgregarProducto = document.getElementById('btnAgregarProducto');
    const productosDiv = document.getElementById('productos');
    const totalInput = document.getElementById('total');

    // Función para calcular total
    function calcularTotal() {
      let total = 0;
      productosDiv.querySelectorAll('.row').forEach(row => {
        const cantidad = parseFloat(row.querySelector('input[name="cantidades[]"]').value) || 0;
        const precio = parseFloat(row.querySelector('input[name="precios[]"]').value) || 0;
        total += cantidad * precio;
      });
      totalInput.value = total.toFixed(2);
    }

    // Agregar producto nuevo
    btnAgregarProducto.addEventListener('click', () => {
      const nuevoProducto = document.createElement('div');
      nuevoProducto.classList.add('row', 'mb-2', 'align-items-center');
      nuevoProducto.innerHTML = `
        <div class="col">
          <select name="productos[]" class="form-control" required>
            <option value="">Seleccione Producto</option>
            ${crearOptionsProductos()}
          </select>
        </div>
        <div class="col">
          <input type="number" name="cantidades[]" class="form-control" placeholder="Cantidad" min="1" required>
        </div>
        <div class="col">
          <input type="number" name="precios[]" class="form-control" placeholder="Precio" min="0" step="0.01" required>
        </div>
        <div class="col">
          <button type="button" class="btn btn-danger btn-remove">Quitar</button>
        </div>
      `;
      productosDiv.appendChild(nuevoProducto);

      // Añadir listeners para inputs nuevos
      nuevoProducto.querySelector('input[name="cantidades[]"]').addEventListener('input', calcularTotal);
      nuevoProducto.querySelector('input[name="precios[]"]').addEventListener('input', calcularTotal);
      nuevoProducto.querySelector('.btn-remove').addEventListener('click', () => {
        nuevoProducto.remove();
        calcularTotal();
      });
    });

    // Añadir event listeners para inputs iniciales
    productosDiv.querySelectorAll('input[name="cantidades[]"]').forEach(input => {
      input.addEventListener('input', calcularTotal);
    });
    productosDiv.querySelectorAll('input[name="precios[]"]').forEach(input => {
      input.addEventListener('input', calcularTotal);
    });

    // Botones quitar iniciales
    productosDiv.querySelectorAll('.btn-remove').forEach(btn => {
      btn.addEventListener('click', e => {
        e.target.closest('.row').remove();
        calcularTotal();
      });
    });

    calcularTotal();
  });
});
