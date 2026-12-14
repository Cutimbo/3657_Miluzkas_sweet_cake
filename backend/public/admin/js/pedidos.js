const API_URL = 'http://localhost:8001/api';

const tablaPedidos = document.getElementById('tablaPedidos');
const buscarPedido = document.getElementById('buscarPedido');

const modalDetalles = document.getElementById('modalDetalles');
const tablaDetalles = document.getElementById('tablaDetalles');

const modalRegistrar = document.getElementById('modalRegistrar');
const formPedido = document.getElementById('formPedido');

const selectProducto = document.getElementById('selectProducto');
const cantidadPedido = document.getElementById('cantidadPedido');
const fechaEntrega = document.getElementById('fechaEntrega');
const observacionesPedido = document.getElementById('observacionesPedido');
const totalPedidoRegistro = document.getElementById('totalPedidoRegistro');
const mensajeRegistro = document.getElementById('mensajeRegistro');
const btnGuardarPedido = document.getElementById('btnGuardarPedido');

let pedidos = [];
let detallesPedidos = [];
let productos = [];

// Escapar caracteres HTML
function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[caracter]);
}

// Formatear fecha
function formatearFecha(fecha) {
    if (!fecha) return 'No registrada';

    const partes = String(fecha).split('T')[0].split('-');

    if (partes.length !== 3) return escaparHTML(fecha);

    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}

// Obtener estilo según el estado
function obtenerEstiloEstado(estado) {
    const estilos = {
        'Pendiente': 'bg-yellow-100 text-yellow-700',
        'En proceso': 'bg-blue-100 text-blue-700',
        'Entregado': 'bg-green-100 text-green-700',
        'Cancelado': 'bg-red-100 text-red-700'
    };

    return estilos[estado] || 'bg-gray-100 text-gray-600';
}

// Consultar pedidos
async function cargarPedidos() {
    try {
        const respuesta = await fetch(`${API_URL}/pedidos`);

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar los pedidos.');
        }

        pedidos = await respuesta.json();

        if (!Array.isArray(pedidos)) {
            throw new Error('La respuesta de pedidos no es válida.');
        }

        filtrarPedidos();

    } catch (error) {
        console.error('Error al cargar pedidos:', error);

        tablaPedidos.innerHTML = `
            <tr>
                <td colspan="7" class="px-5 py-10 text-center text-red-500">
                    No se pudieron cargar los pedidos.
                    Verifica que la API esté funcionando.
                </td>
            </tr>
        `;
    }
}

// Mostrar pedidos
function mostrarPedidos(lista) {
    if (lista.length === 0) {
        tablaPedidos.innerHTML = `
            <tr>
                <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                    No se encontraron pedidos.
                </td>
            </tr>
        `;
        return;
    }

    tablaPedidos.innerHTML = lista.map(pedido => `
        <tr class="hover:bg-[#fffaf8] transition">

            <td class="px-5 py-4 font-medium text-gray-700">
                #${escaparHTML(pedido.PedidoID)}
            </td>

            <td class="px-5 py-4">
                ${escaparHTML(pedido.NombreCliente)}
                ${escaparHTML(pedido.ApellidoCliente)}
            </td>

            <td class="px-5 py-4">
                ${formatearFecha(pedido.FechaPedido)}
            </td>

            <td class="px-5 py-4">
                ${formatearFecha(pedido.FechaEntrega)}
            </td>

            <td class="px-5 py-4 font-medium">
                S/ ${Number(pedido.Total).toFixed(2)}
            </td>

            <td class="px-5 py-4">
                <select
                    class="selectEstado px-3 py-2 rounded-lg text-xs font-medium border-0 outline-none ${obtenerEstiloEstado(pedido.Estado)}"
                    data-id="${Number(pedido.PedidoID)}"
                    data-estado-original="${escaparHTML(pedido.Estado)}">

                    ${['Pendiente', 'En proceso', 'Entregado', 'Cancelado'].map(estado => `
                        <option value="${estado}" ${pedido.Estado === estado ? 'selected' : ''}>
                            ${estado}
                        </option>
                    `).join('')}

                </select>
            </td>

            <td class="px-5 py-4">
                <button
                    onclick="verDetalles(${Number(pedido.PedidoID)})"
                    class="text-[#bd7884] hover:text-[#8f4c58] font-medium">
                    Ver
                </button>
            </td>

        </tr>
    `).join('');
}

// Filtrar pedidos
function filtrarPedidos() {
    const texto = buscarPedido.value.toLowerCase().trim();

    const filtrados = pedidos.filter(pedido => {
        const cliente = `${pedido.NombreCliente ?? ''} ${pedido.ApellidoCliente ?? ''}`.toLowerCase();
        const estado = String(pedido.Estado ?? '').toLowerCase();
        const numero = String(pedido.PedidoID ?? '');

        return cliente.includes(texto) ||
            estado.includes(texto) ||
            numero.includes(texto);
    });

    mostrarPedidos(filtrados);
}

// Buscar pedidos
buscarPedido.addEventListener('input', filtrarPedidos);

// Actualizar estado del pedido
tablaPedidos.addEventListener('change', async evento => {
    if (!evento.target.classList.contains('selectEstado')) {
        return;
    }

    const select = evento.target;
    const id = select.dataset.id;
    const estadoAnterior = select.dataset.estadoOriginal;
    const nuevoEstado = select.value;

    if (nuevoEstado === estadoAnterior) return;

    select.disabled = true;

    try {
        const respuesta = await fetch(`${API_URL}/pedidos/${id}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                Estado: nuevoEstado
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(resultado.error || 'No se pudo actualizar el estado.');
        }

        const pedido = pedidos.find(p =>
            Number(p.PedidoID) === Number(id)
        );

        if (pedido) {
            pedido.Estado = nuevoEstado;
        }

        select.dataset.estadoOriginal = nuevoEstado;

        alert('Estado del pedido actualizado correctamente.');

        filtrarPedidos();

    } catch (error) {
        console.error('Error al actualizar el estado:', error);
        alert(error.message);
        select.value = estadoAnterior;

    } finally {
        select.disabled = false;
    }
});

// Consultar productos
async function cargarProductos() {
    try {
        const respuesta = await fetch(`${API_URL}/productos`);

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar los productos.');
        }

        productos = await respuesta.json();

        if (!Array.isArray(productos)) {
            throw new Error('La respuesta de productos no es válida.');
        }

        selectProducto.innerHTML = `
            <option value="">Seleccionar producto</option>
        `;

        productos.forEach(producto => {
            selectProducto.innerHTML += `
                <option
                    value="${Number(producto.ProductoID)}"
                    data-precio="${Number(producto.Precio)}">
                    ${escaparHTML(producto.Nombre)} - S/ ${Number(producto.Precio).toFixed(2)}
                </option>
            `;
        });

        calcularTotalRegistro();

    } catch (error) {
        console.error('Error al cargar productos:', error);

        selectProducto.innerHTML = `
            <option value="">Error al cargar productos</option>
        `;
    }
}

// Calcular total del pedido

// Calcular total del pedido
function calcularTotalRegistro() {
    const opcion = selectProducto.selectedOptions[0];
    const precio = Number(opcion?.dataset?.precio);
    const cantidad = Number(cantidadPedido.value);
    let total = 0;
    if (
        opcion &&
        opcion.value !== '' &&
        Number.isFinite(precio) &&
        Number.isFinite(cantidad) &&
        precio > 0 &&
        cantidad > 0
    ) {
        total = precio * cantidad;
    }
    totalPedidoRegistro.textContent = `S/ ${total.toFixed(2)}`;
}

selectProducto.addEventListener('change', calcularTotalRegistro);
cantidadPedido.addEventListener('input', calcularTotalRegistro);

// Mostrar mensaje del formulario
function mostrarMensajeRegistro(mensaje, tipo) {
    mensajeRegistro.textContent = mensaje;

    mensajeRegistro.classList.remove(
        'hidden',
        'bg-red-50',
        'text-red-600',
        'bg-green-50',
        'text-green-700'
    );

    if (tipo === 'error') {
        mensajeRegistro.classList.add('bg-red-50', 'text-red-600');
    } else {
        mensajeRegistro.classList.add('bg-green-50', 'text-green-700');
    }
}

// Abrir ventana de registro
function abrirRegistro() {
    formPedido.reset();

    mensajeRegistro.classList.add('hidden');
    totalPedidoRegistro.textContent = 'S/ 0.00';

    const hoy = new Date();

    const fechaActual = [
        hoy.getFullYear(),
        String(hoy.getMonth() + 1).padStart(2, '0'),
        String(hoy.getDate()).padStart(2, '0')
    ].join('-');

    fechaEntrega.min = fechaActual;

    modalRegistrar.classList.remove('hidden');

    cargarProductos();
}

// Cerrar ventana de registro
function cerrarRegistro() {
    modalRegistrar.classList.add('hidden');
    formPedido.reset();

    mensajeRegistro.classList.add('hidden');
    totalPedidoRegistro.textContent = 'S/ 0.00';
}

document.getElementById('btnAbrirRegistro')
    .addEventListener('click', abrirRegistro);

document.getElementById('btnCerrarRegistro')
    .addEventListener('click', cerrarRegistro);

document.getElementById('btnCancelarRegistro')
    .addEventListener('click', cerrarRegistro);

modalRegistrar.addEventListener('click', evento => {
    if (evento.target === modalRegistrar) {
        cerrarRegistro();
    }
});

// Registrar cliente y pedido
formPedido.addEventListener('submit', async evento => {
    evento.preventDefault();

    const nombre = document.getElementById('nombreCliente').value.trim();
    const apellido = document.getElementById('apellidoCliente').value.trim();
    const telefono = document.getElementById('telefonoCliente').value.trim();
    const correo = document.getElementById('correoCliente').value.trim();
    const direccion = document.getElementById('direccionCliente').value.trim();

    const ProductoID = Number(selectProducto.value);
    const Cantidad = Number(cantidadPedido.value);
    const FechaEntrega = fechaEntrega.value;
    const Observaciones = observacionesPedido.value.trim();

    if (!nombre || !apellido || !telefono || !correo ||
        !ProductoID || !FechaEntrega || Cantidad <= 0) {
        mostrarMensajeRegistro(
            'Completa correctamente todos los campos obligatorios.',
            'error'
        );
        return;
    }

    const opcionProducto = selectProducto.selectedOptions[0];
    const precio = Number(opcionProducto.dataset.precio);

    if (!Number.isFinite(precio) || precio <= 0) {
        mostrarMensajeRegistro(
            'El producto seleccionado no tiene un precio válido.',
            'error'
        );
        return;
    }

    const datosCliente = {
        Nombre: nombre,
        Apellido: apellido,
        Telefono: telefono,
        Correo: correo,
        Direccion: direccion || null
    };

    btnGuardarPedido.disabled = true;
    btnGuardarPedido.textContent = 'Registrando...';

    try {
        // Registrar nuevo cliente
        const respuestaCliente = await fetch(`${API_URL}/clientes`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datosCliente)
        });

        const resultadoCliente = await respuestaCliente.json();

        if (!respuestaCliente.ok) {
            throw new Error(
                resultadoCliente.error || 'No se pudo registrar el cliente.'
            );
        }

        const ClienteID = Number(resultadoCliente.ClienteID);

        if (!ClienteID) {
            throw new Error(
                'El cliente se registró, pero la API no devolvió su identificador.'
            );
        }

        // Registrar pedido con el nuevo cliente
        const datosPedido = {
            ClienteID,
            ProductoID,
            Cantidad,
            FechaEntrega,
            Observaciones: Observaciones || null
        };

        const respuestaPedido = await fetch(`${API_URL}/pedidos`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datosPedido)
        });

        const resultadoPedido = await respuestaPedido.json();

        if (!respuestaPedido.ok) {
            throw new Error(
                `El cliente se registró, pero el pedido no pudo registrarse: ${resultadoPedido.error || 'Error desconocido.'}`
            );
        }

        mostrarMensajeRegistro(
            `Cliente y pedido #${resultadoPedido.PedidoID} registrados correctamente.`,
            'exito'
        );

        await cargarPedidos();

        setTimeout(() => {
            cerrarRegistro();
        }, 1500);

    } catch (error) {
        console.error('Error al registrar cliente y pedido:', error);
        mostrarMensajeRegistro(error.message, 'error');

    } finally {
        btnGuardarPedido.disabled = false;
        btnGuardarPedido.textContent = 'Guardar pedido';
    }
});

// Consultar y mostrar detalles del pedido
async function verDetalles(id) {
    tablaDetalles.innerHTML = `
        <tr>
            <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                Cargando detalles...
            </td>
        </tr>
    `;

    document.getElementById('numeroPedidoDetalle').textContent =
        `Pedido #${id}`;

    document.getElementById('detalleNombreCliente').textContent = '-';
    document.getElementById('detalleTelefonoCliente').textContent = '-';
    document.getElementById('detalleCorreoCliente').textContent = '-';
    document.getElementById('detalleDireccionCliente').textContent = '-';

    modalDetalles.classList.remove('hidden');

    try {
        // Consultar información del pedido y cliente
        const respuestaPedido = await fetch(`${API_URL}/pedidos/${id}`);

        if (!respuestaPedido.ok) {
            throw new Error('No se pudo consultar la información del cliente.');
        }

        const pedidoCompleto = await respuestaPedido.json();

        document.getElementById('detalleNombreCliente').textContent =
            `${pedidoCompleto.NombreCliente ?? ''} ${pedidoCompleto.ApellidoCliente ?? ''}`.trim() || 'No registrado';

        document.getElementById('detalleTelefonoCliente').textContent =
            pedidoCompleto.TelefonoCliente || 'No registrado';

        document.getElementById('detalleCorreoCliente').textContent =
            pedidoCompleto.CorreoCliente || 'No registrado';

        document.getElementById('detalleDireccionCliente').textContent =
            pedidoCompleto.DireccionCliente || 'No registrada';

        // Consultar productos del pedido
        const respuesta = await fetch(`${API_URL}/detalles-pedido`);

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar los detalles.');
        }

        detallesPedidos = await respuesta.json();

        if (!Array.isArray(detallesPedidos)) {
            throw new Error('La respuesta de detalles no es válida.');
        }

        const detalles = detallesPedidos.filter(detalle =>
            Number(detalle.PedidoID) === Number(id)
        );

        if (detalles.length === 0) {
            tablaDetalles.innerHTML = `
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                        Este pedido no tiene productos registrados.
                    </td>
                </tr>
            `;

            document.getElementById('totalPedidoDetalle').textContent = 'S/ 0.00';
            return;
        }

        tablaDetalles.innerHTML = detalles.map(detalle => `
            <tr>
                <td class="px-4 py-4 font-medium text-gray-700">
                    ${escaparHTML(detalle.NombreProducto)}
                </td>

                <td class="px-4 py-4">
                    ${escaparHTML(detalle.Cantidad)}
                </td>

                <td class="px-4 py-4">
                    S/ ${Number(detalle.PrecioUnitario).toFixed(2)}
                </td>

                <td class="px-4 py-4 font-medium">
                    S/ ${Number(detalle.Subtotal).toFixed(2)}
                </td>
            </tr>
        `).join('');

        const total = Number(pedidoCompleto.Total);

        document.getElementById('totalPedidoDetalle').textContent =
            `S/ ${total.toFixed(2)}`;

    } catch (error) {
        console.error('Error al consultar detalles:', error);

        tablaDetalles.innerHTML = `
            <tr>
                <td colspan="4" class="px-4 py-8 text-center text-red-500">
                    No se pudieron cargar los detalles del pedido.
                </td>
            </tr>
        `;
    }
}

// Cerrar ventana de detalles
function cerrarDetalles() {
    modalDetalles.classList.add('hidden');
}

document.getElementById('btnCerrarDetalles')
    .addEventListener('click', cerrarDetalles);

document.getElementById('btnCerrarDetallesInferior')
    .addEventListener('click', cerrarDetalles);

modalDetalles.addEventListener('click', evento => {
    if (evento.target === modalDetalles) {
        cerrarDetalles();
    }
});

// Cargar pedidos al abrir la página
document.addEventListener('DOMContentLoaded', cargarPedidos);
