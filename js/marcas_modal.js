document.addEventListener('DOMContentLoaded', () => {
  const btnGestionar = document.getElementById('btnGestionarMarcas');
  const modalContainer = document.getElementById('modalContainer');

  if (!btnGestionar) {
    //console.error('No se encontró el botón para gestionar marcas');
    return;
  }
  if (!modalContainer) {
    //console.error('No se encontró el contenedor modalContainer');
    return;
  }

  btnGestionar.addEventListener('click', async (e) => {
    e.preventDefault();

    try {
      const res = await fetch('index.php?controlador=marca&accion=modalGestionar');

      if (!res.ok) throw new Error('Error en la respuesta del servidor');
      const html = await res.text();

      modalContainer.innerHTML = html;

      const modalElement = document.getElementById('modalMarcas');
      if (!modalElement) {
        //console.error('No se encontró el modal con id modalMarcas en el HTML cargado');
        return;
      }

      const modalBootstrap = new bootstrap.Modal(modalElement);
      modalBootstrap.show();

    } catch (error) {
      //console.error('Error al cargar el modal:', error);
      alert('No se pudo cargar el modal de marcas.');
    }
  });
});
