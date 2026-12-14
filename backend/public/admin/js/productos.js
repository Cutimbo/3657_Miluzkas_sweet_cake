const API_URL = 'http://localhost:8001/api';

const tablaProductos = document.getElementById('tablaProductos');
const buscarProducto = document.getElementById('buscarProducto');

const modalProducto = document.getElementById('modalProducto');
const btnNuevoProducto = document.getElementById('btnNuevoProducto');
const btnCerrarModal = document.getElementById('btnCerrarModal');
const btnCancelar = document.getElementById('btnCancelar');
const formProducto = document.getElementById('formProducto');

let productos = [];

// Evitar que los datos recibidos se interpreten como HTML
function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[caracter]);
}

// Consultar los productos de la API
async function cargarProductos() {
    try {
        const respuesta = await fetch(`${API_URL}/productos`);

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar los productos.');
        }

        productos = await respuesta.json();

        mostrarProductos(productos);

    } catch (error) {
        console.error('Error al cargar productos:', error);

        tablaProductos.innerHTML = `
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-red-500">
                    No se pudieron cargar los productos.
                    Verifica que la API esté funcionando.
                </td>
            </tr>
        `;
    }
}

// Mostrar los productos en la tabla
function mostrarProductos(lista) {
    if (lista.length === 0) {
        tablaProductos.innerHTML = `
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                    No se encontraron productos.
                </td>
            </tr>
        `;
        return;
    }

    tablaProductos.innerHTML = lista.map(producto => `
        <tr class="hover:bg-[#fffaf8] transition">

            <td class="px-5 py-4">
                <p class="font-medium text-gray-700">
                    ${escaparHTML(producto.Nombre)}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    ID: ${escaparHTML(producto.ProductoID)}
                </p>
            </td>

            <td class="px-5 py-4">
                ${escaparHTML(producto.NombreCategoria)}
            </td>

            <td class="px-5 py-4 font-medium">
                S/ ${Number(producto.Precio).toFixed(2)}
            </td>

            <td class="px-5 py-4">
                <span class="px-3 py-1 rounded-full text-xs font-medium ${
                    producto.Estado === 'Disponible'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-gray-100 text-gray-600'
                }">
                    ${escaparHTML(producto.Estado)}
                </span>
            </td>

            <td class="px-5 py-4">
                <div class="flex items-center gap-3">

                    <button
                        onclick="editarProducto(${Number(producto.ProductoID)})"
                        class="text-[#bd7884] hover:text-[#8f4c58] font-medium">
                        Editar
                    </button>

                    <button
                        onclick="eliminarProducto(${Number(producto.ProductoID)})"
                        class="text-red-500 hover:text-red-700 font-medium">
                        Eliminar
                    </button>

                </div>
            </td>

        </tr>
    `).join('');
}

// Buscar productos por nombre o categoría
buscarProducto.addEventListener('input', () => {
    const texto = buscarProducto.value.toLowerCase().trim();

    const filtrados = productos.filter(producto =>
        String(producto.Nombre ?? '').toLowerCase().includes(texto) ||
        String(producto.NombreCategoria ?? '').toLowerCase().includes(texto)
    );

    mostrarProductos(filtrados);
});

// Consultar categorías disponibles
async function cargarCategorias(categoriaActual = null) {
    const selectCategoria = document.getElementById('categoria');

    selectCategoria.innerHTML = `
        <option value="">Cargando categorías...</option>
    `;

    try {
        const respuesta = await fetch(`${API_URL}/categorias`);

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar las categorías.');
        }

        const categorias = await respuesta.json();

        selectCategoria.innerHTML = `
            <option value="">Selecciona una categoría</option>
        `;

        const categoriasPermitidas = categorias.filter(categoria =>
            String(categoria.Estado ?? '').trim().toLowerCase() === 'activa' ||
            Number(categoria.CategoriaID) === Number(categoriaActual)
        );

        categoriasPermitidas.forEach(categoria => {
            const opcion = document.createElement('option');

            opcion.value = categoria.CategoriaID;
            opcion.textContent = categoria.Nombre;

            selectCategoria.appendChild(opcion);
        });

    } catch (error) {
        console.error('Error al cargar categorías:', error);

        selectCategoria.innerHTML = `
            <option value="">Error al cargar categorías</option>
        `;
    }
}

// Abrir formulario para registrar un producto
btnNuevoProducto.addEventListener('click', async () => {
    formProducto.reset();

    document.getElementById('productoID').value = '';
    document.getElementById('tituloModal').textContent = 'Nuevo producto';
    document.getElementById('btnGuardarProducto').textContent = 'Guardar producto';

    modalProducto.classList.remove('hidden');

    await cargarCategorias();
});

// Abrir formulario para editar un producto
async function editarProducto(id) {
    const producto = productos.find(p =>
        Number(p.ProductoID) === Number(id)
    );

    if (!producto) {
        alert('No se encontró el producto seleccionado.');
        return;
    }

    formProducto.reset();

    document.getElementById('productoID').value = producto.ProductoID;
    document.getElementById('nombre').value = producto.Nombre;
    document.getElementById('descripcion').value = producto.Descripcion;
    document.getElementById('precio').value = producto.Precio;
    document.getElementById('estado').value = producto.Estado;

    document.getElementById('tituloModal').textContent = 'Editar producto';
    document.getElementById('btnGuardarProducto').textContent = 'Guardar cambios';

    modalProducto.classList.remove('hidden');

    await cargarCategorias(producto.CategoriaID);

    document.getElementById('categoria').value = producto.CategoriaID;
}

// Registrar o actualizar un producto
formProducto.addEventListener('submit', async evento => {
    evento.preventDefault();

    const btnGuardar = document.getElementById('btnGuardarProducto');
    const productoID = document.getElementById('productoID').value;

    const datos = {
        Nombre: document.getElementById('nombre').value.trim(),
        Descripcion: document.getElementById('descripcion').value.trim(),
        CategoriaID: Number(document.getElementById('categoria').value),
        Precio: Number(document.getElementById('precio').value),
        Estado: document.getElementById('estado').value
    };

    if (
        !datos.Nombre ||
        !datos.Descripcion ||
        !datos.CategoriaID ||
        !Number.isFinite(datos.Precio) ||
        datos.Precio <= 0
    ) {
        alert('Completa correctamente todos los campos.');
        return;
    }

    btnGuardar.disabled = true;
    btnGuardar.textContent = 'Guardando...';

    try {
        const respuesta = await fetch(
            productoID
                ? `${API_URL}/productos/${productoID}`
                : `${API_URL}/productos`,
            {
                method: productoID ? 'PATCH' : 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(datos)
            }
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(
                resultado.error ||
                resultado.mensaje ||
                'No se pudo guardar el producto.'
            );
        }

        alert(
            productoID
                ? 'Producto actualizado correctamente.'
                : 'Producto registrado correctamente.'
        );

        cerrarModalProducto();
        formProducto.reset();

        await cargarProductos();

    } catch (error) {
        console.error('Error al guardar producto:', error);
        alert(error.message);

    } finally {
        btnGuardar.disabled = false;

        btnGuardar.textContent = productoID
            ? 'Guardar cambios'
            : 'Guardar producto';
    }
});

// Eliminar un producto
async function eliminarProducto(id) {
    const confirmar = confirm(
        '¿Estás seguro de que deseas eliminar este producto?'
    );

    if (!confirmar) {
        return;
    }

    try {
        const respuesta = await fetch(`${API_URL}/productos/${id}`, {
            method: 'DELETE'
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(
                resultado.error ||
                resultado.mensaje ||
                'No se pudo eliminar el producto.'
            );
        }

        alert('Producto eliminado correctamente.');

        await cargarProductos();

    } catch (error) {
        console.error('Error al eliminar:', error);
        alert(error.message);
    }
}

// Cerrar formulario
function cerrarModalProducto() {
    modalProducto.classList.add('hidden');
}

btnCerrarModal.addEventListener('click', cerrarModalProducto);
btnCancelar.addEventListener('click', cerrarModalProducto);

// Cerrar al hacer clic fuera de la ventana
modalProducto.addEventListener('click', evento => {
    if (evento.target === modalProducto) {
        cerrarModalProducto();
    }
});

// Cargar los productos al abrir la página
document.addEventListener('DOMContentLoaded', cargarProductos);
