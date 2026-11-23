/* ============================================================
   CARRITO-STORAGE.JS — Gestión del carrito con localStorage
   Compartido por todos los módulos
   ============================================================ */

const CARRITO_KEY = 'emi_carrito';

/* ── Leer carrito ── */
function getCarrito() {
  try {
    return JSON.parse(localStorage.getItem(CARRITO_KEY)) || [];
  } catch {
    return [];
  }
}

/* ── Guardar carrito ── */
function saveCarrito(carrito) {
  localStorage.setItem(CARRITO_KEY, JSON.stringify(carrito));
  actualizarBadgeCarrito();
}

/* ── Agregar item ── */
function addToCarrito(item) {
  /*
    item = {
      id: Number,
      nombre: String,
      precio: Number,
      talla: String|null,
      imagen: String,
      categoria_id: Number,
      texto_personalizado: String|null,   (solo marbetes)
      cantidad: Number
    }
  */
  const carrito = getCarrito();
  const key = `${item.id}_${item.talla || ''}_${item.texto_personalizado || ''}`;

  const existente = carrito.find(i =>
    `${i.id}_${i.talla || ''}_${i.texto_personalizado || ''}` === key
  );

  if (existente) {
    existente.cantidad += (item.cantidad || 1);
  } else {
    item._key = key;
    item.cantidad = item.cantidad || 1;
    carrito.push(item);
  }

  saveCarrito(carrito);
  mostrarToast(`"${item.nombre}" agregado al carrito`, 'success');
  return carrito;
}

/* ── Eliminar item por key ── */
function removeFromCarrito(key) {
  const carrito = getCarrito().filter(i => i._key !== key);
  saveCarrito(carrito);
  return carrito;
}

/* ── Actualizar cantidad ── */
function updateCantidad(key, cantidad) {
  const carrito = getCarrito();
  const item = carrito.find(i => i._key === key);
  if (item) {
    if (cantidad <= 0) {
      return removeFromCarrito(key);
    }
    item.cantidad = cantidad;
    saveCarrito(carrito);
  }
  return getCarrito();
}

/* ── Vaciar carrito ── */
function clearCarrito() {
  localStorage.removeItem(CARRITO_KEY);
  actualizarBadgeCarrito();
}

/* ── Totales ── */
function getCartTotal() {
  return getCarrito().reduce((sum, i) => sum + (i.precio * i.cantidad), 0);
}

function getCartCount() {
  return getCarrito().reduce((sum, i) => sum + i.cantidad, 0);
}

/* ── Items por grupo ── */
function getGrupo(categoriaId) {
  /* 1 = Uniformes, 2 = Insignias => complementos; 3 = Accesorios, 4 = Insumos */
  const UNIFORMES = [1];
  return UNIFORMES.includes(categoriaId) ? 'uniformes' : 'complementos';
}

function getCarritoAgrupado() {
  const items = getCarrito();
  return {
    uniformes:    items.filter(i => getGrupo(i.categoria_id) === 'uniformes'),
    complementos: items.filter(i => getGrupo(i.categoria_id) === 'complementos'),
  };
}

/* ── Badge del header ── */
function actualizarBadgeCarrito() {
  const badge = document.getElementById('carrito-badge');
  if (!badge) return;
  const count = getCartCount();
  badge.textContent = count;
  badge.style.display = count > 0 ? 'inline-block' : 'none';
}

/* ── Toast de notificación ── */
function mostrarToast(msg, tipo = 'success') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `emi-toast ${tipo}`;
  toast.textContent = msg;
  container.appendChild(toast);

  setTimeout(() => toast.remove(), 3000);
}

/* ── Formatear precio en Bs. ── */
function formatPrecio(precio) {
  return `Bs. ${parseFloat(precio).toFixed(2)}`;
}

/* Inicializar badge al cargar la página */
document.addEventListener('DOMContentLoaded', actualizarBadgeCarrito);
