// =========================================
// Laboratorio: filtrado con AJAX en un modelo EAV
// =========================================

const cboCategoria = document.getElementById('cboCategoria');
const txtBuscar = document.getElementById('txtBuscar');
const contenedorFiltros = document.getElementById('contenedorFiltros');
const tbody = document.getElementById('tbodyProductos');
const mensaje = document.getElementById('mensaje');

let timerBusqueda = null;        // para el debounce
let controladorBusqueda = null;  // para cancelar busquedas viejas

// -----------------------------------------
// PASO 5: al cambiar la categoria se cargan sus filtros
// -----------------------------------------
cboCategoria.addEventListener('change', async () => {
    await cargarFiltros();
    buscarProductos();
});

async function cargarFiltros() {
    const categoriaId = cboCategoria.value;
    contenedorFiltros.innerHTML = '';

    // si no hay categoria no hay filtros que mostrar
    if (categoriaId === '') {
        const nota = document.createElement('span');
        nota.className = 'nota';
        nota.textContent = 'Seleccione una categoría para ver sus filtros.';
        contenedorFiltros.appendChild(nota);
        return;
    }

    try {
        const url = BASE_URL + 'Productos/apiGetFiltros?categoria_id=' + encodeURIComponent(categoriaId);
        const response = await fetch(url);

        if (!response.ok) {
            throw new Error('Error HTTP: ' + response.status);
        }

        const respuesta = await response.json();
        console.log('Filtros recibidos:', respuesta);
        generarFiltros(respuesta.data);
    } catch (error) {
        console.error(error);
        mensaje.textContent = 'No se pudieron cargar los filtros.';
    }
}

// crea un <select> por cada atributo que llego en el JSON
function generarFiltros(atributos) {
    contenedorFiltros.innerHTML = '';

    if (!atributos || atributos.length === 0) {
        const nota = document.createElement('span');
        nota.className = 'nota';
        nota.textContent = 'Esta categoría no tiene atributos registrados.';
        contenedorFiltros.appendChild(nota);
        return;
    }

    atributos.forEach(atributo => {
        const div = document.createElement('div');
        div.className = 'campo';

        const label = document.createElement('label');
        label.textContent = atributo.nombre + ':';

        const select = document.createElement('select');
        select.className = 'filtro';
        select.dataset.atributo = atributo.id;   // guardamos el id del atributo

        const opcionTodos = document.createElement('option');
        opcionTodos.value = '';
        opcionTodos.textContent = 'Todos';
        select.appendChild(opcionTodos);

        atributo.valores.forEach(valor => {
            const opcion = document.createElement('option');
            opcion.value = valor;
            opcion.textContent = valor;
            select.appendChild(opcion);
        });

        // al elegir un valor se vuelve a filtrar la tabla
        select.addEventListener('change', buscarProductos);

        div.appendChild(label);
        div.appendChild(select);
        contenedorFiltros.appendChild(div);
    });
}

// -----------------------------------------
// PASO 5: busqueda en tiempo real con debounce de 400ms
// -----------------------------------------
txtBuscar.addEventListener('input', () => {
    clearTimeout(timerBusqueda);

    timerBusqueda = setTimeout(() => {
        buscarProductos();
    }, 400);
});

async function buscarProductos() {
    // si habia una peticion pendiente la cancelamos
    if (controladorBusqueda) {
        controladorBusqueda.abort();
    }
    controladorBusqueda = new AbortController();

    // armamos los parametros: texto, categoria y filtros elegidos
    const parametros = new URLSearchParams();
    parametros.append('q', txtBuscar.value.trim());
    parametros.append('categoria_id', cboCategoria.value);

    document.querySelectorAll('.filtro').forEach(select => {
        if (select.value !== '') {
            parametros.append('filtros[' + select.dataset.atributo + ']', select.value);
        }
    });

    mensaje.textContent = 'Cargando productos...';

    try {
        const url = BASE_URL + 'Productos/apiBuscar?' + parametros.toString();
        const response = await fetch(url, { signal: controladorBusqueda.signal });

        if (!response.ok) {
            throw new Error('Error HTTP: ' + response.status);
        }

        const respuesta = await response.json();
        renderizarTabla(respuesta.data);

        if (respuesta.total === 0) {
            mensaje.textContent = 'No se encontraron productos.';
        } else {
            mensaje.textContent = respuesta.total + ' producto(s) encontrado(s).';
        }
    } catch (error) {
        if (error.name === 'AbortError') {
            return; // se cancelo porque llego una busqueda mas nueva
        }
        console.error(error);
        mensaje.textContent = 'Error al cargar los productos. Intente nuevamente.';
    }
}

// recarga parcial: solo se cambia el tbody
// se usa textContent (y no innerHTML) para evitar XSS
function renderizarTabla(productos) {
    tbody.innerHTML = '';

    productos.forEach(producto => {
        const tr = document.createElement('tr');

        const tdId = document.createElement('td');
        tdId.textContent = producto.id;

        const tdNombre = document.createElement('td');
        tdNombre.textContent = producto.nombre;

        const tdCategoria = document.createElement('td');
        tdCategoria.textContent = producto.categoria;

        const tdCaracteristicas = document.createElement('td');
        tdCaracteristicas.textContent = producto.caracteristicas || '-';

        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdCategoria);
        tr.appendChild(tdCaracteristicas);
        tbody.appendChild(tr);
    });
}

// al abrir la pagina se listan todos los productos
buscarProductos();
