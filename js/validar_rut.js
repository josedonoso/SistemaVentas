document.addEventListener('DOMContentLoaded', () => {
    const rutInput = document.getElementById('rut_cliente');
    const errorDiv = document.getElementById('error');
    const productosContainer = document.getElementById('formProductosContainer');

    rutInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            errorDiv.classList.add('d-none');
            const rut = rutInput.value.trim();

            if (rut === '') {
                mostrarError('Ingrese un RUT válido');
                return;
            }

            fetch('/sistema/app/controlador/validar_rut.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ rut })
            })
                .then(response => {
                    if (!response.ok) throw new Error('Error en la respuesta del servidor');
                    return response.json();
                })
                .then(data => {
                    if (data.valido) {
                        mostrarFormularioProductos(rut, data.nombre);
                        rutInput.disabled = true;
                    } else {
                        mostrarError(data.mensaje || 'RUT no válido o no encontrado');
                    }
                })
                .catch(() => {
                    mostrarError('Error validando RUT, intente nuevamente');

                });
        }
    });

    function mostrarError(msg) {
        errorDiv.textContent = msg;
        errorDiv.classList.remove('d-none');
    }

    function mostrarFormularioProductos(rut, nombreCliente) {
        productosContainer.innerHTML = '';
        const event = new CustomEvent('rutValido', { detail: { rut, nombreCliente } });
        productosContainer.dispatchEvent(event);
    }

    
});
