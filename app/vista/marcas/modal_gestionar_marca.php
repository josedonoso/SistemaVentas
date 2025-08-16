<!-- app/vista/marca/modal_gestionar.php -->
<div class="modal fade" id="modalMarcas" tabindex="-1" aria-labelledby="modalMarcasLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalMarcasLabel">Gestión de Marcas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <!-- Aquí puedes agregar un formulario para registrar o editar marcas -->
        <form id="formMarca">
          <div class="mb-3">
            <label for="nombreMarca" class="form-label">Nombre de la Marca</label>
            <input type="text" class="form-control" id="nombreMarca" name="nombreMarca" required>
          </div>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
      </div>
    </div>
  </div>
</div>
