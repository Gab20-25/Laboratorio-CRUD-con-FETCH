// Estado global: saber si estamos en modo guardar o modificar
let modoEdicion = false;

// Al cargar la página, listar todos los productos
document.addEventListener('DOMContentLoaded', () => {
    ListarProductos();
});

/**
 * Envía el formulario según el modo actual (Guardar o Modificar)
 */
function enviarFormulario() {
    const id       = document.getElementById('id').value;
    const codigo   = document.getElementById('codigo').value.trim();
    const producto = document.getElementById('producto').value.trim();
    const precio   = document.getElementById('precio').value;
    const cantidad = document.getElementById('cantidad').value;

    // Validación en cliente
    if (!codigo || !producto || !precio || !cantidad) {
        Swal.fire({ icon: 'warning', title: 'Campos requeridos', text: 'Por favor completa todos los campos.' });
        return;
    }

    const formData = new FormData();
    formData.append('codigo',   codigo);
    formData.append('producto', producto);
    formData.append('precio',   precio);
    formData.append('cantidad', cantidad);

    // Switch JS para determinar la acción
    switch (modoEdicion) {
        case true:
            formData.append('Accion', 'Modificar');
            formData.append('id', id);
            break;
        case false:
        default:
            formData.append('Accion', 'Guardar');
            break;
    }

    fetch('registrar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        switch (data.accion) {
            case 'Guardar':
                if (data.success) {
                    Swal.fire({ icon: 'success', title: '¡Guardado!', text: data.message });
                    limpiarFormulario();
                    ListarProductos();
                } else {
                    mostrarErrores(data);
                }
                break;

            case 'Modificar':
                if (data.success) {
                    Swal.fire({ icon: 'success', title: '¡Actualizado!', text: data.message });
                    limpiarFormulario();
                    ListarProductos();
                } else {
                    mostrarErrores(data);
                }
                break;

            default:
                Swal.fire({ icon: 'error', title: 'Error', text: 'Acción desconocida.' });
        }
    })
    .catch(err => {
        Swal.fire({ icon: 'error', title: 'Error de red', text: err.message });
    });
}

/**
 * Buscar producto por término
 */
function buscarProducto() {
    const termino = document.getElementById('campoBuscar').value;

    const formData = new FormData();
    formData.append('Accion', 'Buscar');
    formData.append('buscar', termino);

    fetch('registrar.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        switch (data.accion) {
            case 'Buscar':
                if (data.success) {
                    renderTabla(data.data);
                } else {
                    Swal.fire({ icon: 'warning', title: 'Sin resultados', text: 'No se encontraron productos.' });
                }
                break;
            default:
                Swal.fire({ icon: 'error', title: 'Error', text: data.message });
        }
    })
    .catch(err => Swal.fire({ icon: 'error', title: 'Error', text: err.message }));
}

/**
 * Listar todos los productos (recarga la tabla)
 */
function ListarProductos() {
    const formData = new FormData();
    formData.append('Accion', 'Listar');

    fetch('registrar.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        switch (data.accion) {
            case 'Listar':
                renderTabla(data.data);
                break;
            default:
                console.error('Respuesta inesperada:', data);
        }
    })
    .catch(err => console.error('Error al listar:', err));
}

function listarTodos() {
    document.getElementById('campoBuscar').value = '';
    ListarProductos();
}

/**
 * Rellena la tabla con los datos recibidos
 */
function renderTabla(productos) {
    const tbody = document.getElementById('tablaProductos');

    if (!productos || productos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No hay productos registrados.</td></tr>';
        return;
    }

    tbody.innerHTML = productos.map(p => `
        <tr>
            <td>${p.id}</td>
            <td>${p.codigo}</td>
            <td>${p.producto}</td>
            <td>$${parseFloat(p.precio).toFixed(2)}</td>
            <td>${p.cantidad}</td>
            <td>
                <button class="btn btn-sm btn-warning" onclick="cargarEdicion(${p.id},'${p.codigo}','${p.producto}',${p.precio},${p.cantidad})">
                    <i class="bi bi-pencil"></i> Editar
                </button>
                <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${p.id})">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Carga los datos en el formulario para editar
 */
function cargarEdicion(id, codigo, producto, precio, cantidad) {
    document.getElementById('id').value       = id;
    document.getElementById('codigo').value   = codigo;
    document.getElementById('producto').value = producto;
    document.getElementById('precio').value   = precio;
    document.getElementById('cantidad').value = cantidad;

    // Cambiar min de cantidad a 0 para edición
    document.getElementById('cantidad').min = '0';

    modoEdicion = true;
    document.getElementById('tituloFormulario').textContent = 'Editar Producto';
    document.getElementById('btnGuardar').style.display    = 'none';
    document.getElementById('btnActualizar').style.display = '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/**
 * Eliminar producto con confirmación SweetAlert2
 */
function eliminarProducto(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(result => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('Accion', 'Eliminar');
            formData.append('id', id);

            fetch('registrar.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                switch (data.accion) {
                    case 'Eliminar':
                        if (data.success) {
                            Swal.fire({ icon: 'success', title: 'Eliminado', text: data.message });
                            ListarProductos();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                        }
                        break;
                }
            })
            .catch(err => Swal.fire({ icon: 'error', title: 'Error', text: err.message }));
        }
    });
}

/**
 * Limpia el formulario y vuelve al modo registro
 */
function limpiarFormulario() {
    document.getElementById('id').value       = '';
    document.getElementById('codigo').value   = '';
    document.getElementById('producto').value = '';
    document.getElementById('precio').value   = '';
    document.getElementById('cantidad').value = '';
    document.getElementById('cantidad').min   = '1';

    modoEdicion = false;
    document.getElementById('tituloFormulario').textContent = 'Registrar Producto';
    document.getElementById('btnGuardar').style.display    = '';
    document.getElementById('btnActualizar').style.display = 'none';
}

/**
 * Muestra errores de validación del servidor con SweetAlert2
 */
function mostrarErrores(data) {
    const lista = data.errors && data.errors.length
        ? '<ul>' + data.errors.map(e => `<li>${e}</li>`).join('') + '</ul>'
        : data.message;

    Swal.fire({ icon: 'error', title: 'Error', html: lista });
}