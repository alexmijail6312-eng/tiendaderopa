/* ── Módulo 2: Carrito · JS ── */

const BASE = '/tienda-emi';

function renderItem(item) {
  const imgSrc = item.imagen
    ? `${BASE}/shared/img/${item.imagen}`
    : `https://placehold.co/120x120/002D62/FFFFFF?text=${encodeURIComponent(item.nombre)}`;

  return `
  <div class="carrito-item" data-key="${item._key}">
    <img src="${imgSrc}" onerror="this.src='https://placehold.co/60x60/002D62/FFC72C?text=EMI'" alt="${item.nombre}">
    <div class="item-info">
      <div class="item-nombre">${item.nombre}</div>
      <div class="item-detalle">
        ${item.talla ? `Talla: <strong>${item.talla}</strong>` : ''}
        ${item.texto_personalizado ? `· Apellido: <strong>${item.texto_personalizado}</strong>` : ''}
      </div>
      <div class="item-detalle mt-1">Bs. ${parseFloat(item.precio).toFixed(2)} c/u</div>
    </div>
    <div class="qty-control">
      <button type="button" onclick="cambiarCantidad('${item._key}', -1)">−</button>
      <input type="number" value="${item.cantidad}" min="1" max="99"
             onchange="setCantidad('${item._key}', this.value)">
      <button type="button" onclick="cambiarCantidad('${item._key}', 1)">+</button>
    </div>
    <div class="text-end ms-2">
      <div class="item-precio">Bs. ${(item.precio * item.cantidad).toFixed(2)}</div>
      <button class="btn btn-sm mt-1 text-danger p-0" style="font-size:0.7rem;"
              onclick="eliminar('${item._key}')">
        <i class="bi bi-trash"></i>
      </button>
    </div>
  </div>`;
}

function renderCarrito() {
  const { uniformes, complementos } = getCarritoAgrupado();

  const listaU = document.getElementById('lista-uniformes');
  const listaC = document.getElementById('lista-complementos');
  const vacio  = document.getElementById('carrito-vacio');
  const total  = getCarrito().length;

  /* Mostrar/ocultar sección vacía */
  vacio.classList.toggle('d-none', total > 0);

  /* Uniformes */
  document.getElementById('count-uniformes').textContent = uniformes.reduce((s, i) => s + i.cantidad, 0);
  listaU.innerHTML = uniformes.length ? uniformes.map(renderItem).join('') : '<p class="text-muted" style="font-size:0.75rem; padding:0.5rem 0;">Sin uniformes en el carrito.</p>';

  /* Complementos */
  const cCount = complementos.reduce((s, i) => s + i.cantidad, 0);
  document.getElementById('count-complementos').textContent = cCount;
  listaC.innerHTML = complementos.length ? complementos.map(renderItem).join('') : '<p class="text-muted" style="font-size:0.75rem; padding:0.5rem 0;">Sin complementos.</p>';

  /* Resumen lateral */
  const stU = uniformes.reduce((s, i) => s + i.precio * i.cantidad, 0);
  const stC = complementos.reduce((s, i) => s + i.precio * i.cantidad, 0);
  document.getElementById('subtotal-uniformes').textContent    = `Bs. ${stU.toFixed(2)}`;
  document.getElementById('subtotal-complementos').textContent = `Bs. ${stC.toFixed(2)}`;
  document.getElementById('total-pedido').textContent          = `Bs. ${(stU + stC).toFixed(2)}`;

  const resumen = document.getElementById('resumen-items');
  resumen.innerHTML = getCarrito().map(i => `
    <div class="subtotal-row">
      <span style="font-size:0.72rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:180px;">
        ${i.nombre} ${i.talla ? `(${i.talla})` : ''} ×${i.cantidad}
      </span>
      <span style="white-space:nowrap;">Bs. ${(i.precio * i.cantidad).toFixed(2)}</span>
    </div>
  `).join('');
}

function cambiarCantidad(key, delta) {
  const item = getCarrito().find(i => i._key === key);
  if (!item) return;
  updateCantidad(key, item.cantidad + delta);
  renderCarrito();
}

function setCantidad(key, val) {
  const q = parseInt(val);
  if (isNaN(q) || q < 1) return;
  updateCantidad(key, q);
  renderCarrito();
}

function eliminar(key) {
  removeFromCarrito(key);
  renderCarrito();
}

/* Selección de método de pago */
document.querySelectorAll('.metodo-pago-card').forEach(card => {
  card.addEventListener('click', () => {
    document.querySelectorAll('.metodo-pago-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    card.querySelector('input[type="radio"]').checked = true;
  });
});

/* Confirmar pedido */
document.getElementById('btn-confirmar')?.addEventListener('click', async () => {
  const carrito = getCarrito();
  if (carrito.length === 0) {
    mostrarToast('Tu carrito está vacío', 'error');
    return;
  }

  const metodoPago = document.querySelector('input[name="metodo_pago"]:checked')?.value || 'Caja';
  const nombreCliente = document.getElementById('nombre-cliente')?.value.trim() || '';
  const errorDiv = document.getElementById('error-pago');

  const btn = document.getElementById('btn-confirmar');
  btn.disabled = true;
  btn.innerHTML = '<span class="emi-spinner d-inline-block" style="width:18px;height:18px;border-width:2px;margin:0 8px 0 0;"></span>Procesando...';

  try {
    const res = await fetch('/tienda-emi/modulo-02-carrito/procesar_pedido.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ carrito, metodo_pago: metodoPago, nombre_cliente: nombreCliente })
    });
    const data = await res.json();

    if (data.exito) {
      clearCarrito();
      window.location.href = `/tienda-emi/modulo-02-carrito/confirmacion.php?id=${data.pedido_id}`;
    } else {
      errorDiv.textContent = data.mensaje || 'Error al procesar el pedido. Intenta nuevamente.';
      errorDiv.classList.remove('d-none');
      btn.disabled = false;
      btn.innerHTML = 'CONFIRMAR PEDIDO <i class="bi bi-arrow-right ms-1"></i>';
    }
  } catch {
    errorDiv.textContent = 'Error de conexión. Verifica tu conexión e intenta nuevamente.';
    errorDiv.classList.remove('d-none');
    btn.disabled = false;
    btn.innerHTML = 'CONFIRMAR PEDIDO <i class="bi bi-arrow-right ms-1"></i>';
  }
});

document.addEventListener('DOMContentLoaded', renderCarrito);
