document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formCrearProducto'); // El id del formulario

  if (!form) {
    console.error('No se encontró el formulario formCrearProducto');
    return;
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
      });

      const result = await response.json();

      if (result.success) {
        alert('Producto agregado correctamente');
        location.reload(); // o actualizar tabla
      } else {
        alert(result.message || 'Error al agregar producto');
      }
    } catch (error) {
      alert('Error en la petición: ' + error.message);
    }
  });
});
