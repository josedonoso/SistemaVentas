document.addEventListener('DOMContentLoaded', () => {
  const btnListar = document.getElementById('btnListarMarcas');
  const modalContainer = document.getElementById('modalContainer');

  if (!btnListar) {
    // No mostrar error en consola, solo retorna silenciosamente
    return;
  }

  btnListar.addEventListener('click', () => {
    fetch('/sistema/index.php?controlador=marca&accion=modalListar')
      .then(res => {
        if (!res.ok) throw new Error('Error en la respuesta del servidor');
        return res.text();
      })
      .then(html => {
        modalContainer.innerHTML = html;

        const modalElement = document.getElementById('modalMarcasListar');
        if (!modalElement) {
          // No mostrar error en consola, solo retorna silenciosamente
          return;
        }

        const modalBootstrap = new bootstrap.Modal(modalElement);
        modalBootstrap.show();

        const formAgregarMarca = document.getElementById('formAgregarMarca');
        if (formAgregarMarca) {
          formAgregarMarca.addEventListener('submit', (e) => {
            e.preventDefault();
            const nombre = formAgregarMarca.nombre.value.trim();
            if (!nombre) return alert('Ingrese un nombre válido');

            fetch('/sistema/index.php?controlador=marca&accion=crearAjax', {
              method: 'POST',
              headers: {'Content-Type': 'application/x-www-form-urlencoded'},
              body: new URLSearchParams({ nombre })
            })
              .then(res => res.json())
              .then(data => {
                if (data.success) {
                  alert('Marca agregada');

                  fetch('/sistema/index.php?controlador=marca&accion=listarAjax')
                    .then(res => res.text())
                    .then(html => {
                      document.getElementById('marcasContenido').innerHTML = html;
                      formAgregarMarca.nombre.value = '';
                    });
                } else {
                  alert(data.message || 'Error al agregar marca');
                }
              })
              .catch(() => alert('Error en la petición'));
          });
        }
      })
      .catch(() => {
        alert('Error al cargar el modal');
      });
  });
});
