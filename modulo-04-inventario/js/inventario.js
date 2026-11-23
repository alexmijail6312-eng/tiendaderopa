/* ── Módulo 4: Inventario CRUD ── */

const API = '/tienda-emi/modulo-04-inventario/api';
let modalBS, modalEliminarBS, productoAEliminar = null;

const CATEGORIAS = {
  1: { nombre: 'Uniforme',   clase: 'badge-cat-uniforme' },
  2: { nombre: 'Insignia',   clase: 'badge-cat-insignia'  },
  3: { nombre: 'Accesorio',  clase: 'badge-cat-accesorio' },
  4: { nombre: 'Insumo',     clase: 'badge-cat-insumo'    },
};

function estadoBadge(p) {
  if (p.stock_actual == 0)                       return '<span class="badge badge-stock-agotado">Agotado</span>';
  if (p.stock_actual <= p.stock_minimo)           return '<span class="badge badge-stock-poco">Poco Stock</span>';
  return '<span class="badge badge-stock-alto">Alto</span>';
}

function catBadge(catId) {
  const c = CATEGORIAS[catId] || { nombre: 'Otro', clase: '' };
  return `<span class="badge ${c.clase}">${c.nombre}</span>`;
}

/* ── Cargar tabla ── */
async function cargarProductos() {
  const busqueda  = document.getElementById('busqueda').value.trim();
  const categoria = document.getElementById('filtro-categoria').value;
  const stock     = document.getElementById('filtro-stock').value;

  const params = new URLSearchParams({ busqueda, categoria, stock });
  const res    = await fetch(`${API}/listar_productos.php?${params}`);
  const data   = await res.json();

  document.getElementById('total-info').textContent = `${data.total} producto(s) encontrado(s)`;

  const tbody = document.getElementById('tabla-body');
  if (!data.productos.length) {
    tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted" style="font-size:0.8rem;">No se encontraron productos.</td></tr>';
    return;
  }

  tbody.innerHTML = data.productos.map(p => {
    const rowClass = p.stock_actual == 0 ? 'fila-agotado' : (p.stock_actual <= p.stock_minimo ? 'fila-poco' : '');
    return `
    <tr class="${rowClass}">
      <td data-label="Producto">
        <strong style="font-size:0.82rem;">${p.nombre}</strong>
      </td>
      <td data-label="Categoría">${catBadge(p.categoria_id)}</td>
      <td data-label="Subcategoría" style="font-size:0.75rem; color:#6c757d;">${p.subcategoria || '—'}</td>
      <td data-label="Talla" style="font-size:0.75rem;">${p.talla || '—'}</td>
      <td data-label="Stock">
        <input type="number" class="stock-inline" value="${p.stock_actual}" min="0"
               onchange="actualizarStock(${p.id}, this.value)"
               title="Editar stock inline">
      </td>
      <td data-label="Mínimo" style="font-size:0.75rem;">${p.stock_minimo}</td>
      <td data-label="Precio" style="font-weight:700; color:#002D62; font-size:0.82rem;">
        Bs. ${parseFloat(p.precio).toFixed(2)}
      </td>
      <td data-label="Estado">${estadoBadge(p)}</td>
      <td data-label="Acciones">
        <div class="d-flex gap-1">
          <button class="btn btn-sm btn-emi-azul" onclick='abrirEditar(${JSON.stringify(p)})' title="Editar">
            <i class="bi bi-pencil"></i>
          </button>
          <button class="btn btn-sm btn-danger" style="border-radius:0;" onclick='confirmarEliminar(${p.id}, "${p.nombre.replace(/"/g,'&quot;')}")' title="Eliminar">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

/* ── Stock inline ── */
async function actualizarStock(id, nuevoStock) {
  const res  = await fetch(`${API}/actualizar_producto.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id, stock_actual: nuevoStock, solo_stock: true })
  });
  const data = await res.json();
  if (data.exito) {
    mostrarToast('Stock actualizado', 'success');
    setTimeout(cargarProductos, 800);
  } else {
    mostrarToast(data.mensaje || 'Error al actualizar', 'error');
  }
}

/* ── Modal nuevo / editar ── */
function abrirNuevo() {
  document.getElementById('modal-titulo').textContent = 'NUEVO PRODUCTO';
  document.getElementById('form-id').value            = '';
  document.getElementById('form-nombre').value        = '';
  document.getElementById('form-categoria').value     = '1';
  document.getElementById('form-subcategoria').value  = '';
  document.getElementById('form-talla').value         = '';
  document.getElementById('form-precio').value        = '';
  document.getElementById('form-stock').value         = '0';
  document.getElementById('form-stock-min').value     = '5';
  document.getElementById('form-imagen').value        = '';
  document.getElementById('form-descripcion').value   = '';
  document.getElementById('form-requiere-texto').checked = false;
  document.getElementById('modal-error').style.display = 'none';
  actualizarBadgePreview();
  modalBS.show();
}

function abrirEditar(p) {
  document.getElementById('modal-titulo').textContent       = 'EDITAR PRODUCTO';
  document.getElementById('form-id').value                  = p.id;
  document.getElementById('form-nombre').value              = p.nombre;
  document.getElementById('form-categoria').value           = p.categoria_id;
  document.getElementById('form-subcategoria').value        = p.subcategoria || '';
  document.getElementById('form-talla').value               = p.talla || '';
  document.getElementById('form-precio').value              = p.precio;
  document.getElementById('form-stock').value               = p.stock_actual;
  document.getElementById('form-stock-min').value           = p.stock_minimo;
  document.getElementById('form-imagen').value              = p.imagen || '';
  document.getElementById('form-descripcion').value         = p.descripcion || '';
  document.getElementById('form-requiere-texto').checked    = !!parseInt(p.requiere_texto);
  document.getElementById('modal-error').style.display = 'none';
  actualizarBadgePreview();
  modalBS.show();
}

function actualizarBadgePreview() {
  const catId = parseInt(document.getElementById('form-categoria').value);
  const c = CATEGORIAS[catId] || { nombre: 'Otro', clase: '' };
  const el = document.getElementById('modal-badge-preview');
  el.textContent  = c.nombre;
  el.className    = `badge ${c.clase}`;
}

async function guardarProducto() {
  const id     = document.getElementById('form-id').value;
  const nombre = document.getElementById('form-nombre').value.trim();
  const precio = parseFloat(document.getElementById('form-precio').value);
  const catId  = document.getElementById('form-categoria').value;
  const errorEl= document.getElementById('modal-error');

  if (!nombre || !catId || isNaN(precio) || precio <= 0) {
    errorEl.textContent = 'Nombre, categoría y precio son obligatorios.';
    errorEl.style.display = 'block';
    return;
  }

  const body = {
    id,
    nombre,
    categoria_id:   catId,
    subcategoria:   document.getElementById('form-subcategoria').value.trim(),
    talla:          document.getElementById('form-talla').value.trim(),
    precio,
    stock_actual:   parseInt(document.getElementById('form-stock').value) || 0,
    stock_minimo:   parseInt(document.getElementById('form-stock-min').value) || 5,
    imagen:         document.getElementById('form-imagen').value.trim(),
    descripcion:    document.getElementById('form-descripcion').value.trim(),
    requiere_texto: document.getElementById('form-requiere-texto').checked ? 1 : 0,
  };

  const endpoint = id ? `${API}/actualizar_producto.php` : `${API}/crear_producto.php`;
  const res  = await fetch(endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body)
  });
  const data = await res.json();

  if (data.exito) {
    modalBS.hide();
    mostrarToast(data.mensaje, 'success');
    cargarProductos();
  } else {
    errorEl.textContent = data.mensaje || 'Error al guardar';
    errorEl.style.display = 'block';
  }
}

/* ── Eliminar ── */
function confirmarEliminar(id, nombre) {
  productoAEliminar = id;
  document.getElementById('del-nombre').textContent = nombre;
  modalEliminarBS.show();
}

async function eliminarProducto() {
  if (!productoAEliminar) return;
  const res  = await fetch(`${API}/eliminar_producto.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id: productoAEliminar })
  });
  const data = await res.json();
  modalEliminarBS.hide();
  mostrarToast(data.mensaje, data.exito ? 'success' : 'error');
  if (data.exito) cargarProductos();
}

function limpiarFiltros() {
  document.getElementById('busqueda').value = '';
  document.getElementById('filtro-categoria').value = '0';
  document.getElementById('filtro-stock').value = '';
  cargarProductos();
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', () => {
  modalBS        = new bootstrap.Modal(document.getElementById('modalProducto'));
  modalEliminarBS= new bootstrap.Modal(document.getElementById('modalEliminar'));

  document.getElementById('btn-nuevo')?.addEventListener('click', abrirNuevo);
  document.getElementById('btn-guardar')?.addEventListener('click', guardarProducto);
  document.getElementById('btn-confirmar-eliminar')?.addEventListener('click', eliminarProducto);

  document.getElementById('busqueda')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') cargarProductos();
  });

  cargarProductos();
});
